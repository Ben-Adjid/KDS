<?php

namespace App\Http\Controllers;

use App\Actions\ChangerStatutCommande;
use App\Actions\DemanderCorrection;
use App\Models\Commande;
use App\Models\JournalEntree;
use App\Models\Parametre;
use App\Support\StatutCommande;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

// Espace client du travail livré : aperçu, validation avec commentaire, correction, téléchargement, signalement.
// Le jeton du lien personnel est le seul accès. Chaque action vérifie l'étape où se trouve la commande.
class ValidationClientController extends Controller
{
    public function show(string $jeton): View
    {
        $commande = $this->commande($jeton);
        $valide = $commande->validation_client_at !== null;
        $fin = $commande->finSignalementApresValidation();

        return view('pages.validation-client', [
            'commande' => $commande,
            'valide' => $valide,
            'peutValider' => ! $valide && $commande->statut === StatutCommande::EN_VALIDATION,
            'apercuDisponible' => $this->apercuAutorise($commande) && $commande->apercu_pages > 0,
            'peutTelecharger' => $valide && $this->telechargementAutorise($commande),
            'peutCorriger' => ! $valide && $commande->statut === StatutCommande::EN_VALIDATION,
            'peutSignalerApres' => $valide && $commande->statut === StatutCommande::LIVREE && $fin && now()->lte($fin),
            'finSignalement' => $fin,
            'delaiReponse' => Parametre::valeur('delai_reponse_texte', '48 heures ouvrées'),
            'lienTemoignage' => $valide && $commande->jeton_temoignage && ! $commande->temoignage()->exists()
                ? url('/temoignage/'.$commande->jeton_temoignage) : null,
        ]);
    }

    public function store(Request $request, string $jeton): RedirectResponse
    {
        $commande = $this->commande($jeton);

        $donnees = $request->validate([
            'commentaire' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'commentaire.required' => 'Merci de laisser un commentaire avant de valider.',
            'commentaire.min' => 'Votre commentaire doit contenir au moins 10 caractères.',
            'commentaire.max' => 'Votre commentaire ne doit pas dépasser 1000 caractères.',
        ]);

        DB::transaction(function () use ($commande, $donnees) {
            // Verrou : empêche une double validation en cas de double envoi.
            $commande = Commande::query()->whereKey($commande->id)->lockForUpdate()->firstOrFail();

            if ($commande->validation_client_at) {
                throw ValidationException::withMessages(['commentaire' => 'Ce travail a déjà été validé.']);
            }

            if ($commande->statut !== StatutCommande::EN_VALIDATION) {
                throw ValidationException::withMessages(['commentaire' => 'Ce travail n\'est pas disponible à la validation pour le moment.']);
            }

            $commande->forceFill([
                'validation_client_at' => now(),
                'commentaire_validation' => $donnees['commentaire'],
                'validation_vue_at' => null,
            ])->save();

            // Passage à « Livrée » : le client a validé. L'auteur est le client, pas un membre de l'équipe.
            app(ChangerStatutCommande::class)($commande, StatutCommande::LIVREE, null, null);

            // Le lien de témoignage est prêt dès la validation : il apparaît sur la page de confirmation.
            if (! $commande->jeton_temoignage) {
                $commande->forceFill(['jeton_temoignage' => (string) Str::uuid(), 'temoignage_demande_at' => now()])->save();
            }

            JournalEntree::enregistrer('validation_client', $commande, null, [
                'commentaire' => $donnees['commentaire'],
            ]);
        });

        return redirect()->route('validation.show', $jeton);
    }

    // Aperçu d'une page (image filigranée). Disponible avant validation, tant que le fichier existe.
    public function apercu(string $jeton, int $page): BinaryFileResponse
    {
        $commande = $this->commande($jeton);

        abort_unless($this->apercuAutorise($commande) && $page >= 1 && $page <= $commande->apercu_pages, 404);

        return response()->file(
            Storage::disk('local')->path('apercus/commandes/'.$commande->id.'/'.$page.'.png'),
            ['Content-Type' => 'image/png', 'Cache-Control' => 'private, no-store'],
        );
    }

    // Téléchargement du fichier : uniquement après validation. Chaque téléchargement est tracé.
    public function telecharger(string $jeton): BinaryFileResponse
    {
        $commande = $this->commande($jeton);

        abort_unless($commande->validation_client_at && $this->telechargementAutorise($commande), 404);

        Commande::query()->whereKey($commande->id)->increment('nb_telechargements');
        JournalEntree::enregistrer('telechargement_client', $commande, null, ['fichier' => $commande->fichier_nom]);

        return response()->download(
            Storage::disk('local')->path($commande->fichier_chemin),
            $commande->fichier_nom,
            ['Cache-Control' => 'private, no-store'],
        );
    }

    // Demande de correction avant validation : le dossier repasse en « En traitement » avec le motif.
    public function corriger(Request $request, string $jeton): RedirectResponse
    {
        $commande = $this->commande($jeton);

        $donnees = $request->validate([
            'correction' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'correction.required' => 'Décrivez ce qu\'il faut corriger.',
            'correction.min' => 'Votre demande doit contenir au moins 10 caractères.',
        ]);

        DB::transaction(function () use ($commande, $donnees) {
            $commande = Commande::query()->whereKey($commande->id)->lockForUpdate()->firstOrFail();

            if ($commande->validation_client_at || $commande->statut !== StatutCommande::EN_VALIDATION) {
                throw ValidationException::withMessages(['correction' => 'Une correction ne peut plus être demandée sur ce travail.']);
            }

            $commande->forceFill([
                'signalement_phase' => 'avant',
                'signalement_texte' => $donnees['correction'],
                'signalement_client_at' => now(),
                'signalement_vu_at' => null,
            ])->save();

            app(ChangerStatutCommande::class)($commande, StatutCommande::EN_TRAITEMENT, 'Correction demandée par le client : '.$donnees['correction']);

            JournalEntree::enregistrer('correction_client_avant_validation', $commande, null, ['texte' => $donnees['correction']]);
        });

        return redirect()->route('validation.show', $jeton)
            ->with('succes', 'Votre demande a bien été transmise. Nous vous enverrons une nouvelle version.');
    }

    // Signalement après validation, pendant le délai fixé par la fondatrice.
    public function signaler(Request $request, string $jeton): RedirectResponse
    {
        $commande = $this->commande($jeton);

        $donnees = $request->validate([
            'signalement' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'signalement.required' => 'Décrivez le problème rencontré.',
            'signalement.min' => 'Votre message doit contenir au moins 10 caractères.',
        ]);

        $fin = $commande->finSignalementApresValidation();

        if (! $commande->validation_client_at || $commande->statut !== StatutCommande::LIVREE || ! $fin || now()->gt($fin)) {
            throw ValidationException::withMessages(['signalement' => 'Le délai pour signaler un problème est dépassé. Contactez-nous directement.']);
        }

        DB::transaction(function () use ($commande, $donnees) {
            $commande->forceFill([
                'signalement_phase' => 'apres',
                'signalement_texte' => $donnees['signalement'],
                'signalement_client_at' => now(),
                'signalement_vu_at' => null,
            ])->save();

            // La correction suit les règles de la commande (correction incluse ou non, cf. DemanderCorrection).
            app(DemanderCorrection::class)($commande, $donnees['signalement']);
        });

        return redirect()->route('validation.show', $jeton)
            ->with('succes', 'Votre signalement a bien été transmis. Nous revenons vers vous rapidement.');
    }

    private function apercuAutorise(Commande $commande): bool
    {
        return in_array($commande->statut, [StatutCommande::EN_VALIDATION, StatutCommande::LIVREE, StatutCommande::CLOTUREE], true)
            && $commande->fichierDisponible();
    }

    private function telechargementAutorise(Commande $commande): bool
    {
        return in_array($commande->statut, [StatutCommande::LIVREE, StatutCommande::CLOTUREE], true)
            && $commande->fichierDisponible();
    }

    private function commande(string $jeton): Commande
    {
        return Commande::query()->with('service')->where('jeton_validation', $jeton)->firstOrFail();
    }
}
