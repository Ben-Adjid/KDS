@extends('layouts.public')

@section('titre', 'À propos de Koubra Digital Service')
@section('description', 'Koubra Digital Service : mission, vision, valeurs et fondatrice. Entreprise en cours de formalisation au Tchad.')

@section('contenu')
    <x-page-entete titre="À propos" surtitre="Koubra Digital Service" />

    <section class="mx-auto max-w-3xl px-[var(--spacing-page)] py-12">

        <div class="mt-8 space-y-8">
            <section aria-labelledby="presentation">
                <h2 id="presentation" class="text-xl font-semibold">Présentation</h2>
                <p class="mt-2">{!! texte('apropos.presentation') !!}</p>
                <p class="mt-2 text-sm text-muted">Statut : en cours de formalisation.</p>
            </section>

            <section aria-labelledby="mission">
                <h2 id="mission" class="text-xl font-semibold">Mission</h2>
                <p class="mt-2">{!! texte('apropos.mission') !!}</p>
            </section>

            <section aria-labelledby="vision">
                <h2 id="vision" class="text-xl font-semibold">Vision</h2>
                <p class="mt-2">{!! texte('apropos.vision') !!}</p>
            </section>

            <section aria-labelledby="valeurs">
                <h2 id="valeurs" class="text-xl font-semibold">Valeurs</h2>
                <p class="mt-2">{!! texte('apropos.valeurs') !!}</p>
            </section>

            <section aria-labelledby="fondatrice">
                <h2 id="fondatrice" class="text-xl font-semibold">Fondatrice</h2>
                <div class="mt-3 grid gap-6 sm:grid-cols-[12rem_1fr] sm:items-start">
                    <div class="flex aspect-square items-center justify-center rounded-lg border border-dashed border-line bg-surface p-4 text-center">
                        {!! a_fournir('PHOTO : À FOURNIR') !!}
                    </div>
                    <p>{!! texte('apropos.fondatrice') !!}</p>
                </div>
            </section>
        </div>
    </section>
@endsection
