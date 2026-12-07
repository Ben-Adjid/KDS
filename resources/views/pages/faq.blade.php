@extends('layouts.public')

@section('titre', 'Questions fréquentes | Koubra Digital Service')
@section('description', 'Réponses aux questions fréquentes : commande, tarifs, délais, documents, corrections, paiement et confidentialité.')

@section('contenu')
    <x-page-entete titre="Questions fréquentes" surtitre="Aide" chapeau="Les réponses aux questions les plus posées sur nos services, nos délais et vos données." />

    <section class="mx-auto max-w-3xl px-[var(--spacing-page)] py-12" aria-label="Liste des questions">
        {{-- Accordéon natif (élément details) : fonctionne sans JavaScript --}}
        <div class="divide-y divide-line overflow-hidden rounded-xl border border-line bg-white shadow-sm">
            @foreach ($questions as $item)
                <details class="group">
                    <summary class="flex min-h-14 cursor-pointer list-none items-center justify-between gap-4 px-5 py-4 text-base font-semibold text-brand-900 hover:bg-brand-50 sm:px-6">
                        <span>{{ $item['question'] }}</span>
                        <span aria-hidden="true" class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-50 text-lg leading-none text-brand-700 transition-transform group-open:rotate-45">+</span>
                    </summary>
                    <div class="px-5 pb-5 text-muted sm:px-6">
                        @if ($item['reponse'])
                            {{ $item['reponse'] }}
                        @else
                            {!! a_fournir() !!}
                        @endif
                    </div>
                </details>
            @endforeach
        </div>

        {{-- Appel final : rediriger vers le contact --}}
        <div class="mt-10 rounded-xl bg-brand-50 p-6 text-center sm:p-8">
            <p class="text-lg font-semibold text-brand-900">Vous ne trouvez pas votre réponse ?</p>
            <p class="mt-2 text-muted">Écrivez-nous, nous vous répondons dès que possible.</p>
            <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                <a href="/contact" class="btn-principal">Nous contacter</a>
                <a href="/commander" class="btn-secondaire">Passer une commande</a>
            </div>
        </div>
    </section>
@endsection
