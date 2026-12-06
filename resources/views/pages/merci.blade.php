@extends('layouts.public')

@section('titre', 'Demande envoyée | Koubra Digital Service')
@section('description', 'Votre demande est bien reçue. Conservez votre numéro de commande.')

@section('contenu')
    <section class="mx-auto max-w-2xl px-[--spacing-page] py-12">
        <p class="text-sm font-semibold text-brand-600">Demande reçue</p>
        <h1 class="mt-2 text-3xl font-bold text-brand-900">Merci, votre demande est bien enregistrée.</h1>

        <div class="mt-8 rounded-lg border border-line p-6">
            <p class="text-base">Votre numéro de commande</p>
            <p class="mt-2 text-2xl font-bold text-brand-900" data-numero>{{ $numero }}</p>
            @if ($serviceNom)
                <p class="mt-2 text-base">Service : {{ $serviceNom }}</p>
            @endif
            <p class="mt-4 text-base">Conservez ce numéro. Le délai indicatif est de 24 à 48 heures après réception de toutes les informations nécessaires ; il s'agit d'une indication, non d'une garantie.</p>
        </div>

        <div class="mt-8">
            <p class="text-base">Pour un suivi rapide, envoyez ce numéro par WhatsApp.</p>
            @php
                $messageWhatsapp = 'Bonjour, je viens de faire la demande '.$numero.($serviceNom ? ' pour le service « '.$serviceNom.' »' : '').'.';
            @endphp
            @if ($lien = lien_whatsapp($messageWhatsapp))
                <a href="{{ $lien }}" class="btn-principal mt-4" rel="noopener">Ouvrir WhatsApp avec mon numéro</a>
            @else
                <p class="mt-4">{!! a_fournir('NUMÉRO WHATSAPP : À FOURNIR') !!}</p>
            @endif
        </div>

        <p class="mt-10"><a href="{{ route('accueil') }}" class="text-brand-700 underline">Retour à l'accueil</a></p>
    </section>
@endsection
