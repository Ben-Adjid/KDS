<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

// Commande (cahier §10, RM-01, DO-03). Jamais supprimée physiquement (TB-02).
class Commande extends Model
{
    use SoftDeletes;

    public const STATUT_NOUVELLE = 'nouvelle';

    protected $fillable = [
        'numero', 'jeton_demande', 'service_id', 'format', 'description', 'nom', 'telephone',
        'pays', 'email', 'statut', 'a_relancer', 'montant_fcfa', 'consentement_at',
        'date_confirmation', 'date_livraison', 'note_interne', 'anonymisee_at',
    ];

    protected function casts(): array
    {
        return [
            'a_relancer' => 'boolean',
            'consentement_at' => 'datetime',
            'date_confirmation' => 'datetime',
            'date_livraison' => 'datetime',
            'anonymisee_at' => 'datetime',
            'validation_client_at' => 'datetime',
            'validation_vue_at' => 'datetime',
        ];
    }

    // Validations laissées par le client et pas encore ouvertes par l'administration (badge de navigation).
    public function scopeValidationsNonVues(Builder $query): Builder
    {
        return $query->whereNotNull('validation_client_at')->whereNull('validation_vue_at');
    }

    public function lienValidation(): ?string
    {
        return $this->jeton_validation ? url('/validation/'.$this->jeton_validation) : null;
    }

    // Témoignage laissé par le client après cette commande (un seul par commande).
    public function temoignage(): HasOne
    {
        return $this->hasOne(Temoignage::class);
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function corrections(): HasMany
    {
        return $this->hasMany(Correction::class)->oldest('id');
    }

    public function historique(): HasMany
    {
        return $this->hasMany(HistoriqueStatut::class)->oldest('id');
    }

    /**
     * Prochain numéro KDS-AAAA-NNNN (remise à zéro chaque année, jamais réutilisé).
     * À appeler dans une transaction : la ligne du dernier numéro est verrouillée.
     */
    public static function prochainNumero(): string
    {
        $prefixe = 'KDS-'.now()->year.'-';

        $dernier = static::withTrashed()
            ->where('numero', 'like', $prefixe.'%')
            ->lockForUpdate()
            ->orderByDesc('numero')
            ->value('numero');

        $suivant = $dernier ? (int) substr($dernier, strlen($prefixe)) + 1 : 1;

        return $prefixe.str_pad((string) $suivant, 4, '0', STR_PAD_LEFT);
    }
}
