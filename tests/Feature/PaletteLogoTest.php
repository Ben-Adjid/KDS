<?php

namespace Tests\Feature;

use App\Models\Parametre;
use App\Support\PaletteLogo;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaletteLogoTest extends TestCase
{
    use RefreshDatabase;

    public function test_sans_logo_televerse_la_palette_d_origine_est_utilisee(): void
    {
        Storage::fake('public');

        // Le logo fourni avec le projet sert de repli : on vérifie une palette complète et valide.
        $this->assertMatchesRegularExpression('/^#[0-9a-f]{6}$/', PaletteLogo::ramp()[600]);
        $this->assertSame([50, 100, 200, 300, 400, 500, 600, 700, 800, 900, 950], array_keys(PaletteLogo::ramp()));
    }

    public function test_la_couleur_de_marque_suit_le_logo_televerse(): void
    {
        Storage::fake('public');

        // Logo entièrement rouge : la couleur de marque doit être ce rouge.
        $image = imagecreatetruecolor(60, 60);
        imagefill($image, 0, 0, imagecolorallocate($image, 200, 30, 30));
        ob_start();
        imagepng($image);
        $octets = (string) ob_get_clean();

        Storage::disk('public')->put('identite/logo-rouge.png', $octets);
        Parametre::updateOrCreate(['cle' => 'logo'], ['valeur' => 'identite/logo-rouge.png']);

        $this->assertSame('#c81e1e', PaletteLogo::ramp()[600]);
        $this->assertStringContainsString('--color-brand-700:#c81e1e', PaletteLogo::styleCss());
    }

    public function test_un_nouveau_logo_remplace_la_couleur_de_marque(): void
    {
        Storage::fake('public');

        $this->televerserLogo('identite/logo-rouge.png', [200, 30, 30]);
        $this->assertSame('#c81e1e', PaletteLogo::ramp()[600]);

        // Nouveau logo bleu, avec un nouveau nom de fichier comme le fait Filament à chaque téléversement.
        $this->televerserLogo('identite/logo-bleu.png', [30, 90, 200]);
        $this->assertSame('#1e5ac8', PaletteLogo::ramp()[600]);
    }

    private function televerserLogo(string $chemin, array $rgb): void
    {
        $image = imagecreatetruecolor(60, 60);
        imagefill($image, 0, 0, imagecolorallocate($image, ...$rgb));
        ob_start();
        imagepng($image);
        Storage::disk('public')->put($chemin, (string) ob_get_clean());

        Parametre::updateOrCreate(['cle' => 'logo'], ['valeur' => $chemin]);
    }
}
