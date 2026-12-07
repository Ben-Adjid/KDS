@extends('layouts.public')

@section('titre', 'Valider votre travail | Koubra Digital Service')
@section('description', 'Consultez le travail livré par Koubra Digital Service, validez-le et laissez votre commentaire.')

@section('contenu')
    @php
        $champ = 'mt-2 block w-full rounded-xl border border-line bg-white px-4 py-3 text-base text-ink shadow-sm transition focus:border-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-700/15';
        $erreur = 'mt-2 flex items-center gap-1.5 text-sm font-semibold text-red-700';
        $jeton = $commande->jeton_validation;
        $bouton = 'btn-principal w-full text-base';
        $bouton_grise = 'inline-flex w-full cursor-not-allowed items-center justify-center rounded-xl bg-line px-5 py-3 text-base font-semibold text-muted';
    @endphp

    <header class="border-b border-line bg-gradient-to-b from-brand-50 to-white">
        <div class="mx-auto max-w-3xl px-[var(--spacing-page)] py-12 text-center">
            <p class="inline-flex items-center gap-2 rounded-full bg-brand-700 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white">Votre travail</p>
            <h1 class="mt-4 text-3xl font-bold leading-tight tracking-tight text-brand-900 sm:text-4xl">
                {{ $valide ? 'Merci, votre travail est validé' : 'Consultez et validez votre travail' }}
            </h1>
            <p class="mx-auto mt-3 max-w-xl text-lg text-muted">
                {{ $valide ? 'Vous pouvez télécharger votre document ci-dessous.' : 'Relisez le document, puis confirmez-le avec un petit commentaire.' }}
            </p>
        </div>
    </header>

    <section class="mx-auto max-w-2xl space-y-6 px-[var(--spacing-page)] py-12">
        @if (session('succes'))
            <div role="status" class="rounded-xl border border-emerald-300 bg-emerald-50 p-4 text-sm font-semibold text-emerald-800">{{ session('succes') }}</div>
        @endif

        @if ($errors->any())
            <div role="alert" class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm font-semibold text-red-800">{{ $errors->first() }}</div>
        @endif

        {{-- Récapitulatif --}}
        <div class="carte p-6 sm:p-8">
            <dl class="grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-muted">Numéro</dt>
                    <dd class="font-semibold text-brand-900">{{ $commande->numero }}</dd>
                </div>
                <div>
                    <dt class="text-muted">Service</dt>
                    <dd class="font-semibold text-brand-900">{{ $commande->service?->nom ?? '—' }}</dd>
                </div>
            </dl>
        </div>

        {{-- Aperçu filigrané : visible avant validation --}}
        @if ($apercuDisponible)
            <div class="carte p-6 sm:p-8">
                <h2 class="text-lg font-semibold text-brand-900">Aperçu de votre document</h2>
                <p class="mt-1 text-sm text-muted">Aperçu filigrané, pour la lecture. Le fichier complet se télécharge après validation.</p>
                <div class="mt-5 space-y-4">
                    @for ($page = 1; $page <= $commande->apercu_pages; $page++)
                        <img src="{{ route('validation.apercu', [$jeton, $page]) }}" alt="Page {{ $page }} de votre document (aperçu)" loading="lazy"
                             class="w-full rounded-lg border border-line bg-white shadow-sm select-none" draggable="false">
                    @endfor
                </div>
            </div>
        @elseif ($peutValider)
            <p class="rounded-xl bg-brand-50 px-4 py-3 text-sm text-ink">L'aperçu de votre document n'est pas encore disponible. Nous vous contacterons si besoin.</p>
        @endif

        {{-- Téléchargement : grisé tant que le client n'a pas validé --}}
        @if ($commande->fichierDisponible())
            <div class="carte p-6 sm:p-8">
                <h2 class="text-lg font-semibold text-brand-900">Votre document</h2>
                <p class="mt-1 break-all text-sm text-muted">{{ $commande->fichier_nom }}</p>
                <div class="mt-4">
                    @if ($peutTelecharger)
                        <a href="{{ route('validation.telechargement', $jeton) }}" class="{{ $bouton }} no-underline">Télécharger mon document</a>
                    @else
                        <span class="{{ $bouton_grise }}" aria-disabled="true">Télécharger mon document (disponible après validation)</span>
                    @endif
                </div>
            </div>
        @endif

        @if ($peutValider)
            {{-- Validation : le commentaire est obligatoire, dans la même étape que la validation --}}
            <form method="POST" action="{{ route('validation.store', $jeton) }}" class="carte space-y-5 p-6 sm:p-8" novalidate>
                @csrf
                <div>
                    <label for="commentaire" class="flex items-center gap-3 text-lg font-semibold text-brand-900">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-700 text-sm text-white">1</span>
                        Votre commentaire et votre validation
                    </label>
                    <p class="mt-1 text-sm text-muted">Dites-nous ce que vous pensez du travail (au moins 10 caractères). Le commentaire est nécessaire pour valider.</p>
                    <textarea id="commentaire" name="commentaire" rows="5" maxlength="1000" required class="{{ $champ }}" data-commentaire>{{ old('commentaire') }}</textarea>
                    <p class="mt-2 flex justify-between text-xs text-muted">
                        <span data-compteur-commentaire>{{ mb_strlen((string) old('commentaire')) }} / 1000</span>
                        <span>Minimum 10 caractères</span>
                    </p>
                    @error('commentaire') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="{{ $bouton }}" data-valider disabled>Je valide ce travail</button>
            </form>

            {{-- Correction avant validation --}}
            <details class="carte p-6 sm:p-8">
                <summary class="cursor-pointer text-base font-semibold text-brand-900">Une correction à demander ?</summary>
                <form method="POST" action="{{ route('validation.correction', $jeton) }}" class="mt-4 space-y-4" novalidate>
                    @csrf
                    <label for="correction" class="text-sm font-semibold text-ink">Ce qu'il faut corriger</label>
                    <textarea id="correction" name="correction" rows="4" maxlength="1000" required class="{{ $champ }}">{{ old('correction') }}</textarea>
                    @error('correction') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                    <button type="submit" class="btn-secondaire w-full">Demander une correction</button>
                    <p class="text-xs text-muted">Nous corrigeons le document et vous renvoyons un nouveau lien. Délai indicatif : {{ $delaiReponse }}.</p>
                </form>
            </details>
        @elseif ($valide)
            {{-- Confirmation --}}
            <div class="carte items-center p-8 text-center" role="status">
                <p class="text-4xl" aria-hidden="true">✓</p>
                <h2 class="mt-3 text-xl font-semibold text-brand-900">Travail validé</h2>
                <p class="mt-2 text-muted">Validé le {{ $commande->validation_client_at->format('d/m/Y à H:i') }}.</p>
                @if ($commande->commentaire_validation)
                    <blockquote class="mt-5 w-full rounded-xl bg-brand-50 p-4 text-left text-sm text-ink">« {{ $commande->commentaire_validation }} »</blockquote>
                @endif
            </div>

            @if ($lienTemoignage)
                <div class="carte p-6 text-center sm:p-8">
                    <h2 class="text-lg font-semibold text-brand-900">Votre avis nous aide</h2>
                    <p class="mt-1 text-sm text-muted">Quelques lignes et une note, cela prend deux minutes.</p>
                    <a href="{{ $lienTemoignage }}" class="btn-secondaire mt-4 no-underline">Laisser mon témoignage</a>
                </div>
            @endif

            @if ($peutSignalerApres)
                {{-- Signalement dans le délai fixé par la fondatrice --}}
                <details class="carte p-6 sm:p-8">
                    <summary class="cursor-pointer text-base font-semibold text-brand-900">Signaler un problème</summary>
                    <form method="POST" action="{{ route('validation.signalement', $jeton) }}" class="mt-4 space-y-4" novalidate>
                        @csrf
                        <p class="text-sm text-muted">Vous pouvez signaler un problème jusqu'au {{ $finSignalement->format('d/m/Y à H:i') }}. Délai de réponse : {{ $delaiReponse }}.</p>
                        <textarea name="signalement" rows="4" maxlength="1000" required class="{{ $champ }}" aria-label="Décrivez le problème">{{ old('signalement') }}</textarea>
                        @error('signalement') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                        <button type="submit" class="btn-secondaire w-full">Envoyer mon signalement</button>
                    </form>
                </details>
            @elseif ($commande->statut === 'livree')
                <p class="rounded-xl bg-brand-50 px-4 py-3 text-sm text-ink">Le délai pour signaler un problème est dépassé. Pour toute question, contactez-nous directement.</p>
            @endif
        @else
            <div class="carte items-center p-8 text-center" role="status">
                <h2 class="text-xl font-semibold text-brand-900">Travail pas encore disponible</h2>
                <p class="mt-2 text-muted">Ce travail n'est pas encore prêt à être validé. Nous vous contacterons dès qu'il sera disponible.</p>
            </div>
        @endif
    </section>

    {{-- Le bouton « Je valide » reste désactivé tant que le commentaire est trop court (règle vérifiée aussi côté serveur). --}}
    <script>
        (function () {
            const zone = document.querySelector('[data-commentaire]');
            const bouton = document.querySelector('[data-valider]');
            const compteur = document.querySelector('[data-compteur-commentaire]');
            if (!zone || !bouton) {
                return;
            }
            const actualiser = () => {
                bouton.disabled = zone.value.trim().length < 10;
                if (compteur) {
                    compteur.textContent = `${zone.value.length} / 1000`;
                }
            };
            zone.addEventListener('input', actualiser);
            actualiser();
        })();
    </script>
@endsection
