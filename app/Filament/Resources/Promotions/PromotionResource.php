<?php

namespace App\Filament\Resources\Promotions;

use App\Filament\Resources\Promotions\Pages\CreatePromotion;
use App\Filament\Resources\Promotions\Pages\EditPromotion;
use App\Filament\Resources\Promotions\Pages\ListPromotions;
use App\Models\Promotion;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

// Promotions réglées par la fondatrice : pourcentage ou prix fixe, sur un service ou sur tout le catalogue.
class PromotionResource extends Resource
{
    protected static ?string $model = Promotion::class;

    protected static ?string $modelLabel = 'promotion';

    protected static ?string $pluralModelLabel = 'Promotions';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $navigationLabel = 'Promotions';

    protected static string|\UnitEnum|null $navigationGroup = 'Catalogue';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static ?int $navigationSort = 4;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Promotion')->columns(2)->schema([
                TextInput::make('nom')->label('Nom affiché au client')->required()->maxLength(120)->columnSpanFull(),
                Select::make('type')->label('Type de réduction')->required()->default(Promotion::POURCENTAGE)
                    ->options([
                        Promotion::POURCENTAGE => 'Pourcentage de réduction',
                        Promotion::PRIX_FIXE => 'Prix fixe (FCFA)',
                    ])
                    ->live(),
                TextInput::make('valeur')
                    ->label(fn ($get) => $get('type') === Promotion::PRIX_FIXE ? 'Nouveau prix (FCFA)' : 'Réduction (%)')
                    ->helperText('Un pourcentage entre 1 et 100.')
                    ->required()->numeric()->integer()->minValue(1),
                Select::make('service_id')->label('Service concerné')->relationship('service', 'nom')
                    ->placeholder('Tout le catalogue')->searchable()->preload(),
                Toggle::make('actif')->label('Promotion active')->default(true),
                DatePicker::make('debut')->label('Du')->native(false),
                DatePicker::make('fin')->label('Jusqu\'au')->native(false)
                    ->helperText('Laisser vide pour une durée illimitée.'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nom')->searchable()->sortable(),
                TextColumn::make('type')->label('Réduction')->formatStateUsing(fn (Promotion $record) => $record->libelle()),
                TextColumn::make('service.nom')->label('Service')->placeholder('Tout le catalogue'),
                TextColumn::make('debut')->label('Du')->date('d/m/Y')->placeholder('—'),
                TextColumn::make('fin')->label('Jusqu\'au')->date('d/m/Y')->placeholder('—'),
                IconColumn::make('actif')->label('Active')->boolean(),
            ])
            ->recordActions([
                EditAction::make()->label('Modifier'),
                DeleteAction::make()
                    ->label('Supprimer')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Supprimer cette promotion ?')
                    ->modalDescription('Elle ne sera plus affichée sur le site. Les données sont conservées, sans être affichées.')
                    ->modalSubmitActionLabel('Oui, supprimer')
                    ->modalCancelActionLabel('Annuler')
                    ->successNotification(fn (Promotion $record) => Notification::make()
                        ->success()
                        ->title('Promotion supprimée')
                        ->body('La promotion « '.$record->nom.' » n\'est plus affichée sur le site.')),
            ])
            ->defaultSort('created_at', 'desc');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListPromotions::route('/'),
            'create' => CreatePromotion::route('/create'),
            'edit' => EditPromotion::route('/{record}/edit'),
        ];
    }
}
