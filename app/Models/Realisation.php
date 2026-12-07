<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\ValidationException;

// Réalisation anonymisée (§5.5). Publiée seulement avec accord écrit (TB-03).
class Realisation extends Model
{
    use Journalise, SoftDeletes;

    protected static function booted(): void
    {
        // TB-03 : publication refusée sans accord écrit et anonymisation confirmée (côté serveur).
        static::saving(function (Realisation $realisation) {
            if ($realisation->publiee && (! $realisation->accord_at || ! $realisation->anonymisee)) {
                throw ValidationException::withMessages([
                    'publiee' => 'Publication impossible : accord écrit et anonymisation doivent être confirmés.',
                ]);
            }
        });
    }

    protected $table = 'realisations';

    protected $fillable = [
        'titre', 'type', 'service_id', 'image_path', 'avant_image_path', 'document_path',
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
