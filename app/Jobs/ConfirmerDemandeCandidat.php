<?php

namespace App\Jobs;

use App\Mail\ConfirmationCandidat;
use App\Models\Commande;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

// Confirmation par e-mail au candidat, seulement s'il a donné une adresse (RM-04 reste la page de confirmation).
class ConfirmerDemandeCandidat implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [60, 300, 900];

    public function __construct(public int $commandeId)
    {
    }

    public function handle(): void
    {
        $commande = Commande::with('service')->findOrFail($this->commandeId);

        if (! $commande->email) {
            return;
        }

        Mail::to($commande->email)->send(new ConfirmationCandidat($commande));
    }

    public function failed(?Throwable $exception): void
    {
        Log::warning('Confirmation candidat non envoyée', ['commande_id' => $this->commandeId]);
    }
}
