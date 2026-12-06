<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Model;

// Textes éditables par clé (cahier §10 Contenu, V1-14).
class Contenu extends Model
{
    use Journalise;

    protected $table = 'contenus';

    protected $fillable = ['cle', 'langue', 'valeur'];

    public static function valeur(string $cle, string $langue = 'fr'): ?string
    {
        return static::query()->where('cle', $cle)->where('langue', $langue)->value('valeur');
    }
}
