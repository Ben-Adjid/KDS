{{--
    Pagination des tableaux de l'administration : Précédent / Suivant et numéros de page
    toujours visibles (désactivés quand ils ne mènent nulle part), sélecteur « par page ».
    Copie de la vue Filament, adaptée pour rester lisible même sur une seule page.
--}}
@props([
    'currentPageOptionProperty' => 'tableRecordsPerPage',
    'extremeLinks' => false,
    'paginator',
    'pageOptions' => [],
    'loadingTargets' => [],
])

@php
    use Filament\Support\Icons\Heroicon;
    use Filament\Support\View\SupportIconAlias;
    use Illuminate\Contracts\Pagination\CursorPaginator;
    use Illuminate\Pagination\LengthAwarePaginator;
    use Illuminate\Support\Number;

    $isRtl = __('filament-panels::layout.direction') === 'rtl';
    $isSimple = ! $paginator instanceof LengthAwarePaginator;
    $loadingTargets = array_unique([...$loadingTargets, 'previousPage', 'gotoPage', 'setPage', 'nextPage', 'paginators', $currentPageOptionProperty]);
    $wireLoadingTargets = implode(',', $loadingTargets);
    $premiere = $paginator->onFirstPage();
    $derniere = ! $paginator->hasMorePages();
@endphp

<nav
    aria-label="{{ __('filament::components/pagination.label') }}"
    {{
        $attributes->class([
            'fi-pagination',
            'fi-simple' => $isSimple,
        ])
    }}
>
    @if (! $isSimple)
        <span class="fi-pagination-overview">
            {{
                trans_choice(
                    'filament::components/pagination.overview',
                    $paginator->total(),
                    [
                        'first' => Number::format($paginator->firstItem() ?? 0),
                        'last' => Number::format($paginator->lastItem() ?? 0),
                        'total' => Number::format($paginator->total()),
                    ],
                )
            }}
        </span>
    @endif

    <div class="fi-pagination-navigation">
        @php
            if ($paginator instanceof CursorPaginator) {
                $actionPrecedent = $premiere ? '' : "setPage('{$paginator->previousCursor()?->encode()}', '{$paginator->getCursorName()}')";
                $actionSuivant = $derniere ? '' : "setPage('{$paginator->nextCursor()?->encode()}', '{$paginator->getCursorName()}')";
            } else {
                $actionPrecedent = "previousPage('{$paginator->getPageName()}')";
                $actionSuivant = "nextPage('{$paginator->getPageName()}')";
            }
        @endphp

        <x-filament::button
            color="gray"
            rel="prev"
            :disabled="$premiere"
            :wire:click="$actionPrecedent"
            :wire:key="$this->getId() . '.pagination.previous'"
            :wire:target="$wireLoadingTargets"
            class="fi-pagination-previous-btn"
        >
            {{ __('filament::components/pagination.actions.previous.label') }}
        </x-filament::button>

        @if (! $isSimple && $paginator->hasPages())
            <ol class="fi-pagination-items">
                @foreach ($paginator->render()->offsetGet('elements') as $element)
                    @if (is_string($element))
                        <x-filament::pagination.item disabled :label="$element" />
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            <x-filament::pagination.item
                                :active="$page === $paginator->currentPage()"
                                :aria-label="trans_choice('filament::components/pagination.actions.go_to_page.label', $page, ['page' => Number::format($page)])"
                                :label="$page"
                                :loading-targets="$loadingTargets"
                                :wire:click="'gotoPage(' . $page . ', \'' . $paginator->getPageName() . '\')'"
                                :wire:key="$this->getId() . '.pagination.' . $paginator->getPageName() . '.' . $page"
                            />
                        @endforeach
                    @endif
                @endforeach
            </ol>
        @elseif (! $isSimple)
            <ol class="fi-pagination-items">
                <x-filament::pagination.item
                    :active="true"
                    :aria-label="trans_choice('filament::components/pagination.actions.go_to_page.label', 1, ['page' => 1])"
                    :label="1"
                    :loading-targets="$loadingTargets"
                    :wire:click="'gotoPage(1, \'' . $paginator->getPageName() . '\')'"
                    :wire:key="$this->getId() . '.pagination.' . $paginator->getPageName() . '.1'"
                />
            </ol>
        @endif

        <x-filament::button
            color="gray"
            rel="next"
            :disabled="$derniere"
            :wire:click="$actionSuivant"
            :wire:key="$this->getId() . '.pagination.next'"
            :wire:target="$wireLoadingTargets"
            class="fi-pagination-next-btn"
        >
            {{ __('filament::components/pagination.actions.next.label') }}
        </x-filament::button>
    </div>

    @if (count($pageOptions) > 1)
        <div class="fi-pagination-records-per-page-select-ctn">
            <label class="fi-pagination-records-per-page-select">
                <x-filament::input.wrapper
                    :prefix="__('filament::components/pagination.fields.records_per_page.label')"
                >
                    <x-filament::input.select
                        :wire:model.live="$currentPageOptionProperty"
                    >
                        @foreach ($pageOptions as $option)
                            <option value="{{ $option }}">
                                {{ $option === 'all' ? __('filament::components/pagination.fields.records_per_page.options.all') : $option }}
                            </option>
                        @endforeach
                    </x-filament::input.select>
                </x-filament::input.wrapper>
            </label>
        </div>
    @endif
</nav>
