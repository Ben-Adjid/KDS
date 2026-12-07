<?php

namespace App\Filament\Resources\Parametres\Pages;

use App\Filament\Concerns\NotifieEnregistrement;
use App\Filament\Resources\Parametres\ParametreResource;
use Filament\Resources\Pages\EditRecord;

class EditParametre extends EditRecord
{
    use NotifieEnregistrement;

    protected static string $resource = ParametreResource::class;

    // Le repère technique (logo, photo_fondatrice) est remplacé par son nom lisible.
    protected function libelleEnregistrement(): string
    {
        $cle = $this->getRecord()->cle;

        return ParametreResource::LIBELLES_IMAGES[$cle] ?? $cle;
    }
}
