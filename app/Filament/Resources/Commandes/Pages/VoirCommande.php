<?php

namespace App\Filament\Resources\Commandes\Pages;

use App\Actions\ChangerStatutCommande;
use App\Actions\DemanderCorrection;
use App\Actions\ModifierMontantCommande;
use App\Actions\TeleverserFichierCommande;
use App\Filament\Resources\Commandes\CommandeResource;
use App\Models\Commande;
use App\Support\MessagesClient;
use App\Support\StatutCommande;
use Filament\Actions\Action;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\ViewRecord;
use Filament\Schemas\Components\Utilities\Get;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

// Détail d'une commande (V1-08, V1-09, V1-10) : suivi par étapes, changement de statut, montant, correction, note interne.
class VoirCommande extends ViewRecord
{
    protected static string $resource = CommandeResource::class;

    public function mount(int|string $record): void
    {
        parent::mount($record);

        // Une validation du client est « vue » dès que la fiche est ouverte (badge de navigation).
        if ($this->record->validation_client_at && ! $this->record->validation_vue_at) {
            $this->record->forceFill(['validation_vue_at' => now()])->save();
        }

        // Une demande de correction du client est vue dès l'ouverture de la fiche.
        if ($this->record->signalement_client_at && ! $this->record->signalement_vu_at) {
            $this->record->forceFill(['signalement_vu_at' => now()])->save();
        }
    }

    protected function getHeaderActions(): array
    {
        return [
            // Suivi par étapes : une action principale par étape (Reçue → En cours → À valider → Validée → Archivée).
            Action::make('mettreEnCours')
                ->label('Mettre en cours')
                ->visible(fn (Commande $record) => $record->statut === StatutCommande::NOUVELLE)
                ->action(fn () => $this->passerEtape(StatutCommande::EN_VERIFICATION, MessagesClient::RECEPTION, 'Demande prise en charge')),

            Action::make('demarrerTraitement')
                ->label('Démarrer le traitement')
                ->visible(fn (Commande $record) => $record->statut === StatutCommande::EN_VERIFICATION)
                ->action(fn () => $this->passerEtape(StatutCommande::EN_TRAITEMENT, MessagesClient::EN_COURS, 'Traitement démarré')),

            // Dépôt du travail livré (fichier + aperçu). Possible tant que la commande n'est pas livrée.
            Action::make('televerserFichier')
                ->label('Téléverser le travail')
                ->color('gray')
                ->visible(fn (Commande $record) => in_array($record->statut, [StatutCommande::EN_VERIFICATION, StatutCommande::EN_TRAITEMENT, StatutCommande::EN_VALIDATION], true))
                ->modalHeading('Téléverser le travail livré')
                ->modalDescription('Le fichier est stocké de façon privée. Le client voit l\'aperçu filigrané, puis télécharge le fichier après validation. Pour un Word, ajoutez aussi un PDF d\'aperçu.')
                ->schema([
                    FileUpload::make('fichier')
                        ->label('Travail (PDF ou Word, 20 Mo maximum)')
                        ->required()
                        ->disk('local')
                        ->directory('televersements')
                        ->preserveFilenames()
                        ->acceptedFileTypes(['application/pdf', 'application/msword', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                        ->maxSize(20480),
                    FileUpload::make('apercu')
                        ->label('PDF d\'aperçu (obligatoire pour un Word)')
                        ->disk('local')
                        ->directory('televersements')
                        ->preserveFilenames()
                        ->acceptedFileTypes(['application/pdf'])
                        ->maxSize(20480)
                        ->required(fn (Get $get) => str_ends_with(strtolower((string) $get('fichier')), '.doc')
                            || str_ends_with(strtolower((string) $get('fichier')), '.docx')),
                ])
                ->action(function (array $data) {
                    $this->televerser($data);
                }),

            Action::make('telechargerFichier')
                ->label('Télécharger le fichier')
                ->color('gray')
                ->visible(fn (Commande $record) => $record->fichierDisponible())
                ->action(fn (Commande $record) => response()->download(
                    Storage::disk('local')->path($record->fichier_chemin),
                    $record->fichier_nom,
                )),

            Action::make('envoyerValidation')
                ->label('Envoyer pour validation')
                ->color('success')
                ->visible(fn (Commande $record) => $record->statut === StatutCommande::EN_TRAITEMENT)
                ->requiresConfirmation()
                ->modalHeading('Envoyer le travail au client pour validation ?')
                ->modalDescription('Un lien de validation personnel est créé. Envoyez-le au client par WhatsApp (le bouton apparaîtra ensuite).')
                ->action(function () {
                    if (! $this->record->fichierDisponible()) {
                        Notification::make()->title('Téléversez d\'abord le travail livré.')->danger()->send();

                        return;
                    }

                    $this->passerEtape(StatutCommande::EN_VALIDATION, MessagesClient::VALIDATION, 'Travail envoyé pour validation', true);
                }),

            Action::make('renvoyerValidation')
                ->label('Renvoyer le lien de validation')
                ->color('gray')
                ->visible(fn (Commande $record) => $record->statut === StatutCommande::EN_VALIDATION)
                ->action(fn () => $this->passerEtape(null, MessagesClient::VALIDATION, 'Lien de validation prêt', true)),

            Action::make('archiver')
                ->label('Archiver le dossier')
                ->color('gray')
                ->visible(fn (Commande $record) => $record->statut === StatutCommande::LIVREE)
                ->requiresConfirmation()
                ->modalHeading('Archiver ce dossier ?')
                ->modalDescription('Le dossier passe en « Clôturée ». Vous pourrez le rouvrir si besoin.')
                ->action(fn () => $this->passerEtape(StatutCommande::CLOTUREE, MessagesClient::ARCHIVAGE, 'Dossier archivé')),

            Action::make('changerStatut')
                ->label('Autre changement de statut')
                ->color('gray')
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

    // Passe à l'étape suivante (si $cible est fourni), prépare le lien de validation si besoin,
    // puis affiche le message WhatsApp à envoyer au client avec un bouton d'ouverture.
    private function passerEtape(?string $cible, string $etape, string $titre, bool $validation = false): void
    {
        try {
            if ($validation && ! $this->record->jeton_validation) {
                $this->record->jeton_validation = (string) Str::uuid();
                $this->record->save();
            }

            if ($cible !== null && $cible !== $this->record->statut) {
                // Nouvelle version envoyée après une correction faite par le client une fois le travail validé :
                // le client doit valider à nouveau. L'ancienne validation reste dans le journal.
                if ($cible === StatutCommande::EN_VALIDATION && $this->record->validation_client_at) {
                    $this->record->forceFill([
                        'validation_client_at' => null,
                        'commentaire_validation' => null,
                        'validation_vue_at' => null,
                    ])->save();
                }

                app(ChangerStatutCommande::class)($this->record, $cible);
            }

            $this->record->refresh();
            $this->notifierWhatsapp($etape, $titre);
        } catch (ValidationException $e) {
            Notification::make()->title(collect($e->errors())->flatten()->first())->danger()->send();
        }
    }

    private function notifierWhatsapp(string $etape, string $titre): void
    {
        $lien = MessagesClient::lien($this->record, $etape);

        $notification = Notification::make()
            ->title($titre)
            ->body(MessagesClient::texte($etape, $this->record))
            ->success()
            ->persistent();

        if ($lien) {
            $notification->actions([
                Action::make('whatsapp')
                    ->label('Ouvrir WhatsApp')
                    ->url($lien, shouldOpenInNewTab: true)
                    ->button(),
            ]);
        } else {
            $notification->body('Numéro du client introuvable : copiez le message manuellement.');
        }

        $notification->send();
    }

    // Dépôt du fichier : la copie temporaire du formulaire est supprimée une fois le fichier rangé.
    private function televerser(array $data): void
    {
        $disque = Storage::disk('local');
        $chemin = fn ($valeur) => is_array($valeur) ? (string) reset($valeur) : (string) $valeur;
        $fichier = $chemin($data['fichier'] ?? null);
        $apercu = $chemin($data['apercu'] ?? null) ?: null;

        try {
            $resultat = app(TeleverserFichierCommande::class)(
                $this->record,
                $disque->path($fichier),
                basename($fichier),
                $apercu ? $disque->path($apercu) : null,
                $apercu ? basename($apercu) : null,
            );

            $this->record->refresh();

            if ($resultat['erreur_apercu']) {
                Notification::make()->title('Travail téléversé')->body($resultat['erreur_apercu'])->warning()->persistent()->send();
            } else {
                Notification::make()->title('Travail téléversé')->body('Aperçu prêt : '.$resultat['apercu_pages'].' page(s).')->success()->send();
            }
        } catch (ValidationException $e) {
            Notification::make()->title(collect($e->errors())->flatten()->first())->danger()->send();
        } finally {
            $disque->delete(array_filter([$fichier, $apercu]));
        }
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
