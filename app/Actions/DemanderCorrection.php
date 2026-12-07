<?php

namespace App\Actions;

use App\Models\Commande;
use App\Models\Correction;
use App\Models\JournalEntree;
use App\Support\StatutCommande;
use Illuminate\Validation\ValidationException;

// CO-01 à CO-04 : une correction se demande dans les 7 jours après livraison et est enregistrée dans la commande.
class DemanderCorrection
{
    public function __construct(private ChangerStatutCommande $changerStatut) {}

    public function __invoke(Commande $commande, string $description): Correction
    {
        if ($commande->statut !== StatutCommande::LIVREE || ! $commande->date_livraison) {
            throw ValidationException::withMessages(['statut' => 'Une correction ne peut être demandée que sur une commande livrée.']);
        }

        if ($commande->date_livraison->lt(now()->subDays(7))) {
            throw ValidationException::withMessages(['statut' => 'Le délai de 7 jours pour demander une correction est dépassé.']);
        }

        $incluses = $commande->corrections()->where('incluse', true)->count();
        $incluse = $incluses < $commande->service->corrections_incluses;

        $correction = Correction::create([
            'commande_id' => $commande->id,
            'description' => trim($description),
            'date_demande' => now(),
            'incluse' => $incluse,
            'statut' => 'demandee',
        ]);

        JournalEntree::enregistrer('correction_demandee', $commande, null, [
            'incluse' => $incluse,
            'correction_id' => $correction->id,
        ]);

        // CO-03 : une correction incluse repasse la commande en « En traitement ».
        if ($incluse) {
            $this->changerStatut->__invoke($commande, StatutCommande::EN_TRAITEMENT, 'Correction incluse demandée');
        }

        return $correction;
    }
}
