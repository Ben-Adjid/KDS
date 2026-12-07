<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Commandes\CommandeResource;
use App\Models\Commande;
use App\Support\StatutCommande;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

// Cinq dernières demandes (cahier §9, tableau de bord).
class DernieresDemandes extends TableWidget
{
    protected static ?int $sort = 2;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Cinq dernières demandes')
            ->query(fn (): Builder => Commande::query()->with('service')->latest('created_at')->limit(5))
            ->columns([
                TextColumn::make('numero')->label('Numéro'),
                TextColumn::make('created_at')->label('Reçue le')->dateTime('d/m/Y H:i'),
                TextColumn::make('nom'),
                TextColumn::make('service.nom')->label('Service'),
                TextColumn::make('statut')->badge()->formatStateUsing(fn (string $state) => StatutCommande::libelle($state)),
            ])
            ->recordUrl(fn (Commande $record) => CommandeResource::getUrl('voir', ['record' => $record]))
            ->paginated(false);
    }
}
