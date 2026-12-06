@extends('layouts.public')

@section('titre', 'Conditions de service | Koubra Digital Service')
@section('description', 'Conditions de service : prix, délai indicatif, corrections incluses, annulation, remboursement et propriété des documents.')

@section('contenu')
    <x-page-entete titre="Conditions de service" surtitre="Informations légales" />

    <article class="mx-auto max-w-3xl px-[var(--spacing-page)] py-12">
        <p class="mb-6 rounded bg-amber-100 p-3 text-sm font-semibold text-amber-900">Texte provisoire : à valider par la cliente.</p>

        <div class="mt-8 space-y-6">
            <section aria-labelledby="prix">
                <h2 id="prix" class="text-xl font-semibold">Prix et délai</h2>
                <p class="mt-2">Les prix sont exprimés en FCFA. Le tarif définitif est confirmé avant le début du travail. Le délai indicatif est de 24 à 48 heures après réception de toutes les informations nécessaires ; il s'agit d'une indication, non d'une garantie. En cas de dépassement, une nouvelle date vous est communiquée.</p>
            </section>

            <section aria-labelledby="corrections">
                <h2 id="corrections" class="text-xl font-semibold">Corrections</h2>
                <p class="mt-2">Une correction est incluse par service, sur le contenu ou la mise en forme. Elle se demande dans les 7 jours suivant la livraison, par WhatsApp ou par e-mail. Toute correction supplémentaire est facturée selon le tarif du service, après votre accord écrit.</p>
            </section>

            <section aria-labelledby="annulation">
                <h2 id="annulation" class="text-xl font-semibold">Annulation</h2>
                <p class="mt-2">Vous pouvez annuler votre commande tant qu'elle n'est pas en traitement. Après le début du travail, une annulation peut donner lieu à une retenue correspondant au travail déjà réalisé.</p>
            </section>

            <section aria-labelledby="remboursement">
                <h2 id="remboursement" class="text-xl font-semibold">Remboursement</h2>
                <p class="mt-2">Si la livraison est impossible du fait de Koubra Digital Service, le montant éventuellement versé est remboursé intégralement, par le même moyen que le paiement, dans un délai de 7 jours ouvrés.</p>
            </section>

            <section aria-labelledby="litiges">
                <h2 id="litiges" class="text-xl font-semibold">Litiges</h2>
                <p class="mt-2">Tout litige est traité par écrit. La réponse est donnée dans les 72 heures ouvrées.</p>
            </section>

            <section aria-labelledby="propriete">
                <h2 id="propriete" class="text-xl font-semibold">Documents livrés</h2>
                <p class="mt-2">{!! a_fournir('CONDITIONS DE PROPRIÉTÉ DES DOCUMENTS LIVRÉS : À VALIDER') !!}</p>
            </section>

            <section aria-labelledby="responsabilite">
                <h2 id="responsabilite" class="text-xl font-semibold">Responsabilité</h2>
                <p class="mt-2">{!! a_fournir('CLAUSE DE RESPONSABILITÉ : À VALIDER') !!}</p>
            </section>
        </div>
    </article>
@endsection
