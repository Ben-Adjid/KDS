<?php

namespace Tests\Feature;

use App\Filament\Resources\Commandes\Pages\VoirCommande;
use App\Models\Commande;
use App\Models\Service;
use App\Models\User;
use App\Support\MessagesClient;
use App\Support\StatutCommande;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

// Suivi de commande V1 : étapes côté administration, validation par le client via son lien personnel.
class SuiviCommandeTest extends TestCase
{
    use RefreshDatabase;

    private const JETON_VALIDATION = '22222222-3333-4444-8555-666666666666';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User
    {
        return User::firstOrCreate(['email' => 'admin.suivi@kds.test'], [
            'name' => 'Administratrice test',
            'password' => 'motdepasse-de-test-1', 'role' => 'administratrice', 'actif' => true,
        ]);
    }

    private function commande(string $statut, ?int $montant = null): Commande
    {
        $service = Service::where('slug', 'cv-professionnel')->firstOrFail();

        return Commande::create([
            'numero' => Commande::prochainNumero(),
            'service_id' => $service->id,
            'format' => 'pdf',
            'description' => 'Description suffisante du besoin de test.',
            'nom' => 'Aminata Ndoubé',
            'telephone' => '+23566123456',
            'pays' => 'TD',
            'statut' => $statut,
            'montant_fcfa' => $montant,
            'consentement_at' => now(),
        ]);
    }

    private function commandeEnValidation(): Commande
    {
        $commande = $this->commande(StatutCommande::EN_VALIDATION, 5000);
        $commande->jeton_validation = self::JETON_VALIDATION;
        $commande->save();

        return $commande;
    }

    public function test_les_etapes_du_suivi_menent_a_la_validation(): void
    {
        $commande = $this->commande(StatutCommande::NOUVELLE);

        Livewire::actingAs($this->admin())
            ->test(VoirCommande::class, ['record' => $commande->getRouteKey()])
            ->callAction('mettreEnCours')
            ->assertHasNoActionErrors();
        $this->assertSame(StatutCommande::EN_VERIFICATION, $commande->fresh()->statut);

        Livewire::actingAs($this->admin())
            ->test(VoirCommande::class, ['record' => $commande->getRouteKey()])
            ->callAction('demarrerTraitement')
            ->assertHasNoActionErrors();
        $this->assertSame(StatutCommande::EN_TRAITEMENT, $commande->fresh()->statut);

        // Un travail doit être déposé avant d'être envoyé à la validation.
        $commande->forceFill(['fichier_chemin' => 'fichiers/test/travail.pdf', 'fichier_nom' => 'travail.pdf', 'fichier_envoye_at' => now()])->save();

        Livewire::actingAs($this->admin())
            ->test(VoirCommande::class, ['record' => $commande->getRouteKey()])
            ->callAction('envoyerValidation')
            ->callMountedAction()
            ->assertHasNoActionErrors();

        $fraiche = $commande->fresh();
        $this->assertSame(StatutCommande::EN_VALIDATION, $fraiche->statut);
        $this->assertNotNull($fraiche->jeton_validation);
    }

    public function test_le_client_valide_avec_un_commentaire(): void
    {
        $commande = $this->commandeEnValidation();

        $this->get('/validation/'.self::JETON_VALIDATION)->assertOk()->assertSee('Je valide ce travail');

        $this->post('/validation/'.self::JETON_VALIDATION, ['commentaire' => 'Très bien, merci beaucoup.'])
            ->assertRedirect(route('validation.show', self::JETON_VALIDATION));

        $fraiche = $commande->fresh();
        $this->assertSame(StatutCommande::LIVREE, $fraiche->statut);
        $this->assertNotNull($fraiche->validation_client_at);
        $this->assertSame('Très bien, merci beaucoup.', $fraiche->commentaire_validation);
    }

    public function test_un_commentaire_trop_court_est_refuse(): void
    {
        $commande = $this->commandeEnValidation();

        $this->post('/validation/'.self::JETON_VALIDATION, ['commentaire' => 'Ok'])
            ->assertSessionHasErrors('commentaire');

        $this->post('/validation/'.self::JETON_VALIDATION, ['commentaire' => '         '])
            ->assertSessionHasErrors('commentaire');

        $this->assertSame(StatutCommande::EN_VALIDATION, $commande->fresh()->statut);
        $this->assertNull($commande->fresh()->validation_client_at);
    }

    public function test_une_validation_ne_se_fait_qu_une_fois(): void
    {
        $this->commandeEnValidation();

        $this->post('/validation/'.self::JETON_VALIDATION, ['commentaire' => 'Premier avis, assez long.']);
        $this->post('/validation/'.self::JETON_VALIDATION, ['commentaire' => 'Second avis, assez long.'])
            ->assertSessionHasErrors('commentaire');

        $this->assertSame('Premier avis, assez long.', Commande::where('jeton_validation', self::JETON_VALIDATION)->value('commentaire_validation'));
    }

    public function test_un_travail_pas_encore_pret_ne_se_valide_pas(): void
    {
        $commande = $this->commande(StatutCommande::EN_TRAITEMENT, 5000);
        $commande->jeton_validation = self::JETON_VALIDATION;
        $commande->save();

        $this->post('/validation/'.self::JETON_VALIDATION, ['commentaire' => 'Commentaire assez long ici.'])
            ->assertSessionHasErrors('commentaire');

        $this->assertSame(StatutCommande::EN_TRAITEMENT, $commande->fresh()->statut);
    }

    public function test_un_jeton_de_validation_inconnu_renvoie_une_page_introuvable(): void
    {
        $this->get('/validation/99999999-9999-4999-8999-999999999999')->assertNotFound();
    }

    public function test_la_validation_ouverte_par_l_administration_est_marquee_vue(): void
    {
        $commande = $this->commandeEnValidation();
        $commande->forceFill(['validation_client_at' => now(), 'statut' => StatutCommande::LIVREE])->save();

        $this->assertSame(1, Commande::query()->validationsNonVues()->count());

        Livewire::actingAs($this->admin())
            ->test(VoirCommande::class, ['record' => $commande->getRouteKey()]);

        $this->assertSame(0, Commande::query()->validationsNonVues()->count());
        $this->assertNotNull($commande->fresh()->validation_vue_at);
    }

    public function test_la_liste_ouvre_la_fiche_avec_les_actions_de_suivi(): void
    {
        $commande = $this->commande(StatutCommande::NOUVELLE);

        $this->actingAs($this->admin())
            ->get('/admin/commandes')
            ->assertOk()
            ->assertSee(route('filament.admin.resources.commandes.voir', $commande), false);
    }

    public function test_le_message_whatsapp_pointe_vers_le_numero_du_client(): void
    {
        $commande = $this->commandeEnValidation();

        $lien = MessagesClient::lien($commande, MessagesClient::VALIDATION);

        $this->assertStringStartsWith('https://wa.me/23566123456?text=', $lien);
        $this->assertStringContainsString(rawurlencode('/validation/'.self::JETON_VALIDATION), $lien);
    }
}
