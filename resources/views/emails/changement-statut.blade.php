<p>Bonjour {{ $commande->nom }},</p>

<p>La commande <strong>{{ $commande->numero }}</strong> (service : {{ $commande->service->nom }}) est maintenant au statut : <strong>{{ $statut }}</strong>.</p>

@if ($commande->montant_fcfa)
    <p>Montant : {{ number_format($commande->montant_fcfa, 0, ',', "\u{202F}") }} FCFA.</p>
@endif

<p>Pour toute question, répondez à ce message ou écrivez-nous par WhatsApp en gardant votre numéro de commande.</p>

<p>Koubra Digital Service</p>
