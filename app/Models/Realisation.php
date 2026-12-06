<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

// Réalisation anonymisée (§5.5). Publiée seulement avec accord écrit (TB-03).
class Realisation extends Model
{
    use SoftDeletes;

    protected $table = 'realisations';

    protected $fillable = [
        'titre', 'type', 'service_id', 'image_path', 'avant_image_path',
        'anonymisee', 'accord_at', 'publiee', 'ordre',
    ];

    protected function casts(): array
    {
        return [
            'anonymisee' => 'boolean',
            'publiee' => 'boolean',
            'accord_at' => 'datetime',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function scopePublique(Builder $query): Builder
    {
        return $query->where('publiee', true)->whereNotNull('accord_at')->where('anonymisee', true);
    }
}
