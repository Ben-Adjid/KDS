<?php

namespace App\Console\Commands;

use App\Models\Commande;
use App\Models\HistoriqueStatut;
use App\Models\JournalEntree;
use App\Support\StatutCommande;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

// V1-19, T-15 : 30 jours après clôture, les données personnelles sont remplacées.
// Le numéro, le service et le montant sont conservés.
#[Signature('kds:anonymiser-commandes')]
#[Description('Anonymise les commandes clôturées depuis plus de 30 jours')]
class AnonymiserCommandesCloturees extends Command
{
    public function handle(): int
    {
        $anonymisees = 0;

        Commande::query()
            ->where('statut', StatutCommande::CLOTUREE)
            ->whereNull('anonymisee_at')
            ->get()
            ->each(function (Commande $commande) use (&$anonymisees) {
                $cloture = HistoriqueStatut::query()
                    ->where('commande_id', $commande->id)
                    ->where('nouveau_statut', StatutCommande::CLOTUREE)
                    ->latest('id')
                    ->value('created_at');

                if (! $cloture || $cloture->gt(now()->subDays(30))) {
                    return;
                }

                DB::transaction(function () use ($commande) {
                    $commande->update([
                        'nom' => 'Anonymisé',
                        'telephone' => '',
                        'email' => null,
                        'description' => 'Anonymisée',
                        'note_interne' => null,
                        'anonymisee_at' => now(),
                    ]);

                    // Cahier DO-04 : la suppression physique passe par l'anonymisation. Le fichier livré
                    // (CV, lettre) contient des données personnelles : il est supprimé avec ses aperçus.
                    $disque = Storage::disk('local');

                    if ($commande->fichier_chemin) {
                        $disque->delete($commande->fichier_chemin);
                    }
                    $disque->deleteDirectory('apercus/commandes/'.$commande->id);

                    $commande->forceFill([
                        'fichier_chemin' => null,
                        'fichier_nom' => null,
                        'fichier_supprime_at' => $commande->fichier_supprime_at ?? now(),
                        'apercu_pages' => 0,
                    ])->save();

                    JournalEntree::enregistrer('anonymisation', $commande, null, ['numero' => $commande->numero]);
                });

                $anonymisees++;
            });

        $this->info("Commandes anonymisées : {$anonymisees}");

        return self::SUCCESS;
    }
}
