<?php

namespace App\Filament\Resources\Commandes\Pages;

use App\Actions\ChangerStatutCommande;
use App\Actions\DemanderCorrection;
use App\Actions\ModifierMontantCommande;
use App\Filament\Resources\Commandes\CommandeResource;
use App\Models\Commande;
use App\Support\StatutCommande;
use Filament\Actions\Action;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// Détail d'une commande (V1-08, V1-09, V1-10) : changement de statut, montant, correction, note interne.
class VoirCommande extends ViewRecord
{
    protected static string $resource = CommandeResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('changerStatut')
                ->label('Changer le statut')
                ->visible(fn (Commande $record) => ! empty(StatutCommande::transitions()[$record->statut]))
                ->schema([
                    Select::make('statut')
                        ->label('Nouveau statut')
                        ->required()
                        ->options(fn (Commande $record) => collect(StatutCommande::transitions()[$record->statut])
                            ->mapWithKeys(fn (string $statut) => [$statut => StatutCommande::libelle($statut)])
                            ->all()),
                    Textarea::make('motif')
                        ->label('Motif (obligatoire pour une annulation, une réouverture ou une correction)')
                        ->rows(3),
                ])
                ->action(function (array $data, Commande $record) {
                    $this->executer(function () use ($data, $record) {
                        app(ChangerStatutCommande::class)($record, $data['statut'], $data['motif'] ?? null);
                    }, 'Statut mis à jour');
                }),

            Action::make('modifierMontant')
                ->label('Modifier le montant')
                ->visible(fn (Commande $record) => $record->statut === StatutCommande::EN_VERIFICATION)
                ->schema([
                    TextInput::make('montant')->label('Montant (FCFA)')->numeric()->integer()->minValue(1)->required(),
                ])
                ->action(function (array $data, Commande $record) {
                    $this->executer(function () use ($data, $record) {
                        app(ModifierMontantCommande::class)($record, (int) $data['montant']);
                    }, 'Montant enregistré');
                }),

            Action::make('demanderCorrection')
                ->label('Enregistrer une correction')
                ->visible(fn (Commande $record) => $record->statut === StatutCommande::LIVREE)
                ->schema([
                    Textarea::make('description')->label('Demande du client')->required()->rows(4),
                ])
                ->action(function (array $data, Commande $record) {
                    $this->executer(function () use ($data, $record) {
                        app(DemanderCorrection::class)($record, $data['description']);
                    }, 'Correction enregistrée');
                }),

            // Lien personnel à envoyer au client une fois la commande livrée : il laisse son témoignage et ses étoiles.
            Action::make('demanderTemoignage')
                ->label('Lien de témoignage')
                ->color('gray')
                ->visible(fn (Commande $record) => $record->statut === StatutCommande::LIVREE && ! $record->temoignage()->exists())
                ->action(function (Commande $record) {
                    if (! $record->jeton_temoignage) {
                        $record->jeton_temoignage = (string) Str::uuid();
                        $record->temoignage_demande_at = now();
                        $record->save();
                    }

                    Notification::make()
                        ->title('Lien de témoignage prêt à envoyer')
                        ->body(url('/temoignage/'.$record->jeton_temoignage))
                        ->success()
                        ->persistent()
                        ->send();
                }),

            Action::make('noteInterne')
                ->label('Note interne')
                ->color('gray')
                ->fillForm(fn (Commande $record) => ['note' => $record->note_interne])
                ->schema([
                    Textarea::make('note')->label('Note (jamais visible sur le site)')->rows(4),
                ])
                ->action(function (array $data, Commande $record) {
                    $record->update(['note_interne' => $data['note'] ?: null]);
                    Notification::make()->title('Note enregistrée')->success()->send();
                }),
        ];
    }

    private function executer(\Closure $operation, string $succes): void
    {
        try {
            $operation();
            $this->record->refresh();
            Notification::make()->title($succes)->success()->send();
        } catch (ValidationException $e) {
            Notification::make()->title(collect($e->errors())->flatten()->first())->danger()->send();
        }
    }
}
