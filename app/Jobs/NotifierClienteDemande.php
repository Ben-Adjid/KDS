<?php

namespace App\Jobs;

use App\Mail\NouvelleDemandeClient;
use App\Models\Commande;
use App\Models\Parametre;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

// RM-03 : e-mail à la cliente pour chaque nouvelle demande. Échec = nouvelle tentative (RM-02).
class NotifierClienteDemande implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    /** @var array<int, int> Délais entre tentatives, en secondes. */
    public array $backoff = [60, 300, 900];

    public function __construct(public int $commandeId)
    {
    }

    public function handle(): void
    {
        $destinataire = Parametre::valeur('email_notification');

        if (! $destinataire) {
            return;
        }

        $commande = Commande::with('service')->findOrFail($this->commandeId);

        Mail::to($destinataire)->send(new NouvelleDemandeClient($commande));
    }

    public function failed(?Throwable $exception): void
    {
        // Journal sans donnée personnelle : seulement l'identifiant de la commande.
        Log::warning('Notification cliente non envoyée', ['commande_id' => $this->commandeId]);
    }
}
