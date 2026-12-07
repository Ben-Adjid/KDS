<?php

namespace Tests\Feature;

use App\Filament\Resources\Commandes\Pages\VoirCommande;
use App\Filament\Resources\Temoignages\Pages\ListTemoignages;
use App\Models\Commande;
use App\Models\Promotion;
use App\Models\Service;
use App\Models\Temoignage;
use App\Models\User;
use App\Support\StatutCommande;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

// Promotions réglées par la fondatrice et témoignages laissés par les clients via leur lien personnel.
class PromotionsEtTemoignagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    private function service(): Service
    {
        return Service::where('slug', 'cv-professionnel')->firstOrFail();
    }

    private function commandeLivree(): Commande
    {
        $commande = Commande::create([
            'numero' => Commande::prochainNumero(),
            'service_id' => $this->service()->id,
            'format' => 'pdf',
            'description' => 'Description suffisante du besoin de test.',
            'nom' => 'Aminata Ndoubé',
            'telephone' => '+23566123456',
            'pays' => 'TD',
            'statut' => StatutCommande::LIVREE,
            'consentement_at' => now(),
        ]);
        // Le jeton n'est pas saisissable (mass assignment) : il est posé comme le fait le bouton de l'administration.
        $commande->jeton_temoignage = '11111111-2222-4333-8444-555555555555';
        $commande->save();

        return $commande;
    }

    public function test_une_promotion_en_pourcentage_reduit_le_prix(): void
    {
        $promotion = Promotion::create(['nom' => 'Rentrée', 'type' => Promotion::POURCENTAGE, 'valeur' => 25, 'actif' => true]);

        $this->assertSame(3000, $promotion->appliquerA(4000));
    }

    public function test_un_prix_fixe_ne_depasse_jamais_le_prix_normal(): void
    {
        $promotion = Promotion::create(['nom' => 'Spécial', 'type' => Promotion::PRIX_FIXE, 'valeur' => 2500, 'actif' => true]);

        $this->assertSame(2500, $promotion->appliquerA(4000));
        $this->assertSame(2500, $promotion->appliquerA(3000));
        $this->assertSame(2000, $promotion->appliquerA(2000));
    }

    public function test_un_pourcentage_hors_limites_est_refuse(): void
    {
        $this->expectException(ValidationException::class);

        Promotion::create(['nom' => 'Erreur', 'type' => Promotion::POURCENTAGE, 'valeur' => 150, 'actif' => true]);
    }

    public function test_une_promotion_expiree_n_est_pas_affichee(): void
    {
        Promotion::create(['nom' => 'Passée', 'type' => Promotion::POURCENTAGE, 'valeur' => 50, 'actif' => true,
            'debut' => now()->subMonths(2), 'fin' => now()->subDay()]);

        $this->assertNull($this->service()->prixPromo());

        Promotion::create(['nom' => 'En cours', 'type' => Promotion::POURCENTAGE, 'valeur' => 10, 'actif' => true,
            'debut' => now()->subDay(), 'fin' => now()->addDay()]);

        $this->assertSame(3600, $this->service()->prixPromo());
    }

    public function test_la_page_tarifs_affiche_le_prix_promotionnel(): void
    {
        Promotion::create(['nom' => 'Rentrée', 'type' => Promotion::POURCENTAGE, 'valeur' => 25, 'actif' => true]);

        $this->get('/tarifs')->assertOk()->assertSee('Rentrée')->assertSee('3'.chr(0xE2).chr(0x80).chr(0xAF).'000');
    }

    public function test_le_lien_de_temoignage_permet_de_laisser_un_avis_publie(): void
    {
        $commande = $this->commandeLivree();

        $this->get('/temoignage/'.$commande->jeton_temoignage)->assertOk()->assertSee('Votre note');

        $this->post('/temoignage/'.$commande->jeton_temoignage, [
            'prenom' => 'Aminata', 'ville' => "N'Djamena", 'note' => 5,
            'texte' => 'Un CV très bien présenté, livré dans les délais.', 'accord' => '1',
        ])->assertRedirect(route('temoignage.merci'));

        $temoignage = Temoignage::where('commande_id', $commande->id)->firstOrFail();
        $this->assertFalse($temoignage->publie, 'Le témoignage attend la validation de la fondatrice.');
        $this->assertNotNull($temoignage->accord_at);
        $this->assertSame(5, $temoignage->note);

        $this->get('/temoignages')->assertOk()->assertDontSee('Un CV très bien présenté');

        $temoignage->update(['publie' => true]);

        $this->get('/temoignages')->assertOk()->assertSee('Aminata')->assertSee('Un CV très bien présenté');
    }

    public function test_l_administration_cree_un_lien_de_temoignage_pour_une_commande_livree(): void
    {
        $admin = User::create([
            'name' => 'Administratrice test', 'email' => 'admin.temoignage@kds.test',
            'password' => 'motdepasse-de-test-1', 'role' => 'administratrice', 'actif' => true,
        ]);
        $commande = $this->commandeLivree();
        $commande->update(['jeton_temoignage' => null]);

        Livewire::actingAs($admin)
            ->test(VoirCommande::class, ['record' => $commande->getRouteKey()])
            ->callAction('demanderTemoignage');

        $jeton = $commande->fresh()->jeton_temoignage;
        $this->assertNotNull($jeton);
        $this->get('/temoignage/'.$jeton)->assertOk()->assertSee('Votre note');
    }

    public function test_un_seul_temoignage_par_commande(): void
    {
        $commande = $this->commandeLivree();
        $donnees = ['prenom' => 'Aminata', 'note' => 4, 'texte' => 'Un texte assez long pour être accepté.', 'accord' => '1'];

        $this->post('/temoignage/'.$commande->jeton_temoignage, $donnees);
        $this->post('/temoignage/'.$commande->jeton_temoignage, $donnees)->assertSessionHasErrors('texte');

        $this->assertSame(1, Temoignage::where('commande_id', $commande->id)->count());
    }

    public function test_sans_autorisation_le_temoignage_n_est_pas_enregistre(): void
    {
        $commande = $this->commandeLivree();

        $this->post('/temoignage/'.$commande->jeton_temoignage, [
            'prenom' => 'Aminata', 'note' => 4, 'texte' => 'Un texte assez long pour être accepté.',
        ])->assertSessionHasErrors('accord');

        $this->assertDatabaseCount('temoignages', 0);
    }

    public function test_un_temoignage_supprime_bloque_un_nouvel_envoi_sur_la_meme_commande(): void
    {
        $commande = $this->commandeLivree();
        $donnees = ['prenom' => 'Aminata', 'note' => 4, 'texte' => 'Un texte assez long pour être accepté.', 'accord' => '1'];

        $this->post('/temoignage/'.$commande->jeton_temoignage, $donnees);
        Temoignage::where('commande_id', $commande->id)->firstOrFail()->delete();

        $this->post('/temoignage/'.$commande->jeton_temoignage, $donnees)->assertSessionHasErrors('texte');
        $this->assertSame(1, Temoignage::withTrashed()->where('commande_id', $commande->id)->count());
    }

    public function test_la_fondatrice_publie_un_temoignage_en_attente(): void
    {
        $admin = User::create([
            'name' => 'Administratrice test', 'email' => 'admin.publication@kds.test',
            'password' => 'motdepasse-de-test-1', 'role' => 'administratrice', 'actif' => true,
        ]);
        $temoignage = Temoignage::create([
            'prenom' => 'Awa', 'texte' => 'Texte de test.', 'note' => 5, 'publie' => false, 'accord_at' => now(),
        ]);

        Livewire::actingAs($admin)
            ->test(ListTemoignages::class)
            ->callTableAction('publier', $temoignage)
            ->callMountedAction();

        $this->assertTrue($temoignage->fresh()->publie);
    }

    public function test_un_jeton_inconnu_renvoie_une_page_introuvable(): void
    {
        $this->get('/temoignage/99999999-9999-4999-8999-999999999999')->assertNotFound();
    }

    public function test_les_notes_s_affichent_avec_la_moyenne(): void
    {
        Temoignage::create(['prenom' => 'Awa', 'texte' => 'Texte de test.', 'note' => 4, 'publie' => true, 'accord_at' => now()]);
        Temoignage::create(['prenom' => 'Brahim', 'texte' => 'Autre texte.', 'note' => 5, 'publie' => true, 'accord_at' => now()]);

        $this->get('/temoignages')->assertOk()->assertSee('4,5/5')->assertSee('2 avis');
    }
}
