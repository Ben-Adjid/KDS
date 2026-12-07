<?php

namespace App\Jobs;

use App\Mail\ChangementStatut;
use App\Models\Commande;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

// TR-05 : e-mail au client à chaque changement de statut, s'il a donné une adresse.
class NotifierChangementStatut implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [60, 300, 900];

    public function __construct(public int $commandeId) {}

    public function handle(): void
    {
        $commande = Commande::with('service')->findOrFail($this->commandeId);

        if (! $commande->email) {
            return;
        }

        Mail::to($commande->email)->send(new ChangementStatut($commande));
    }

    public function failed(?Throwable $exception): void
    {
        Log::warning('Notification de changement de statut non envoyée', ['commande_id' => $this->commandeId]);
    }
}
