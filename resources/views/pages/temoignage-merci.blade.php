@extends('layouts.public')

@section('titre', 'Merci pour votre témoignage | Koubra Digital Service')

@section('contenu')
    <section class="mx-auto max-w-2xl px-[var(--spacing-page)] py-16 text-center">
        <h1 class="titre-section">Merci pour votre témoignage</h1>
        <p class="mx-auto mt-4 max-w-xl text-lg text-muted">Votre témoignage a bien été reçu. Il sera publié sur notre page des témoignages après validation.</p>
        <a href="{{ route('temoignages') }}" class="btn-principal mt-8">Voir les témoignages</a>
    </section>
@endsection
