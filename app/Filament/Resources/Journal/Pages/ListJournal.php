<?php

namespace App\Filament\Resources\Journal\Pages;

use App\Filament\Resources\Journal\JournalResource;
use Filament\Resources\Pages\ListRecords;

class ListJournal extends ListRecords
{
    protected static string $resource = JournalResource::class;
}
