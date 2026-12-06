@extends('layouts.public')

@section('titre', 'Réalisations : exemples anonymisés | Koubra Digital Service')
@section('description', 'Exemples anonymisés de CV, lettres de motivation et lettres administratives réalisés par Koubra Digital Service.')

@section('contenu')
    @php
        $filtres = [
            'tous' => 'Tous',
            'cv' => 'CV',
            'lettre' => 'Lettre de motivation',
            'stage_emploi' => 'Demande de stage ou d\'emploi',
            'administrative' => 'Lettre administrative',
            'amelioration' => 'Amélioration',
        ];
    @endphp
    <section class="mx-auto max-w-6xl px-[--spacing-page] py-12">
        <h1 class="text-3xl font-bold text-brand-900">Réalisations</h1>
        <p class="mt-3 max-w-2xl text-muted">Exemples anonymisés : aucun nom, téléphone, adresse ni photo n'est affiché.</p>

        <div class="mt-6 flex flex-wrap gap-2" role="group" aria-label="Filtrer par type de document">
            @foreach ($filtres as $valeur => $libelle)
                <button type="button" class="min-h-11 rounded-full border border-brand-700 px-4 py-2 text-sm font-semibold text-brand-700 aria-pressed:bg-brand-700 aria-pressed:text-white" data-filtre="{{ $valeur }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $libelle }}</button>
            @endforeach
        </div>

        @if ($realisations->isEmpty())
            <div class="mt-10 rounded-lg bg-brand-50 p-6">
                <p class="text-lg font-semibold">Des exemples arrivent bientôt.</p>
            </div>

            {{-- Modèles étiquetés, jamais présentés comme de vraies réalisations --}}
            <ul class="mt-8 grid gap-6 md:grid-cols-3" aria-label="Modèles d'exemple">
                @foreach (['CV', 'Lettre de motivation', 'Lettre administrative'] as $modele)
                    <li class="rounded-lg border border-dashed border-line bg-surface p-6">
                        <p class="text-sm font-semibold text-muted">Exemple fictif</p>
                        <p class="mt-2 font-semibold">{{ $modele }}</p>
                        <p class="mt-2">{!! a_fournir('IMAGE DU MODÈLE : À FOURNIR') !!}</p>
                    </li>
                @endforeach
            </ul>
        @else
            <ul class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($realisations as $realisation)
                    <li data-type="{{ $realisation->type }}" class="rounded-lg border border-line bg-white p-6">
                        <p class="text-sm font-semibold text-muted">{{ $realisation->service?->nom }} · anonymisé</p>
                        <p class="mt-2 font-semibold">{{ $realisation->titre }}</p>
                    </li>
                @endforeach
            </ul>
        @endif
    </section>
@endsection
