<?php

namespace App\Console\Commands;

use App\Models\Commande;
use App\Support\StatutCommande;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

// RM-07 : une demande sans complément depuis 14 jours est marquée « À relancer ». Jamais annulée automatiquement.
#[Signature('kds:marquer-a-relancer')]
#[Description('Marque « À relancer » les demandes nouvelles sans complément depuis 14 jours')]
class MarquerARelancer extends Command
{
    public function handle(): int
    {
        $marquees = Commande::query()
            ->where('statut', StatutCommande::NOUVELLE)
            ->where('a_relancer', false)
            ->where('created_at', '<=', now()->subDays(14))
            ->update(['a_relancer' => true]);

        $this->info("Commandes marquées « À relancer » : {$marquees}");

        return self::SUCCESS;
    }
}
