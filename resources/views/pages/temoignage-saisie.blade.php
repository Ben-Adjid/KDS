@extends('layouts.public')

@section('titre', 'Votre témoignage | Koubra Digital Service')
@section('description', 'Partagez votre expérience avec Koubra Digital Service.')

@section('contenu')
    @php
        $champ = 'mt-2 block w-full rounded-md border border-line bg-white px-3 py-2 text-base text-ink focus:border-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-700/30';
        $erreur = 'mt-1 text-sm font-semibold text-red-700';
    @endphp

    <x-page-entete titre="Votre avis compte" surtitre="Témoignage" chapeau="Merci d'avoir fait confiance à Koubra Digital Service. Quelques lignes suffisent." />

    <section class="mx-auto max-w-2xl px-[var(--spacing-page)] py-12">
        <div class="carte p-6 sm:p-8">
            @if ($dejaLaisse)
                <p role="status" class="rounded-md border border-green-300 bg-green-50 p-4 font-semibold text-green-800">
                    Vous avez déjà laissé un témoignage pour cette commande. Merci beaucoup !
                </p>
            @else
                @if ($service)
                    <p class="text-muted">Votre prestation : <span class="font-semibold text-ink">{{ $service }}</span></p>
                @endif

                @if ($errors->any())
                    <p role="alert" class="mt-6 rounded-md border border-red-300 bg-red-50 p-4 font-semibold text-red-800">
                        Certains champs demandent une correction. Vérifiez les messages ci-dessous.
                    </p>
                @endif

                <form method="POST" action="{{ route('temoignage.store', $jeton) }}" class="mt-6 space-y-6" novalidate>
                    @csrf

                    <fieldset>
                        <legend class="font-semibold text-brand-900">Votre note <span aria-hidden="true">*</span></legend>
                        <p class="text-sm text-muted">De 1 étoile (peu satisfait) à 5 étoiles (très satisfait).</p>
                        <div class="mt-3 flex flex-row-reverse justify-end gap-1" role="radiogroup">
                            @for ($etoile = 5; $etoile >= 1; $etoile--)
                                <input type="radio" id="note-{{ $etoile }}" name="note" value="{{ $etoile }}" class="peer sr-only"
                                    @checked(old('note') == $etoile) required>
                                <label for="note-{{ $etoile }}"
                                    class="cursor-pointer text-4xl leading-none text-line transition-colors hover:text-amber-400 peer-checked:text-amber-500 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-brand-600"
                                    aria-label="{{ $etoile }} étoile{{ $etoile > 1 ? 's' : '' }}">★</label>
                            @endfor
                        </div>
                        @error('note') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                    </fieldset>

                    <div>
                        <label for="prenom" class="font-semibold text-brand-900">Prénom <span aria-hidden="true">*</span></label>
                        <input id="prenom" name="prenom" type="text" value="{{ old('prenom') }}" maxlength="60" required autocomplete="given-name" class="{{ $champ }}">
                        @error('prenom') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="ville" class="font-semibold text-brand-900">Ville</label>
                        <input id="ville" name="ville" type="text" value="{{ old('ville') }}" maxlength="80" class="{{ $champ }}">
                        @error('ville') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                    </div>

                    <div>
                        <label for="texte" class="font-semibold text-brand-900">Votre témoignage <span aria-hidden="true">*</span></label>
                        <p class="text-sm text-muted">Entre 20 et 1000 caractères.</p>
                        <textarea id="texte" name="texte" rows="5" maxlength="1000" required class="{{ $champ }}">{{ old('texte') }}</textarea>
                        @error('texte') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                    </div>

                    <div class="rounded-md bg-brand-50 p-4">
                        <label class="flex gap-3 text-sm">
                            <input type="checkbox" name="accord" value="1" class="mt-1 h-5 w-5 shrink-0 rounded border-line text-brand-700" @checked(old('accord')) required>
                            <span>J'autorise Koubra Digital Service à publier mon témoignage, avec mon prénom et ma ville, sur son site. Je peux demander le retrait à tout moment.</span>
                        </label>
                        @error('accord') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                    </div>

                    <button type="submit" class="btn-principal w-full">Envoyer mon témoignage</button>
                </form>
            @endif
        </div>
    </section>
@endsection
