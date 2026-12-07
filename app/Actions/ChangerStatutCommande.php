<?php

namespace App\Actions;

use App\Jobs\NotifierChangementStatut;
use App\Models\Commande;
use App\Models\HistoriqueStatut;
use App\Models\JournalEntree;
use App\Support\StatutCommande;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

// TR-01 à TR-05 : seule une transition du tableau est acceptée ; chaque transition est historisée.
class ChangerStatutCommande
{
    public function __invoke(Commande $commande, string $nouveau, ?string $motif = null, ?int $auteurId = null): Commande
    {
        $ancien = $commande->statut;

        if (! StatutCommande::peutPasserA($ancien, $nouveau)) {
            throw ValidationException::withMessages([
                'statut' => 'Changement refusé : « '.StatutCommande::libelle($ancien).' » ne peut pas passer à « '.StatutCommande::libelle($nouveau).' ».',
            ]);
        }

        $motif = $motif !== null ? trim($motif) : null;

        if (StatutCommande::motifObligatoire($ancien, $nouveau) && ! $motif) {
            throw ValidationException::withMessages(['motif' => 'Un motif écrit est obligatoire pour ce changement.']);
        }

        $donnees = ['statut' => $nouveau];

        // RT-01 : le prix est figé au passage en « En vérification ».
        if ($nouveau === StatutCommande::EN_VERIFICATION && $commande->montant_fcfa === null) {
            $donnees['montant_fcfa'] = $commande->service->prix_fcfa;
        }

        // RM-08 : le délai indicatif démarre au passage en « En traitement », avec un montant confirmé.
        if ($nouveau === StatutCommande::EN_TRAITEMENT) {
            if (($commande->montant_fcfa ?? $donnees['montant_fcfa'] ?? null) === null) {
                throw ValidationException::withMessages(['statut' => 'Un montant confirmé est nécessaire avant le traitement.']);
            }

            $donnees['date_confirmation'] = $commande->date_confirmation ?? now();
        }

        if ($nouveau === StatutCommande::LIVREE) {
            $donnees['date_livraison'] = now();
        }

        if ($nouveau === StatutCommande::ANNULEE) {
            $donnees['a_relancer'] = false;
        }

        DB::transaction(function () use ($commande, $donnees, $ancien, $nouveau, $motif, $auteurId) {
            $commande->update($donnees);

            HistoriqueStatut::create([
                'commande_id' => $commande->id,
                'ancien_statut' => $ancien,
                'nouveau_statut' => $nouveau,
                'auteur_id' => $auteurId ?? auth()->id(),
                'motif' => $motif,
            ]);

            JournalEntree::enregistrer('statut_modifie', $commande, ['statut' => $ancien], array_filter([
                'statut' => $nouveau,
                'motif' => $motif,
            ]));
        });

        // TR-05 : notification seulement si une adresse e-mail a été fournie.
        if ($commande->email) {
            NotifierChangementStatut::dispatch($commande->id);
        }

        return $commande->refresh();
    }
}
