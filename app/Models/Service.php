<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

// Une offre du catalogue : un service ou un pack (cahier §6).
class Service extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'nom', 'slug', 'description', 'promesse', 'prix_fcfa', 'delai_min_h', 'delai_max_h',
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
}
