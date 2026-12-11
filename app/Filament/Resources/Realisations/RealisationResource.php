<?php

namespace App\Filament\Resources\Realisations;

use App\Filament\Resources\Realisations\Pages\CreateRealisation;
use App\Filament\Resources\Realisations\Pages\EditRealisation;
use App\Filament\Resources\Realisations\Pages\ListRealisations;
use App\Models\Realisation;
use Closure;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

// Réalisations anonymisées (V1-12, TB-03). Publication refusée sans accord écrit (contrôle dans le modèle).
class RealisationResource extends Resource
{
    protected static ?string $model = Realisation::class;

    protected static ?string $modelLabel = 'réalisation';

    protected static ?string $pluralModelLabel = 'Réalisations';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $navigationLabel = 'Réalisations';

    protected static string|\UnitEnum|null $navigationGroup = 'Catalogue';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedPhoto;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Contenu')->columns(2)->schema([
                TextInput::make('titre')->required()->maxLength(150),
                Select::make('type')->required()->options([
                    'cv' => 'CV', 'lettre' => 'Lettre de motivation', 'stage_emploi' => 'Demande d\'emploi ou de stage',
                    'administrative' => 'Lettre administrative', 'amelioration' => 'Amélioration de CV',
                ]),
                Select::make('service_id')->label('Service')->relationship('service', 'nom'),
                TextInput::make('ordre')->numeric()->integer()->default(0),
                FileUpload::make('image_path')->label('Image anonymisée')->image()->disk('public')->directory('realisations'),
                FileUpload::make('avant_image_path')->label('Image avant (amélioration de CV, avec accord)')->image()->disk('public')->directory('realisations'),
                FileUpload::make('document_path')->label('Exemple en PDF (anonymisé)')
                    ->helperText('PDF uniquement, 5 Mo maximum. Le document doit être anonymisé avant envoi : il sera visible par tous une fois la réalisation publiée.')
                    ->acceptedFileTypes(['application/pdf'])
                    ->maxSize(5120)
                    ->disk('public')
                    ->directory('realisations/documents')
                    ->visibility('public'),
            ]),
            Section::make('Publication')->columns(2)->schema([
                Toggle::make('anonymisee')->label('J\'ai masqué le fichier avant de le téléverser')->live()
                    ->afterStateUpdated(fn (Set $set, Get $get) => self::retirerPublicationSiIncomplete($set, $get))
                    ->helperText('À cocher seulement si le nom, le téléphone, l\'e-mail, la photo et la date de naissance sont masqués sur le fichier AVANT son téléversement. Le site n\'efface rien automatiquement.'),
                DatePicker::make('accord_at')->label('Accord écrit reçu le')->live()
                    ->afterStateUpdated(fn (Set $set, Get $get) => self::retirerPublicationSiIncomplete($set, $get))
                    ->helperText('À renseigner uniquement lorsque l\'accord écrit de la personne est reçu.'),
                // Grisé tant que l'anonymisation et l'accord ne sont pas renseignés : plus besoin d'une erreur après coup.
                Toggle::make('publiee')->label('Publiée sur le site')
                    ->disabled(fn (Get $get) => ! self::pretePourPublication($get))
                    ->dehydrated()
                    ->dehydrateStateUsing(fn (bool $state, Get $get) => $state && self::pretePourPublication($get))
                    ->helperText(fn (Get $get) => self::pretePourPublication($get)
                        ? 'La réalisation apparaîtra sur le site.'
                        : 'Disponible une fois « Anonymisation confirmée » cochée et la date d\'accord renseignée.')
                    ->rule(fn (Get $get) => function (string $attribute, mixed $valeur, Closure $fail) use ($get) {
                        if ($valeur && ! self::pretePourPublication($get)) {
                            $fail('Publication impossible : cochez « Anonymisation confirmée » et renseignez la date de l\'accord écrit.');
                        }
                    }),
            ]),
        ]);
    }

    // Anonymisation confirmée et accord écrit renseigné : la réalisation peut être publiée.
    private static function pretePourPublication(Get $get): bool
    {
        return (bool) $get('anonymisee') && filled($get('accord_at'));
    }

    // Si une condition manque, on retire la publication pour ne pas garder un état refusé.
    private static function retirerPublicationSiIncomplete(Set $set, Get $get): void
    {
        if (! self::pretePourPublication($get)) {
            $set('publiee', false);
        }
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('titre')->searchable()->sortable(),
                TextColumn::make('service.nom')->label('Service')->searchable()->sortable(),
                TextColumn::make('type'),
                TextColumn::make('statut')->label('Statut')->badge()
                    ->state(fn (Realisation $realisation) => match (true) {
                        $realisation->publiee => 'Publiée',
                        $realisation->anonymisee && $realisation->accord_at !== null => 'Prête à publier',
                        default => 'Incomplète',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'Publiée' => 'success',
                        'Prête à publier' => 'warning',
                        default => 'gray',
                    }),
            ])
            ->recordActions([
                EditAction::make()->label('Modifier'),
                DeleteAction::make()
                    ->label('Supprimer')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Supprimer cette réalisation ?')
                    ->modalDescription('Elle disparaît du site et de la liste. Les données sont conservées, sans être affichées.')
                    ->modalSubmitActionLabel('Oui, supprimer')
                    ->modalCancelActionLabel('Annuler')
                    ->successNotification(fn (Realisation $record) => Notification::make()
                        ->success()
                        ->title('Réalisation supprimée')
                        ->body('« '.$record->titre.' » ne figure plus sur le site ni dans la liste. Les données restent conservées.')),
            ])
            ->defaultSort('ordre');
    }

    public static function getPages(): array
    {
        return [
            'index' => ListRealisations::route('/'),
            'create' => CreateRealisation::route('/create'),
            'edit' => EditRealisation::route('/{record}/edit'),
        ];
    }
}
