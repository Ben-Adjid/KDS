@extends('layouts.public')

@section('titre', 'Tarifs : CV, lettres et documents administratifs | Koubra Digital Service')
@section('description', 'Tarifs de Koubra Digital Service en FCFA : CV professionnel, lettre de motivation, pack CV et lettre, lettre administrative et amélioration de CV.')

@section('contenu')
    <x-page-entete titre="Tarifs" surtitre="Prix en FCFA" chapeau="Chaque offre a son prix, son contenu et son délai indicatif. Le tarif définitif est confirmé avant le début du travail." />

    {{-- Une carte par offre : prix bien visible, pack mis en avant --}}
    <section class="mx-auto max-w-6xl px-[var(--spacing-page)] py-12" aria-labelledby="offres">
        <h2 id="offres" class="sr-only">Les offres et leurs prix</h2>

        <ul class="grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                <li @class([
                    'carte',
                    'ring-2 ring-brand-600' => $service->est_pack,
                ])>
                    @if ($service->est_pack)
                        <p class="mb-3 self-start rounded-full bg-brand-700 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white">Pack</p>
                    @endif

                    <h3 class="text-xl font-semibold">
                        <a href="{{ route('services.show', $service->slug) }}" class="text-brand-900 no-underline hover:underline">{{ $service->nom }}</a>
                    </h3>
                    <p class="mt-2 min-h-[3rem] text-muted">{!! $service->resume ? e($service->resume) : a_fournir() !!}</p>

                    <div class="mt-6 border-t border-line pt-5">
                        @php($promo = $service->prixPromo())
                        @if ($promo !== null && $promo < $service->prix_fcfa)
                            <p class="text-sm font-semibold text-success">Promotion : {{ $service->promotionEnCours()?->nom }} ({{ $service->promotionEnCours()?->libelle() }})</p>
                            <p class="text-3xl font-bold text-brand-700">{{ \App\Support\Montant::fcfa($promo) }}</p>
                            <p class="mt-1 text-sm text-muted"><s>{{ \App\Support\Montant::fcfa($service->prix_fcfa) }}</s></p>
                        @else
                            <p class="text-3xl font-bold text-brand-700">{{ \App\Support\Montant::fcfa($service->prix_fcfa) }}</p>
                        @endif
                        @if ($service->economie() > 0)
                            <p class="mt-1 text-sm text-muted">
                                <s>{{ \App\Support\Montant::fcfa($service->prixSepare()) }}</s>
                                <span class="ml-1 font-semibold text-success">économie de {{ \App\Support\Montant::fcfa($service->economie()) }}</span>
                            </p>
                        @endif
                    </div>

                    <ul class="mt-5 space-y-2 text-sm">
                        <li class="flex gap-2"><span aria-hidden="true" class="font-bold text-brand-600">✓</span> Délai indicatif : {{ $service->delai_min_h }} à {{ $service->delai_max_h }} heures</li>
                        <li class="flex gap-2"><span aria-hidden="true" class="font-bold text-brand-600">✓</span> {{ $service->corrections_incluses }} correction{{ $service->corrections_incluses > 1 ? 's' : '' }} incluse{{ $service->corrections_incluses > 1 ? 's' : '' }}</li>
                        <li class="flex gap-2"><span aria-hidden="true" class="font-bold text-brand-600">✓</span> Livré en PDF ou en Word</li>
                    </ul>

                    <div class="mt-auto flex flex-col gap-3 pt-6">
                        <a href="/commander?service={{ $service->slug }}" class="btn-principal w-full">Commander</a>
                        <a href="{{ route('services.show', $service->slug) }}" class="text-center text-sm font-semibold text-brand-700 underline-offset-4 hover:underline">Voir le détail de l'offre</a>
                    </div>
                </li>
            @endforeach
        </ul>
    </section>

    {{-- Conditions générales de tarification --}}
    <section class="bg-surface py-12" aria-labelledby="conditions-tarifs">
        <div class="mx-auto max-w-6xl px-[var(--spacing-page)]">
            <h2 id="conditions-tarifs" class="titre-section">Conditions de tarification</h2>
            <dl class="mt-8 grid gap-6 md:grid-cols-3">
                <div class="carte">
                    <dt class="font-semibold text-brand-900">Délai</dt>
                    <dd class="mt-2 text-muted">Délai indicatif de 24 à 48 heures ouvrées après réception de toutes les informations. Il s'agit d'une indication, non d'une garantie.</dd>
                </div>
                <div class="carte">
                    <dt class="font-semibold text-brand-900">Paiement</dt>
                    <dd class="mt-2 text-muted">Mode de paiement : {!! a_fournir('MODE DE PAIEMENT : À FOURNIR') !!}</dd>
                </div>
                <div class="carte">
                    <dt class="font-semibold text-brand-900">Tarif définitif</dt>
                    <dd class="mt-2 text-muted">Le tarif définitif est confirmé avant le début du travail. Aucun montant n'est facturé sur le site.</dd>
                </div>
            </dl>
        </div>
    </section>

    {{-- Appel à l'action --}}
    <section class="mx-auto max-w-6xl px-[var(--spacing-page)] py-12 text-center" aria-labelledby="appel-tarifs">
        <h2 id="appel-tarifs" class="titre-section">Une question sur un tarif ?</h2>
        <p class="mx-auto mt-3 max-w-2xl text-muted">Écrivez-nous avant de commander : nous vous indiquons le prix qui correspond à votre situation.</p>
        <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
            <a href="/commander" class="btn-principal">Passer une commande</a>
            <a href="/contact" class="btn-secondaire">Nous contacter</a>
        </div>
    </section>
@endsection
