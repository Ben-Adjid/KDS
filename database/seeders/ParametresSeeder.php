<?php

namespace Database\Seeders;

use App\Models\Parametre;
use Illuminate\Database\Seeder;

// Coordonnées et réglages (cahier §4.2, §5.10, §9 Paramètres).
// Les valeurs marquées « à confirmer » sont provisoires.
class ParametresSeeder extends Seeder
{
    public function run(): void
    {
        $parametres = [
            'nom_entreprise' => 'Koubra Digital Service',
            'slogan' => 'Votre avenir professionnel commence ici.',
            'statut_entreprise' => 'en cours de formalisation',
            'whatsapp_numero' => '+23586217690',          // Q-40 : à confirmer
            'email_public' => 'koubradigitalservice@gmail.com',
            'email_notification' => 'koubradigitalservice@gmail.com',
            'horaires' => 'Lundi à samedi, horaires précis à confirmer',   // Q-16
            'fuseau' => 'Africa/Ndjamena',
        ];

        foreach ($parametres as $cle => $valeur) {
            Parametre::updateOrCreate(['cle' => $cle], ['valeur' => $valeur]);
        }

        // Règles de suivi : réglées par la fondatrice, sans écraser une valeur déjà modifiée.
        Parametre::firstOrCreate(['cle' => 'fenetre_signalement_heures'], ['valeur' => '48']);
        Parametre::firstOrCreate(['cle' => 'conservation_fichier_mois'], ['valeur' => '12']);
        Parametre::firstOrCreate(['cle' => 'delai_reponse_texte'], ['valeur' => '48 heures ouvrées']);

        // Images : créées vides, sans écraser une image déjà téléversée.
        foreach (['logo', 'photo_fondatrice'] as $cle) {
            Parametre::firstOrCreate(['cle' => $cle], ['valeur' => null]);
        }
    }
}
