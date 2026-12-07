<?php

namespace App\Actions;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use ZipArchive;

// Les fichiers livrés ne sont pas dans la base : ils sont copiés dans une archive à part, à chaque sauvegarde.
// Les aperçus ne sont pas copiés : ils se régénèrent à partir du fichier.
class SauvegarderFichiers
{
    // Retourne le chemin de l'archive créée, ou null s'il n'y a aucun fichier à sauvegarder.
    public function __invoke(string $dossier): ?string
    {
        $source = Storage::disk('local')->path('fichiers');

        if (! is_dir($source)) {
            return null;
        }

        $fichiers = File::allFiles($source);

        if ($fichiers === []) {
            return null;
        }

        File::ensureDirectoryExists($dossier);
        $chemin = $dossier.'/kds-fichiers-'.now()->format('Y-m-d-His').'.zip';

        $archive = new ZipArchive;

        if ($archive->open($chemin, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            return null;
        }

        foreach ($fichiers as $fichier) {
            $archive->addFile($fichier->getPathname(), 'fichiers/'.str_replace('\\', '/', $fichier->getRelativePathname()));
        }

        $archive->close();

        return $chemin;
    }
}
