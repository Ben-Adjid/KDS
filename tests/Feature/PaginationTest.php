<?php

namespace Tests\Feature;

use App\Models\Realisation;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Pagination des réalisations publiques (12 par page) et filtre par type côté serveur.
class PaginationTest extends TestCase
{
    use RefreshDatabase;

    private function realisation(string $titre, string $type): void
    {
        Realisation::create([
            'titre' => $titre, 'type' => $type, 'anonymisee' => true,
            'publiee' => true, 'accord_at' => now(), 'ordre' => 0,
        ]);
    }

    public function test_les_realisations_sont_paginees_par_douze(): void
    {
        for ($i = 1; $i <= 13; $i++) {
            $this->realisation("Exemple numéro {$i}", 'cv');
        }

        $this->get('/realisations')
            ->assertOk()
            ->assertSeeHtml('>Exemple numéro 1</p>')
            ->assertDontSeeHtml('>Exemple numéro 13</p>');

        $this->get('/realisations?page=2')->assertOk()->assertSeeHtml('>Exemple numéro 13</p>');
    }

    public function test_le_filtre_par_type_se_fait_cote_serveur(): void
    {
        $this->realisation('Lettre test', 'lettre');
        $this->realisation('CV test', 'cv');

        $this->get('/realisations?type=cv')
            ->assertSee('CV test')
            ->assertDontSee('Lettre test')
            ->assertSee('aria-current="true"', false);
    }

    public function test_un_type_inconnu_affiche_toutes_les_realisations(): void
    {
        $this->realisation('CV test', 'cv');

        $this->get('/realisations?type=inconnu')->assertSee('CV test');
    }
}
