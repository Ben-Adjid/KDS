<?php

namespace Tests\Feature;

use App\Mail\ConfirmationCandidat;
use App\Mail\NouvelleDemandeClient;
use App\Models\Commande;
use App\Models\DemandeContact;
use App\Models\HistoriqueStatut;
use App\Models\Service;
use App\Jobs\NotifierClienteDemande;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use LogicException;
use RuntimeException;
use Tests\TestCase;

// Phase 3 : commande et contact (cahier §7 ; V1-02, V1-03, V1-05, V1-06, RM-01 à RM-04, DO-03 ; T-02, T-03, T-04).
class CommandeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    private function donneesValides(array $surcharge = []): array
    {
        return array_merge([
            'nom' => 'Aminata Ndoubé',
            'telephone' => '+23566123456',
            'pays' => 'TD',
            'service_id' => Service::where('slug', 'cv-professionnel')->value('id'),
            'format' => 'pdf',
            'description' => 'Je cherche un stage en comptabilité et mon CV est à reprendre.',
            'email' => '',
            'accord' => '1',
            'jeton' => '2f6c1a7e-6a54-4c1e-9b2a-1f0d2c3b4a5e',
        ], $surcharge);
    }

    public function test_formulaire_vide_renvoie_les_erreurs_et_n_enregistre_rien(): void
    {
        $this->post(route('commander.store'), [])
            ->assertSessionHasErrors([
                'nom' => 'Indiquez votre nom et prénom',
                'telephone' => 'Vérifiez le numéro, avec l\'indicatif du pays',
                'pays' => 'Choisissez votre pays',
                'service_id' => 'Choisissez un service',
                'format' => 'Choisissez un format',
                'description' => 'Décrivez votre besoin en quelques lignes',
                'accord' => 'Cochez la case pour envoyer votre demande',
            ]);

        $this->assertDatabaseCount('commandes', 0);
        $this->assertDatabaseCount('historique_statuts', 0);
    }

    public function test_regles_de_validation_du_cahier(): void
    {
        $this->post(route('commander.store'), $this->donneesValides([
            'nom' => 'A1',
            'telephone' => '0123',
            'format' => 'txt',
            'description' => 'Trop court',
            'email' => 'pas-un-mail',
        ]))->assertSessionHasErrors([
            'nom' => 'Indiquez votre nom et prénom',
            'telephone' => 'Vérifiez le numéro, avec l\'indicatif du pays',
            'format' => 'Choisissez un format',
            'description' => 'Décrivez votre besoin en quelques lignes',
            'email' => 'Vérifiez l\'adresse e-mail',
        ]);

        $this->assertDatabaseCount('commandes', 0);
    }

    public function test_un_service_inactif_n_est_pas_accepte(): void
    {
        Service::where('slug', 'cv-professionnel')->update(['actif' => false]);

        $this->post(route('commander.store'), $this->donneesValides())
            ->assertSessionHasErrors(['service_id' => 'Choisissez un service']);

        $this->assertDatabaseCount('commandes', 0);
    }

    public function test_demande_valide_cree_une_commande_nouvelle_avec_son_numero(): void
    {
        Mail::fake();

        $this->post(route('commander.store'), $this->donneesValides())
            ->assertRedirect(route('merci'));

        $commande = Commande::firstOrFail();
        $annee = now()->year;

        $this->assertSame("KDS-{$annee}-0001", $commande->numero);
        $this->assertSame('nouvelle', $commande->statut);
        $this->assertSame('+23566123456', $commande->telephone);
        $this->assertNotNull($commande->consentement_at);

        $this->assertSame(1, HistoriqueStatut::where('commande_id', $commande->id)->count());
        $this->assertDatabaseHas('historique_statuts', [
            'commande_id' => $commande->id,
            'ancien_statut' => null,
            'nouveau_statut' => 'nouvelle',
        ]);

        Mail::assertSent(NouvelleDemandeClient::class);
        Mail::assertNotSent(ConfirmationCandidat::class);
    }

    public function test_la_confirmation_affiche_le_numero_et_le_lien_whatsapp_prerempli(): void
    {
        Mail::fake();

        $this->post(route('commander.store'), $this->donneesValides())
            ->assertRedirect(route('merci'));

        $numero = Commande::firstOrFail()->numero;

        // Le numéro n'apparaît jamais dans l'URL de redirection (aucune donnée dans l'URL).
        $this->assertStringNotContainsString($numero, route('merci'));

        $this->get(route('merci'))
            ->assertOk()
            ->assertSee($numero)
            ->assertSee('wa.me/', false)
            ->assertSee(rawurlencode($numero), false);

        // Un second affichage (rechargement) ne montre plus le numéro : il est en session flash.
        $this->get(route('merci'))->assertRedirect(route('accueil'));
    }

    public function test_les_numeros_se_suivent_sans_reutilisation(): void
    {
        Mail::fake();

        $this->post(route('commander.store'), $this->donneesValides(['jeton' => (string) \Illuminate\Support\Str::uuid()]));
        $this->post(route('commander.store'), $this->donneesValides(['jeton' => (string) \Illuminate\Support\Str::uuid()]));

        $annee = now()->year;
        $this->assertDatabaseHas('commandes', ['numero' => "KDS-{$annee}-0001"]);
        $this->assertDatabaseHas('commandes', ['numero' => "KDS-{$annee}-0002"]);

        // Un numéro annulé (supprimé logiquement) n'est jamais réutilisé.
        Commande::where('numero', "KDS-{$annee}-0002")->delete();
        $this->post(route('commander.store'), $this->donneesValides(['jeton' => (string) \Illuminate\Support\Str::uuid()]));

        $this->assertDatabaseHas('commandes', ['numero' => "KDS-{$annee}-0003"]);
    }

    public function test_un_double_envoi_ne_cree_pas_deux_commandes(): void
    {
        Mail::fake();
        $donnees = $this->donneesValides();

        $this->post(route('commander.store'), $donnees);
        $this->post(route('commander.store'), $donnees);

        $this->assertDatabaseCount('commandes', 1);
        $this->assertDatabaseCount('historique_statuts', 1);
    }

    public function test_une_demande_est_conservee_si_l_envoi_d_email_echoue(): void
    {
        // T-04 : e-mail en panne. La demande reste enregistrée, la confirmation est renvoyée à l'utilisateur.
        Mail::shouldReceive('to')->andThrow(new RuntimeException('SMTP en panne'));

        $this->post(route('commander.store'), $this->donneesValides())
            ->assertRedirect(route('merci'));

        $this->assertDatabaseCount('commandes', 1);
        $this->assertSame('nouvelle', Commande::firstOrFail()->statut);
    }

    public function test_la_tentative_d_envoi_est_reprogrammee_trois_fois(): void
    {
        $job = new NotifierClienteDemande(1);

        $this->assertSame(3, $job->tries);
        $this->assertSame([60, 300, 900], $job->backoff);
    }

    public function test_une_confirmation_est_envoyee_au_candidat_qui_donne_un_e_mail(): void
    {
        Mail::fake();

        $this->post(route('commander.store'), $this->donneesValides(['email' => 'candidat@example.com']))
            ->assertRedirect(route('merci'));

        Mail::assertSent(ConfirmationCandidat::class, fn ($mail) => $mail->hasTo('candidat@example.com'));
        Mail::assertSent(NouvelleDemandeClient::class);
    }

    public function test_champ_anti_spam_rempli_rejette_sans_message_ni_enregistrement(): void
    {
        $this->post(route('commander.store'), $this->donneesValides(['site_web' => 'http://spam.example']))
            ->assertRedirect(route('commander'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseCount('commandes', 0);
    }

    public function test_la_case_d_accord_est_obligatoire(): void
    {
        $this->post(route('commander.store'), $this->donneesValides(['accord' => null]))
            ->assertSessionHasErrors(['accord' => 'Cochez la case pour envoyer votre demande']);

        $this->assertDatabaseCount('commandes', 0);
    }

    public function test_la_sixieme_demande_de_l_heure_est_refusee(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->post(route('commander.store'), [])->assertSessionHasErrors('nom');
        }

        $this->post(route('commander.store'), [])
            ->assertSessionHasErrors(['limite' => 'Trop de tentatives. Réessayez dans une heure.']);
    }

    public function test_la_page_commander_se_charge_avec_service_preselectionne(): void
    {
        $this->get(route('commander', ['service' => 'lettre-motivation']))
            ->assertOk()
            ->assertSee('Commander')
            ->assertSee('Tchad');

        $this->get(route('commander'))->assertOk()->assertSee('Envoyer ma demande');
    }

    public function test_le_contact_enregistre_une_demande_valide(): void
    {
        $this->post(route('contact.store'), [
            'nom' => 'Issa Mahamat',
            'email' => 'issa@example.com',
            'telephone' => '',
            'message' => 'Bonjour, je voudrais savoir si vous corrigez un CV.',
            'accord' => '1',
        ])->assertRedirect(route('contact'))->assertSessionHas('contact_envoye');

        $this->assertDatabaseCount('demandes_contact', 1);
        $this->assertNotNull(DemandeContact::firstOrFail()->consentement_at);
    }

    public function test_le_contact_rejette_un_message_vide_ou_sans_accord(): void
    {
        $this->post(route('contact.store'), ['nom' => 'Issa', 'message' => '', 'accord' => null])
            ->assertSessionHasErrors([
                'message' => 'Écrivez votre message',
                'accord' => 'Cochez la case pour envoyer votre message',
            ]);

        $this->assertDatabaseCount('demandes_contact', 0);
    }

    public function test_l_historique_des_statuts_ne_se_modifie_ni_ne_se_supprime(): void
    {
        Mail::fake();
        $this->post(route('commander.store'), $this->donneesValides());

        $entree = HistoriqueStatut::firstOrFail();

        $this->expectException(LogicException::class);
        $entree->update(['nouveau_statut' => 'annulee']);
    }

    public function test_la_page_contact_affiche_le_formulaire(): void
    {
        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('Envoyer le message')
            ->assertSee('name="site_web"', false);
    }
}
