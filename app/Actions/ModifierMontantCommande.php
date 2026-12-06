<?php

namespace App\Actions;

use App\Models\Commande;
use App\Models\JournalEntree;
use App\Support\StatutCommande;
use Illuminate\Validation\ValidationException;

// RT-01 : le montant ne se modifie que pendant la vérification. Chaque changement est journalisé.
class ModifierMontantCommande
{
    public function __invoke(Commande $commande, int $montant): Commande
    {
        if ($commande->statut !== StatutCommande::EN_VERIFICATION) {
            throw ValidationException::withMessages(['montant_fcfa' => 'Le montant ne peut être modifié qu\'en vérification.']);
        }

        if ($montant <= 0) {
            throw ValidationException::withMessages(['montant_fcfa' => 'Le montant doit être supérieur à zéro.']);
        }

        $avant = $commande->montant_fcfa;
        $commande->update(['montant_fcfa' => $montant]);

        JournalEntree::enregistrer('montant_modifie', $commande, ['montant_fcfa' => $avant], ['montant_fcfa' => $montant]);

        return $commande->refresh();
    }
}
