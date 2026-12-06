<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

// Historique des statuts (DO-02, TR-02) : ajout seul. Aucune modification ni suppression.
class HistoriqueStatut extends Model
{
    protected $table = 'historique_statuts';

    public const UPDATED_AT = null;

    protected $fillable = ['commande_id', 'ancien_statut', 'nouveau_statut', 'auteur_id', 'motif'];

    protected static function booted(): void
    {
        static::updating(function () {
            throw new LogicException('Historique des statuts : modification interdite.');
        });

        static::deleting(function () {
            throw new LogicException('Historique des statuts : suppression interdite.');
        });
    }

    public function commande(): BelongsTo
    {
        return $this->belongsTo(Commande::class);
    }

    public function auteur(): BelongsTo
    {
        return $this->belongsTo(User::class, 'auteur_id');
    }
}
