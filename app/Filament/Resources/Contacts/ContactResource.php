<?php

namespace App\Filament\Resources\Contacts;

use App\Filament\Resources\Contacts\Pages\ListContacts;
use App\Models\DemandeContact;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

// Messages du formulaire de contact (Q-56) : consultation et marquage « traité ».
class ContactResource extends Resource
{
    protected static ?string $model = DemandeContact::class;

    protected static ?string $modelLabel = 'message de contact';

    protected static ?string $pluralModelLabel = 'Messages de contact';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $navigationLabel = 'Messages de contact';

    protected static string|\UnitEnum|null $navigationGroup = 'Activité';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?int $navigationSort = 2;

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Reçu le')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('nom')->searchable(),
                TextColumn::make('email')->label('E-mail')->searchable()->placeholder('—'),
                TextColumn::make('telephone')->label('Téléphone')->searchable()->placeholder('—'),
                TextColumn::make('message')->limit(80),
                TextColumn::make('traitee_at')->label('Traité le')->dateTime('d/m/Y H:i')->placeholder('À traiter'),
            ])
            ->recordActions([
                Action::make('marquerTraitee')
                    ->label('Marquer traité')
                    ->visible(fn (DemandeContact $record) => $record->traitee_at === null)
                    ->requiresConfirmation()
                    ->modalHeading('Marquer ce message comme traité ?')
                    ->modalDescription('Le message sort de la liste des messages à traiter. Vous pourrez le retrouver dans la liste.')
                    ->modalSubmitActionLabel('Oui, marquer traité')
                    ->modalCancelActionLabel('Annuler')
                    ->action(function (DemandeContact $record) {
                        // Affectation directe : « traitee_at » n'est pas une donnée saisissable (mass assignment).
                        $record->traitee_at = now();
                        $record->save();
                    })
                    ->successNotification(fn (DemandeContact $record) => Notification::make()
                        ->success()
                        ->title('Message enregistré comme traité')
                        ->body('Le message de '.$record->nom.' est classé comme traité le '.$record->traitee_at->format('d/m/Y à H\hi').'.')),
            ])
            ->defaultSort('created_at', 'desc');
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
        return ['index' => ListContacts::route('/')];
    }
}
