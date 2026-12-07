<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Illuminate\Database\Eloquent\Model;

// Paramètres de contact et de notification (V1-15).
class Parametre extends Model
{
    use Journalise;

    protected $table = 'parametres';

    protected $fillable = ['cle', 'valeur'];

    public static function valeur(string $cle, ?string $defaut = null): ?string
    {
        return static::query()->where('cle', $cle)->value('valeur') ?? $defaut;
    }

    // Réglage numérique réglé par la fondatrice, ramené dans les bornes prévues (protège contre une saisie absurde).
    public static function entier(string $cle, int $defaut, int $min, int $max): int
    {
        $valeur = (int) static::valeur($cle, (string) $defaut);

        return max($min, min($max, $valeur));
    }
}
