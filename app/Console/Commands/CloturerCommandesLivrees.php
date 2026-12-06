<?php

namespace App\Console\Commands;

use App\Actions\ChangerStatutCommande;
use App\Models\Commande;
use App\Support\StatutCommande;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

// CL-01 : clôture automatique 7 jours après livraison, si aucune correction n'a été demandée.
#[Signature('kds:cloturer-commandes')]
#[Description('Clôture les commandes livrées depuis 7 jours sans demande de correction')]
class CloturerCommandesLivrees extends Command
{
    public function handle(ChangerStatutCommande $changerStatut): int
    {
        $cloturees = 0;

        Commande::query()
            ->where('statut', StatutCommande::LIVREE)
            ->where('date_livraison', '<=', now()->subDays(7))
            ->whereDoesntHave('corrections')
            ->each(function (Commande $commande) use ($changerStatut, &$cloturees) {
                $changerStatut($commande, StatutCommande::CLOTUREE, 'Clôture automatique 7 jours après livraison');
                $cloturees++;
            });

        $this->info("Commandes clôturées : {$cloturees}");

        return self::SUCCESS;
    }
}
