<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

// Demande de correction enregistrée dans la commande (CO-02, CO-03).
class Correction extends Model
{
    protected $table = 'corrections';

    protected $fillable = ['commande_id', 'description', 'date_demande', 'incluse', 'statut', 'date_traitement'];

    protected function casts(): array
    {
        return [
            'date_demande' => 'datetime',
            'date_traitement' => 'datetime',
            'incluse' => 'boolean',
        ];
    }

    public function commande(): BelongsTo
    {
        return $this->belongsTo(Commande::class);
    }
}
