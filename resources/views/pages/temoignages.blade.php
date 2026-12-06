@extends('layouts.public')

@section('titre', 'Témoignages de clients | Koubra Digital Service')
@section('description', 'Témoignages de clients de Koubra Digital Service, publiés avec leur accord écrit.')

@section('contenu')
    <section class="mx-auto max-w-4xl px-[--spacing-page] py-12">
        <h1 class="text-3xl font-bold text-brand-900">Témoignages</h1>

        @if ($temoignages->isEmpty())
            <p class="mt-6 rounded-lg bg-brand-50 p-6 text-lg">Témoignages bientôt disponibles.</p>
        @else
            <ul class="mt-8 space-y-6">
                @foreach ($temoignages as $temoignage)
                    <li class="rounded-lg border border-line bg-white p-6">
                        <blockquote class="text-lg">« {{ $temoignage->texte }} »</blockquote>
                        <p class="mt-3 text-muted">
                            {{ $temoignage->prenom }}@if ($temoignage->ville), {{ $temoignage->ville }}@endif
                            @if ($temoignage->type_service) · {{ $temoignage->type_service }}@endif
                        </p>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
