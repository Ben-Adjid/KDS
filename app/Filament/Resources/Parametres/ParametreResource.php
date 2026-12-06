<?php

namespace App\Filament\Resources\Parametres;

use App\Filament\Resources\Parametres\Pages\EditParametre;
use App\Filament\Resources\Parametres\Pages\ListParametres;
use App\Models\Parametre;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

// Paramètres de contact et de notification (V1-15). Le numéro WhatsApp affiché vient de ce paramètre.
class ParametreResource extends Resource
{
    protected static ?string $model = Parametre::class;

    protected static ?string $modelLabel = 'paramètre';

    protected static ?string $pluralModelLabel = 'Paramètres';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $navigationLabel = 'Paramètres';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('cle')->label('Repère')->disabled(),
            Textarea::make('valeur')->label('Valeur')->rows(3),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('cle')->label('Repère')->searchable(),
                TextColumn::make('valeur')->label('Valeur')->limit(80)->placeholder('À FOURNIR'),
            ])
            ->recordActions([EditAction::make()->label('Modifier')])
            ->defaultSort('cle');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return [
            'index' => ListParametres::route('/'),
            'edit' => EditParametre::route('/{record}/edit'),
        ];
    }
}
