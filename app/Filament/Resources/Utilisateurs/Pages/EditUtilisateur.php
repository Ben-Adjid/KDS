<?php

namespace App\Filament\Resources\Utilisateurs\Pages;

use App\Filament\Concerns\NotifieEnregistrement;
use App\Filament\Resources\Utilisateurs\UtilisateurResource;
use Filament\Resources\Pages\EditRecord;

class EditUtilisateur extends EditRecord
{
    use NotifieEnregistrement;

    protected static string $resource = UtilisateurResource::class;
}
