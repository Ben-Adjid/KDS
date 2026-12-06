@extends('layouts.public')

@section('titre', 'Tarifs : CV, lettres et documents administratifs | Koubra Digital Service')
@section('description', 'Tarifs de Koubra Digital Service en FCFA : CV professionnel, lettre de motivation, pack CV et lettre, lettre administrative et amélioration de CV.')

@section('contenu')
    <section class="mx-auto max-w-4xl px-[--spacing-page] py-12">
        <h1 class="text-3xl font-bold text-brand-900">Tarifs</h1>
        <p class="mt-3 text-muted">Les prix sont en FCFA. Ils sont lus directement dans le catalogue des services.</p>

        <div class="mt-8 overflow-x-auto">
            <table class="w-full min-w-[32rem] border-collapse text-left">
                <caption class="sr-only">Liste des offres et de leurs prix</caption>
                <thead>
                    <tr class="border-b border-line">
                        <th scope="col" class="py-3 pr-4 font-semibold">Offre</th>
                        <th scope="col" class="py-3 pr-4 font-semibold">Contenu</th>
                        <th scope="col" class="py-3 text-right font-semibold">Prix</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($services as $service)
                        <tr class="border-b border-line align-top">
                            <th scope="row" class="py-4 pr-4 font-semibold">
                                <a href="{{ route('services.show', $service->slug) }}" class="text-brand-900 no-underline hover:underline">{{ $service->nom }}</a>
                            </th>
                            <td class="py-4 pr-4 text-muted">{{ $service->resume ?? '' }}{!! $service->resume ? '' : a_fournir() !!}</td>
                            <td class="py-4 text-right whitespace-nowrap">
                                <span class="font-bold">{{ \App\Support\Montant::fcfa($service->prix_fcfa) }}</span>
                                @if ($service->economie() > 0)
                                    <div class="text-sm text-muted">
                                        <s>{{ \App\Support\Montant::fcfa($service->prixSepare()) }}</s>
                                        — économie de {{ \App\Support\Montant::fcfa($service->economie()) }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <ul class="mt-8 space-y-2 text-muted">
            <li>Délai indicatif : 24 à 48 heures ouvrées après réception de toutes les informations.</li>
            <li>Mode de paiement : à convenir avec la cliente.</li>
            <li>Tarif définitif confirmé avant le début du travail.</li>
        </ul>
    </section>
@endsection
