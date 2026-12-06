<?php

namespace Tests\Feature;

use App\Models\Service;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Phase 5 : référencement et partage (cahier §16 ; V1-22 ; T-11 partiel).
class SeoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_chaque_page_publique_declare_une_adresse_canonique_et_les_balises_open_graph(): void
    {
        foreach (['/', '/services', '/services/cv-professionnel', '/tarifs'] as $page) {
            $this->get($page)
                ->assertSee('<link rel="canonical"', false)
                ->assertSee('property="og:title"', false)
                ->assertSee('property="og:description"', false)
                ->assertSee('property="og:image:width" content="1200"', false)
                ->assertSee('property="og:image:height" content="630"', false)
                ->assertSee('images/og-accueil.png', false);
        }
    }

    public function test_l_image_de_partage_fait_1200_sur_630_pixels(): void
    {
        $taille = getimagesize(public_path('images/og-accueil.png'));

        $this->assertSame([1200, 630], [$taille[0], $taille[1]]);
    }

    public function test_la_fiche_service_contient_des_donnees_structurees_avec_le_prix(): void
    {
        $html = $this->get('/services/cv-professionnel')->assertOk()->getContent();

        preg_match_all('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $blocs);

        $donnees = array_map(fn (string $bloc) => json_decode($bloc, true, 512, JSON_THROW_ON_ERROR), $blocs[1]);
        $service = collect($donnees)->firstWhere('@type', 'Service');

        $this->assertNotNull($service, 'Bloc Service absent.');
        $this->assertSame('CV professionnel', $service['name']);
        $this->assertSame(4000, $service['offers']['price']);
        $this->assertSame('XOF', $service['offers']['priceCurrency']);
    }

    public function test_la_description_structuree_n_invente_pas_de_texte(): void
    {
        // La description du service est à fournir : le bloc reprend le résumé ou le nom, jamais un texte inventé.
        Service::where('slug', 'cv-professionnel')->update(['description' => null, 'resume' => null]);

        $this->get('/services/cv-professionnel')
            ->assertSee('"description":"CV professionnel"', false);
    }

    public function test_le_plan_du_site_liste_les_pages_et_les_fiches_actives(): void
    {
        Service::where('slug', 'lettre-motivation')->update(['actif' => false]);

        $reponse = $this->get('/sitemap.xml')->assertOk();

        $this->assertStringContainsString('application/xml', $reponse->headers->get('Content-Type'));
        $reponse->assertSee('<loc>'.url('/services/cv-professionnel').'</loc>', false)
            ->assertSee('<loc>'.url('/tarifs').'</loc>', false)
            ->assertDontSee('lettre-motivation')
            ->assertDontSee('/merci')
            ->assertDontSee('/admin');
    }

    public function test_le_fichier_robots_renvoie_vers_le_plan_du_site(): void
    {
        $contenu = file_get_contents(public_path('robots.txt'));

        $this->assertStringContainsString('Sitemap: /sitemap.xml', $contenu);
        $this->assertStringContainsString('Disallow: /admin', $contenu);
    }

    public function test_la_politique_de_confidentialite_couvre_les_points_de_la_section_17(): void
    {
        $this->get('/confidentialite')
            ->assertSee('Anonymisation')
            ->assertSee('Sécurité')
            ->assertSee('Incident de sécurité')
            ->assertSee('mots de passe')
            ->assertSee('HTTPS');
    }
}
