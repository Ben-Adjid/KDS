@extends('layouts.public')

@section('titre', 'Commander | Koubra Digital Service')
@section('description', 'Envoyez votre demande de CV, lettre ou document. Aucun paiement immédiat sur le site ; vous recevez un numéro de commande.')

@section('contenu')
    @php
        $champ = 'mt-2 block w-full rounded-md border border-line bg-white px-3 py-2 text-base text-ink focus:border-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-700/30';
        $erreur = 'mt-1 text-sm font-semibold text-red-700';
    @endphp

    <x-page-entete titre="Commander" surtitre="Nouvelle demande" chapeau="Quelques informations suffisent pour lancer votre dossier." />

    <section class="mx-auto max-w-2xl px-[var(--spacing-page)] py-12">
        <p class="mb-6"><a href="/" class="font-semibold text-brand-700 underline-offset-4 hover:underline">← Retour à l'accueil</a></p>

        <p class="rounded-md border-l-4 border-brand-600 bg-surface p-4 text-base text-ink">
            Votre demande ne donne lieu à aucun paiement immédiat sur le site. Le tarif définitif vous est confirmé avant le début du travail.
        </p>

        @if ($errors->has('limite'))
            <p role="alert" class="mt-6 rounded-md border border-red-300 bg-red-50 p-4 font-semibold text-red-800">
                {{ $errors->first('limite') }}
            </p>
        @elseif ($errors->any())
            <p role="alert" class="mt-6 rounded-md border border-red-300 bg-red-50 p-4 font-semibold text-red-800">
                Certains champs demandent une correction. Vérifiez les messages ci-dessous.
            </p>
        @endif

        <form method="POST" action="{{ route('commander.store') }}" class="mt-8 space-y-6" novalidate>
            @csrf
            <input type="hidden" name="jeton" value="{{ old('jeton', $jeton) }}">

            {{-- Champ anti-spam : invisible pour les personnes, doit rester vide. --}}
            <div style="position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden" aria-hidden="true">
                <label>Site web <input type="text" name="site_web" tabindex="-1" autocomplete="off" value=""></label>
            </div>

            <div>
                <label for="service_id" class="block font-semibold text-ink">Service <span class="text-red-700">*</span></label>
                <select id="service_id" name="service_id" required class="{{ $champ }}" @error('service_id') aria-invalid="true" aria-describedby="erreur-service_id" @enderror>
                    <option value="">Choisissez un service</option>
                    @foreach ($services as $service)
                        <option value="{{ $service->id }}" @selected((int) old('service_id', $preselection) === $service->id)>
                            {{ $service->nom }} — {{ \App\Support\Montant::fcfa($service->prix_fcfa) }}
                        </option>
                    @endforeach
                </select>
                @error('service_id')<p id="erreur-service_id" class="{{ $erreur }}">{{ $message }}</p>@enderror
            </div>

            <fieldset>
                <legend class="font-semibold text-ink">Format souhaité <span class="text-red-700">*</span></legend>
                <div class="mt-2 space-y-2">
                    @foreach (['pdf' => 'PDF', 'docx' => 'Word', 'pdf_docx' => 'Les deux (PDF et Word)'] as $valeur => $libelle)
                        <label class="flex items-center gap-3 text-base">
                            <input type="radio" name="format" value="{{ $valeur }}" class="h-4 w-4" @checked(old('format') === $valeur)>
                            {{ $libelle }}
                        </label>
                    @endforeach
                </div>
                @error('format')<p class="{{ $erreur }}">{{ $message }}</p>@enderror
            </fieldset>

            <div>
                <label for="nom" class="block font-semibold text-ink">Nom et prénom <span class="text-red-700">*</span></label>
                <input id="nom" name="nom" type="text" value="{{ old('nom') }}" required autocomplete="name" maxlength="80" class="{{ $champ }}" @error('nom') aria-invalid="true" aria-describedby="erreur-nom" @enderror>
                @error('nom')<p id="erreur-nom" class="{{ $erreur }}">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="telephone" class="block font-semibold text-ink">Téléphone (WhatsApp) <span class="text-red-700">*</span></label>
                <input id="telephone" name="telephone" type="tel" value="{{ old('telephone', '+235') }}" required autocomplete="tel" inputmode="tel" class="{{ $champ }}" @error('telephone') aria-invalid="true" aria-describedby="erreur-telephone" @enderror>
                <p class="mt-1 text-sm text-muted">Avec l'indicatif du pays, par exemple +235 suivi du numéro.</p>
                @error('telephone')<p id="erreur-telephone" class="{{ $erreur }}">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="pays" class="block font-semibold text-ink">Pays <span class="text-red-700">*</span></label>
                <select id="pays" name="pays" required class="{{ $champ }}" @error('pays') aria-invalid="true" aria-describedby="erreur-pays" @enderror>
                    <option value="">Choisissez votre pays</option>
                    @foreach ($pays as $code => $libelle)
                        <option value="{{ $code }}" @selected(old('pays', 'TD') === $code)>{{ $libelle }}</option>
                    @endforeach
                </select>
                @error('pays')<p id="erreur-pays" class="{{ $erreur }}">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="description" class="block font-semibold text-ink">Description du besoin <span class="text-red-700">*</span></label>
                <p class="mt-1 text-sm text-muted">Exemple fictif : « Je cherche un stage de trois mois en comptabilité ; mon CV et une lettre de motivation sont à reprendre. »</p>
                <textarea id="description" name="description" rows="6" required minlength="20" maxlength="1000" class="{{ $champ }}" @error('description') aria-invalid="true" aria-describedby="erreur-description" @enderror>{{ old('description') }}</textarea>
                @error('description')<p id="erreur-description" class="{{ $erreur }}">{{ $message }}</p>@enderror
            </div>

            <div>
                <label for="email" class="block font-semibold text-ink">Adresse e-mail <span class="font-normal text-muted">(facultatif)</span></label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" class="{{ $champ }}" @error('email') aria-invalid="true" aria-describedby="erreur-email" @enderror>
                @error('email')<p id="erreur-email" class="{{ $erreur }}">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="flex items-start gap-3 text-base">
                    <input type="checkbox" name="accord" value="1" class="mt-1 h-4 w-4" required @checked(old('accord')) @error('accord') aria-invalid="true" aria-describedby="erreur-accord" @enderror>
                    <span>
                        J'accepte que mes informations soient utilisées pour traiter cette demande, selon la
                        <a href="{{ route('confidentialite') }}" class="text-brand-700 underline">politique de confidentialité</a>.
                        <span class="text-red-700">*</span>
                    </span>
                </label>
                @error('accord')<p id="erreur-accord" class="{{ $erreur }}">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <button type="submit" class="btn-principal w-full sm:w-auto">Envoyer ma demande</button>
                <a href="/services" class="btn-secondaire w-full sm:w-auto">Annuler</a>
            </div>
        </form>
    </section>
@endsection
