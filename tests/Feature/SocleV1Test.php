<?php

namespace Tests\Feature;

use App\Filament\Auth\ConnexionAdmin;
use App\Models\JournalEntree;
use App\Models\Parametre;
use App\Models\Service;
use App\Models\User;
use App\Support\Montant;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use LogicException;
use Livewire\Livewire;
use Tests\TestCase;

// Phase 1 : socle, administration vide, seeders (cahier §9, §6, §10 ; T-12, T-13).
class SocleV1Test extends TestCase
{
    use RefreshDatabase;

    private const MOT_DE_PASSE = 'mot-de-passe-test-12';

    private function administratrice(array $attributs = []): User
    {
        return User::create(array_merge([
            'name' => 'Compte de test',
            'email' => 'test@example.test',
            'password' => Hash::make(self::MOT_DE_PASSE),
            'role' => 'administratrice',
            'actif' => true,
        ], $attributs));
    }

    private function tentativeConnexion(string $email, string $motDePasse)
    {
        return Livewire::test(ConnexionAdmin::class)
            ->set('data.email', $email)
            ->set('data.password', $motDePasse)
            ->call('authenticate');
    }

    // T-12 : accès à l'administration sans connexion.
    public function test_admin_sans_connexion_redirige_vers_la_connexion(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_la_page_de_connexion_admin_est_accessible(): void
    {
        $this->get('/admin/login')->assertOk()->assertSee('Koubra Digital Service');
    }

    public function test_aucune_inscription_publique(): void
    {
        $this->get('/admin/register')->assertNotFound();
    }

    // T-13 : cinq erreurs, blocage de 15 minutes.
    public function test_compte_bloque_apres_cinq_echecs_pendant_quinze_minutes(): void
    {
        $compte = $this->administratrice();

        for ($i = 0; $i < 5; $i++) {
            $this->tentativeConnexion($compte->email, 'mauvais-mot-de-passe')->assertHasErrors();
        }

        $compte->refresh();
        $this->assertTrue($compte->estBloque());

        // Même le bon mot de passe est refusé pendant le blocage (message de blocage, pas de connexion).
        $this->tentativeConnexion($compte->email, self::MOT_DE_PASSE);
        $this->assertGuest();

        $this->travel(16)->minutes();

        $this->tentativeConnexion($compte->email, self::MOT_DE_PASSE)->assertHasNoErrors();
        $this->assertAuthenticated();
    }

    public function test_une_connexion_reussie_remet_le_compteur_a_zero(): void
    {
        $compte = $this->administratrice();

        for ($i = 0; $i < 3; $i++) {
            $this->tentativeConnexion($compte->email, 'mauvais-mot-de-passe');
        }

        $this->tentativeConnexion($compte->email, self::MOT_DE_PASSE);

        $compte->refresh();
        $this->assertSame(0, $compte->tentatives_echouees);
        $this->assertNotNull($compte->derniere_connexion);
    }

    public function test_compte_desactive_ne_peut_plus_se_connecter(): void
    {
        $compte = $this->administratrice(['actif' => false]);

        $this->tentativeConnexion($compte->email, self::MOT_DE_PASSE)->assertHasErrors();
        $this->assertGuest();
    }

    public function test_les_connexions_sont_journalisees(): void
    {
        $compte = $this->administratrice();

        $this->tentativeConnexion($compte->email, 'mauvais-mot-de-passe');
        $this->tentativeConnexion($compte->email, self::MOT_DE_PASSE);

        $this->assertDatabaseHas('journal', ['action' => 'connexion_echec', 'cible_type' => 'User']);
        $this->assertDatabaseHas('journal', ['action' => 'connexion_reussie', 'cible_type' => 'User']);
    }

    public function test_le_mot_de_passe_est_hache(): void
    {
        $compte = $this->administratrice();

        $this->assertNotSame(self::MOT_DE_PASSE, $compte->password);
        $this->assertTrue(Hash::check(self::MOT_DE_PASSE, $compte->password));
    }

    // Journal : ajout seul (TB-05, V1-17).
    public function test_le_journal_refuse_toute_modification(): void
    {
        $entree = JournalEntree::enregistrer('test');

        $this->expectException(LogicException::class);
        $entree->update(['action' => 'modifie']);
    }

    public function test_le_journal_refuse_toute_suppression(): void
    {
        $entree = JournalEntree::enregistrer('test');

        $this->expectException(LogicException::class);
        $entree->delete();
    }

    // Seeders : six offres, prix du cahier, pack composé (V1-11, RT-02).
    public function test_les_six_offres_sont_chargees_avec_leurs_prix(): void
    {
        $this->seed(DatabaseSeeder::class);

        $prix = Service::orderBy('ordre')->pluck('prix_fcfa', 'slug')->all();

        $this->assertSame([
            'cv-professionnel' => 4000,
            'lettre-motivation' => 2000,
            'pack-cv-lettre' => 5000,
            'demande-stage-emploi' => 2000,
            'lettre-administrative' => 2500,
            'amelioration-cv' => 2000,
        ], $prix);
    }

    public function test_le_pack_regroupe_cv_et_lettre_avec_deux_corrections(): void
    {
        $this->seed(DatabaseSeeder::class);

        $pack = Service::where('slug', 'pack-cv-lettre')->firstOrFail();

        $this->assertTrue($pack->est_pack);
        $this->assertSame(2, $pack->corrections_incluses);
        $this->assertEqualsCanonicalizing(
            ['cv-professionnel', 'lettre-motivation'],
            $pack->composants()->pluck('slug')->all(),
        );
    }

    public function test_les_delais_et_corrections_par_defaut_sont_ceux_du_cahier(): void
    {
        $this->seed(DatabaseSeeder::class);

        $service = Service::where('slug', 'cv-professionnel')->firstOrFail();

        $this->assertSame(24, $service->delai_min_h);
        $this->assertSame(48, $service->delai_max_h);
        $this->assertSame(1, $service->corrections_incluses);
        $this->assertNull($service->prix_correction_fcfa);
    }

    public function test_les_parametres_de_contact_sont_seedes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame('+23586217690', Parametre::valeur('whatsapp_numero'));
        $this->assertSame('koubradigitalservice@gmail.com', Parametre::valeur('email_public'));
        $this->assertSame('Africa/Ndjamena', config('app.timezone'));
    }

    public function test_les_montants_sont_formates_en_fcfa_sans_decimales(): void
    {
        $this->assertSame("4\u{202F}000 FCFA", Montant::fcfa(4000));
        $this->assertSame("1\u{202F}000\u{202F}000 FCFA", Montant::fcfa(1000000));
    }

    public function test_la_page_d_accueil_reprend_le_numero_whatsapp_du_parametre(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')
            ->assertOk()
            ->assertSee('https://wa.me/23586217690', false)
            ->assertSee('koubradigitalservice@gmail.com');
    }
}
