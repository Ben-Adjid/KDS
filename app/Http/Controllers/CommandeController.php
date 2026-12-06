<?php

namespace App\Http\Controllers;

use App\Actions\EnregistrerDemandeCommande;
use App\Http\Requests\DemandeCommandeRequest;
use App\Models\Service;
use App\Support\Pays;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

// Commande publique (V1-02, V1-03, V1-05, RM-01, RM-04).
class CommandeController extends Controller
{
    public function create(Request $request): View
    {
        $services = Service::actif()->orderBy('ordre')->get();

        // Présélection si la page d'origine est une fiche service (cahier §7.1).
        $preselection = $services->firstWhere('slug', $request->query('service'))?->id;

        return view('pages.commander', [
            'services' => $services,
            'pays' => Pays::liste(),
            'preselection' => $preselection,
            'jeton' => (string) Str::uuid(),
        ]);
    }

    public function store(DemandeCommandeRequest $request, EnregistrerDemandeCommande $enregistrer): RedirectResponse
    {
        $commande = $enregistrer($request->validated(), $request->input('jeton'));

        // Le numéro n'est jamais placé dans l'URL : il passe par la session, en un seul affichage.
        return redirect()->route('merci')->with([
            'commande_numero' => $commande->numero,
            'commande_service' => $commande->load('service')->service->nom,
        ]);
    }

    public function merci(Request $request): View|RedirectResponse
    {
        $numero = $request->session()->get('commande_numero');

        if (! $numero) {
            return redirect()->route('accueil');
        }

        return view('pages.merci', [
            'numero' => $numero,
            'serviceNom' => $request->session()->get('commande_service'),
        ]);
    }
}
