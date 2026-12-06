<?php

namespace App\Filament\Concerns;

use Filament\Notifications\Notification;

// Messages de confirmation homogènes après création ou modification (succès affiché avec un libellé clair).
trait NotifieEnregistrement
{
    protected function getCreatedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Enregistrement créé')
            ->body('« '.$this->libelleEnregistrement().' » a bien été ajouté.');
    }

    protected function getSavedNotification(): ?Notification
    {
        return Notification::make()
            ->success()
            ->title('Modifications enregistrées')
            ->body('Les modifications de « '.$this->libelleEnregistrement().' » sont bien enregistrées.');
    }

    // Premier libellé lisible de l'enregistrement (titre, nom, prénom ou repère).
    protected function libelleEnregistrement(): string
    {
        $enregistrement = $this->getRecord() ?? null;

        if ($enregistrement === null) {
            return 'l\'élément';
        }

        foreach (['titre', 'nom', 'prenom', 'cle', 'name'] as $attribut) {
            $valeur = $enregistrement->getAttribute($attribut);

            if (filled($valeur)) {
                return (string) $valeur;
            }
        }

        return 'l\'élément';
    }
}
