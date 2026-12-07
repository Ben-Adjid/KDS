@extends('layouts.public')

@section('titre', 'Contact | Koubra Digital Service')
@section('description', 'Contactez Koubra Digital Service par WhatsApp, par e-mail ou par le formulaire. Disponibilité du lundi au samedi.')

@section('contenu')
    @php
        $champ = 'mt-2 block w-full rounded-md border border-line bg-white px-3 py-2 text-base text-ink focus:border-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-700/30';
        $erreur = 'mt-1 text-sm font-semibold text-red-700';
    @endphp

    <x-page-entete titre="Contact" surtitre="Nous écrire" chapeau="Choisissez le moyen qui vous convient : WhatsApp, e-mail ou formulaire." />

    <div class="mx-auto grid max-w-6xl gap-8 px-[var(--spacing-page)] py-12 lg:grid-cols-5">

        {{-- Colonne gauche : coordonnées --}}
        <aside class="lg:col-span-2" aria-labelledby="coordonnees">
            <h2 id="coordonnees" class="titre-section">Nos coordonnées</h2>
            <ul class="mt-6 space-y-4">
                <li class="carte">
                    <h3 class="font-semibold text-brand-900">WhatsApp</h3>
                    @if ($lienWhatsapp = lien_whatsapp())
                        <p class="mt-1 text-muted">{{ \App\Models\Parametre::valeur('whatsapp_numero') }}</p>
                        <a href="{{ $lienWhatsapp }}" class="btn-principal mt-4 w-full">Ouvrir WhatsApp</a>
                    @else
                        <p class="mt-2">{!! a_fournir('NUMÉRO WHATSAPP : À FOURNIR') !!}</p>
                    @endif
                </li>

                <li class="carte">
                    <h3 class="font-semibold text-brand-900">E-mail</h3>
                    <a href="mailto:{{ \App\Models\Parametre::valeur('email_public') }}" class="mt-1 break-all font-medium text-brand-700">{{ \App\Models\Parametre::valeur('email_public') }}</a>
                </li>

                <li class="carte">
                    <h3 class="font-semibold text-brand-900">Horaires</h3>
                    <p class="mt-1 text-muted">{{ \App\Models\Parametre::valeur('horaires') }}</p>
                </li>
            </ul>
        </aside>

        {{-- Colonne droite : formulaire --}}
        <section class="lg:col-span-3" aria-labelledby="formulaire-contact">
            <div class="carte p-6 sm:p-8">
                <h2 id="formulaire-contact" class="titre-section">Envoyer un message</h2>
                <p class="mt-2 text-muted">Les champs marqués d'un astérisque (*) sont obligatoires.</p>

                @if (session('contact_envoye'))
                    <p role="status" class="mt-6 rounded-md border border-green-300 bg-green-50 p-4 font-semibold text-green-800">
                        Votre message est bien reçu. Nous vous répondrons dès que possible.
                    </p>
                @elseif ($errors->any())
                    <p role="alert" class="mt-6 rounded-md border border-red-300 bg-red-50 p-4 font-semibold text-red-800">
                        {{ $errors->has('limite') ? $errors->first('limite') : 'Certains champs demandent une correction. Vérifiez les messages ci-dessous.' }}
                    </p>
                @endif

                <form method="POST" action="{{ route('contact.store') }}" class="mt-6 space-y-6" novalidate>
                    @csrf

                    <div style="position:absolute;left:-10000px;width:1px;height:1px;overflow:hidden" aria-hidden="true">
                        <label>Site web <input type="text" name="site_web" tabindex="-1" autocomplete="off" value=""></label>
                    </div>

                    <div>
                        <label for="contact-nom" class="block font-semibold text-ink">Nom et prénom <span class="text-red-700">*</span></label>
                        <input id="contact-nom" name="nom" type="text" value="{{ old('nom') }}" required autocomplete="name" maxlength="80" class="{{ $champ }}" @error('nom') aria-invalid="true" aria-describedby="erreur-contact-nom" @enderror>
                        @error('nom')<p id="erreur-contact-nom" class="{{ $erreur }}">{{ $message }}</p>@enderror
                    </div>

                    <div class="grid gap-6 sm:grid-cols-2">
                        <div>
                            <label for="contact-email" class="block font-semibold text-ink">Adresse e-mail <span class="font-normal text-muted">(facultatif)</span></label>
                            <input id="contact-email" name="email" type="email" value="{{ old('email') }}" autocomplete="email" class="{{ $champ }}" @error('email') aria-invalid="true" aria-describedby="erreur-contact-email" @enderror>
                            @error('email')<p id="erreur-contact-email" class="{{ $erreur }}">{{ $message }}</p>@enderror
                        </div>

                        <div>
                            <label for="contact-telephone" class="block font-semibold text-ink">Téléphone <span class="font-normal text-muted">(facultatif)</span></label>
                            <input id="contact-telephone" name="telephone" type="tel" value="{{ old('telephone') }}" autocomplete="tel" inputmode="tel" class="{{ $champ }}" @error('telephone') aria-invalid="true" aria-describedby="erreur-contact-telephone" @enderror>
                            @error('telephone')<p id="erreur-contact-telephone" class="{{ $erreur }}">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div>
                        <label for="contact-message" class="block font-semibold text-ink">Votre message <span class="text-red-700">*</span></label>
                        <textarea id="contact-message" name="message" rows="5" required minlength="10" maxlength="1000" class="{{ $champ }}" @error('message') aria-invalid="true" aria-describedby="erreur-contact-message" @enderror>{{ old('message') }}</textarea>
                        @error('message')<p id="erreur-contact-message" class="{{ $erreur }}">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="flex items-start gap-3 text-base">
                            <input type="checkbox" name="accord" value="1" class="mt-1 h-4 w-4" required @checked(old('accord')) @error('accord') aria-invalid="true" aria-describedby="erreur-contact-accord" @enderror>
                            <span>
                                J'accepte que mes informations soient utilisées pour répondre à mon message, selon la
                                <a href="{{ route('confidentialite') }}" class="text-brand-700 underline">politique de confidentialité</a>.
                                <span class="text-red-700">*</span>
                            </span>
                        </label>
                        @error('accord')<p id="erreur-contact-accord" class="{{ $erreur }}">{{ $message }}</p>@enderror
                    </div>

                    <button type="submit" class="btn-principal w-full sm:w-auto">Envoyer le message</button>
                </form>
            </div>
        </section>
    </div>
@endsection
