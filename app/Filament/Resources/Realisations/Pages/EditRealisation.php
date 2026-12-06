<?php

namespace App\Filament\Resources\Realisations\Pages;

use App\Filament\Concerns\NotifieEnregistrement;
use App\Filament\Resources\Realisations\RealisationResource;
use Filament\Resources\Pages\EditRecord;

class EditRealisation extends EditRecord
{
    use NotifieEnregistrement;

    protected static string $resource = RealisationResource::class;
}
