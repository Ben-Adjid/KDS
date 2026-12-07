@extends('layouts.public')

@section('titre', 'Nos services : CV, lettres et documents administratifs | Koubra Digital Service')
@section('description', 'Les six services de Koubra Digital Service : CV professionnel, lettre de motivation, pack CV et lettre, demande d\'emploi ou de stage, lettre administrative, amélioration de CV.')

@section('contenu')
    <x-page-entete titre="Nos services" surtitre="Catalogue" chapeau="Chaque service a un prix, un délai indicatif et une correction incluse." />

    <section class="mx-auto max-w-6xl px-[var(--spacing-page)] py-12">

        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($services as $service)
                <article class="carte">
                    <h2 class="text-xl font-semibold">
                        <a href="{{ route('services.show', $service->slug) }}" class="text-brand-900 no-underline hover:underline">{{ $service->nom }}</a>
                    </h2>
                    <p class="mt-2 text-muted">{!! $service->promesse ? e($service->promesse) : a_fournir() !!}</p>

                    <dl class="mt-4 space-y-2 text-sm">
                        <div>
                            <dt class="font-semibold">Prix</dt>
                            <dd>{{ \App\Support\Montant::fcfa($service->prix_fcfa) }} <span class="text-muted">· tarif définitif confirmé avant le début du travail</span></dd>
                        </div>
                        <div>
                            <dt class="font-semibold">Délai</dt>
                            <dd>Délai indicatif de {{ $service->delai_min_h }} à {{ $service->delai_max_h }} heures après réception de toutes les informations</dd>
                        </div>
                        <div>
                            <dt class="font-semibold">Inclus</dt>
                            <dd>{{ $service->corrections_incluses }} correction{{ $service->corrections_incluses > 1 ? 's' : '' }} incluse{{ $service->corrections_incluses > 1 ? 's' : '' }}, format livré ({{ implode(' ou ', ['PDF', 'Word']) }})</dd>
                        </div>
                    </dl>

                    <a href="/commander?service={{ $service->slug }}" class="btn-principal mt-auto w-full">Commander</a>
                </article>
            @endforeach
        </div>
    </section>
@endsection
