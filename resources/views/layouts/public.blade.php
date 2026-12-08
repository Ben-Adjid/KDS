<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('titre', 'Koubra Digital Service')</title>
    <meta name="description" content="@yield('description', 'Koubra Digital Service : rédaction de CV, lettres de motivation et documents administratifs.')">
    <link rel="canonical" href="{{ url()->current() }}">

    {{-- Partage (Open Graph, V1-22) : image 1200 x 630 générée à partir du nom de la marque. --}}
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Koubra Digital Service">
    <meta property="og:locale" content="fr_FR">
    <meta property="og:title" content="@yield('titre', 'Koubra Digital Service')">
    <meta property="og:description" content="@yield('description', 'Koubra Digital Service : rédaction de CV, lettres de motivation et documents administratifs.')">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/og-accueil.png') }}">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="Koubra Digital Service : rédaction de CV et de lettres">
    <meta name="twitter:card" content="summary_large_image">

    {{-- Données structurées : l'entreprise sur toutes les pages, les services sur leur fiche. --}}
    <script type="application/ld+json">{!! json_encode([
        '@context' => 'https://schema.org',
        '@type' => 'Organization',
        'name' => 'Koubra Digital Service',
        'url' => url('/'),
        'email' => \App\Models\Parametre::valeur('email_public'),
        'telephone' => \App\Models\Parametre::valeur('whatsapp_numero'),
        'areaServed' => 'TD',
    ], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG | JSON_HEX_AMP) !!}</script>
    @yield('structure')

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Couleurs de marque calculées depuis le logo : elles remplacent celles par défaut de la feuille de styles. --}}
    {!! \App\Support\PaletteLogo::styleCss() !!}
</head>
<body class="flex min-h-screen flex-col">

@php
    $whatsappNumero = \App\Models\Parametre::valeur('whatsapp_numero', '');
    $whatsappLien = 'https://wa.me/'.preg_replace('/\D/', '', $whatsappNumero);
    $emailPublic = \App\Models\Parametre::valeur('email_public', '');
    $horaires = \App\Models\Parametre::valeur('horaires', '');
    $slogan = \App\Models\Parametre::valeur('slogan', '');
    $navigation = [
        ['libelle' => 'Services', 'url' => '/services'],
        ['libelle' => 'Tarifs', 'url' => '/tarifs'],
        ['libelle' => 'Réalisations', 'url' => '/realisations'],
        ['libelle' => 'Témoignages', 'url' => '/temoignages'],
        ['libelle' => 'À propos', 'url' => '/a-propos'],
        ['libelle' => 'FAQ', 'url' => '/faq'],
        ['libelle' => 'Contact', 'url' => '/contact'],
    ];
@endphp

<a href="#contenu" class="sr-only focus:not-sr-only focus:absolute focus:left-4 focus:top-4 focus:z-50 focus:rounded focus:bg-white focus:px-3 focus:py-2">Aller au contenu</a>

<header class="sticky top-0 z-40 border-b border-line bg-white/95 backdrop-blur-sm">
    <div class="filet-marque h-1" aria-hidden="true"></div>
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-[var(--spacing-page)] py-2.5">
        <a href="/" class="flex min-w-0 flex-1 items-center gap-2.5 text-sm font-bold leading-tight text-brand-900 no-underline sm:flex-none sm:text-lg">
            {{-- Logo optimisé (19 Ko) ; l'image enregistrée dans « Textes du site » a priorité si elle existe. --}}
            <img src="{{ image_optimisee('logo', 120) ?? asset('images/logo-kds.webp') }}" alt="" width="40" height="44" decoding="async" class="h-10 w-auto shrink-0">
            <span class="min-w-0">Koubra Digital Service</span>
        </a>

        <nav aria-label="Navigation principale" class="hidden items-center gap-6 lg:flex">
            @foreach ($navigation as $lien)
                @php $actif = request()->is(ltrim($lien['url'], '/').'*'); @endphp
                <a href="{{ $lien['url'] }}" @if ($actif) aria-current="page" @endif
                   class="border-b-2 pb-0.5 text-sm font-medium no-underline transition-colors {{ $actif ? 'border-brand-700 text-brand-900' : 'border-transparent text-ink hover:border-brand-600 hover:text-brand-700' }}">{{ $lien['libelle'] }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <a href="/commander" class="btn-principal !min-h-10 !px-3 !py-1.5 text-sm">Commander</a>
            <button type="button" class="btn-secondaire lg:hidden" data-menu-bouton aria-expanded="false" aria-controls="menu-mobile">
                Menu
            </button>
        </div>
    </div>

    <nav id="menu-mobile" aria-label="Menu mobile" data-menu hidden class="border-t border-line px-[var(--spacing-page)] py-3 lg:hidden">
        <ul class="flex flex-col gap-1">
            @foreach ($navigation as $lien)
                <li><a href="{{ $lien['url'] }}" class="block min-h-11 py-2 text-ink no-underline">{{ $lien['libelle'] }}</a></li>
            @endforeach
            <li class="pt-2"><a href="/commander" class="btn-principal w-full">Commander</a></li>
        </ul>
    </nav>
</header>

<main id="contenu" class="apparition flex-1">
    @yield('contenu')
</main>

<footer class="mt-auto bg-brand-900 text-brand-100">
    <div class="filet-marque h-1" aria-hidden="true"></div>
    <div class="mx-auto grid max-w-6xl gap-6 px-[var(--spacing-page)] py-7 text-sm md:grid-cols-3 md:gap-8">
        <div>
            <p class="text-base font-bold text-white">Koubra Digital Service</p>
            @if ($slogan)
                <p class="mt-2 text-brand-100">{{ $slogan }}</p>
            @endif
        </div>

        <div>
            <p class="font-semibold text-white">Contact</p>
            <ul class="mt-3 space-y-2">
                @if ($whatsappNumero)
                    <li><a href="{{ $whatsappLien }}" class="text-white underline-offset-4 hover:underline">WhatsApp : {{ $whatsappNumero }}</a></li>
                @endif
                @if ($emailPublic)
                    <li><a href="mailto:{{ $emailPublic }}" class="break-all text-white underline-offset-4 hover:underline">{{ $emailPublic }}</a></li>
                @endif
                @if ($horaires)
                    <li>{{ $horaires }}</li>
                @endif
            </ul>
        </div>

        <div>
            <p class="font-semibold text-white">Informations légales</p>
            <ul class="mt-3 space-y-2">
                <li><a href="/mentions-legales" class="text-white underline-offset-4 hover:underline">Mentions légales</a></li>
                <li><a href="/confidentialite" class="text-white underline-offset-4 hover:underline">Politique de confidentialité</a></li>
                <li><a href="/conditions" class="text-white underline-offset-4 hover:underline">Conditions de service</a></li>
            </ul>
        </div>
    </div>
    <div class="flex flex-col items-center justify-between gap-2 border-t border-brand-700 px-[var(--spacing-page)] py-3 text-xs text-brand-100 sm:flex-row">
        <p>© {{ now()->format('Y') }} Koubra Digital Service · en cours de formalisation</p>
        {{-- Accès discret à l'administration : pas dans la navigation visible par les clients. --}}
        <a href="/admin" class="text-brand-100/70 underline-offset-4 hover:text-white hover:underline">Espace administration</a>
    </div>
</footer>
</body>
</html>
