<?php

namespace App\Filament\Resources\Realisations;

use App\Filament\Resources\Realisations\Pages\CreateRealisation;
use App\Filament\Resources\Realisations\Pages\EditRealisation;
use App\Filament\Resources\Realisations\Pages\ListRealisations;
use App\Models\Realisation;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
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
                Toggle::make('anonymisee')->label('Anonymisation confirmée')
                    ->helperText('Nom, téléphone, adresse et autres données personnelles retirés de l\'image.'),
                DateTimePicker::make('accord_at')->label('Accord écrit reçu le')
                    ->helperText('À renseigner uniquement lorsque l\'accord écrit de la personne est reçu.'),
                Toggle::make('publiee')->label('Publiée sur le site'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('titre')->searchable()->sortable(),
                TextColumn::make('type'),
                IconColumn::make('publiee')->label('Publiée')->boolean(),
                IconColumn::make('accord_at')->label('Accord')->boolean(),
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
