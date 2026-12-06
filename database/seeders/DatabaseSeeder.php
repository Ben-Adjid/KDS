<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

// Données de départ de la version 1. Aucune donnée réelle de client ; aucun compte administrateur
// n'est créé ici : utiliser la commande « php artisan kds:creer-administratrice ».
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            ServicesSeeder::class,
            ParametresSeeder::class,
            ContenusSeeder::class,
        ]);
    }
}
