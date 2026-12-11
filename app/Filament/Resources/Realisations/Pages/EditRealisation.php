<?php

namespace App\Filament\Resources\Realisations\Pages;

use App\Filament\Concerns\NotifieEnregistrement;
use App\Filament\Resources\Realisations\RealisationResource;
use Filament\Resources\Pages\EditRecord;

class EditRealisation extends EditRecord
{
    use NotifieEnregistrement;

    protected static string $resource = RealisationResource::class;

    // Après enregistrement, retour à la liste des réalisations.
    protected function getRedirectUrl(): string
    {
        return RealisationResource::getUrl('index');
    }
}
