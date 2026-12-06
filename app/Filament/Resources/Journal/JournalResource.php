<?php

namespace App\Filament\Resources\Journal;

use App\Filament\Resources\Journal\Pages\ListJournal;
use App\Models\JournalEntree;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

// Journal d'activité (V1-17, TB-05, T-16) : consultation seule, aucune modification ni suppression.
class JournalResource extends Resource
{
    protected static ?string $model = JournalEntree::class;

    protected static ?string $modelLabel = 'entrée du journal';

    protected static ?string $pluralModelLabel = 'journal d\'activité';

    protected static ?string $navigationLabel = 'Journal';

    protected static ?string $slug = 'journal';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Date')->dateTime('d/m/Y H:i:s')->sortable(),
                TextColumn::make('auteur.name')->label('Auteur')->placeholder('Système'),
                TextColumn::make('action')->searchable(),
                TextColumn::make('cible_type')->label('Objet'),
                TextColumn::make('cible_id')->label('N°'),
                TextColumn::make('avant')->label('Avant')->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_UNESCAPED_UNICODE) : '—')->limit(60),
                TextColumn::make('apres')->label('Après')->formatStateUsing(fn ($state) => $state ? json_encode($state, JSON_UNESCAPED_UNICODE) : '—')->limit(60),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return ['index' => ListJournal::route('/')];
    }
}
