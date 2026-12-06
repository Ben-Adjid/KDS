<?php

namespace App\Filament\Auth;

use App\Models\JournalEntree;
use App\Models\User;
use Filament\Auth\Http\Responses\Contracts\LoginResponse;
use Filament\Auth\Pages\Login;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Support\Htmlable;
use Illuminate\Validation\ValidationException;

// Connexion de l'administration : blocage de 15 minutes après cinq échecs (cahier §9, T-13).
class ConnexionAdmin extends Login
{
    public function getHeading(): string|Htmlable
    {
        return 'Espace administration';
    }

    public function getSubHeading(): string|Htmlable|null
    {
        return 'Connectez-vous pour gérer les demandes, les contenus et les paramètres du site.';
    }

    public function authenticate(): ?LoginResponse
    {
        $utilisateur = User::withTrashed()
            ->where('email', $this->form->getState()['email'] ?? '')
            ->first();

        if ($utilisateur && $utilisateur->estBloque()) {
            JournalEntree::enregistrer('connexion_bloquee', $utilisateur);

            Notification::make()
                ->title('Connexion impossible pour le moment. Réessayez dans 15 minutes.')
                ->danger()
                ->send();

            return null;
        }

        try {
            $reponse = parent::authenticate();
        } catch (ValidationException $exception) {
            if ($utilisateur) {
                $utilisateur->enregistrerEchecConnexion();
                JournalEntree::enregistrer('connexion_echec', $utilisateur);

                if ($utilisateur->estBloque()) {
                    JournalEntree::enregistrer('compte_bloque', $utilisateur);
                }
            }

            throw $exception;
        }

        if ($utilisateur = auth()->user()) {
            $utilisateur->enregistrerConnexionReussie();
            JournalEntree::enregistrer('connexion_reussie', $utilisateur);
        }

        return $reponse;
    }
}
