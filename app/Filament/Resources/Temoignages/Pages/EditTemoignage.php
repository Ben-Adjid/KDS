<?php

namespace App\Filament\Resources\Temoignages\Pages;

use App\Filament\Concerns\NotifieEnregistrement;
use App\Filament\Resources\Temoignages\TemoignageResource;
use Filament\Resources\Pages\EditRecord;

class EditTemoignage extends EditRecord
{
    use NotifieEnregistrement;

    protected static string $resource = TemoignageResource::class;
}
