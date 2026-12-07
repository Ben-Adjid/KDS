@extends('layouts.public')

{{-- Gabarit commun aux six pages détail (§5.3). --}}
@section('titre', $service->nom.' | Koubra Digital Service')
@section('description', 'Prix, délai indicatif et correction incluse pour '.mb_strtolower($service->nom).' chez Koubra Digital Service.')

@section('structure')
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        'name' => $service->nom,
        'description' => $service->description ?: ($service->resume ?: $service->nom),
        'provider' => ['@type' => 'Organization', 'name' => 'Koubra Digital Service'],
        'areaServed' => 'TD',
        'offers' => [
            '@type' => 'Offer',
            'price' => $service->prix_fcfa,
            'priceCurrency' => 'XOF',
            'url' => url('/services/'.$service->slug),
        ],
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
@endsection

@section('contenu')
    {{-- 0. Retour vers la liste des services. --}}
    <div class="mx-auto max-w-6xl px-[var(--spacing-page)] pt-6">
        <a href="{{ route('services') }}" class="btn-secondaire !min-h-10 !px-3 !py-1.5 text-sm">← Retour aux services</a>
    </div>

    {{-- 1. Titre --}}
    <x-page-entete :titre="$service->nom" surtitre="Service" />

    <div class="mx-auto grid max-w-6xl gap-10 px-[var(--spacing-page)] py-10 lg:grid-cols-3 lg:py-12">
    <article class="lg:col-span-2">

        {{-- 2. Problème du candidat : à fournir par la cliente --}}
        <section class="mt-2" aria-labelledby="probleme">
            <h2 id="probleme" class="sr-only">Le besoin</h2>
            <p class="text-lg">{!! $service->description ? e($service->description) : a_fournir('TEXTE DU PROBLÈME : À FOURNIR') !!}</p>
        </section>

        {{-- 3. Ce qui est inclus (§5.3, bloc 3) --}}
        <section class="mt-10" aria-labelledby="inclus">
            <h2 id="inclus" class="text-xl font-semibold">Ce qui est inclus</h2>
            <ul class="mt-3 list-disc space-y-2 pl-6">
                <li>Analyse de votre parcours</li>
                <li>Rédaction</li>
                <li>Mise en forme</li>
                <li>{{ $service->corrections_incluses }} correction{{ $service->corrections_incluses > 1 ? 's' : '' }} incluse{{ $service->corrections_incluses > 1 ? 's' : '' }}</li>
                <li>Livraison du document</li>
            </ul>
        </section>

        {{-- 4. Exemple : modèle étiqueté, jamais une fausse réalisation --}}
        <section class="mt-10" aria-labelledby="exemple">
            <h2 id="exemple" class="text-xl font-semibold">Exemple</h2>
            <div class="mt-3 rounded-lg border border-dashed border-line bg-surface p-6">
                <p class="text-sm font-semibold text-muted">Exemple fictif</p>
                <p class="mt-2">{!! a_fournir('MODÈLE OU EXEMPLE : À FOURNIR') !!}</p>
            </div>
        </section>

        {{-- 5. Informations à fournir (§5.3, bloc 5) --}}
        <section class="mt-10" aria-labelledby="infos">
            <h2 id="infos" class="text-xl font-semibold">Informations à fournir</h2>
            <ul class="mt-3 list-disc space-y-2 pl-6">
                <li>Votre parcours</li>
                <li>Vos diplômes</li>
                <li>Vos expériences</li>
                <li>Le poste ou le stage visé</li>
                <li>Votre ancien CV, si vous en avez un</li>
            </ul>
        </section>

        {{-- 6. Questions fréquentes propres au service : à fournir --}}
        <section class="mt-10" aria-labelledby="faq-service">
            <h2 id="faq-service" class="text-xl font-semibold">Questions fréquentes</h2>
            <p class="mt-3">{!! a_fournir('QUESTIONS PROPRES AU SERVICE : À FOURNIR') !!}</p>
        </section>
    </article>

    {{-- 7. Prix, délai et bouton : toujours visibles à droite sur grand écran --}}
    <aside class="carte h-fit lg:sticky lg:top-24" aria-labelledby="prix">
        <h2 id="prix" class="text-lg font-semibold text-muted">Prix et délai</h2>
        <p class="mt-2 text-3xl font-bold text-brand-700">{{ \App\Support\Montant::fcfa($service->prix_fcfa) }}</p>
        <ul class="mt-4 space-y-2 border-t border-line pt-4 text-base">
            <li>Délai indicatif : {{ $service->delai_min_h }} à {{ $service->delai_max_h }} heures après réception de toutes les informations</li>
            <li>Corrections incluses : {{ $service->corrections_incluses }}</li>
        </ul>
        <p class="mt-4 text-sm text-muted">Tarif définitif confirmé avant le début du travail.</p>
        <a href="/commander?service={{ $service->slug }}" class="btn-principal mt-6 w-full">Commander ce service</a>
    </aside>
    </div>
@endsection
