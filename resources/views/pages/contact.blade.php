@extends('layouts.public')

@section('titre', 'Contact | Koubra Digital Service')
@section('description', 'Contactez Koubra Digital Service par WhatsApp ou par e-mail. Disponibilité du lundi au samedi.')

@section('contenu')
    <section class="mx-auto max-w-3xl px-[--spacing-page] py-12">
        <h1 class="text-3xl font-bold text-brand-900">Contact</h1>

        <ul class="mt-8 space-y-6">
            <li class="rounded-lg border border-line p-6">
                <h2 class="text-lg font-semibold">WhatsApp</h2>
                @if ($lienWhatsapp = lien_whatsapp())
                    <p class="mt-2"><a href="{{ $lienWhatsapp }}" class="btn-principal mt-2">Ouvrir WhatsApp</a></p>
                    <p class="mt-2 text-muted">{{ \App\Models\Parametre::valeur('whatsapp_numero') }}</p>
                @else
                    <p class="mt-2">{!! a_fournir('NUMÉRO WHATSAPP : À FOURNIR') !!}</p>
                @endif
            </li>

            <li class="rounded-lg border border-line p-6">
                <h2 class="text-lg font-semibold">E-mail</h2>
                <p class="mt-2"><a href="mailto:{{ \App\Models\Parametre::valeur('email_public') }}" class="break-all text-brand-700">{{ \App\Models\Parametre::valeur('email_public') }}</a></p>
            </li>

            <li class="rounded-lg border border-line p-6">
                <h2 class="text-lg font-semibold">Horaires</h2>
                <p class="mt-2">{{ \App\Models\Parametre::valeur('horaires') }}</p>
            </li>
        </ul>
    </section>
@endsection
