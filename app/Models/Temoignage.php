<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

// Témoignage (§5.6). Publié seulement avec accord écrit (TB-03) ; masquable à tout moment (TB-03, V1-13).
class Temoignage extends Model
{
    use SoftDeletes;

    protected $table = 'temoignages';

    protected $fillable = ['prenom', 'ville', 'type_service', 'texte', 'note', 'accord_at', 'publie'];

    protected function casts(): array
    {
        return [
            'publie' => 'boolean',
            'accord_at' => 'datetime',
        ];
    }

    public function scopePublic(Builder $query): Builder
    {
        return $query->where('publie', true)->whereNotNull('accord_at');
    }
}
