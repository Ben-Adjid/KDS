@extends('layouts.public')

@section('titre', 'Témoignages de clients | Koubra Digital Service')
@section('description', 'Témoignages de clients de Koubra Digital Service, publiés avec leur accord écrit.')

@section('contenu')
    <x-page-entete titre="Témoignages" surtitre="Clients" chapeau="Des avis publiés avec l'accord écrit de leurs auteurs." />

    <section class="mx-auto max-w-4xl px-[var(--spacing-page)] py-12">

        @if ($temoignages->isEmpty())
            <p class="mt-6 rounded-lg bg-brand-50 p-6 text-lg">Témoignages bientôt disponibles.</p>
        @else
            <ul class="mt-8 space-y-6">
                @foreach ($temoignages as $temoignage)
                    <li class="carte">
                        <blockquote class="text-lg">« {{ $temoignage->texte }} »</blockquote>
                        <p class="mt-3 text-muted">
                            {{ $temoignage->prenom }}@if ($temoignage->ville), {{ $temoignage->ville }}@endif
                            @if ($temoignage->type_service) · {{ $temoignage->type_service }}@endif
                        </p>
                    </li>
                @endforeach
            </ul>
            <div class="mt-10">{{ $temoignages->links("pagination.precedent-suivant") }}</div>
        @endif
    </section>
@endsection
