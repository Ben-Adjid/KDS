<?php

namespace App\Filament\Resources\Commandes;

use App\Filament\Resources\Commandes\Pages\ListCommandes;
use App\Filament\Resources\Commandes\Pages\VoirCommande;
use App\Models\Commande;
use App\Support\ExportCommandes;
use App\Support\Montant;
use App\Support\Pays;
use App\Support\StatutCommande;
use Filament\Actions\Action;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\RepeatableEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Infolists\Components\ViewEntry;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

// Commandes (V1-07, V1-08, V1-18). Pas de création ni de suppression depuis l'administration (TB-02).
class CommandeResource extends Resource
{
    protected static ?string $model = Commande::class;

    protected static ?string $modelLabel = 'commande';

    protected static ?string $pluralModelLabel = 'Commandes';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $navigationLabel = 'Commandes';

    protected static string|\UnitEnum|null $navigationGroup = 'Activité';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedShoppingBag;

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'numero';

    public static function infolist(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Suivi de la commande')->schema([
                ViewEntry::make('frise')->hiddenLabel()->view('filament.commandes.frise'),
            ]),
            Section::make('Candidat')->columns(2)->schema([
                TextEntry::make('nom'),
                TextEntry::make('telephone')->label('Téléphone')->copyable(),
                TextEntry::make('pays')->formatStateUsing(fn (string $state) => Pays::liste()[$state] ?? $state),
                TextEntry::make('email')->label('E-mail')->placeholder('Non renseigné'),
            ]),
            Section::make('Demande')->columns(2)->schema([
                TextEntry::make('numero')->label('Numéro'),
                TextEntry::make('service.nom')->label('Service'),
                TextEntry::make('format')->formatStateUsing(fn (string $state) => ['pdf' => 'PDF', 'docx' => 'Word', 'pdf_docx' => 'PDF et Word'][$state] ?? $state),
                TextEntry::make('created_at')->label('Reçue le')->dateTime('d/m/Y H:i'),
                TextEntry::make('description')->columnSpanFull(),
            ]),
            Section::make('Traitement')->columns(2)->schema([
                TextEntry::make('statut')->badge()->formatStateUsing(fn (string $state) => StatutCommande::libelle($state)),
                TextEntry::make('montant_fcfa')->label('Montant')->placeholder('Non fixé')
                    ->formatStateUsing(fn ($state) => Montant::fcfa((int) $state)),
                TextEntry::make('date_confirmation')->label('Traitement commencé le')->dateTime('d/m/Y H:i')->placeholder('—'),
                TextEntry::make('date_livraison')->label('Livrée le')->dateTime('d/m/Y H:i')->placeholder('—'),
                IconEntry::make('a_relancer')->label('À relancer')->boolean(),
            ]),
            Section::make('Message WhatsApp')->schema([
                TextEntry::make('message_whatsapp')
                    ->label('Message prérempli à copier')
                    ->state(fn (Commande $record) => 'Bonjour '.$record->nom.', au sujet de ma demande '.$record->numero.' pour le service « '.$record->service->nom.' ».')
                    ->copyable(),
            ]),
            Section::make('Validation du client')->columns(2)
                ->hidden(fn (Commande $record) => ! $record->jeton_validation)
                ->schema([
                    TextEntry::make('validation_client_at')->label('Validée le')->dateTime('d/m/Y H:i')->placeholder('Pas encore validée'),
                    TextEntry::make('commentaire_validation')->label('Commentaire du client')->placeholder('—')->columnSpanFull(),
                    TextEntry::make('lien_validation')->label('Lien de validation')
                        ->state(fn (Commande $record) => $record->lienValidation())
                        ->copyable()
                        ->columnSpanFull(),
                ]),

            Section::make('Travail livré')->columns(2)
                ->hidden(fn (Commande $record) => ! $record->fichier_envoye_at)
                ->schema([
                    TextEntry::make('fichier_nom')->label('Fichier')->placeholder('—'),
                    TextEntry::make('fichier_taille')->label('Taille')->formatStateUsing(fn ($state) => match (true) {
                        ! $state => '—',
                        $state >= 1048576 => number_format($state / 1048576, 1, ',', ' ').' Mo',
                        default => number_format($state / 1024, 0, ',', ' ').' Ko',
                    }),
                    TextEntry::make('fichier_envoye_at')->label('Déposé le')->dateTime('d/m/Y H:i'),
                    TextEntry::make('apercu_pages')->label('Pages en aperçu')->placeholder('Aucun aperçu'),
                    TextEntry::make('nb_telechargements')->label('Téléchargements par le client'),
                    TextEntry::make('suppression')->label('Suppression prévue le')
                        ->state(fn (Commande $record) => $record->dateSuppressionFichier()?->format('d/m/Y'))
                        ->placeholder('Fichier supprimé ou non livré'),
                ]),

            Section::make('Demande de correction du client')->columns(2)
                ->hidden(fn (Commande $record) => ! $record->signalement_client_at)
                ->schema([
                    TextEntry::make('signalement_phase')->label('Moment')
                        ->formatStateUsing(fn (?string $state) => $state === 'avant' ? 'Avant validation' : 'Après validation'),
                    TextEntry::make('signalement_client_at')->label('Reçue le')->dateTime('d/m/Y H:i'),
                    TextEntry::make('signalement_texte')->label('Message du client')->columnSpanFull(),
                ]),

            Section::make('Note interne')->schema([
                TextEntry::make('note_interne')->hiddenLabel()->placeholder('Aucune note'),
            ]),
            Section::make('Historique des statuts')->schema([
                RepeatableEntry::make('historique')->hiddenLabel()->schema([
                    TextEntry::make('created_at')->label('Date')->dateTime('d/m/Y H:i'),
                    TextEntry::make('ancien_statut')->label('De')->placeholder('—')
                        ->formatStateUsing(fn (?string $state) => $state ? StatutCommande::libelle($state) : null),
                    TextEntry::make('nouveau_statut')->label('Vers')->formatStateUsing(fn (string $state) => StatutCommande::libelle($state)),
                    TextEntry::make('auteur.name')->label('Auteur')->placeholder('Automatique'),
                    TextEntry::make('motif')->placeholder('—'),
                ])->columns(5),
            ]),
            Section::make('Corrections')->schema([
                RepeatableEntry::make('corrections')->hiddenLabel()->placeholder('Aucune correction demandée')->schema([
                    TextEntry::make('date_demande')->label('Demandée le')->dateTime('d/m/Y H:i'),
                    TextEntry::make('description'),
                    IconEntry::make('incluse')->boolean(),
                ])->columns(3),
            ]),
        ]);
    }

    public static function form(Schema $schema): Schema
    {
        return $schema;
    }

    // Badge : validations laissées par les clients et pas encore ouvertes.
    public static function getNavigationBadge(): ?string
    {
        $nombre = Commande::query()->aTraiterClient()->count();

        return $nombre > 0 ? (string) $nombre : null;
    }

    public static function getNavigationBadgeColor(): ?string
    {
        return 'success';
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('numero')->label('Numéro')->searchable()->sortable(),
                TextColumn::make('created_at')->label('Reçue le')->dateTime('d/m/Y H:i')->sortable(),
                TextColumn::make('nom')->label('Nom')->searchable(),
                TextColumn::make('telephone')->label('Téléphone')->searchable(),
                TextColumn::make('service.nom')->label('Service')->searchable()->sortable(),
                TextColumn::make('email')->label('E-mail')->searchable()->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('statut')
                    ->label('Statut')
                    ->badge()
                    ->formatStateUsing(fn (string $state) => StatutCommande::libelle($state)),
                TextColumn::make('montant_fcfa')
                    ->label('Montant')
                    ->formatStateUsing(fn ($state) => $state === null ? '—' : Montant::fcfa((int) $state)),
                IconColumn::make('client_valide')->label('Validée par le client')
                    ->state(fn (Commande $record) => $record->validation_client_at !== null)
                    ->boolean(),
                IconColumn::make('a_relancer')->label('À relancer')->boolean(),
            ])
            ->filters([
                SelectFilter::make('statut')
                    ->label('Statut')
                    ->options(StatutCommande::libelles()),
                SelectFilter::make('service_id')
                    ->label('Service')
                    ->relationship('service', 'nom'),
                Filter::make('periode')
                    ->label('Période')
                    ->schema([
                        DatePicker::make('du')->label('Du'),
                        DatePicker::make('au')->label('Au'),
                    ])
                    ->query(function (Builder $query, array $data) {
                        return $query
                            ->when($data['du'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '>=', $date))
                            ->when($data['au'] ?? null, fn (Builder $q, $date) => $q->whereDate('created_at', '<=', $date));
                    }),
            ])
            ->toolbarActions([
                Action::make('exporter')
                    ->label('Exporter en CSV')
                    ->action(fn ($livewire) => ExportCommandes::telecharger($livewire->getFilteredSortedTableQuery() ?? Commande::query())),
            ])
            // Ouvre la fiche complète (page avec les actions de suivi), et non une fenêtre en lecture seule.
            ->recordUrl(fn (Commande $record) => static::getUrl('voir', ['record' => $record]))
            ->recordActions([
                ViewAction::make()
                    ->label('Voir')
                    ->url(fn (Commande $record) => static::getUrl('voir', ['record' => $record])),
            ])
            ->defaultSort('created_at', 'desc')
            ->paginated([10, 25, 50]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListCommandes::route('/'),
            'voir' => VoirCommande::route('/{record}'),
        ];
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getEloquentQuery(): Builder
    {
        return parent::getEloquentQuery()->with('service');
    }
}
