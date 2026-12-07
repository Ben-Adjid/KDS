<?php

namespace Tests\Feature;

use App\Models\Parametre;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Images téléversées (logo, photo) : version WebP allégée, créée une fois puis mise en cache.
class ImageOptimiseeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');
    }

    public function test_une_image_lourde_est_servie_en_webp_plus_petit(): void
    {
        if (! function_exists('imagewebp')) {
            $this->markTestSkipped('GD sans WebP.');
        }

        // JPEG 1200 px de large, bien plus grand que ce que la page affiche.
        $image = imagecreatetruecolor(1200, 1200);
        ob_start();
        imagejpeg($image, null, 95);
        Storage::disk('public')->put('identite/logo-test.jpg', ob_get_clean());

        Parametre::where('cle', 'logo')->update(['valeur' => 'identite/logo-test.jpg']);

        $url = image_optimisee('logo', 120);

        $this->assertStringEndsWith('.webp', $url);

        $fichier = Storage::disk('public')->get(str_replace(Storage::disk('public')->url(''), '', $url));
        [$largeur] = getimagesizefromstring($fichier);
        $this->assertSame(120, $largeur);
        $this->assertLessThan(Storage::disk('public')->size('identite/logo-test.jpg'), strlen($fichier));
    }

    public function test_sans_image_envoyee_la_fonction_ne_renvoie_rien(): void
    {
        $this->assertNull(image_optimisee('photo_fondatrice', 640));
    }
}
