<?php

namespace App\Support;

// Montants en FCFA : entiers, sans décimales, espace fine insécable pour les milliers (cahier §16).
class Montant
{
    public static function fcfa(int $montant): string
    {
        return number_format($montant, 0, ',', "\u{202F}").' FCFA';
    }
}
