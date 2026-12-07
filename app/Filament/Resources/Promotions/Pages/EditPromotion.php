<?php

namespace App\Filament\Resources\Promotions\Pages;

use App\Filament\Concerns\NotifieEnregistrement;
use App\Filament\Resources\Promotions\PromotionResource;
use Filament\Resources\Pages\EditRecord;

class EditPromotion extends EditRecord
{
    use NotifieEnregistrement;

    protected static string $resource = PromotionResource::class;
}
