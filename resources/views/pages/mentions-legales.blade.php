@extends('layouts.public')

@section('titre', 'Mentions légales | Koubra Digital Service')
@section('description', 'Mentions légales de Koubra Digital Service : éditeur, responsable de publication, hébergeur et contact.')

@section('contenu')
    <x-page-entete titre="Mentions légales" surtitre="Informations légales" />

    <article class="mx-auto max-w-3xl px-[var(--spacing-page)] py-12">
        <p class="mb-6 rounded bg-amber-100 p-3 text-sm font-semibold text-amber-900">Texte provisoire : à valider par la cliente.</p>

        <dl class="mt-8 space-y-6">
            <div>
                <dt class="font-semibold">Éditeur</dt>
                <dd class="mt-1">Koubra Digital Service, en cours de formalisation au Tchad.</dd>
            </div>
            <div>
                <dt class="font-semibold">Responsable de publication</dt>
                <dd class="mt-1">{!! a_fournir('À FOURNIR') !!}</dd>
            </div>
            <div>
                <dt class="font-semibold">Hébergeur</dt>
                <dd class="mt-1">{!! a_fournir('À FOURNIR') !!}</dd>
            </div>
            <div>
                <dt class="font-semibold">Contact</dt>
                <dd class="mt-1"><a href="mailto:{{ \App\Models\Parametre::valeur('email_public') }}" class="break-all text-brand-700">{{ \App\Models\Parametre::valeur('email_public') }}</a></dd>
            </div>
        </dl>
    </article>
@endsection
