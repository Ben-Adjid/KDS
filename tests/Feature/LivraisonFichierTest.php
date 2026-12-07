<?php

namespace Tests\Feature;

use App\Actions\SauvegarderFichiers;
use App\Actions\TeleverserFichierCommande;
use App\Filament\Resources\Commandes\Pages\VoirCommande;
use App\Models\Commande;
use App\Models\Correction;
use App\Models\HistoriqueStatut;
use App\Models\Parametre;
use App\Models\Service;
use App\Models\User;
use App\Support\MessagesClient;
use App\Support\StatutCommande;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Symfony\Component\Process\Process;
use Tests\TestCase;

// Travail livré : dépôt par l'administration, aperçu filigrané, validation, téléchargement, corrections et conservation.
class LivraisonFichierTest extends TestCase
{
    use RefreshDatabase;

    private const JETON = '33333333-4444-4555-8666-777777777777';

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        Storage::fake('local');
    }

    private function pdftoppmDisponible(): bool
    {
        $processus = new Process([config('kds.pdftoppm'), '-v']);
        $processus->run();

        return $processus->isSuccessful();
    }

    private function commande(string $statut): Commande
    {
        $commande = Commande::create([
            'numero' => Commande::prochainNumero(),
            'service_id' => Service::where('slug', 'cv-professionnel')->value('id'),
            'format' => 'pdf',
            'description' => 'Description suffisante du besoin de test.',
            'nom' => 'Aminata Ndoubé',
            'telephone' => '+23566123456',
            'pays' => 'TD',
            'statut' => $statut,
            'montant_fcfa' => 5000,
            'consentement_at' => now(),
        ]);

        // Le jeton n'est pas saisissable par formulaire : il est posé directement, comme le fait l'administration.
        $commande->forceFill(['jeton_validation' => self::JETON])->save();

        return $commande;
    }

    // Dépose le PDF de test comme le fait l'administration (copie du fichier, aperçu filigrané).
    private function deposer(Commande $commande): void
    {
        $copie = sys_get_temp_dir().DIRECTORY_SEPARATOR.Str::uuid().'.pdf';
        copy(base_path('tests/fixtures/travail-exemple.pdf'), $copie);

        app(TeleverserFichierCommande::class)($commande, $copie, 'travail-exemple.pdf');
        @unlink($copie);
        $commande->refresh();
    }

    public function test_le_travail_est_depose_avec_son_apercu_filigrane(): void
    {
        if (! $this->pdftoppmDisponible()) {
            $this->markTestSkipped('pdftoppm (Poppler) est absent : aperçu non testable.');
        }

        $commande = $this->commande(StatutCommande::EN_TRAITEMENT);
        $this->deposer($commande);

        $this->assertNotNull($commande->fichier_chemin);
        $this->assertSame('travail-exemple.pdf', $commande->fichier_nom);
        $this->assertSame(2, $commande->apercu_pages);
        Storage::disk('local')->assertExists('apercus/commandes/'.$commande->id.'/1.png');
        Storage::disk('local')->assertExists('apercus/commandes/'.$commande->id.'/2.png');
    }

    public function test_un_word_sans_pdf_d_apercu_est_refuse(): void
    {
        $commande = $this->commande(StatutCommande::EN_TRAITEMENT);
        $copie = sys_get_temp_dir().DIRECTORY_SEPARATOR.Str::uuid().'.docx';
        file_put_contents($copie, 'contenu');

        $this->expectException(ValidationException::class);
        app(TeleverserFichierCommande::class)($commande, $copie, 'lettre.docx');
    }

    public function test_un_format_non_autorise_est_refuse(): void
    {
        $commande = $this->commande(StatutCommande::EN_TRAITEMENT);
        $copie = sys_get_temp_dir().DIRECTORY_SEPARATOR.Str::uuid().'.exe';
        file_put_contents($copie, 'x');

        $this->expectException(ValidationException::class);
        app(TeleverserFichierCommande::class)($commande, $copie, 'virus.exe');
    }

    public function test_l_apercu_est_visible_avant_validation_mais_pas_avant_le_depot(): void
    {
        if (! $this->pdftoppmDisponible()) {
            $this->markTestSkipped('pdftoppm (Poppler) est absent.');
        }

        $commande = $this->commande(StatutCommande::EN_VALIDATION);
        $this->deposer($commande);

        $this->get('/validation/'.self::JETON.'/apercu/1')->assertOk()->assertHeader('Content-Type', 'image/png');
        $this->get('/validation/'.self::JETON.'/apercu/3')->assertNotFound();

        $commande->update(['statut' => StatutCommande::EN_TRAITEMENT]);
        $this->get('/validation/'.self::JETON.'/apercu/1')->assertNotFound();
    }

    public function test_le_telechargement_est_bloque_avant_validation_et_permis_apres(): void
    {
        $commande = $this->commande(StatutCommande::EN_VALIDATION);
        $commande->forceFill(['fichier_chemin' => 'fichiers/commandes/x/travail.pdf', 'fichier_nom' => 'travail.pdf', 'fichier_envoye_at' => now()])->save();
        Storage::disk('local')->put('fichiers/commandes/x/travail.pdf', 'contenu');

        $this->get('/validation/'.self::JETON)->assertOk()->assertSee('disponible après validation');
        $this->get('/validation/'.self::JETON.'/telechargement')->assertNotFound();

        $this->post('/validation/'.self::JETON, ['commentaire' => 'Très bon travail, merci beaucoup.'])
            ->assertRedirect(route('validation.show', self::JETON));

        $this->get('/validation/'.self::JETON)->assertOk()->assertSee('Télécharger mon document');
        $this->get('/validation/'.self::JETON.'/telechargement')->assertOk()->assertDownload('travail.pdf');
        $this->assertSame(1, $commande->fresh()->nb_telechargements);
    }

    public function test_le_lien_de_temoignage_apparait_a_la_validation(): void
    {
        $commande = $this->commande(StatutCommande::EN_VALIDATION);

        $this->post('/validation/'.self::JETON, ['commentaire' => 'Très bon travail, merci beaucoup.']);

        $commande->refresh();
        $this->assertNotNull($commande->jeton_temoignage);
        $this->get('/validation/'.self::JETON)->assertOk()->assertSee('/temoignage/'.$commande->jeton_temoignage, false);
    }

    public function test_une_correction_avant_validation_repasse_le_dossier_en_traitement(): void
    {
        $commande = $this->commande(StatutCommande::EN_VALIDATION);

        $this->post('/validation/'.self::JETON.'/correction', ['correction' => 'Le titre du poste est à corriger.'])
            ->assertSessionHasNoErrors();

        $commande->refresh();
        $this->assertSame(StatutCommande::EN_TRAITEMENT, $commande->statut);
        $this->assertSame('avant', $commande->signalement_phase);
        $this->assertSame(self::JETON, $commande->jeton_validation, 'Le lien reste le même pour la nouvelle version.');
    }

    public function test_une_correction_avant_validation_exige_un_texte_suffisant(): void
    {
        $commande = $this->commande(StatutCommande::EN_VALIDATION);

        $this->post('/validation/'.self::JETON.'/correction', ['correction' => 'Non'])->assertSessionHasErrors('correction');
        $this->assertSame(StatutCommande::EN_VALIDATION, $commande->fresh()->statut);
    }

    public function test_un_signalement_apres_validation_est_accepte_dans_le_delai(): void
    {
        $commande = $this->commande(StatutCommande::LIVREE);
        $commande->forceFill(['validation_client_at' => now()->subHours(2), 'date_livraison' => now()])->save();

        $this->post('/validation/'.self::JETON.'/signalement', ['signalement' => 'Une date est erronée dans l\'expérience.'])
            ->assertSessionHasNoErrors();

        $commande->refresh();
        $this->assertSame('apres', $commande->signalement_phase);
        $this->assertSame(1, Correction::where('commande_id', $commande->id)->count());
    }

    public function test_un_signalement_apres_le_delai_est_refuse(): void
    {
        $commande = $this->commande(StatutCommande::LIVREE);
        $commande->forceFill(['validation_client_at' => now()->subHours(49), 'date_livraison' => now()->subHours(49)])->save();

        $this->post('/validation/'.self::JETON.'/signalement', ['signalement' => 'Une date est erronée dans l\'expérience.'])
            ->assertSessionHasErrors('signalement');
        $this->assertNull($commande->fresh()->signalement_client_at);
    }

    public function test_le_delai_de_signalement_se_regle_par_la_fondatrice(): void
    {
        Parametre::where('cle', 'fenetre_signalement_heures')->update(['valeur' => '24']);

        $commande = $this->commande(StatutCommande::LIVREE);
        $commande->forceFill(['validation_client_at' => now()->subHours(25), 'date_livraison' => now()->subHours(25)])->save();

        $this->post('/validation/'.self::JETON.'/signalement', ['signalement' => 'Une date est erronée dans l\'expérience.'])
            ->assertSessionHasErrors('signalement');
    }

    public function test_la_conservation_supprime_le_fichier_au_terme_du_delai(): void
    {
        Parametre::where('cle', 'conservation_fichier_mois')->update(['valeur' => '12']);

        $ancien = $this->commande(StatutCommande::CLOTUREE);
        $ancien->forceFill(['fichier_chemin' => 'fichiers/commandes/a/ancien.pdf', 'fichier_nom' => 'ancien.pdf', 'date_livraison' => now()->subMonths(13)])->save();
        Storage::disk('local')->put('fichiers/commandes/a/ancien.pdf', 'contenu');

        $recent = Commande::create([
            'numero' => Commande::prochainNumero(), 'service_id' => Service::where('slug', 'cv-professionnel')->value('id'),
            'format' => 'pdf', 'description' => 'Description suffisante du besoin de test.', 'nom' => 'Récente', 'telephone' => '+23566000001',
            'pays' => 'TD', 'statut' => StatutCommande::LIVREE, 'consentement_at' => now(),
        ]);
        $recent->forceFill(['fichier_chemin' => 'fichiers/commandes/b/recent.pdf', 'fichier_nom' => 'recent.pdf', 'date_livraison' => now()->subMonths(2)])->save();
        Storage::disk('local')->put('fichiers/commandes/b/recent.pdf', 'contenu');

        $this->artisan('kds:purger-fichiers')->assertSuccessful();

        $this->assertNotNull($ancien->fresh()->fichier_supprime_at);
        Storage::disk('local')->assertMissing('fichiers/commandes/a/ancien.pdf');
        $this->assertNull($recent->fresh()->fichier_supprime_at);
        Storage::disk('local')->assertExists('fichiers/commandes/b/recent.pdf');
    }

    public function test_la_duree_de_conservation_se_regle_par_la_fondatrice(): void
    {
        Parametre::where('cle', 'conservation_fichier_mois')->update(['valeur' => '1']);

        $commande = $this->commande(StatutCommande::LIVREE);
        $commande->forceFill(['fichier_chemin' => 'fichiers/commandes/c/t.pdf', 'fichier_nom' => 't.pdf', 'date_livraison' => now()->subMonths(2)])->save();
        Storage::disk('local')->put('fichiers/commandes/c/t.pdf', 'contenu');

        $this->artisan('kds:purger-fichiers')->assertSuccessful();

        $this->assertNotNull($commande->fresh()->fichier_supprime_at);
    }

    public function test_une_correction_apres_validation_oblige_a_revalider_la_nouvelle_version(): void
    {
        $commande = $this->commande(StatutCommande::LIVREE);
        $commande->forceFill([
            'fichier_chemin' => 'fichiers/commandes/d/travail.pdf', 'fichier_nom' => 'travail.pdf', 'fichier_envoye_at' => now(),
            'validation_client_at' => now()->subHours(2), 'commentaire_validation' => 'Très bon travail, merci beaucoup.',
            'date_livraison' => now()->subHours(2),
        ])->save();
        Storage::disk('local')->put('fichiers/commandes/d/travail.pdf', 'contenu');

        $this->post('/validation/'.self::JETON.'/signalement', ['signalement' => 'Une date est erronée dans l\'expérience.'])
            ->assertSessionHasNoErrors();
        $this->assertSame(StatutCommande::EN_TRAITEMENT, $commande->fresh()->statut);

        $admin = User::firstOrCreate(['email' => 'admin.livraison@kds.test'], [
            'name' => 'Administratrice test', 'password' => 'motdepasse-de-test-1', 'role' => 'administratrice', 'actif' => true,
        ]);
        Livewire::actingAs($admin)
            ->test(VoirCommande::class, ['record' => $commande->getRouteKey()])
            ->callAction('envoyerValidation')
            ->callMountedAction()
            ->assertHasNoActionErrors();

        $renvoyee = $commande->fresh();
        $this->assertSame(StatutCommande::EN_VALIDATION, $renvoyee->statut);
        $this->assertNull($renvoyee->validation_client_at, 'La nouvelle version doit être validée à nouveau.');

        // Le client peut de nouveau valider, puis télécharger la nouvelle version.
        $this->post('/validation/'.self::JETON, ['commentaire' => 'Nouvelle version, merci beaucoup.'])
            ->assertRedirect(route('validation.show', self::JETON));
        $this->assertSame(StatutCommande::LIVREE, $commande->fresh()->statut);
        $this->get('/validation/'.self::JETON.'/telechargement')->assertOk();
    }

    public function test_le_message_whatsapp_de_validation_decrit_les_etapes(): void
    {
        $commande = $this->commande(StatutCommande::EN_VALIDATION);

        $texte = MessagesClient::texte(MessagesClient::VALIDATION, $commande);

        $this->assertStringContainsString('aperçu', $texte);
        $this->assertStringContainsString('/validation/'.self::JETON, $texte);
        $this->assertStringContainsString('validez', $texte);
        $this->assertStringContainsString('téléchargement', $texte);
        $this->assertStringNotContainsString('{', $texte, 'Tous les champs doivent être remplacés.');
    }

    public function test_l_anonymisation_supprime_aussi_le_fichier_livre(): void
    {
        $commande = $this->commande(StatutCommande::CLOTUREE);
        $commande->forceFill([
            'fichier_chemin' => 'fichiers/commandes/e/cv.pdf', 'fichier_nom' => 'cv.pdf',
            'fichier_envoye_at' => now(), 'date_livraison' => now()->subMonths(2),
        ])->save();
        Storage::disk('local')->put('fichiers/commandes/e/cv.pdf', 'contenu');

        // Clôturée il y a 31 jours : l'anonymisation est due.
        HistoriqueStatut::forceCreate([
            'commande_id' => $commande->id,
            'ancien_statut' => StatutCommande::LIVREE,
            'nouveau_statut' => StatutCommande::CLOTUREE,
            'created_at' => now()->subDays(31),
        ]);

        $this->artisan('kds:anonymiser-commandes')->assertSuccessful();

        $fraiche = $commande->fresh();
        $this->assertNotNull($fraiche->anonymisee_at);
        $this->assertNull($fraiche->fichier_chemin);
        $this->assertNotNull($fraiche->fichier_supprime_at);
        Storage::disk('local')->assertMissing('fichiers/commandes/e/cv.pdf');
    }

    public function test_la_sauvegarde_des_fichiers_livres_cree_une_archive(): void
    {
        $dossier = sys_get_temp_dir().DIRECTORY_SEPARATOR.Str::uuid();

        $this->assertNull(app(SauvegarderFichiers::class)($dossier), 'Sans fichier, aucune archive.');

        Storage::disk('local')->put('fichiers/commandes/f/travail.pdf', 'contenu');

        $chemin = app(SauvegarderFichiers::class)($dossier);

        $this->assertNotNull($chemin);
        $archive = new \ZipArchive;
        $this->assertTrue($archive->open($chemin) === true);
        $this->assertNotFalse($archive->locateName('fichiers/commandes/f/travail.pdf'));
        $archive->close();

        File::deleteDirectory($dossier);
    }
}
