<?php

namespace App\Filament\Resources\Journal;

use App\Filament\Resources\Journal\Pages\ListJournal;
use App\Models\JournalEntree;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

// Journal d'activité (V1-17, TB-05, T-16) : consultation seule, aucune modification ni suppression.
class JournalResource extends Resource
{
    protected static ?string $model = JournalEntree::class;

    protected static ?string $modelLabel = 'entrée du journal';

    protected static ?string $pluralModelLabel = 'Journal d\'activité';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $navigationLabel = 'Journal';

    protected static string|\UnitEnum|null $navigationGroup = 'Administration';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedClipboardDocumentList;

    protected static ?int $navigationSort = 2;

    protected static ?string $slug = 'journal';

    // Libellés français des actions et des objets enregistrés (valeurs techniques conservées en base).
    private const ACTIONS = [
        'connexion_reussie' => 'Connexion réussie',
        'connexion_echec' => 'Échec de connexion',
        'connexion_bloquee' => 'Connexion bloquée',
        'compte_bloque' => 'Compte bloqué 15 minutes',
        'statut_modifie' => 'Statut modifié',
        'montant_modifie' => 'Montant modifié',
        'correction_demandee' => 'Correction demandée',
        'prix_modifie' => 'Prix modifié',
        'publication_modifiee' => 'Publication modifiée',
        'modification' => 'Modification',
        'suppression' => 'Suppression',
        'anonymisation' => 'Anonymisation',
    ];

    private const OBJETS = [
        'User' => 'Utilisateur',
        'Commande' => 'Commande',
        'Service' => 'Service',
        'Realisation' => 'Réalisation',
        'Temoignage' => 'Témoignage',
        'Contenu' => 'Texte du site',
        'Parametre' => 'Paramètre',
    ];

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('created_at')->label('Date')->dateTime('d/m/Y H:i:s')->sortable(),
                TextColumn::make('auteur.name')->label('Auteur')->placeholder('Système'),
                TextColumn::make('action')->label('Action')->searchable()
                    ->formatStateUsing(fn (string $state) => self::ACTIONS[$state] ?? $state),
                TextColumn::make('cible_type')->label('Objet')
                    ->formatStateUsing(fn (string $state) => self::OBJETS[class_basename($state)] ?? class_basename($state)),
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
