@extends('layouts.public')

@section('titre', 'Page introuvable | Koubra Digital Service')
@section('description', 'Cette page n\'existe pas.')

@section('contenu')
    <section class="mx-auto max-w-2xl px-[var(--spacing-page)] py-20 text-center">
        <p class="text-sm font-semibold text-brand-600">Erreur 404</p>
        <h1 class="mt-2 text-3xl font-bold text-brand-900">Cette page n'existe pas.</h1>
        <div class="mt-8 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="/" class="btn-secondaire">Retour à l'accueil</a>
            <a href="/commander" class="btn-principal">Commander</a>
        </div>
    </section>
@endsection
