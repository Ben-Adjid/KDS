@extends('layouts.public')

@section('titre', 'Koubra Digital Service : CV, lettres de motivation et documents administratifs')
@section('description', 'Rédaction de CV professionnel, de lettres de motivation et de lettres administratives. Tarifs affichés, délai indicatif de 24 à 48 heures.')

@section('contenu')
    {{-- Bandeau principal (§5.1, bloc 1) --}}
    <section class="bg-gradient-to-br from-brand-50 via-white to-brand-50">
        <div class="mx-auto grid max-w-6xl gap-10 px-[var(--spacing-page)] py-16 md:grid-cols-2 md:items-center">
            <div>
                <h1 class="text-3xl font-bold leading-tight tracking-tight text-brand-900 sm:text-4xl lg:text-5xl">{!! texte('accueil.titre') !!}</h1>
                <p class="mt-5 text-lg text-muted">{!! texte('accueil.sous_titre') !!}</p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="/commander" class="btn-principal">Passer une commande</a>
                    <a href="/tarifs" class="btn-secondaire">Voir les tarifs</a>
                </div>
            </div>

            <aside class="carte apparition-retard" aria-labelledby="inclus-accueil">
                <h2 id="inclus-accueil" class="text-lg font-semibold text-brand-900">Ce que vous recevez</h2>
                <ul class="mt-4 space-y-3">
                    @foreach (['Analyse de votre parcours', 'Rédaction et mise en forme', 'Une correction incluse, selon le service', 'Document livré en PDF ou en Word'] as $point)
                        <li class="flex items-start gap-3">
                            <span aria-hidden="true" class="mt-1 inline-flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brand-100 text-xs font-bold text-brand-700">✓</span>
                            <span>{{ $point }}</span>
                        </li>
                    @endforeach
                </ul>
                <p class="mt-6 border-t border-line pt-4 text-sm text-muted">Tarif définitif confirmé avant le début du travail.</p>
            </aside>
        </div>
    </section>

    {{-- Engagements (§5.1, bloc 2) --}}
    <section class="mx-auto max-w-6xl px-[var(--spacing-page)] py-12" aria-labelledby="engagements">
        <h2 id="engagements" class="sr-only">Nos engagements</h2>
        <ul class="grid gap-6 md:grid-cols-3">
            @foreach (['accueil.engagement_1', 'accueil.engagement_2', 'accueil.engagement_3'] as $cle)
                <li class="carte">{!! texte($cle) !!}</li>
            @endforeach
        </ul>
    </section>

    {{-- Services phares (§5.1, bloc 3) : prix lus dans la base --}}
    <section class="bg-surface py-12" aria-labelledby="phares">
        <div class="mx-auto max-w-6xl px-[var(--spacing-page)]">
            <h2 id="phares" class="titre-section">Nos services phares</h2>
            <div class="mt-6 grid gap-6 md:grid-cols-3">
                @foreach ($phares as $service)
                    <article class="carte">
                        <h3 class="text-lg font-semibold">{{ $service->nom }}</h3>
                        <p class="mt-2 text-2xl font-bold text-brand-700">{{ \App\Support\Montant::fcfa($service->prix_fcfa) }}</p>
                        <p class="mt-1 text-sm text-muted">Tarif définitif confirmé avant le début du travail.</p>
                        <a href="{{ route('services.show', $service->slug) }}" class="mt-auto pt-6 font-semibold text-brand-700">Voir ce service</a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Comment ça marche (§5.1, bloc 4) --}}
    <section class="mx-auto max-w-6xl px-[var(--spacing-page)] py-12" aria-labelledby="etapes">
        <h2 id="etapes" class="titre-section">Comment ça marche</h2>
        <ol class="mt-6 grid gap-4 md:grid-cols-4">
            @foreach (range(1, 4) as $numero)
                <li class="rounded-lg border border-line p-5">
                    <span class="text-sm font-semibold text-brand-600">Étape {{ $numero }}</span>
                    <p class="mt-1 font-semibold">{!! texte("accueil.etape_{$numero}") !!}</p>
                </li>
            @endforeach
        </ol>
        <p class="mt-6"><a href="/commander" class="font-semibold text-brand-700">Passer une commande</a></p>
    </section>

    {{-- Réalisations : affichées seulement s'il existe au moins un exemple publié (§5.1, bloc 5) --}}
    @if ($realisations->isNotEmpty())
        <section class="bg-surface py-12" aria-labelledby="realisations-accueil">
            <div class="mx-auto max-w-6xl px-[var(--spacing-page)]">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 id="realisations-accueil" class="titre-section">Exemples de réalisations</h2>
                        <p class="mt-2 text-muted">Des exemples anonymisés, publiés avec l'accord écrit des personnes concernées.</p>
                    </div>
                    <a href="/realisations" class="font-semibold text-brand-700 underline-offset-4 hover:underline">Voir toutes les réalisations</a>
                </div>
                <ul class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                    @foreach ($realisations as $realisation)
                        <li class="carte">
                            <p class="text-xs font-semibold uppercase tracking-wide text-muted">{{ $realisation->service?->nom ?? 'Exemple' }} · anonymisé</p>
                            <p class="mt-2 font-semibold text-brand-900">{{ $realisation->titre }}</p>
                            @if ($realisation->image_path)
                                <img src="{{ Storage::disk('public')->url($realisation->image_path) }}" alt="Exemple anonymisé : {{ $realisation->titre }}" loading="lazy" decoding="async" class="mt-3 h-auto w-full rounded-md border border-line">
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        </section>
    @endif

    {{-- Témoignage : affiché seulement s'il existe un témoignage publié (§5.1, bloc 6) --}}
    @if ($temoignage)
        <section class="mx-auto max-w-6xl px-[var(--spacing-page)] py-12" aria-labelledby="temoignage-accueil">
            <figure class="carte">
                <blockquote class="text-lg">« {{ $temoignage->texte }} »</blockquote>
                <figcaption class="mt-3 text-muted">{{ $temoignage->prenom }}@if ($temoignage->ville), {{ $temoignage->ville }}@endif</figcaption>
            </figure>
        </section>
    @endif

    {{-- Contact rapide (§5.1, bloc 7) --}}
    <section class="mx-auto max-w-6xl px-[var(--spacing-page)] py-12" aria-labelledby="contact-rapide">
        <h2 id="contact-rapide" class="titre-section">Une question ?</h2>
        <div class="mt-6 flex flex-col gap-3 sm:flex-row">
            @if ($lienWhatsapp = lien_whatsapp())
                <a href="{{ $lienWhatsapp }}" class="btn-secondaire">Écrire sur WhatsApp</a>
            @endif
            <a href="/contact" class="btn-secondaire">Nous contacter</a>
        </div>
    </section>
@endsection
