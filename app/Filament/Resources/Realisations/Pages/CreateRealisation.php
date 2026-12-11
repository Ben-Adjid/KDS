<?php

namespace App\Filament\Resources\Realisations\Pages;

use App\Filament\Concerns\NotifieEnregistrement;
use App\Filament\Resources\Realisations\RealisationResource;
use Filament\Resources\Pages\CreateRecord;

class CreateRealisation extends CreateRecord
{
    use NotifieEnregistrement;

    protected static string $resource = RealisationResource::class;

    // Après création, retour à la liste des réalisations.
    protected function getRedirectUrl(): string
    {
        return RealisationResource::getUrl('index');
    }
}
