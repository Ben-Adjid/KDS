<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

// Promotion réglée par la fondatrice : pourcentage ou prix fixe, sur un service ou sur tout le catalogue.
class Promotion extends Model
{
    use Journalise, SoftDeletes;

    public const POURCENTAGE = 'pourcentage';

    public const PRIX_FIXE = 'prix_fixe';

    protected $fillable = ['nom', 'type', 'valeur', 'service_id', 'debut', 'fin', 'actif'];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
            'debut' => 'date',
            'fin' => 'date',
            'valeur' => 'integer',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Promotion $promotion) {
            if ($promotion->type === self::POURCENTAGE && ($promotion->valeur < 1 || $promotion->valeur > 100)) {
                throw ValidationException::withMessages([
                    'valeur' => 'Un pourcentage doit être compris entre 1 et 100.',
                ]);
            }

            if ($promotion->debut && $promotion->fin && $promotion->fin->lt($promotion->debut)) {
                throw ValidationException::withMessages([
                    'fin' => 'La date de fin doit être après la date de début.',
                ]);
            }
        });
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    // Promotions actives à une date donnée (aujourd'hui par défaut).
    public function scopeEnCours(Builder $query, ?Carbon $date = null): Builder
    {
        $date ??= now();

        return $query->where('actif', true)
            ->where(fn (Builder $q) => $q->whereNull('debut')->orWhere('debut', '<=', $date))
            ->where(fn (Builder $q) => $q->whereNull('fin')->orWhere('fin', '>=', $date));
    }

    // Prix après réduction, jamais négatif.
    public function appliquerA(int $prix): int
    {
        if ($this->type === self::POURCENTAGE) {
            return (int) round($prix * (100 - $this->valeur) / 100);
        }

        return max(0, min($this->valeur, $prix));
    }

    public function libelle(): string
    {
        return $this->type === self::POURCENTAGE
            ? "-{$this->valeur} %"
            : 'Prix fixe '.number_format($this->valeur, 0, ',', ' ').' FCFA';
    }
}
