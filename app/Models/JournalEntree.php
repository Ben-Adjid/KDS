<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

// Journal d'activité (TB-05, V1-17). Ajout seul : aucune modification ni suppression.
class JournalEntree extends Model
{
    protected $table = 'journal';

    public const UPDATED_AT = null;

    protected $fillable = ['auteur_id', 'action', 'cible_type', 'cible_id', 'avant', 'apres'];

    protected function casts(): array
    {
        return [
            'avant' => 'array',
            'apres' => 'array',
            'created_at' => 'datetime',
        ];
    }

    public static function enregistrer(string $action, ?Model $cible = null, ?array $avant = null, ?array $apres = null): self
    {
        return static::create([
            'auteur_id' => auth()->id(),
            'action' => $action,
            'cible_type' => $cible ? class_basename($cible) : null,
            'cible_id' => $cible?->getKey() !== null ? (string) $cible->getKey() : null,
            'avant' => $avant,
            'apres' => $apres,
        ]);
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Le journal est en ajout seul.'));
        static::deleting(fn () => throw new LogicException('Le journal ne peut pas être supprimé.'));
    }
}
