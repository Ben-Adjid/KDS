@extends('layouts.public')

@section('titre', 'À propos de Koubra Digital Service')
@section('description', 'Koubra Digital Service : mission, vision, valeurs et fondatrice. Entreprise en cours de formalisation au Tchad.')

@section('contenu')
    <x-page-entete titre="À propos" surtitre="Koubra Digital Service" />

    {{-- Présentation --}}
    <section class="mx-auto max-w-6xl px-[var(--spacing-page)] pt-12" aria-labelledby="presentation">
        <h2 id="presentation" class="sr-only">Présentation</h2>
        <p class="max-w-3xl text-lg leading-relaxed">{!! texte('apropos.presentation') !!}</p>
        <p class="mt-4 inline-flex items-center gap-2 rounded-full bg-brand-50 px-3 py-1 text-sm font-semibold text-brand-700">
            <span aria-hidden="true" class="h-2 w-2 rounded-full bg-brand-600"></span>
            Statut : en cours de formalisation
        </p>
    </section>

    {{-- Mission, vision, valeurs --}}
    <section class="mx-auto max-w-6xl px-[var(--spacing-page)] py-12" aria-labelledby="fondements">
        <h2 id="fondements" class="sr-only">Mission, vision et valeurs</h2>
        <ul class="grid gap-6 md:grid-cols-3">
            @foreach (['Mission' => 'apropos.mission', 'Vision' => 'apropos.vision', 'Valeurs' => 'apropos.valeurs'] as $titre => $cle)
                <li class="carte border-t-4 border-t-brand-700">
                    <h3 class="text-lg font-semibold text-brand-900">{{ $titre }}</h3>
                    <p class="mt-3 text-muted">{!! texte($cle) !!}</p>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- Fondatrice --}}
    <section class="bg-surface py-12" aria-labelledby="fondatrice">
        <div class="mx-auto grid max-w-6xl items-center gap-8 px-[var(--spacing-page)] md:grid-cols-5">
            <div class="md:col-span-2">
                @if ($photo = image_optimisee('photo_fondatrice', 640))
                    <img src="{{ $photo }}" alt="Photo de la fondatrice de Koubra Digital Service" loading="lazy" decoding="async" class="mx-auto aspect-square w-full max-w-xs rounded-xl border border-line object-cover shadow-sm">
                @else
                    <div class="mx-auto flex aspect-square max-w-xs items-center justify-center rounded-xl border border-dashed border-line bg-white p-6 text-center">
                        {!! a_fournir('PHOTO : À FOURNIR') !!}
                    </div>
                @endif
            </div>
            <div class="md:col-span-3">
                <h2 id="fondatrice" class="titre-section">La fondatrice</h2>
                <p class="mt-4 text-lg leading-relaxed">{!! texte('apropos.fondatrice') !!}</p>
                <a href="/commander" class="btn-principal mt-6">Passer une commande</a>
            </div>
        </div>
    </section>
@endsection
