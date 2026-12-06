<?php

namespace App\Filament\Resources\Contenus;

use App\Filament\Resources\Contenus\Pages\EditContenu;
use App\Filament\Resources\Contenus\Pages\ListContenus;
use App\Models\Contenu;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

// Éditeur de textes (V1-14) : titres et textes de l'accueil, pages détail, FAQ, horaires.
class ContenuResource extends Resource
{
    protected static ?string $model = Contenu::class;

    protected static ?string $modelLabel = 'texte';

    protected static ?string $pluralModelLabel = 'Textes du site';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $navigationLabel = 'Contenu du site';

    protected static string | \UnitEnum | null $navigationGroup = 'Contenu du site';

    protected static string | \BackedEnum | null $navigationIcon = \Filament\Support\Icons\Heroicon::OutlinedDocumentText;

    protected static ?int $navigationSort = 1;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('cle')->label('Repère')->disabled(),
            Textarea::make('valeur')->label('Texte')->rows(5)
                ->helperText('Laisser vide affiche « À FOURNIR » sur le site.'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('cle')->label('Repère')->searchable()->sortable(),
                TextColumn::make('valeur')->label('Texte')->limit(80)->placeholder('À FOURNIR'),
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
            'index' => ListContenus::route('/'),
            'edit' => EditContenu::route('/{record}/edit'),
        ];
    }
}
