<?php

namespace App\Filament\Resources\Contenus\Pages;

use App\Filament\Concerns\NotifieEnregistrement;
use App\Filament\Resources\Contenus\ContenuResource;
use Filament\Resources\Pages\EditRecord;

class EditContenu extends EditRecord
{
    use NotifieEnregistrement;

    protected static string $resource = ContenuResource::class;
}
