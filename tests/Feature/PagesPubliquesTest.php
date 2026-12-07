<?php

namespace Tests\Feature;

use App\Models\Realisation;
use App\Models\Service;
use App\Models\Temoignage;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

// Phase 2 : pages publiques (cahier §5 ; V1-01, V1-12, V1-13, V1-21, V1-22 partiel, T-01, T-10).
class PagesPubliquesTest extends TestCase
{
    use RefreshDatabase;

    private const PAGES = [
        '/', '/services', '/services/cv-professionnel', '/services/lettre-motivation',
        '/services/pack-cv-lettre', '/services/demande-stage-emploi', '/services/lettre-administrative',
        '/services/amelioration-cv', '/tarifs', '/realisations', '/temoignages', '/faq', '/a-propos',
        '/contact', '/mentions-legales', '/confidentialite', '/conditions',
    ];

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    public function test_toutes_les_pages_publiques_repondent(): void
    {
        foreach (self::PAGES as $page) {
            $this->get($page)->assertOk();
        }
    }

    public function test_chaque_page_a_un_titre_et_une_description_propres(): void
    {
        $titres = [];

        foreach (self::PAGES as $page) {
            $html = $this->get($page)->assertOk()->getContent();

            $this->assertMatchesRegularExpression('/<title>[^<]+<\/title>/', $html, $page);
            $this->assertMatchesRegularExpression('/<meta name="description" content="[^"]+"/', $html, $page);

            preg_match('/<title>([^<]+)<\/title>/', $html, $correspondance);
            $titres[] = $correspondance[1];
        }

        $this->assertCount(count($titres), array_unique($titres), 'Deux pages ont le même titre.');
    }

    public function test_la_fiche_service_propose_un_retour_vers_les_services(): void
    {
        $service = Service::where('actif', true)->firstOrFail();

        $this->get('/services/'.$service->slug)
            ->assertOk()
            ->assertSee('Retour aux services')
            ->assertSee('href="'.route('services').'"', false);
    }

    public function test_un_exemple_pdf_n_est_visible_que_si_la_realisation_est_publiee(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('realisations/documents/exemple.pdf', '%PDF-1.4');
        $service = Service::where('slug', 'cv-professionnel')->firstOrFail();

        $publiee = Realisation::create([
            'titre' => 'Exemple publié',
            'type' => 'cv',
            'service_id' => $service->id,
            'anonymisee' => true,
            'accord_at' => now(),
            'publiee' => true,
            'document_path' => 'realisations/documents/exemple.pdf',
        ]);

        $this->get('/realisations')->assertOk()->assertSee("Télécharger l'exemple (PDF)", false);

        $publiee->update(['publiee' => false]);

        $this->get('/realisations')->assertOk()->assertDontSee('realisations/documents/exemple.pdf', false);
    }

    public function test_les_prix_viennent_de_la_base(): void
    {
        Service::where('slug', 'cv-professionnel')->update(['prix_fcfa' => 4500]);

        $this->get('/tarifs')->assertSee("4\u{202F}500 FCFA");
        $this->get('/')->assertSee("4\u{202F}500 FCFA");
        $this->get('/services')->assertSee("4\u{202F}500 FCFA");
    }

    public function test_les_six_services_sont_listes_avec_leur_detail(): void
    {
        $this->get('/services')
            ->assertSee('CV professionnel')
            ->assertSee('Lettre administrative')
            ->assertSee('Délai indicatif de 24 à 48 heures');

        foreach (['cv-professionnel', 'lettre-motivation', 'pack-cv-lettre', 'demande-stage-emploi', 'lettre-administrative', 'amelioration-cv'] as $slug) {
            $this->get("/services/{$slug}")->assertOk()->assertSee('Exemple fictif')->assertSee('Ce qui est inclus');
        }
    }

    public function test_un_service_inactif_ou_inconnu_renvoie_404(): void
    {
        Service::where('slug', 'lettre-motivation')->update(['actif' => false]);

        $this->get('/services/lettre-motivation')->assertNotFound();
        $this->get('/services/inconnu')->assertNotFound();
        $this->get('/services')->assertDontSee('Lettre de motivation');
    }

    public function test_le_pack_affiche_son_economie_seulement_si_elle_est_positive(): void
    {
        // 4 000 + 2 000 - 5 000 = 1 000 d'économie.
        $this->get('/tarifs')->assertSee("économie de 1\u{202F}000 FCFA");

        Service::where('slug', 'pack-cv-lettre')->update(['prix_fcfa' => 7000]);

        $this->get('/tarifs')->assertDontSee('économie de');
    }

    public function test_une_donnee_manquante_affiche_a_fournir(): void
    {
        $this->get('/services/cv-professionnel')->assertSee('À FOURNIR');
        $this->get('/a-propos')->assertSee('PHOTO : À FOURNIR');
    }

    public function test_realisations_etat_vide_sans_faux_contenu(): void
    {
        $this->get('/realisations')
            ->assertSee('Des exemples arrivent bientôt.')
            ->assertSee('Exemple fictif');
    }

    public function test_une_realisation_non_publiee_ou_sans_accord_reste_masquee(): void
    {
        // Données invalides insérées directement : le modèle refuse désormais cette publication (TB-03).
        DB::table('realisations')->insert([
            'titre' => 'Sans accord', 'type' => 'cv', 'anonymisee' => true, 'publiee' => true, 'accord_at' => null,
            'ordre' => 0, 'created_at' => now(), 'updated_at' => now(),
        ]);
        Realisation::create(['titre' => 'Non publiee', 'type' => 'cv', 'anonymisee' => true, 'publiee' => false, 'accord_at' => now()]);

        $this->get('/realisations')->assertDontSee('Sans accord')->assertDontSee('Non publiee')->assertSee('Des exemples arrivent bientôt.');
        $this->get('/')->assertDontSee('Voir toutes les réalisations');
    }

    public function test_une_realisation_publiee_avec_accord_apparait(): void
    {
        Realisation::create([
            'titre' => 'CV anonymisé de test', 'type' => 'cv', 'anonymisee' => true,
            'publiee' => true, 'accord_at' => now(),
        ]);

        $this->get('/realisations')->assertSee('CV anonymisé de test')->assertDontSee('Des exemples arrivent bientôt.');
        $this->get('/')->assertSee('Voir toutes les réalisations')->assertSee('CV anonymisé de test');
    }

    public function test_temoignages_etat_vide_sans_faux_avis(): void
    {
        $this->get('/temoignages')->assertSee('Témoignages bientôt disponibles.');

        Temoignage::create(['prenom' => 'Brouillon', 'texte' => 'Texte non validé.', 'publie' => false]);
        // Donnée invalide insérée directement : le modèle refuse désormais cette publication (TB-03).
        DB::table('temoignages')->insert([
            'prenom' => 'Sans accord', 'texte' => 'Texte sans accord.', 'publie' => true, 'accord_at' => null,
            'created_at' => now(), 'updated_at' => now(),
        ]);

        $this->get('/temoignages')->assertDontSee('Brouillon')->assertDontSee('Sans accord');
        $this->get('/')->assertDontSee('Texte non validé.');
    }

    public function test_un_temoignage_masque_disparait_immediatement(): void
    {
        $temoignage = Temoignage::create([
            'prenom' => 'Aminata', 'ville' => 'N\'Djamena', 'texte' => 'Témoignage de test.',
            'publie' => true, 'accord_at' => now(),
        ]);

        $this->get('/temoignages')->assertSee('Témoignage de test.');

        $temoignage->update(['publie' => false]);

        $this->get('/temoignages')->assertDontSee('Témoignage de test.');
    }

    public function test_la_faq_contient_les_neuf_questions_du_cahier(): void
    {
        $html = $this->get('/faq')->assertOk()->getContent();

        $this->assertSame(9, substr_count($html, '<details'));
        $this->get('/faq')->assertSee('Acceptez-vous Airtel Money ?')->assertSee('À FOURNIR');
    }

    public function test_a_propos_mentionne_le_statut_sans_le_mot_virtuelle(): void
    {
        $this->get('/a-propos')
            ->assertSee('en cours de formalisation')
            ->assertDontSee('virtuelle')
            ->assertDontSee('Virtuelle');
    }

    public function test_les_pages_legales_sont_marquees_a_valider(): void
    {
        foreach (['/mentions-legales', '/confidentialite', '/conditions'] as $page) {
            $this->get($page)->assertSee('Texte provisoire : à valider par la cliente.');
        }

        $this->get('/mentions-legales')->assertSee('Responsable de publication')->assertSee('À FOURNIR');
        $this->get('/confidentialite')->assertSee('Durée de conservation')->assertSee('30 jours');
    }

    public function test_la_page_404_propose_deux_actions_sans_information_technique(): void
    {
        $this->get('/une-adresse-inconnue')
            ->assertNotFound()
            ->assertSee("Cette page n'existe pas.", false)
            ->assertSee("Retour à l'accueil", false)
            ->assertSee('Commander')
            ->assertDontSee('Symfony')
            ->assertDontSee('Stack trace');
    }

    public function test_le_site_ne_contient_pas_de_cookie_publicitaire_ni_de_script_tiers(): void
    {
        $html = $this->get('/')->getContent();

        $this->assertStringNotContainsString('googletagmanager', $html);
        $this->assertStringNotContainsString('facebook.net', $html);
    }
}
