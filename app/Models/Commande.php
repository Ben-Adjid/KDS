<?php

namespace App\Models;

use App\Support\StatutCommande;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;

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
            'fichier_envoye_at' => 'datetime',
            'fichier_supprime_at' => 'datetime',
            'signalement_client_at' => 'datetime',
            'signalement_vu_at' => 'datetime',
        ];
    }

    // Validations ou signalements laissés par le client et pas encore ouverts par l'administration (badge).
    public function scopeValidationsNonVues(Builder $query): Builder
    {
        return $query->whereNotNull('validation_client_at')->whereNull('validation_vue_at');
    }

    public function scopeSignalementsNonVus(Builder $query): Builder
    {
        return $query->whereNotNull('signalement_client_at')->whereNull('signalement_vu_at');
    }

    public function scopeATraiterClient(Builder $query): Builder
    {
        return $query->where(fn (Builder $q) => $q->validationsNonVues()->orWhere(fn (Builder $r) => $r->signalementsNonVus()));
    }

    // Le fichier livré est présent sur le disque (pas encore purgé).
    public function fichierDisponible(): bool
    {
        return $this->fichier_chemin !== null && $this->fichier_supprime_at === null;
    }

    // Date à partir de laquelle le fichier sera supprimé (conservation fixée par la fondatrice).
    public function dateSuppressionFichier(): ?Carbon
    {
        if (! $this->fichierDisponible() || ! $this->date_livraison) {
            return null;
        }

        $douzeMois = $this->date_livraison->copy()->addMonths(Parametre::entier('conservation_fichier_mois', 12, 1, 60));

        // Cahier DO-04 et CL-03 : le fichier contient des données personnelles, il est supprimé à l'anonymisation
        // (30 jours après clôture). Sans clôture encore faite, la clôture est estimée à 7 jours après livraison (CL-01).
        $cloture = $this->historique()
            ->where('nouveau_statut', StatutCommande::CLOTUREE)
            ->latest('id')
            ->value('created_at');

        $anonymisation = ($cloture ? Carbon::parse($cloture) : $this->date_livraison->copy()->addDays(7))->addDays(30);

        return $anonymisation->lt($douzeMois) ? $anonymisation : $douzeMois;
    }

    // Fin de la fenêtre pendant laquelle le client peut signaler un problème après validation.
    public function finSignalementApresValidation(): ?Carbon
    {
        return $this->validation_client_at?->copy()->addHours(Parametre::entier('fenetre_signalement_heures', 48, 24, 168));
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
