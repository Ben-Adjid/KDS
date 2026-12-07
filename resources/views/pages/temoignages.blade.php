@extends('layouts.public')

@section('titre', 'Témoignages de clients | Koubra Digital Service')
@section('description', 'Témoignages de clients de Koubra Digital Service, publiés avec leur accord écrit.')

@section('contenu')
    <x-page-entete titre="Témoignages" surtitre="Clients" chapeau="Des avis publiés avec l'accord écrit de leurs auteurs." />

    <section class="mx-auto max-w-4xl px-[var(--spacing-page)] py-12">

        @if ($nombreNotes > 0)
            <p class="flex flex-wrap items-center gap-3 rounded-lg bg-brand-50 p-4" aria-label="Note moyenne des clients">
                <span class="text-3xl font-bold text-brand-900">{{ number_format($noteMoyenne, 1, ',', '') }}/5</span>
                <span class="text-2xl text-amber-500" aria-hidden="true">@for ($i = 1; $i <= 5; $i++){{ $i <= round($noteMoyenne) ? '★' : '☆' }}@endfor</span>
                <span class="text-muted">d'après {{ $nombreNotes }} avis</span>
            </p>
        @endif

        @if ($temoignages->isEmpty())
            <p class="mt-6 rounded-lg bg-brand-50 p-6 text-lg">Témoignages bientôt disponibles.</p>
        @else
            <ul class="mt-8 space-y-6">
                @foreach ($temoignages as $temoignage)
                    <li class="carte">
                        @if ($temoignage->note)
                            <p class="mb-3 text-xl text-amber-500" aria-label="{{ $temoignage->note }} étoiles sur 5">@for ($i = 1; $i <= 5; $i++){{ $i <= $temoignage->note ? '★' : '☆' }}@endfor</p>
                        @endif
                        <blockquote class="text-lg">« {{ $temoignage->texte }} »</blockquote>
                        <p class="mt-3 text-muted">
                            {{ $temoignage->prenom }}@if ($temoignage->ville), {{ $temoignage->ville }}@endif
                            @if ($temoignage->libelleService()) · {{ $temoignage->libelleService() }}@endif
                        </p>
                    </li>
                @endforeach
            </ul>
            <div class="mt-10">{{ $temoignages->links("pagination.precedent-suivant") }}</div>
        @endif
    </section>
@endsection
