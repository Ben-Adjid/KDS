<?php

namespace Tests\Feature;

use App\Actions\ChangerStatutCommande;
use App\Actions\DemanderCorrection;
use App\Actions\ModifierMontantCommande;
use App\Filament\Resources\Commandes\CommandeResource;
use App\Filament\Resources\Commandes\Pages\VoirCommande;
use App\Models\Commande;
use App\Models\HistoriqueStatut;
use App\Models\JournalEntree;
use App\Models\Parametre;
use App\Models\Realisation;
use App\Models\Service;
use App\Models\Temoignage;
use App\Models\User;
use App\Support\ExportCommandes;
use App\Support\StatutCommande;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use LogicException;
use Tests\TestCase;

// Phase 4 : administration (cahier §7.5, §8, §9 ; V1-07 à V1-19 ; TB-01 à TB-05 ; T-05 à T-09, T-15, T-16).
class AdministrationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        Mail::fake();
    }

    private ?User $administratrice = null;

    private function admin(): User
    {
        return $this->administratrice ??= User::create([
            'name' => 'Administratrice test',
            'email' => 'admin@test.local',
            'password' => 'mot-de-passe-long-1',
            'role' => 'administratrice',
            'actif' => true,
        ]);
    }

    private function commande(array $surcharge = []): Commande
    {
        $service = Service::where('slug', 'cv-professionnel')->firstOrFail();

        return Commande::create(array_merge([
            'numero' => Commande::prochainNumero(),
            'service_id' => $service->id,
            'format' => 'pdf',
            'description' => 'Description suffisante du besoin de test.',
            'nom' => 'Aminata Ndoubé',
            'telephone' => '+23566123456',
            'pays' => 'TD',
            'email' => null,
            'statut' => StatutCommande::NOUVELLE,
            'consentement_at' => now(),
        ], $surcharge));
    }

    private function changer(Commande $commande, string $statut, ?string $motif = null): Commande
    {
        return app(ChangerStatutCommande::class)($commande, $statut, $motif, $this->admin()->id);
    }

    // Parcours légal jusqu'à la clôture manuelle (cahier §8).
    private function cloturee(array $surcharge = []): Commande
    {
        $commande = $this->commande($surcharge);

        foreach ([StatutCommande::EN_VERIFICATION, StatutCommande::EN_TRAITEMENT, StatutCommande::EN_VALIDATION, StatutCommande::LIVREE, StatutCommande::CLOTUREE] as $statut) {
            $commande = $this->changer($commande, $statut);
        }

        return $commande->fresh();
    }

    public function test_t06_nouvelle_vers_livree_est_refusee(): void
    {
        $commande = $this->commande();

        $this->expectException(ValidationException::class);

        try {
            $this->changer($commande, StatutCommande::LIVREE);
        } finally {
            $this->assertSame(StatutCommande::NOUVELLE, $commande->fresh()->statut);
            $this->assertDatabaseCount('historique_statuts', 0);
        }
    }

    public function test_t07_chaque_changement_est_historise_avec_date_et_auteur(): void
    {
        $admin = $this->admin();
        $commande = $this->commande();

        app(ChangerStatutCommande::class)($commande, StatutCommande::EN_VERIFICATION, null, $admin->id);

        $entree = HistoriqueStatut::where('commande_id', $commande->id)->firstOrFail();

        $this->assertSame(StatutCommande::NOUVELLE, $entree->ancien_statut);
        $this->assertSame(StatutCommande::EN_VERIFICATION, $entree->nouveau_statut);
        $this->assertSame($admin->id, $entree->auteur_id);
        $this->assertNotNull($entree->created_at);
    }

    public function test_une_transition_hors_tableau_est_refusee_pour_chaque_statut(): void
    {
        $interdites = [
            StatutCommande::NOUVELLE => [StatutCommande::EN_TRAITEMENT, StatutCommande::LIVREE, StatutCommande::CLOTUREE],
            StatutCommande::ANNULEE => [StatutCommande::NOUVELLE, StatutCommande::EN_TRAITEMENT],
            StatutCommande::CLOTUREE => [StatutCommande::LIVREE, StatutCommande::ANNULEE],
        ];

        foreach ($interdites as $de => $vers) {
            foreach ($vers as $cible) {
                $this->assertFalse(StatutCommande::peutPasserA($de, $cible), "{$de} -> {$cible} devrait être refusé");
            }
        }
    }

    public function test_le_montant_est_fige_au_passage_en_verification_et_le_prix_du_catalogue_ne_le_change_pas(): void
    {
        // T-05 : une modification de prix ne change pas les commandes existantes (RT-01, TB-01).
        $commande = $this->commande();
        $this->changer($commande, StatutCommande::EN_VERIFICATION);

        $this->assertSame(4000, $commande->fresh()->montant_fcfa);

        // Passe par le modèle (comme l'administration) pour déclencher la journalisation du prix.
        Service::where('slug', 'cv-professionnel')->firstOrFail()->update(['prix_fcfa' => 9000]);

        $this->assertSame(4000, $commande->fresh()->montant_fcfa);
        $this->assertSame(9000, Service::where('slug', 'cv-professionnel')->value('prix_fcfa'));
        $this->assertDatabaseHas('journal', ['action' => 'prix_modifie', 'cible_type' => 'Service']);
    }

    public function test_le_traitement_exige_un_montant_confirme(): void
    {
        $commande = $this->commande(['statut' => StatutCommande::EN_VERIFICATION, 'montant_fcfa' => null]);

        $this->expectException(ValidationException::class);
        $this->changer($commande, StatutCommande::EN_TRAITEMENT);
    }

    public function test_le_montant_ne_se_modifie_qu_en_verification(): void
    {
        $commande = $this->commande(['statut' => StatutCommande::EN_TRAITEMENT, 'montant_fcfa' => 4000]);

        $this->expectException(ValidationException::class);
        app(ModifierMontantCommande::class)($commande, 5000);
    }

    public function test_t08_publication_de_realisation_sans_accord_est_refusee(): void
    {
        $this->expectException(ValidationException::class);

        Realisation::create(['titre' => 'Sans accord', 'type' => 'cv', 'anonymisee' => true, 'publiee' => true, 'accord_at' => null]);
    }

    public function test_une_realisation_non_anonymisee_ne_se_publie_pas(): void
    {
        $this->expectException(ValidationException::class);

        Realisation::create(['titre' => 'Non anonymisée', 'type' => 'cv', 'anonymisee' => false, 'publiee' => true, 'accord_at' => now()]);
    }

    public function test_t09_masquage_de_temoignage_immediat_et_journalise(): void
    {
        $temoignage = Temoignage::create([
            'prenom' => 'Aminata', 'texte' => 'Témoignage de test.', 'publie' => true, 'accord_at' => now(),
        ]);

        $this->get('/temoignages')->assertSee('Témoignage de test.');

        $temoignage->update(['publie' => false]);

        $this->get('/temoignages')->assertDontSee('Témoignage de test.');
        $this->assertDatabaseHas('journal', ['action' => 'publication_modifiee', 'cible_type' => 'Temoignage']);
    }

    public function test_un_temoignage_sans_accord_ne_se_publie_pas(): void
    {
        $this->expectException(ValidationException::class);

        Temoignage::create(['prenom' => 'Sans', 'texte' => 'Texte.', 'publie' => true, 'accord_at' => null]);
    }

    public function test_t15_anonymisation_apres_30_jours_garde_numero_et_montant(): void
    {
        $commande = $this->cloturee(['email' => 'aminata@example.com']);
        DB::table('historique_statuts')
            ->where('commande_id', $commande->id)
            ->where('nouveau_statut', StatutCommande::CLOTUREE)
            ->update(['created_at' => now()->subDays(31)]);

        $this->artisan('kds:anonymiser-commandes')->assertSuccessful();

        $commande->refresh();
        $this->assertSame('Anonymisé', $commande->nom);
        $this->assertSame('', $commande->telephone);
        $this->assertNull($commande->email);
        $this->assertNotNull($commande->anonymisee_at);
        $this->assertSame(4000, $commande->montant_fcfa);
        $this->assertStringStartsWith('KDS-', $commande->numero);
    }

    public function test_une_commande_clôturée_depuis_moins_de_30_jours_n_est_pas_anonymisee(): void
    {
        $commande = $this->cloturee();

        $this->artisan('kds:anonymiser-commandes');

        $this->assertNull($commande->fresh()->anonymisee_at);
        $this->assertSame('Aminata Ndoubé', $commande->fresh()->nom);
    }

    public function test_t16_le_journal_enregistre_les_actions_et_reste_non_modifiable(): void
    {
        $commande = $this->commande();
        $this->changer($commande, StatutCommande::EN_VERIFICATION);
        $this->changer($commande, StatutCommande::ANNULEE, 'Demande du client');

        $entrees = JournalEntree::where('action', 'statut_modifie')->get();
        $this->assertCount(2, $entrees);
        $this->assertSame('Demande du client', $entrees->last()->apres['motif']);

        $this->expectException(LogicException::class);
        $entrees->first()->update(['action' => 'modifie']);
    }

    public function test_le_journal_ne_se_supprime_pas(): void
    {
        $entree = JournalEntree::enregistrer('connexion_reussie');

        $this->expectException(LogicException::class);
        $entree->delete();
    }

    public function test_une_commande_annulee_ne_se_rouvre_pas(): void
    {
        $commande = $this->commande();
        $this->changer($commande, StatutCommande::ANNULEE, 'Annulation par le client');

        $this->expectException(ValidationException::class);
        $this->changer($commande->fresh(), StatutCommande::NOUVELLE);
    }

    public function test_l_annulation_exige_un_motif(): void
    {
        $commande = $this->commande();

        $this->expectException(ValidationException::class);
        $this->changer($commande, StatutCommande::ANNULEE);
    }

    public function test_un_message_wa_et_une_note_interne_restent_hors_du_site(): void
    {
        $this->commande(['nom' => 'Nom unique 123'])->update(['note_interne' => 'NOTE SECRETE']);

        $this->get('/')->assertDontSee('NOTE SECRETE');
        $this->get('/services/cv-professionnel')->assertDontSee('Nom unique 123');
    }

    public function test_marquage_a_relancer_apres_14_jours_sans_annulation(): void
    {
        $commande = $this->commande();
        DB::table('commandes')->where('id', $commande->id)->update(['created_at' => now()->subDays(15)]);

        $this->artisan('kds:marquer-a-relancer');

        $commande->refresh();
        $this->assertTrue($commande->a_relancer);
        $this->assertSame(StatutCommande::NOUVELLE, $commande->statut);
    }

    public function test_une_commande_recente_n_est_pas_marquee_a_relancer(): void
    {
        $commande = $this->commande();

        $this->artisan('kds:marquer-a-relancer');

        $this->assertFalse($commande->fresh()->a_relancer);
    }

    public function test_cloture_automatique_7_jours_apres_livraison_sans_correction(): void
    {
        $sans = $this->commande(['statut' => StatutCommande::LIVREE, 'date_livraison' => now()->subDays(8)]);
        $avec = $this->commande(['statut' => StatutCommande::LIVREE, 'date_livraison' => now()->subDays(8)]);
        $avec->corrections()->create(['description' => 'Retouche', 'date_demande' => now(), 'incluse' => true, 'statut' => 'demandee']);

        $this->artisan('kds:cloturer-commandes');

        $this->assertSame(StatutCommande::CLOTUREE, $sans->fresh()->statut);
        $this->assertSame(StatutCommande::LIVREE, $avec->fresh()->statut);
    }

    public function test_correction_incluse_repasse_en_traitement_et_la_suivante_est_payante(): void
    {
        $commande = $this->commande(['statut' => StatutCommande::LIVREE, 'montant_fcfa' => 4000, 'date_livraison' => now()]);

        app(DemanderCorrection::class)($commande, 'Changer la mise en forme.');
        $this->assertSame(StatutCommande::EN_TRAITEMENT, $commande->fresh()->statut);

        // Retour en livraison pour tester la correction suivante, au-delà de l'incluse (CO-04).
        $commande->fresh()->update(['statut' => StatutCommande::LIVREE]);
        $deuxieme = app(DemanderCorrection::class)($commande->fresh(), 'Une autre retouche.');

        $this->assertFalse($deuxieme->incluse);
        $this->assertSame(StatutCommande::LIVREE, $commande->fresh()->statut);
    }

    public function test_une_correction_se_demande_dans_les_7_jours(): void
    {
        $commande = $this->commande(['statut' => StatutCommande::LIVREE, 'montant_fcfa' => 4000, 'date_livraison' => now()->subDays(8)]);

        $this->expectException(ValidationException::class);
        app(DemanderCorrection::class)($commande, 'Trop tard.');
    }

    public function test_export_csv_en_utf8_avec_les_colonnes_visibles(): void
    {
        $this->commande(['nom' => 'Éléonore Dâ']);

        $reponse = ExportCommandes::telecharger(Commande::query());

        ob_start();
        $reponse->sendContent();
        $contenu = ob_get_clean();

        $this->assertStringStartsWith("\xEF\xBB\xBF", $contenu);
        $this->assertStringContainsString('Numéro', $contenu);
        $this->assertStringContainsString('Éléonore Dâ', $contenu);
        $this->assertStringContainsString('text/csv', $reponse->headers->get('Content-Type'));
    }

    public function test_les_commandes_ne_se_suppriment_pas_depuis_l_administration(): void
    {
        $this->assertFalse(CommandeResource::canDelete($this->commande()));
        $this->assertFalse(CommandeResource::canCreate());
    }

    public function test_un_compte_desactive_ne_peut_plus_acceder_a_l_administration(): void
    {
        $admin = $this->admin();
        $admin->update(['actif' => false]);

        $reponse = $this->actingAs($admin)->get('/admin');

        $this->assertNotSame(200, $reponse->getStatusCode());
    }

    public function test_les_parametres_et_contenus_modifies_sont_journalises(): void
    {
        $parametre = Parametre::where('cle', 'horaires')->firstOrFail();
        $parametre->update(['valeur' => 'Lundi à vendredi']);

        $this->assertDatabaseHas('journal', ['action' => 'modification', 'cible_type' => 'Parametre']);
    }

    public function test_changer_le_statut_depuis_l_ecran_refuse_une_transition_interdite(): void
    {
        $admin = $this->admin();
        $commande = $this->commande();

        Livewire::actingAs($admin)
            ->test(VoirCommande::class, ['record' => $commande->getRouteKey()])
            ->callAction('changerStatut', ['statut' => StatutCommande::EN_TRAITEMENT])
            ->assertHasActionErrors(['statut']);

        // La transition n'est pas proposée par l'écran : nouvelle → en traitement est absente du menu.
        $this->assertSame(StatutCommande::NOUVELLE, $commande->fresh()->statut);
        $this->assertDatabaseCount('historique_statuts', 0);
    }

    public function test_les_pages_d_administration_repondent_pour_une_administratrice(): void
    {
        $admin = $this->admin();
        $commande = $this->commande();
        $service = Service::where('slug', 'cv-professionnel')->firstOrFail();

        $this->actingAs($admin);

        foreach ([
            '/admin', '/admin/commandes', "/admin/commandes/{$commande->id}", '/admin/services', "/admin/services/{$service->id}/edit",
            '/admin/realisations', '/admin/realisations/create', '/admin/temoignages', '/admin/contenus',
            '/admin/parametres', '/admin/utilisateurs', '/admin/utilisateurs/create', '/admin/journal', '/admin/clients', '/admin/contacts',
        ] as $page) {
            $this->get($page)->assertOk();
        }
    }
}
