<?php

namespace App\Filament\Resources\Services\Pages;

use App\Filament\Concerns\NotifieEnregistrement;
use App\Filament\Resources\Services\ServiceResource;
use Filament\Resources\Pages\EditRecord;

class EditService extends EditRecord
{
    use NotifieEnregistrement;

    protected static string $resource = ServiceResource::class;
}
