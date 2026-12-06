<?php

namespace App\Filament\Pages;

use App\Models\Commande;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

// Clients regroupés à partir des commandes (cahier §9). Aucun compte client en version 1.
class Clients extends Page
{
    protected string $view = 'filament.pages.clients';

    protected static ?string $navigationLabel = 'Clients';

    protected static ?string $title = 'Clients';

    public function getClients(): Collection
    {
        return Commande::query()
            ->whereNull('anonymisee_at')
            ->selectRaw('telephone, MAX(nom) as nom, MAX(email) as email, COUNT(*) as nombre, MAX(created_at) as derniere')
            ->groupBy('telephone')
            ->orderByDesc('derniere')
            ->get();
    }
}
