<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Validation\ValidationException;

// Témoignage (§5.6). Publié seulement avec accord écrit (TB-03) ; masquable à tout moment (TB-03, V1-13).
class Temoignage extends Model
{
    use Journalise, SoftDeletes;

    protected static function booted(): void
    {
        // TB-03 : aucune publication sans accord écrit.
        static::saving(function (Temoignage $temoignage) {
            if ($temoignage->publie && ! $temoignage->accord_at) {
                throw ValidationException::withMessages([
                    'publie' => 'Publication impossible sans accord écrit.',
                ]);
            }
        });
    }

    protected $table = 'temoignages';

    protected $fillable = ['prenom', 'ville', 'type_service', 'texte', 'note', 'accord_at', 'publie', 'commande_id'];

    protected function casts(): array
    {
        return [
            'publie' => 'boolean',
            'accord_at' => 'datetime',
        ];
    }

    // Libellés des services, tels qu'affichés sur le site (valeurs enregistrées : cv, lettre, …).
    public const SERVICES = [
        'cv' => 'CV',
        'lettre' => 'Lettre de motivation',
        'stage_emploi' => 'Demande d\'emploi ou de stage',
        'administrative' => 'Lettre administrative',
        'amelioration' => 'Amélioration de CV',
    ];

    public function libelleService(): ?string
    {
        return self::SERVICES[$this->type_service] ?? null;
    }

    public function scopePublic(Builder $query): Builder
    {
        return $query->where('publie', true)->whereNotNull('accord_at');
    }
}
