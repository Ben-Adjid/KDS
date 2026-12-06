@extends('layouts.public')

@section('titre', 'Questions fréquentes | Koubra Digital Service')
@section('description', 'Réponses aux questions fréquentes : commande, tarifs, délais, documents, corrections, paiement et confidentialité.')

@section('contenu')
    <section class="mx-auto max-w-3xl px-[--spacing-page] py-12">
        <h1 class="text-3xl font-bold text-brand-900">Questions fréquentes</h1>

        {{-- Accordéon natif (élément details) : fonctionne sans JavaScript --}}
        <div class="mt-8 divide-y divide-line border-y border-line">
            @foreach ($questions as $item)
                <details class="group py-4">
                    <summary class="flex min-h-11 cursor-pointer list-none items-center justify-between gap-4 text-lg font-semibold text-brand-900">
                        {{ $item['question'] }}
                        <span aria-hidden="true" class="text-2xl text-brand-700 group-open:rotate-45">+</span>
                    </summary>
                    <div class="mt-3 text-muted">
                        @if ($item['reponse'])
                            {{ $item['reponse'] }}
                        @else
                            {!! a_fournir() !!}
                        @endif
                    </div>
                </details>
            @endforeach
        </div>
    </section>
@endsection
