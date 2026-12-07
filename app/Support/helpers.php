<?php

use App\Models\Contenu;
use App\Models\Parametre;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\HtmlString;

// Contenu éditable d'une clé. Si le texte n'a pas encore été fourni par la cliente,
// un repère visible « À FOURNIR » est affiché (règle de la méthode : aucun texte inventé).
if (! function_exists('texte')) {
    function texte(string $cle): HtmlString
    {
        $valeur = Contenu::valeur($cle);

        return $valeur !== null && $valeur !== ''
            ? new HtmlString(nl2br(e($valeur)))
            : a_fournir();
    }
}

// Lien WhatsApp (wa.me) construit à partir du numéro du paramètre (V1-15).
if (! function_exists('lien_whatsapp')) {
    function lien_whatsapp(?string $message = null): ?string
    {
        $numero = preg_replace('/\D/', '', (string) Parametre::valeur('whatsapp_numero', ''));

        if ($numero === '') {
            return null;
        }

        return 'https://wa.me/'.$numero.($message ? '?text='.rawurlencode($message) : '');
    }
}

// URL publique d'une image téléversée (logo, photo) ; null si rien n'est envoyé ou si le fichier manque.
if (! function_exists('parametre_image')) {
    function parametre_image(string $cle): ?string
    {
        $chemin = Parametre::valeur($cle);

        return $chemin && Storage::disk('public')->exists($chemin)
            ? Storage::disk('public')->url($chemin)
            : null;
    }
}

// Version allégée (WebP, largeur maximale) d'une image téléversée, créée une fois puis mise en cache.
// Sans GD/WebP, ou si l'image ne se lit pas, l'image d'origine est renvoyée. Null si rien n'est envoyé.
if (! function_exists('image_optimisee')) {
    function image_optimisee(string $cle, int $largeur = 320): ?string
    {
        $chemin = Parametre::valeur($cle);
        $disque = Storage::disk('public');

        if (! $chemin || ! $disque->exists($chemin)) {
            return null;
        }

        if (! function_exists('imagewebp')) {
            return $disque->url($chemin);
        }

        // La clé du cache dépend du fichier et de sa taille : un nouveau téléversement produit une nouvelle version.
        $cible = 'optimisees/'.md5($chemin.'|'.$disque->lastModified($chemin).'|'.$largeur).'.webp';

        if ($disque->exists($cible)) {
            return $disque->url($cible);
        }

        $source = @imagecreatefromstring((string) $disque->get($chemin));

        if ($source === false) {
            return $disque->url($chemin);
        }

        $largeurOrigine = imagesx($source);
        $hauteurOrigine = imagesy($source);
        $echelle = min(1, $largeur / max(1, $largeurOrigine));
        $nouvelleLargeur = max(1, (int) round($largeurOrigine * $echelle));
        $nouvelleHauteur = max(1, (int) round($hauteurOrigine * $echelle));

        $destination = imagecreatetruecolor($nouvelleLargeur, $nouvelleHauteur);
        imagealphablending($destination, false);
        imagesavealpha($destination, true);
        imagecopyresampled($destination, $source, 0, 0, 0, 0, $nouvelleLargeur, $nouvelleHauteur, $largeurOrigine, $hauteurOrigine);

        ob_start();
        imagewebp($destination, null, 84);
        $disque->put($cible, (string) ob_get_clean());

        imagedestroy($source);
        imagedestroy($destination);

        return $disque->url($cible);
    }
}

// Repère visible d'un contenu manquant.
if (! function_exists('a_fournir')) {
    function a_fournir(string $libelle = 'À FOURNIR'): HtmlString
    {
        return new HtmlString('<mark class="rounded bg-amber-100 px-1.5 py-0.5 text-sm font-semibold text-amber-900">'.e($libelle).'</mark>');
    }
}
