<?php

namespace App\Console\Commands;

use App\Actions\SauvegarderFichiers;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\Process\Process;

// Sauvegarde quotidienne (cahier §16, V1-20) : export compressé, conservé 30 jours.
// Le mot de passe passe par l'environnement du processus, jamais par la ligne de commande ni les journaux.
#[Signature('kds:sauvegarder')]
#[Description('Exporte la base de données compressée dans storage/app/sauvegardes (conservée 30 jours)')]
class SauvegarderBase extends Command
{
    private const CONSERVATION_JOURS = 30;

    public function handle(): int
    {
        if (config('database.default') !== 'mysql') {
            $this->error('La sauvegarde automatique ne concerne que MySQL.');

            return self::FAILURE;
        }

        $connexion = config('database.connections.mysql');
        $dossier = storage_path('app/sauvegardes');
        File::ensureDirectoryExists($dossier);

        $fichier = $dossier.'/kds-'.now()->format('Y-m-d-His').'.sql.gz';

        $processus = new Process([
            env('KDS_MYSQLDUMP', 'mysqldump'),
            '--single-transaction', '--routines', '--triggers',
            '-h', (string) $connexion['host'],
            '-P', (string) $connexion['port'],
            '-u', (string) $connexion['username'],
            (string) $connexion['database'],
        ], null, ['MYSQL_PWD' => (string) $connexion['password']]);

        $processus->setTimeout(900);
        $processus->run();

        if (! $processus->isSuccessful()) {
            $this->error('Échec de la sauvegarde : outil d\'export indisponible ou erreur de connexion.');

            return self::FAILURE;
        }

        $sortie = gzopen($fichier, 'wb9');
        gzwrite($sortie, $processus->getOutput());
        gzclose($sortie);

        // Fichiers livrés : archive à part (la base n'en contient pas). Échec signalé, sans bloquer la sauvegarde de la base.
        $archiveFichiers = app(SauvegarderFichiers::class)($dossier);

        if ($archiveFichiers === null && is_dir(Storage::disk('local')->path('fichiers'))) {
            $this->warn('Archive des fichiers livrés non créée (dossier vide ou erreur d\'écriture).');
        }

        $supprimees = 0;

        foreach (File::files($dossier) as $ancienne) {
            if ($ancienne->getMTime() < now()->subDays(self::CONSERVATION_JOURS)->getTimestamp()) {
                File::delete($ancienne->getPathname());
                $supprimees++;
            }
        }

        $this->info('Sauvegarde créée : '.basename($fichier)." (anciennes supprimées : {$supprimees})");

        return self::SUCCESS;
    }
}
