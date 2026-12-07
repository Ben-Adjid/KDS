@extends('layouts.public')

@section('titre', 'Valider votre travail | Koubra Digital Service')
@section('description', 'Validez le travail livré par Koubra Digital Service et laissez votre commentaire.')

@section('contenu')
    @php
        $champ = 'mt-2 block w-full rounded-xl border border-line bg-white px-4 py-3 text-base text-ink shadow-sm transition focus:border-brand-700 focus:outline-none focus:ring-4 focus:ring-brand-700/15';
        $erreur = 'mt-2 flex items-center gap-1.5 text-sm font-semibold text-red-700';
        $valide = $commande->validation_client_at !== null;
        $disponible = $commande->statut === \App\Support\StatutCommande::EN_VALIDATION;
    @endphp

    <header class="border-b border-line bg-gradient-to-b from-brand-50 to-white">
        <div class="mx-auto max-w-3xl px-[var(--spacing-page)] py-12 text-center">
            <p class="inline-flex items-center gap-2 rounded-full bg-brand-700 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-white">Validation</p>
            <h1 class="mt-4 text-3xl font-bold leading-tight tracking-tight text-brand-900 sm:text-4xl">Validez votre travail</h1>
            <p class="mx-auto mt-3 max-w-xl text-lg text-muted">Relisez le document qui vous a été transmis, puis confirmez-le avec un petit commentaire.</p>
        </div>
    </header>

    <section class="mx-auto max-w-2xl space-y-6 px-[var(--spacing-page)] py-12">
        {{-- Récapitulatif --}}
        <div class="carte p-6 sm:p-8">
            <p class="text-sm text-muted">Votre demande</p>
            <dl class="mt-3 grid gap-3 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-muted">Numéro</dt>
                    <dd class="font-semibold text-brand-900">{{ $commande->numero }}</dd>
                </div>
                <div>
                    <dt class="text-muted">Service</dt>
                    <dd class="font-semibold text-brand-900">{{ $commande->service?->nom ?? '—' }}</dd>
                </div>
            </dl>
            <p class="mt-4 rounded-xl bg-brand-50 px-4 py-3 text-sm text-ink">Le document vous a été transmis par WhatsApp ou par e-mail.</p>
        </div>

        @if ($valide)
            <div class="carte items-center p-8 text-center" role="status">
                <p class="text-4xl" aria-hidden="true">✓</p>
                <h2 class="mt-3 text-xl font-semibold text-brand-900">Merci, votre travail est validé</h2>
                <p class="mt-2 text-muted">Validé le {{ $commande->validation_client_at->format('d/m/Y à H:i') }}. Nous vous remercions pour votre confiance.</p>
                @if ($commande->commentaire_validation)
                    <blockquote class="mt-5 w-full rounded-xl bg-brand-50 p-4 text-left text-sm text-ink">« {{ $commande->commentaire_validation }} »</blockquote>
                @endif
            </div>
        @elseif ($disponible)
            <form method="POST" action="{{ route('validation.store', $commande->jeton_validation) }}" class="carte space-y-5 p-6 sm:p-8" novalidate>
                @csrf

                @if ($errors->any())
                    <div role="alert" class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm font-semibold text-red-800">
                        {{ $errors->first() }}
                    </div>
                @endif

                <div>
                    <label for="commentaire" class="flex items-center gap-3 text-lg font-semibold text-brand-900">
                        <span class="flex h-8 w-8 items-center justify-center rounded-full bg-brand-700 text-sm text-white">1</span>
                        Votre commentaire
                    </label>
                    <p class="mt-1 text-sm text-muted">Obligatoire : dites-nous ce que vous pensez du travail (au moins 10 caractères).</p>
                    <textarea id="commentaire" name="commentaire" rows="5" maxlength="1000" required class="{{ $champ }}" data-commentaire aria-describedby="compteur-commentaire">{{ old('commentaire') }}</textarea>
                    <p class="mt-2 flex justify-between text-xs text-muted">
                        <span id="compteur-commentaire" data-compteur-commentaire>{{ mb_strlen((string) old('commentaire')) }} / 1000</span>
                        <span>Minimum 10 caractères</span>
                    </p>
                    @error('commentaire') <p class="{{ $erreur }}">{{ $message }}</p> @enderror
                </div>

                <button type="submit" class="btn-principal w-full text-base" data-valider disabled>Je valide ce travail</button>
                <p class="text-center text-xs text-muted">Une fois validé, le dossier est clôturé côté équipe. Pour une correction, contactez-nous avant de valider.</p>
            </form>
        @else
            <div class="carte items-center p-8 text-center" role="status">
                <h2 class="text-xl font-semibold text-brand-900">Travail pas encore disponible</h2>
                <p class="mt-2 text-muted">Ce travail n'est pas encore prêt à être validé. Nous vous contacterons dès qu'il sera disponible.</p>
            </div>
        @endif
    </section>

    {{-- Le bouton « Je valide » reste désactivé tant que le commentaire est trop court (la règle est aussi vérifiée côté serveur). --}}
    <script>
        (function () {
            const zone = document.querySelector('[data-commentaire]');
            const bouton = document.querySelector('[data-valider]');
            const compteur = document.querySelector('[data-compteur-commentaire]');
            if (!zone || !bouton) {
                return;
            }
            const actualiser = () => {
                const longueur = zone.value.trim().length;
                bouton.disabled = longueur < 10;
                if (compteur) {
                    compteur.textContent = `${zone.value.length} / 1000`;
                }
            };
            zone.addEventListener('input', actualiser);
            actualiser();
        })();
    </script>
@endsection
