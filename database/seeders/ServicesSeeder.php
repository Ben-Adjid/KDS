<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Seeder;

// Six offres du cahier §5.2 et §6 (le pack est l'une des six, Q-24).
// Aucun texte de promesse ni de description n'est inventé : ils restent à fournir par la cliente.
// Les formats (PDF et Word) sont à confirmer par service (valeur par défaut : les deux).
class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        $offres = [
            ['nom' => 'CV professionnel', 'slug' => 'cv-professionnel', 'prix' => 4000, 'corrections' => 1, 'ordre' => 1, 'pack' => false],
            ['nom' => 'Lettre de motivation', 'slug' => 'lettre-motivation', 'prix' => 2000, 'corrections' => 1, 'ordre' => 2, 'pack' => false],
            ['nom' => 'Pack CV et lettre', 'slug' => 'pack-cv-lettre', 'prix' => 5000, 'corrections' => 2, 'ordre' => 3, 'pack' => true],
            ['nom' => "Demande d'emploi ou de stage", 'slug' => 'demande-stage-emploi', 'prix' => 2000, 'corrections' => 1, 'ordre' => 4, 'pack' => false],
            ['nom' => 'Lettre administrative', 'slug' => 'lettre-administrative', 'prix' => 2500, 'corrections' => 1, 'ordre' => 5, 'pack' => false],
            ['nom' => 'Amélioration de CV existant', 'slug' => 'amelioration-cv', 'prix' => 2000, 'corrections' => 1, 'ordre' => 6, 'pack' => false],
        ];

        $services = [];

        foreach ($offres as $offre) {
            $services[$offre['slug']] = Service::updateOrCreate(
                ['slug' => $offre['slug']],
                [
                    'nom' => $offre['nom'],
                    'promesse' => null,            // À FOURNIR
                    'description' => null,         // À FOURNIR
                    'prix_fcfa' => $offre['prix'],
                    'delai_min_h' => 24,           // délai indicatif §5.2
                    'delai_max_h' => 48,
                    'corrections_incluses' => $offre['corrections'],
                    'prix_correction_fcfa' => null, // À confirmer (Q-15)
                    'formats' => ['pdf', 'docx'],
                    'est_pack' => $offre['pack'],
                    'actif' => true,
                    'ordre' => $offre['ordre'],
                ],
            );
        }

        // Composition du pack : CV professionnel + lettre de motivation (RT-02).
        $services['pack-cv-lettre']->composants()->sync([
            $services['cv-professionnel']->id,
            $services['lettre-motivation']->id,
        ]);
    }
}
