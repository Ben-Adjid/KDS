{{-- En-tête commun des pages intérieures : surtitre facultatif, titre principal, chapeau facultatif. --}}
@props(['titre', 'surtitre' => null, 'chapeau' => null])

<header class="border-b border-line bg-gradient-to-b from-brand-50 to-white">
    <div class="apparition mx-auto max-w-6xl px-[var(--spacing-page)] py-12 sm:py-14">
        @if ($surtitre)
            <p class="text-sm font-semibold uppercase tracking-wide text-brand-600">{{ $surtitre }}</p>
        @endif
        <h1 class="text-3xl font-bold leading-tight tracking-tight text-brand-900 sm:text-4xl">{{ $titre }}</h1>
        @if ($chapeau)
            <p class="mt-3 max-w-2xl text-lg text-muted">{{ $chapeau }}</p>
        @endif
    </div>
</header>
