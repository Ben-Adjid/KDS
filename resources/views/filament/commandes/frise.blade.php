@php
    $commande = $entry->getRecord();
    $etapes = [
        ['libelle' => 'Reçue', 'rang' => 1],
        ['libelle' => 'En cours', 'rang' => 2],
        ['libelle' => 'À valider', 'rang' => 3],
        ['libelle' => 'Validée', 'rang' => 4],
        ['libelle' => 'Archivée', 'rang' => 5],
    ];
    $rangActuel = match ($commande->statut) {
        \App\Support\StatutCommande::NOUVELLE => 1,
        \App\Support\StatutCommande::EN_VERIFICATION, \App\Support\StatutCommande::EN_TRAITEMENT => 2,
        \App\Support\StatutCommande::EN_VALIDATION => 3,
        \App\Support\StatutCommande::LIVREE => 4,
        \App\Support\StatutCommande::CLOTUREE => 5,
        default => 0,
    };
@endphp

<div class="w-full">
    @if ($rangActuel === 0)
        <p class="text-sm font-semibold text-danger-600">Commande annulée : aucune étape en cours.</p>
    @else
        <ol class="grid grid-cols-5 gap-2" aria-label="Étapes de la commande">
            @foreach ($etapes as $etape)
                @php
                    $fait = $etape['rang'] < $rangActuel;
                    $courante = $etape['rang'] === $rangActuel;
                @endphp
                <li class="flex flex-col items-center gap-2 text-center">
                    <span class="flex h-9 w-9 items-center justify-center rounded-full text-sm font-bold
                        {{ $fait ? 'bg-primary-600 text-white' : '' }}
                        {{ $courante ? 'bg-primary-600 text-white ring-4 ring-primary-600/20' : '' }}
                        {{ ! $fait && ! $courante ? 'border border-gray-300 text-gray-500 dark:border-white/20 dark:text-gray-400' : '' }}"
                        @if ($courante) aria-current="step" @endif>
                        {{ $fait ? '✓' : $etape['rang'] }}
                    </span>
                    <span class="text-xs font-semibold {{ $courante ? 'text-primary-700 dark:text-primary-400' : 'text-gray-600 dark:text-gray-300' }}">{{ $etape['libelle'] }}</span>
                </li>
            @endforeach
        </ol>
    @endif
</div>
