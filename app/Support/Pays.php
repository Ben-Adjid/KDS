<?php

namespace App\Support;

// Liste de pays du formulaire (Q-38 : liste courte provisoire, Tchad en premier, cahier §7.1).
// Le code ISO 2 lettres est stocké ; le libellé sert à l'affichage.
class Pays
{
    public static function liste(): array
    {
        return [
            'TD' => 'Tchad',
            'CM' => 'Cameroun',
            'CF' => 'République centrafricaine',
            'NE' => 'Niger',
            'NG' => 'Nigeria',
            'GA' => 'Gabon',
            'CG' => 'Congo',
            'CD' => 'République démocratique du Congo',
            'SD' => 'Soudan',
            'LY' => 'Libye',
            'FR' => 'France',
            'BE' => 'Belgique',
            'CA' => 'Canada',
            'US' => 'États-Unis',
        ];
    }
}
