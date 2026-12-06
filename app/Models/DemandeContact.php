<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

// Demande du formulaire de contact (table hors cahier, voir Q-55).
class DemandeContact extends Model
{
    protected $table = 'demandes_contact';

    protected $fillable = ['nom', 'email', 'telephone', 'message', 'consentement_at'];

    protected function casts(): array
    {
        return [
            'consentement_at' => 'datetime',
            'traitee_at' => 'datetime',
            'anonymisee_at' => 'datetime',
        ];
    }

    public function scopeNonTraitees(Builder $query): Builder
    {
        return $query->whereNull('traitee_at');
    }
}
