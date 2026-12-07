@extends('layouts.public')

@section('titre', 'Votre témoignage | Koubra Digital Service')
@section('description', 'Partagez votre expérience avec Koubra Digital Service en quelques lignes.')

@section('contenu')
    @php
        $champ = 'mt-2 block w-full rounded-xl border border-line bg-white px-4 py-3 text-base text-ink shadow-sm transition focus:border-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-700/15';
        $erreur = 'mt-2 flex items-center gap-1.5 text-sm font-semibold text-red-700';
        $etiquettes = [1 => 'Très insatisfait', 2 => 'Peu satisfait', 3 => 'Satisfait', 4 => 'Très satisfait', 5 => 'Excellent'];
        $noteChoisie = max(0, min(5, (int) old('note', 0)));
    @endphp

    {{-- Bandeau d'accueil --}}
    <header class="border-b border-line bg-gradient-to-b from-brand-50 to-white">
        <div class="mx-auto max-w-3xl px-[var(--spacing-page)] py-12 text-center">
            <p class="inline-flex items-center gap-2 rounded-full bg-brand-700 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white">Votre avis</p>
            <h1 class="mt-4 text-3xl font-bold leading-tight tracking-tight text-brand-900 sm:text-4xl">Votre expérience compte</h1>
            <p class="mx-auto mt-3 max-w-xl text-lg text-muted">Merci de votre confiance. Quelques lignes suffisent, cela prend environ deux minutes.</p>
        </div>
    </header>

    <section class="mx-auto max-w-2xl px-[var(--spacing-page)] py-12">
        @if ($dejaLaisse)
            <div class="carte items-center p-8 text-center" role="status">
                <p class="text-4xl" aria-hidden="true">✓</p>
                <h2 class="mt-3 text-xl font-semibold text-brand-900">Merci, votre témoignage est déjà enregistré</h2>
                <p class="mt-2 text-muted">Vous avez déjà laissé un avis pour cette commande.</p>
            </div>
        @else
            <form method="POST" action="{{ route('temoignage.store', $jeton) }}" class="space-y-6" novalidate>
                @csrf

                @if ($errors->any())
                    <div role="alert" class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm font-semibold text-red-800">
                        {{ $errors->first('limite') ?: 'Certains champs demandent une correction. Vérifiez les messages ci-dessous.' }}
                    </div>
                @endif

                {{-- Prestation concernée --}}
                @if ($service)
                    <p class="flex items-center justify-between gap-3 rounded-xl bg-brand-50 px-5 py-3 text-sm">
                        <span class="text-muted">Votre prestation</span>
                        <span class="font-semibold text-brand-900">{{ $service }}</span>
                    </p>
                @endif

                {{-- 1. Note --}}
                <div class="carte p-6 sm:p-8" role="group" aria-labelledby="titre-note">
                    <p id="titre-note" class="flex items-center gap-3 text-lg font-semibold text-brand-900">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-700 text-sm text-white">1</span>
                        Votre note
                    </p>
                    <p class="mt-1 text-sm text-muted">Touchez une étoile pour noter votre satisfaction.</p>

                    <div class="mt-5 flex flex-col items-center gap-3" data-etoiles>
                        <div class="flex gap-2" role="radiogroup" aria-label="Note sur 5 étoiles">
                            @for ($etoile = 1; $etoile <= 5; $etoile++)
                                <input type="radio" id="note-{{ $etoile }}" name="note" value="{{ $etoile }}" class="peer sr-only" @checked($noteChoisie === $etoile) required>
                                <label for="note-{{ $etoile }}" data-etoile="{{ $etoile }}"
                                    class="cursor-pointer select-none text-5xl leading-none transition-transform duration-150 hover:scale-110 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-4 peer-focus-visible:outline-brand-600 {{ $noteChoisie >= $etoile ? 'text-amber-500' : 'text-line' }}"
                                    aria-label="{{ $etoile }} étoile{{ $etoile > 1 ? 's' : '' }} sur 5">★</label>
                            @endfor
                        </div>
                        <p class="min-h-6 text-sm font-semibold text-brand-700" data-libelle aria-live="polite">
                            {{ $noteChoisie ? $etiquettes[$noteChoisie].' ('.$noteChoisie.'/5)' : 'Aucune note choisie' }}
                        </p>
                    </div>
                    @error('note') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                </div>

                {{-- 2. Témoignage --}}
                <div class="carte p-6 sm:p-8">
                    <label for="texte" class="flex items-center gap-3 text-lg font-semibold text-brand-900">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-700 text-sm text-white">2</span>
                        Votre témoignage
                    </label>
                    <p class="mt-1 text-sm text-muted">Qu'avez-vous pensé du travail, de l'accompagnement, du délai ? Entre 20 et 1000 caractères.</p>
                    <textarea id="texte" name="texte" rows="6" maxlength="1000" required class="{{ $champ }}" data-compteur-de="texte" aria-describedby="compteur-texte">{{ old('texte') }}</textarea>
                    <div class="mt-2 flex items-center justify-between text-xs text-muted">
                        <span id="compteur-texte" data-compteur="texte">{{ mb_strlen((string) old('texte')) }} / 1000</span>
                    </div>
                    @error('texte') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                </div>

                {{-- 3. Informations --}}
                <div class="carte p-6 sm:p-8">
                    <p class="flex items-center gap-3 text-lg font-semibold text-brand-900">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-700 text-sm text-white">3</span>
                        Vos informations
                    </p>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="prenom" class="text-sm font-semibold text-ink">Prénom <span class="text-red-700" aria-hidden="true">*</span></label>
                            <input id="prenom" name="prenom" type="text" value="{{ old('prenom') }}" maxlength="60" required autocomplete="given-name" class="{{ $champ }}">
                            @error('prenom') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="ville" class="text-sm font-semibold text-ink">Ville</label>
                            <input id="ville" name="ville" type="text" value="{{ old('ville') }}" maxlength="80" autocomplete="address-level2" class="{{ $champ }}">
                            @error('ville') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                        </div>
                    </div>
                </div>

                {{-- 4. Autorisation --}}
                <div class="rounded-2xl border border-brand-100 bg-brand-50/60 p-6 sm:p-8">
                    <label class="flex cursor-pointer gap-4">
                        <input type="checkbox" name="accord" value="1" required @checked(old('accord'))
                            class="mt-1 h-6 w-6 shrink-0 rounded-md border-line text-brand-700 focus:ring-4 focus:ring-brand-700/15">
                        <span class="text-sm leading-relaxed text-ink">
                            <span class="font-semibold text-brand-900">Autorisation de publication.</span>
                            J'autorise Koubra Digital Service à publier mon témoignage, avec mon prénom et ma ville, sur son site. Je peux demander son retrait à tout moment.
                        </span>
                    </label>
                    @error('accord') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                </div>

                <div class="space-y-3 text-center">
                    <button type="submit" class="btn-principal w-full text-base">Envoyer mon témoignage</button>
                    <p class="text-xs text-muted">Votre témoignage sera publié après relecture de notre équipe.</p>
                </div>
            </form>
        @endif
    </section>

    {{-- Affiche le libellé de la note et le compteur de caractères, sans rechargement. --}}
    <script>
        (function () {
            const libelles = @json($etiquettes);
            const bloc = document.querySelector('[data-etoiles]');
            if (bloc) {
                const etoiles = bloc.querySelectorAll('[data-etoile]');
                const libelle = bloc.querySelector('[data-libelle]');
                const colorier = (note) => {
                    etoiles.forEach((etiquette) => {
                        const rang = Number(etiquette.dataset.etoile);
                        etiquette.classList.toggle('text-amber-500', rang <= note);
                        etiquette.classList.toggle('text-line', rang > note);
                    });
                    libelle.textContent = note ? `${libelles[note]} (${note}/5)` : 'Aucune note choisie';
                };
                bloc.querySelectorAll('input[name="note"]').forEach((radio) => {
                    radio.addEventListener('change', () => colorier(Number(radio.value)));
                });
            }

            const zone = document.querySelector('[data-compteur-de="texte"]');
            const compteur = document.querySelector('[data-compteur="texte"]');
            if (zone && compteur) {
                zone.addEventListener('input', () => {
                    compteur.textContent = `${zone.value.length} / 1000`;
                });
            }
        })();
    </script>
@endsection
