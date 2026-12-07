<?php

namespace App\Filament\Pages;

use App\Models\Commande;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\WithPagination;

// Clients regroupés à partir des commandes (cahier §9). Aucun compte client en version 1.
class Clients extends Page
{
    use WithPagination;

    protected string $view = 'filament.pages.clients';

    protected static ?string $navigationLabel = 'Clients';

    protected static string|\UnitEnum|null $navigationGroup = 'Activité';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedUsers;

    protected static ?int $navigationSort = 3;

    protected static ?string $title = 'Clients';

    public function getClients(): LengthAwarePaginator
    {
        return Commande::query()
            ->whereNull('anonymisee_at')
            ->selectRaw('telephone, MAX(nom) as nom, MAX(email) as email, COUNT(*) as nombre, MAX(created_at) as derniere')
            ->groupBy('telephone')
            ->orderByDesc('derniere')
            ->paginate(15);
    }
}
