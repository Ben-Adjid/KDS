<?php

namespace App\Mail;

use App\Models\Commande;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class ConfirmationCandidat extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Commande $commande)
    {
    }

    public function envelope(): Envelope
    {
        return new Envelope(subject: 'Votre demande '.$this->commande->numero.' est bien reçue');
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.confirmation-candidat',
            with: ['commande' => $this->commande],
        );
    }
}
