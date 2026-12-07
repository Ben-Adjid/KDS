<?php

namespace App\Http\Controllers;

use App\Actions\ChangerStatutCommande;
use App\Models\Commande;
use App\Models\JournalEntree;
use App\Support\StatutCommande;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

// Validation du travail par le client (V1 du suivi) via son lien personnel.
// Le client valide avec un commentaire obligatoire ; la commande passe alors à « Livrée ».
class ValidationClientController extends Controller
{
    public function show(string $jeton): View
    {
        return view('pages.validation-client', [
            'commande' => $this->commande($jeton),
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

            JournalEntree::enregistrer('validation_client', $commande, null, [
                'commentaire' => $donnees['commentaire'],
            ]);
        });

        return redirect()->route('validation.show', $jeton);
    }

    private function commande(string $jeton): Commande
    {
        return Commande::query()->with('service')->where('jeton_validation', $jeton)->firstOrFail();
    }
}
