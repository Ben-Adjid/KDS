<?php

namespace App\Http\Controllers;

use App\Models\Commande;
use App\Models\Temoignage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

// Témoignage laissé par le client via le lien personnel reçu après sa commande.
// Le lien est lié à une seule commande : un seul témoignage par commande.
class TemoignageClientController extends Controller
{
    public function create(string $jeton): View
    {
        $commande = $this->commande($jeton);

        return view('pages.temoignage-saisie', [
            'jeton' => $jeton,
            'service' => $commande->service?->nom,
            'dejaLaisse' => $commande->temoignage()->exists(),
        ]);
    }

    public function store(Request $request, string $jeton): RedirectResponse
    {
        $commande = $this->commande($jeton);

        $donnees = $request->validate([
            'prenom' => ['required', 'string', 'max:60'],
            'ville' => ['nullable', 'string', 'max:80'],
            'note' => ['required', 'integer', 'between:1,5'],
            'texte' => ['required', 'string', 'min:20', 'max:1000'],
            'accord' => ['accepted'],
        ], [
            'accord.accepted' => 'Merci de cocher l\'autorisation de publication pour envoyer votre témoignage.',
            'note.required' => 'Merci de choisir une note de 1 à 5 étoiles.',
            'texte.min' => 'Votre témoignage doit contenir au moins 20 caractères.',
        ]);

        DB::transaction(function () use ($commande, $donnees) {
            // Verrou : évite deux témoignages pour la même commande en cas de double envoi.
            $commande = Commande::query()->whereKey($commande->id)->lockForUpdate()->first();

            if ($commande->temoignage()->exists()) {
                throw ValidationException::withMessages(['texte' => 'Un témoignage a déjà été envoyé pour cette commande.']);
            }

            Temoignage::create([
                'commande_id' => $commande->id,
                'prenom' => $donnees['prenom'],
                'ville' => $donnees['ville'] ?? null,
                'note' => $donnees['note'],
                'texte' => $donnees['texte'],
                // L'autorisation cochée par le client vaut accord écrit (TB-03) : publication immédiate.
                'accord_at' => now(),
                'publie' => true,
            ]);
        });

        return redirect()->route('temoignage.merci');
    }

    public function merci(): View
    {
        return view('pages.temoignage-merci');
    }

    private function commande(string $jeton): Commande
    {
        return Commande::query()->with('service')->where('jeton_temoignage', $jeton)->firstOrFail();
    }
}
