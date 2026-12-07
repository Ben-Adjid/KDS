<?php

namespace App\Actions;

use App\Models\Commande;
use App\Models\JournalEntree;
use App\Support\StatutCommande;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Process\Process;

// Dépôt du travail livré par l'administration : fichier privé + aperçu en images filigranées.
// Le fichier n'est jamais public : il n'est servi qu'au client validé, ou à l'équipe connectée.
class TeleverserFichierCommande
{
    public const EXTENSIONS = ['pdf', 'docx', 'doc'];

    public const TAILLE_MAX_OCTETS = 20 * 1024 * 1024;

    public function __invoke(Commande $commande, string $cheminFichier, string $nomFichier, ?string $cheminApercu = null, ?string $nomApercu = null): array
    {
        if (! in_array($commande->statut, [StatutCommande::EN_VERIFICATION, StatutCommande::EN_TRAITEMENT, StatutCommande::EN_VALIDATION], true)) {
            throw ValidationException::withMessages(['fichier' => 'Le travail ne peut être déposé qu\'avant la livraison.']);
        }

        $extension = strtolower(pathinfo($nomFichier, PATHINFO_EXTENSION));

        if (! in_array($extension, self::EXTENSIONS, true)) {
            throw ValidationException::withMessages(['fichier' => 'Format refusé : PDF ou Word uniquement.']);
        }

        if (filesize($cheminFichier) > self::TAILLE_MAX_OCTETS) {
            throw ValidationException::withMessages(['fichier' => 'Le fichier dépasse 20 Mo.']);
        }

        // Un Word ne s'affiche pas en aperçu : il faut un PDF d'aperçu fourni en plus.
        $sourceApercu = $extension === 'pdf' ? $cheminFichier : $cheminApercu;

        if ($extension !== 'pdf' && ! $cheminApercu) {
            throw ValidationException::withMessages(['apercu' => 'Pour un fichier Word, ajoutez aussi un PDF d\'aperçu.']);
        }

        $id = $commande->id;
        $disque = Storage::disk('local');
        $nouveauChemin = 'fichiers/commandes/'.$id.'/'.Str::uuid().'.'.$extension;

        $pages = 0;
        $erreurApercu = null;

        $anciens = [$commande->fichier_chemin];

        DB::transaction(function () use ($commande, $disque, $cheminFichier, $nouveauChemin, $nomFichier, $sourceApercu, $id, &$pages, &$erreurApercu) {
            $disque->putFileAs(dirname($nouveauChemin), new \Illuminate\Http\File($cheminFichier), basename($nouveauChemin));

            try {
                $pages = $sourceApercu ? $this->genererApercu($sourceApercu, $id) : 0;
            } catch (\Throwable $e) {
                report($e);
                $pages = 0;
                // Pas d'aperçu périmé : on retire les anciennes images si la nouvelle conversion échoue.
                $disque = Storage::disk('local');
                $disque->deleteDirectory('apercus/commandes/'.$id);
                $erreurApercu = 'Aperçu non généré (outil PDF indisponible ou fichier illisible). Le client ne pourra pas voir le document avant validation.';
            }

            $commande->forceFill([
                'fichier_chemin' => $nouveauChemin,
                'fichier_nom' => basename($nomFichier),
                'fichier_taille' => filesize($cheminFichier),
                'fichier_envoye_at' => now(),
                'fichier_supprime_at' => null,
                'apercu_pages' => $pages,
            ])->save();

            JournalEntree::enregistrer('fichier_televerse', $commande, null, [
                'nom' => basename($nomFichier),
                'apercu_pages' => $pages,
            ]);
        });

        // Remplacement : l'ancien fichier et les anciens aperçus sont retirés une fois le nouveau en place.
        foreach (array_filter($anciens) as $ancien) {
            if ($ancien !== $nouveauChemin) {
                $disque->delete($ancien);
            }
        }

        return ['apercu_pages' => $pages, 'erreur_apercu' => $erreurApercu];
    }

    // Convertit le PDF en PNG (une image par page) et y appose le filigrane « APERÇU ».
    // Retourne le nombre de pages générées.
    private function genererApercu(string $pdf, int $commandeId): int
    {
        $dossier = sys_get_temp_dir().DIRECTORY_SEPARATOR.'kds-apercu-'.Str::uuid();
        File::makeDirectory($dossier, 0755, true);
        $prefixe = $dossier.DIRECTORY_SEPARATOR.'page';

        try {
            $processus = new Process([
                config('kds.pdftoppm'), '-png', '-r', '110',
                '-l', (string) config('kds.apercu_pages_max'),
                $pdf, $prefixe,
            ]);
            $processus->setTimeout(60);
            $processus->mustRun();

            $images = glob($prefixe.'-*.png') ?: [];
            natsort($images);

            if ($images === []) {
                throw new \RuntimeException('Aucune page convertie.');
            }

            $disque = Storage::disk('local');
            $disque->deleteDirectory('apercus/commandes/'.$commandeId);

            $n = 0;
            foreach (array_values($images) as $image) {
                $n++;
                $this->filigrane($image);
                $disque->put('apercus/commandes/'.$commandeId.'/'.$n.'.png', file_get_contents($image));
            }

            return $n;
        } finally {
            File::deleteDirectory($dossier);
        }
    }

    // Filigrane diagonal répété, sans police externe (fonction GD intégrée).
    private function filigrane(string $fichier): void
    {
        $image = imagecreatefrompng($fichier);
        imagealphablending($image, true);

        $largeur = imagesx($image);
        $hauteur = imagesy($image);
        $couleur = imagecolorallocatealpha($image, 90, 90, 90, 55);
        $texte = 'APERCU - KOUBRA DIGITAL SERVICE';

        for ($y = 40; $y < $hauteur; $y += 120) {
            for ($x = -200 + (($y / 120) % 2) * 160; $x < $largeur; $x += 360) {
                imagestring($image, 5, $x, $y, $texte, $couleur);
            }
        }

        imagepng($image, $fichier);
        imagedestroy($image);
    }
}
