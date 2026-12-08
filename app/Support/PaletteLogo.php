<?php

namespace App\Support;

use App\Models\Parametre;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Storage;
use Throwable;

// Palette du site public et de l'administration, dérivée du logo : la couleur vive dominante devient le bleu de marque.
// Changer le logo (Textes du site) recalcule les couleurs. Sans logo lisible, les couleurs d'origine du logo KDS sont utilisées.
final class PaletteLogo
{
    private const BASE_DEFAUT = [36, 55, 198]; // #2437c6

    private const VIOLET_DEFAUT = '#7c2bd6';

    private const ROUGE_DEFAUT = '#e11d48';

    // Écart minimal de teinte (en degrés) pour qu'une couleur soit considérée comme distincte.
    private const ECART_TEINTE = 35;

    // Palette complète (50 à 950) de la couleur de marque, utilisée par Filament.
    public static function ramp(): array
    {
        return self::palette()['ramp'];
    }

    // Déclaration CSS des jetons de couleur du site public, à placer après la feuille de styles.
    public static function styleCss(): string
    {
        $palette = self::palette();
        $ramp = $palette['ramp'];

        $jetons = [
            '--color-brand-50' => $ramp[50],
            '--color-brand-100' => $ramp[100],
            '--color-brand-600' => $ramp[500],
            '--color-brand-700' => $ramp[600],
            '--color-brand-900' => $ramp[900],
            '--color-violet' => $palette['violet'],
            '--color-rouge' => $palette['rouge'],
        ];

        $declarations = collect($jetons)->map(fn (string $valeur, string $jeton) => $jeton.':'.$valeur)->implode(';');

        return '<style>:root{'.$declarations.'}</style>';
    }

    public static function palette(): array
    {
        try {
            [$octets, $empreinte] = self::source();

            return Cache::rememberForever('palette-logo:v2:'.$empreinte, fn () => self::calculer($octets));
        } catch (Throwable) {
            // Base pas encore migrée ou disque indisponible : la palette d'origine reste affichée.
            return self::calculer(null);
        }
    }

    // Logo téléversé (Textes du site) s'il existe, sinon le logo fourni avec le projet.
    private static function source(): array
    {
        $chemin = Parametre::valeur('logo');
        $disque = Storage::disk('public');

        if ($chemin && $disque->exists($chemin)) {
            return [$disque->get($chemin), md5($chemin.'|'.$disque->lastModified($chemin))];
        }

        $defaut = public_path('images/logo-kds.webp');

        return [is_file($defaut) ? file_get_contents($defaut) : null, 'defaut'];
    }

    private static function calculer(?string $octets): array
    {
        $couleurs = self::couleursDominantes($octets);

        if ($couleurs === null) {
            $base = self::BASE_DEFAUT;

            return [
                'ramp' => self::rampDepuis($base),
                'violet' => self::VIOLET_DEFAUT,
                'rouge' => self::ROUGE_DEFAUT,
            ];
        }

        return [
            'ramp' => self::rampDepuis($couleurs[0]),
            'violet' => isset($couleurs[1]) ? self::hex($couleurs[1]) : self::VIOLET_DEFAUT,
            'rouge' => isset($couleurs[2]) ? self::hex($couleurs[2]) : self::ROUGE_DEFAUT,
        ];
    }

    // Trois couleurs vives et distinctes (par teinte), de la plus présente à la moins présente.
    private static function couleursDominantes(?string $octets): ?array
    {
        if (! $octets || ! function_exists('imagecreatefromstring')) {
            return null;
        }

        $source = @imagecreatefromstring($octets);

        if ($source === false) {
            return null;
        }

        $taille = 48;
        $image = imagecreatetruecolor($taille, $taille);
        imagefill($image, 0, 0, imagecolorallocate($image, 255, 255, 255));
        imagecopyresampled($image, $source, 0, 0, 0, 0, $taille, $taille, imagesx($source), imagesy($source));

        $seaux = [];

        for ($x = 0; $x < $taille; $x++) {
            for ($y = 0; $y < $taille; $y++) {
                $pixel = imagecolorat($image, $x, $y);
                $rgb = [($pixel >> 16) & 255, ($pixel >> 8) & 255, $pixel & 255];
                $max = max($rgb) / 255;
                $min = min($rgb) / 255;

                // On ignore le fond clair, les couleurs trop sombres (elles deviennent les ombres) et les gris.
                if ($max < 0.4 || $max > 0.95 || ($max - $min) / $max < 0.35) {
                    continue;
                }

                $cle = (($rgb[0] >> 4) << 8) | (($rgb[1] >> 4) << 4) | ($rgb[2] >> 4);
                $seaux[$cle]['n'] = ($seaux[$cle]['n'] ?? 0) + 1;
                $seaux[$cle]['somme'] = [
                    ($seaux[$cle]['somme'][0] ?? 0) + $rgb[0],
                    ($seaux[$cle]['somme'][1] ?? 0) + $rgb[1],
                    ($seaux[$cle]['somme'][2] ?? 0) + $rgb[2],
                ];
            }
        }

        if ($seaux === []) {
            return null;
        }

        uasort($seaux, fn (array $a, array $b) => $b['n'] <=> $a['n']);

        $retenues = [];

        foreach ($seaux as $seau) {
            if ($seau['n'] < 3) {
                break;
            }

            $moyenne = self::eclaircir(array_map(fn (int $somme) => (int) round($somme / $seau['n']), $seau['somme']));

            $distinctes = array_all(
                $retenues,
                fn (array $existante) => self::ecartTeinte($moyenne, $existante) >= self::ECART_TEINTE,
            );

            if ($retenues === [] || $distinctes) {
                $retenues[] = $moyenne;
            }

            if (count($retenues) === 3) {
                break;
            }
        }

        return $retenues === [] ? null : $retenues;
    }

    // Palette de 50 à 950 : claire en dessous de la base (600), sombre au-dessus.
    private static function rampDepuis(array $base): array
    {
        $ramp = [];

        foreach ([50 => 0.95, 100 => 0.9, 200 => 0.78, 300 => 0.62, 400 => 0.42, 500 => 0.2] as $shade => $part) {
            $ramp[$shade] = self::hex(self::melange($base, [255, 255, 255], $part));
        }

        $ramp[600] = self::hex($base);

        foreach ([700 => 0.14, 800 => 0.28, 900 => 0.5, 950 => 0.62] as $shade => $part) {
            $ramp[$shade] = self::hex(self::melange($base, [0, 0, 0], $part));
        }

        ksort($ramp);

        return $ramp;
    }

    // Une couleur très sombre (le bleu nuit du logo) devient une couleur de marque lisible, sans changer sa teinte.
    private static function eclaircir(array $rgb): array
    {
        $max = max($rgb);

        if ($max === 0 || $max >= 150) {
            return $rgb;
        }

        $facteur = 150 / $max;

        return array_map(fn (int $valeur) => (int) min(255, round($valeur * $facteur)), $rgb);
    }

    private static function melange(array $a, array $b, float $part): array
    {
        return [
            (int) round($a[0] + ($b[0] - $a[0]) * $part),
            (int) round($a[1] + ($b[1] - $a[1]) * $part),
            (int) round($a[2] + ($b[2] - $a[2]) * $part),
        ];
    }

    private static function ecartTeinte(array $a, array $b): float
    {
        $ecart = abs(self::teinte($a) - self::teinte($b));

        return min($ecart, 360 - $ecart);
    }

    private static function teinte(array $rgb): float
    {
        [$r, $g, $b] = array_map(fn (int $v) => $v / 255, $rgb);
        $max = max($r, $g, $b);
        $min = min($r, $g, $b);
        $delta = $max - $min;

        if ($delta == 0) {
            return 0.0;
        }

        $teinte = match (true) {
            $max === $r => fmod(($g - $b) / $delta, 6),
            $max === $g => ($b - $r) / $delta + 2,
            default => ($r - $g) / $delta + 4,
        };

        return fmod($teinte * 60 + 360, 360);
    }

    private static function hex(array $rgb): string
    {
        return sprintf('#%02x%02x%02x', $rgb[0], $rgb[1], $rgb[2]);
    }
}
