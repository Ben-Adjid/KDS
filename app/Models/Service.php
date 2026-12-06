<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

// Une offre du catalogue : un service ou un pack (cahier §6).
class Service extends Model
{
    use Journalise, SoftDeletes;

    protected $fillable = [
        'nom', 'slug', 'description', 'promesse', 'resume', 'prix_fcfa', 'delai_min_h', 'delai_max_h',
        'corrections_incluses', 'prix_correction_fcfa', 'formats', 'est_pack', 'actif', 'ordre',
    ];

    protected function casts(): array
    {
        return [
            'formats' => 'array',
            'est_pack' => 'boolean',
            'actif' => 'boolean',
            'prix_fcfa' => 'integer',
            'prix_correction_fcfa' => 'integer',
        ];
    }

    public function scopeActif(Builder $query): Builder
    {
        return $query->where('actif', true);
    }

    // Services compris dans un pack (RT-02).
    public function composants(): BelongsToMany
    {
        return $this->belongsToMany(self::class, 'pack_service', 'pack_id', 'service_id');
    }

    // Somme des services pris séparément (affichée barrée, seulement pour un pack, RT-02).
    public function prixSepare(): int
    {
        return (int) $this->composants->sum('prix_fcfa');
    }

    // Économie affichée uniquement si elle est positive (RT-02, §5.4).
    public function economie(): int
    {
        if (! $this->est_pack) {
            return 0;
        }

        return max(0, $this->prixSepare() - $this->prix_fcfa);
    }
}
