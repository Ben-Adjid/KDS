<?php

namespace App\Filament\Resources\Temoignages\Pages;

use App\Filament\Resources\Temoignages\TemoignageResource;
use Filament\Resources\Pages\ListRecords;

class ListTemoignages extends ListRecords
{
    protected static string $resource = TemoignageResource::class;
}
