<?php

namespace App\Mail;

use App\Models\Commande;
use App\Support\StatutCommande;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ChangementStatut extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Commande $commande) {}

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Commande '.$this->commande->numero.' : '.StatutCommande::libelle($this->commande->statut));
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.changement-statut',
            with: ['commande' => $this->commande, 'statut' => StatutCommande::libelle($this->commande->statut)],
        );
    }
}
