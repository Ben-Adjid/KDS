<?php

namespace App\Console\Commands;

use App\Models\Commande;
use App\Models\JournalEntree;
use App\Models\Parametre;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

// Conservation des fichiers livrés : au-delà de la durée fixée par la fondatrice (par défaut 12 mois
// après livraison), le fichier et ses aperçus sont supprimés. La fiche, le commentaire et l'historique restent.
#[Signature('kds:purger-fichiers')]
#[Description('Supprime les fichiers livrés au-delà de la durée de conservation')]
class PurgerFichiersCommandes extends Command
{
    public function handle(): int
    {
        $mois = Parametre::entier('conservation_fichier_mois', 12, 1, 60);
        $disque = Storage::disk('local');
        $purgés = 0;

        Commande::query()
            ->whereNotNull('fichier_chemin')
            ->whereNull('fichier_supprime_at')
            ->whereNotNull('date_livraison')
            ->where('date_livraison', '<=', now()->subMonths($mois))
            ->each(function (Commande $commande) use ($disque, &$purgés) {
                $disque->delete($commande->fichier_chemin);
                $disque->deleteDirectory('apercus/commandes/'.$commande->id);

                $commande->forceFill([
                    'fichier_chemin' => null,
                    'fichier_supprime_at' => now(),
                    'apercu_pages' => 0,
                ])->save();

                JournalEntree::enregistrer('fichier_purge', $commande, null, ['numero' => $commande->numero]);
                $purgés++;
            });

        $this->info("Fichiers supprimés : {$purgés}");

        return self::SUCCESS;
    }
}
