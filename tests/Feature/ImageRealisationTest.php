<?php

namespace Tests\Feature;

use App\Models\Realisation;
use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ImageRealisationTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_image_d_une_realisation_publiee_s_affiche_sur_le_site(): void
    {
        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');
        Storage::disk('public')->put('realisations/cv-anonyme.jpg', 'jpeg');

        Realisation::create([
            'titre' => 'CV anonymisé',
            'type' => 'cv',
            'service_id' => Service::where('slug', 'cv-professionnel')->firstOrFail()->id,
            'image_path' => 'realisations/cv-anonyme.jpg',
            'anonymisee' => true,
            'accord_at' => now(),
            'publiee' => true,
        ]);

        $this->get('/realisations')->assertOk()->assertSee('realisations/cv-anonyme.jpg', false);
        $this->get('/')->assertOk()->assertSee('realisations/cv-anonyme.jpg', false);
    }
}
