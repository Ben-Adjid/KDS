<?php

namespace App\Filament\Resources\Temoignages;

use App\Filament\Resources\Temoignages\Pages\CreateTemoignage;
use App\Filament\Resources\Temoignages\Pages\EditTemoignage;
use App\Filament\Resources\Temoignages\Pages\ListTemoignages;
use App\Models\Temoignage;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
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

// Témoignages (V1-13, TB-03, TB-05). Un témoignage masqué disparaît du site immédiatement.
class TemoignageResource extends Resource
{
    protected static ?string $model = Temoignage::class;

    protected static ?string $modelLabel = 'témoignage';

    protected static ?string $pluralModelLabel = 'Témoignages';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $navigationLabel = 'Témoignages';

    protected static string|\UnitEnum|null $navigationGroup = 'Catalogue';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedStar;

    protected static ?int $navigationSort = 3;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Témoignage')->columns(2)->schema([
                TextInput::make('prenom')->label('Prénom')->required()->maxLength(60),
                TextInput::make('ville')->maxLength(80),
                Select::make('type_service')->label('Service')->options([
                    'cv' => 'CV', 'lettre' => 'Lettre de motivation', 'stage_emploi' => 'Demande d\'emploi ou de stage',
                    'administrative' => 'Lettre administrative', 'amelioration' => 'Amélioration de CV',
                ]),
                TextInput::make('note')->numeric()->integer()->minValue(1)->maxValue(5),
                Textarea::make('texte')->required()->rows(4)->columnSpanFull(),
            ]),
            Section::make('Publication')->columns(2)->schema([
                DateTimePicker::make('accord_at')->label('Accord écrit reçu le'),
                Toggle::make('publie')->label('Publié sur le site'),
            ]),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('prenom')->searchable(),
                TextColumn::make('ville'),
                TextColumn::make('note')->label('Note')->formatStateUsing(fn ($state) => $state ? $state.' / 5' : '—'),
                TextColumn::make('statut')->label('Statut')->badge()
                    ->state(fn (Temoignage $record) => match (true) {
                        $record->publie => 'Publié',
                        $record->trashed() => 'Retiré',
                        default => 'À valider',
                    })
                    ->color(fn (string $state) => match ($state) {
                        'Publié' => 'success',
                        'À valider' => 'warning',
                        default => 'gray',
                    }),
                IconColumn::make('accord_at')->label('Accord')->boolean(),
            ])
            ->recordActions([
                Action::make('publier')
                    ->label('Publier')
                    ->color('success')
                    ->visible(fn (Temoignage $record) => ! $record->publie && $record->accord_at !== null)
                    ->requiresConfirmation()
                    ->modalHeading('Publier ce témoignage sur le site ?')
                    ->modalDescription('Il sera visible par tous les visiteurs, avec le prénom, la ville, la note et le texte.')
                    ->modalSubmitActionLabel('Oui, publier')
                    ->modalCancelActionLabel('Annuler')
                    ->action(function (Temoignage $record) {
                        // Affectation directe : « publie » n'est pas saisi par le formulaire public.
                        $record->publie = true;
                        $record->save();
                    })
                    ->successNotification(fn (Temoignage $record) => Notification::make()
                        ->success()
                        ->title('Témoignage publié')
                        ->body('Le témoignage de '.$record->prenom.' est visible sur le site.')),
                EditAction::make()->label('Modifier'),
                DeleteAction::make()
                    ->label('Supprimer')
                    ->color('danger')
                    ->requiresConfirmation()
                    ->modalHeading('Supprimer ce témoignage ?')
                    ->modalDescription('Il disparaît du site et de la liste. Les données sont conservées, sans être affichées.')
                    ->modalSubmitActionLabel('Oui, supprimer')
                    ->modalCancelActionLabel('Annuler')
                    ->successNotification(fn (Temoignage $record) => Notification::make()
                        ->success()
                        ->title('Témoignage supprimé')
                        ->body('Le témoignage de '.$record->prenom.' ne figure plus sur le site ni dans la liste. Les données restent conservées.')),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListTemoignages::route('/'),
            'create' => CreateTemoignage::route('/create'),
            'edit' => EditTemoignage::route('/{record}/edit'),
        ];
    }
}
