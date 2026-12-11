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
    <x-page-entete titre="Réalisations" surtitre="Exemples" chapeau="Exemples anonymisés : aucun nom, téléphone, adresse ni photo n'est affiché." />

    <section class="mx-auto max-w-6xl px-[var(--spacing-page)] py-12">

        <nav class="mt-6 flex flex-wrap gap-2" aria-label="Filtrer par type de document">
            @foreach ($filtres as $valeur => $libelle)
                @php($actif = ($typeChoisi ?? null) === $valeur || ($valeur === 'tous' && $typeChoisi === null))
                <a href="{{ $valeur === 'tous' ? url('/realisations') : url('/realisations?type='.$valeur) }}"
                   @if ($actif) aria-current="true" @endif
                   class="inline-flex min-h-11 items-center rounded-full border px-4 py-2 text-sm font-semibold no-underline transition-colors {{ $actif ? 'border-brand-700 bg-brand-700 text-white' : 'border-brand-700 text-brand-700 hover:bg-brand-50' }}">{{ $libelle }}</a>
            @endforeach
        </nav>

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
                    <li class="carte">
                        <p class="text-sm font-semibold text-muted">{{ $realisation->service?->nom }} · anonymisé</p>
                        <p class="mt-2 font-semibold">{{ $realisation->titre }}</p>
                        @if ($realisation->image_path)
                            <img src="{{ Storage::disk('public')->url($realisation->image_path) }}" alt="Exemple anonymisé : {{ $realisation->titre }}" loading="lazy" decoding="async" class="mt-3 h-auto w-full rounded-md border border-line">
                        @endif
                        @if ($realisation->document_path)
                            <a href="{{ Storage::disk('public')->url($realisation->document_path) }}" class="btn-secondaire mt-auto !min-h-10 !px-3 !py-1.5 text-sm" download>Télécharger l'exemple (PDF)</a>
                        @endif
                    </li>
                @endforeach
            </ul>
            <div class="mt-10">{{ $realisations->links("pagination.precedent-suivant") }}</div>
        @endif
    </section>
@endsection
