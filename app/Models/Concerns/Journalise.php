<?php

namespace App\Models\Concerns;

use App\Models\JournalEntree;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Arr;

// Journalise les modifications et suppressions (TB-05, V1-17) sans que chaque écran ait à le faire.
trait Journalise
{
    public static function bootJournalise(): void
    {
        static::updated(function (Model $modele) {
            $modifies = collect($modele->getChanges())
                ->except(array_merge(['updated_at'], $modele->journalExclus()));

            if ($modifies->isEmpty()) {
                return;
            }

            $action = 'modification';

            if ($modifies->has('prix_fcfa')) {
                $action = 'prix_modifie';
            } elseif ($modifies->has('publiee') || $modifies->has('publie')) {
                $action = 'publication_modifiee';
            }

            JournalEntree::enregistrer(
                $action,
                $modele,
                Arr::only($modele->getOriginal(), $modifies->keys()->all()),
                $modifies->all(),
            );
        });

        static::deleted(function (Model $modele) {
            JournalEntree::enregistrer('suppression', $modele, Arr::except($modele->getAttributes(), $modele->journalExclus()), null);
        });
    }

    protected function journalExclus(): array
    {
        return ['password', 'remember_token'];
    }
}
