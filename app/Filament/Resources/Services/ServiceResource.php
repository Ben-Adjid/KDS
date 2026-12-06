<?php

namespace App\Filament\Resources\Services;

use App\Filament\Resources\Services\Pages\CreateService;
use App\Filament\Resources\Services\Pages\EditService;
use App\Filament\Resources\Services\Pages\ListServices;
use App\Models\Service;
use App\Support\Montant;
use Filament\Actions\EditAction;
use Filament\Forms\Components\CheckboxList;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

// Services et packs (cahier §6, V1-11). Désactiver une fiche la retire du site sans toucher aux anciennes commandes.
class ServiceResource extends Resource
{
    protected static ?string $model = Service::class;

    protected static ?string $modelLabel = 'service';

    protected static ?string $pluralModelLabel = 'Services et packs';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $navigationLabel = 'Services et packs';

    protected static string | \UnitEnum | null $navigationGroup = 'Contenu du site';

    protected static string | \BackedEnum | null $navigationIcon = \Filament\Support\Icons\Heroicon::OutlinedRectangleStack;

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'nom';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Identité')->columns(2)->schema([
                TextInput::make('nom')->required()->maxLength(120),
                TextInput::make('slug')->required()->maxLength(120)->unique(ignoreRecord: true)
                    ->helperText('Adresse de la fiche : /services/{slug}. Lettres minuscules, chiffres et tirets.')
                    ->regex('/^[a-z0-9-]+$/'),
                Toggle::make('est_pack')->label('Pack (plusieurs services)')->live(),
                Toggle::make('actif')->label('Affiché sur le site')->default(true),
                TextInput::make('resume')->maxLength(160)->columnSpanFull()
                    ->helperText('Texte court de la liste des tarifs. À FOURNIR par la cliente si vide.'),
                Textarea::make('promesse')->label('Promesse')->rows(2)->columnSpanFull(),
                Textarea::make('description')->rows(4)->columnSpanFull(),
            ]),
            Section::make('Prix et délai')->columns(2)->schema([
                TextInput::make('prix_fcfa')->label('Prix (FCFA)')->numeric()->integer()->minValue(0)->required(),
                TextInput::make('prix_correction_fcfa')->label('Prix d\'une correction au-delà de l\'incluse (FCFA)')->numeric()->integer()->minValue(0),
                TextInput::make('delai_min_h')->label('Délai minimum (heures)')->numeric()->integer()->required(),
                TextInput::make('delai_max_h')->label('Délai maximum (heures)')->numeric()->integer()->required(),
                TextInput::make('corrections_incluses')->label('Corrections incluses')->numeric()->integer()->minValue(0)->required(),
                TextInput::make('ordre')->numeric()->integer()->default(0),
            ]),
            Section::make('Formats et composition')->columns(2)->schema([
                CheckboxList::make('formats')->options(['pdf' => 'PDF', 'docx' => 'Word'])->columns(2),
                Select::make('composants')
                    ->label('Services inclus dans le pack')
                    ->multiple()
                    ->relationship(
                        name: 'composants',
                        titleAttribute: 'nom',
                        modifyQueryUsing: fn (Builder $query) => $query->where('est_pack', false),
                    )
                    ->visible(fn (Get $get) => (bool) $get('est_pack')),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('ordre')->sortable(),
                TextColumn::make('nom')->searchable()->sortable(),
                TextColumn::make('prix_fcfa')->label('Prix')->formatStateUsing(fn ($state) => Montant::fcfa((int) $state)),
                IconColumn::make('est_pack')->label('Pack')->boolean(),
                IconColumn::make('actif')->label('Affiché')->boolean(),
            ])
            ->filters([
                TernaryFilter::make('est_pack')->label('Pack'),
                TernaryFilter::make('actif')->label('Affiché sur le site'),
            ])
            ->recordActions([
                EditAction::make()->label('Modifier'),
            ])
            ->defaultSort('ordre');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListServices::route('/'),
            'create' => CreateService::route('/create'),
            'edit' => EditService::route('/{record}/edit'),
        ];
    }
}
