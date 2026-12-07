{{-- Pagination simple : précédent / suivant, avec le numéro de page courant. --}}
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pages" class="flex items-center justify-between gap-4">
        @if ($paginator->onFirstPage())
            <span class="inline-flex min-h-11 items-center rounded-md border border-line px-5 py-2.5 font-semibold text-muted">Précédent</span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="btn-secondaire">Précédent</a>
        @endif

        <p class="text-sm font-semibold text-muted" aria-current="page">Page {{ $paginator->currentPage() }}</p>

        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="btn-secondaire">Suivant</a>
        @else
            <span class="inline-flex min-h-11 items-center rounded-md border border-line px-5 py-2.5 font-semibold text-muted">Suivant</span>
        @endif
    </nav>
@endif
