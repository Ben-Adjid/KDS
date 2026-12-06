<?php

namespace App\Http\Controllers;

use App\Http\Requests\DemandeContactRequest;
use App\Models\DemandeContact;
use Illuminate\Http\RedirectResponse;

// Formulaire court de contact (cahier §4.3). Enregistré en base, consultable dans l'administration (phase 4).
class ContactController extends Controller
{
    public function store(DemandeContactRequest $request): RedirectResponse
    {
        DemandeContact::create([
            'nom' => $request->validated('nom'),
            'email' => $request->validated('email'),
            'telephone' => $request->validated('telephone'),
            'message' => $request->validated('message'),
            'consentement_at' => now(),
        ]);

        return redirect()->route('contact')->with('contact_envoye', true);
    }
}
