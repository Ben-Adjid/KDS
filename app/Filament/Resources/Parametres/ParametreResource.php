<?php

namespace App\Filament\Resources\Parametres;

use App\Filament\Resources\Parametres\Pages\EditParametre;
use App\Filament\Resources\Parametres\Pages\ListParametres;
use App\Models\Parametre;
use Filament\Actions\EditAction;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

// Paramètres de contact et de notification (V1-15). Le numéro WhatsApp affiché vient de ce paramètre.
// Le logo et la photo de la fondatrice sont des images téléversées (repères IMAGES).
class ParametreResource extends Resource
{
    protected static ?string $model = Parametre::class;

    protected static ?string $modelLabel = 'paramètre';

    protected static ?string $pluralModelLabel = 'Identité du site';

    protected static bool $hasTitleCaseModelLabel = false;

    protected static ?string $navigationLabel = 'Identité du site';

    protected static string|\UnitEnum|null $navigationGroup = 'Site';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCog6Tooth;

    protected static ?int $navigationSort = 2;

    public const IMAGES = ['logo', 'photo_fondatrice'];

    // Nom affiché pour les images (au lieu du repère technique).
    // Libellés lisibles des règles de suivi (valeurs modifiables par la fondatrice).
    public const LIBELLES_REGLES = [
        'fenetre_signalement_heures' => 'Délai pour signaler un problème après validation (heures, 24 à 168)',
        'conservation_fichier_mois' => 'Durée de conservation du fichier livré (mois, 1 à 60)',
        'delai_reponse_texte' => 'Délai de réponse affiché au client',
    ];

    public const LIBELLES_IMAGES = [
        'logo' => 'Logo du site',
        'photo_fondatrice' => 'Photo de la fondatrice',
    ];

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('cle')->label('Repère')->disabled(),
            Textarea::make('valeur')->label('Valeur')->rows(3)
                ->visible(fn (?Parametre $record) => ! self::estImage($record))
                ->dehydrated(fn (?Parametre $record) => ! self::estImage($record)),
            FileUpload::make('valeur')->label(fn (?Parametre $record) => self::LIBELLES_IMAGES[$record?->cle] ?? 'Image')
                ->helperText('PNG, JPG ou WebP, 2 Mo maximum. Une nouvelle image remplace l\'ancienne.')
                ->image()
                ->maxSize(2048)
                ->disk('public')
                ->directory('identite')
                ->visibility('public')
                ->visible(fn (?Parametre $record) => self::estImage($record))
                ->dehydrated(fn (?Parametre $record) => self::estImage($record)),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('cle')->label('Repère')->searchable()
                    ->formatStateUsing(fn (string $state) => self::LIBELLES_IMAGES[$state] ?? self::LIBELLES_REGLES[$state] ?? $state),
                TextColumn::make('valeur')->label('Valeur')->limit(80)->placeholder('À FOURNIR')
                    ->formatStateUsing(fn (?string $state, Parametre $record) => self::estImage($record)
                        ? ($state ? 'Image envoyée' : null)
                        : $state),
            ])
            ->recordActions([EditAction::make()->label('Modifier')])
            ->defaultSort('cle');
    }

    public static function estImage(?Parametre $record): bool
    {
        return $record !== null && in_array($record->cle, self::IMAGES, true);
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
