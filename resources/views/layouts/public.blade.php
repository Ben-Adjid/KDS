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

<header class="border-b border-line bg-white">
    <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-[--spacing-page] py-3">
        <a href="/" class="text-base font-bold text-brand-700 no-underline sm:text-lg">Koubra Digital Service</a>

        <nav aria-label="Navigation principale" class="hidden items-center gap-5 lg:flex">
            @foreach ($navigation as $lien)
                <a href="{{ $lien['url'] }}" class="text-ink no-underline hover:text-brand-600">{{ $lien['libelle'] }}</a>
            @endforeach
        </nav>

        <div class="flex items-center gap-2">
            <a href="/commander" class="btn-principal !min-h-10 !px-3 !py-1.5 text-sm">Commander</a>
            <button type="button" class="btn-secondaire lg:hidden" data-menu-bouton aria-expanded="false" aria-controls="menu-mobile">
                Menu
            </button>
        </div>
    </div>

    <nav id="menu-mobile" aria-label="Menu mobile" data-menu hidden class="border-t border-line px-[--spacing-page] py-3 lg:hidden">
        <ul class="flex flex-col gap-1">
            @foreach ($navigation as $lien)
                <li><a href="{{ $lien['url'] }}" class="block min-h-11 py-2 text-ink no-underline">{{ $lien['libelle'] }}</a></li>
            @endforeach
            <li class="pt-2"><a href="/commander" class="btn-principal w-full">Commander</a></li>
        </ul>
    </nav>
</header>

<main id="contenu" class="flex-1">
    @yield('contenu')
</main>

<footer class="mt-16 border-t border-line bg-surface">
    <div class="mx-auto grid max-w-6xl gap-8 px-[--spacing-page] py-10 md:grid-cols-3">
        <div>
            <p class="font-bold text-brand-700">Koubra Digital Service</p>
            @if ($slogan)
                <p class="mt-1 text-muted">{{ $slogan }}</p>
            @endif
        </div>

        <div>
            <p class="font-semibold">Contact</p>
            <ul class="mt-2 space-y-1 text-muted">
                @if ($whatsappNumero)
                    <li><a href="{{ $whatsappLien }}" class="text-brand-700">WhatsApp : {{ $whatsappNumero }}</a></li>
                @endif
                @if ($emailPublic)
                    <li><a href="mailto:{{ $emailPublic }}" class="text-brand-700 break-all">{{ $emailPublic }}</a></li>
                @endif
                @if ($horaires)
                    <li>{{ $horaires }}</li>
                @endif
            </ul>
        </div>

        <div>
            <p class="font-semibold">Informations légales</p>
            <ul class="mt-2 space-y-1">
                <li><a href="/mentions-legales" class="text-brand-700">Mentions légales</a></li>
                <li><a href="/confidentialite" class="text-brand-700">Politique de confidentialité</a></li>
                <li><a href="/conditions" class="text-brand-700">Conditions de service</a></li>
            </ul>
        </div>
    </div>
    <p class="border-t border-line px-[--spacing-page] py-4 text-center text-sm text-muted">
        © {{ now()->format('Y') }} Koubra Digital Service · en cours de formalisation
    </p>
</footer>
</body>
</html>
