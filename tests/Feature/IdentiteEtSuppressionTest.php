<?php

namespace Tests\Feature;

use App\Filament\Resources\Contacts\Pages\ListContacts;
use App\Filament\Resources\Parametres\Pages\EditParametre;
use App\Filament\Resources\Realisations\Pages\ListRealisations;
use App\Filament\Resources\Temoignages\Pages\ListTemoignages;
use App\Models\DemandeContact;
use App\Models\Parametre;
use App\Models\Realisation;
use App\Models\Temoignage;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Filament\Actions\DeleteAction;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;
use Tests\TestCase;

// Logo et photo de la fondatrice téléversés depuis l'administration ; suppression confirmée
// des réalisations et des témoignages.
class IdentiteEtSuppressionTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        Storage::fake('public');
    }

    private function admin(): User
    {
        return User::create([
            'name' => 'Administratrice test',
            'email' => 'admin-identite@test.local',
            'password' => 'mot-de-passe-long-1',
            'role' => 'administratrice',
            'actif' => true,
        ]);
    }

    public function test_sans_image_le_site_affiche_le_repere_par_defaut(): void
    {
        $this->get('/')->assertDontSee('identite/', false);
        $this->get('/a-propos')->assertSee('PHOTO : À FOURNIR');
    }

    public function test_le_logo_et_la_photo_televerses_apparaissent_sur_le_site(): void
    {
        Storage::disk('public')->put('identite/logo.png', 'contenu');
        Storage::disk('public')->put('identite/fondatrice.jpg', 'contenu');
        Parametre::where('cle', 'logo')->update(['valeur' => 'identite/logo.png']);
        Parametre::where('cle', 'photo_fondatrice')->update(['valeur' => 'identite/fondatrice.jpg']);

        $this->get('/')->assertSee('identite/logo.png', false);
        $this->get('/a-propos')
            ->assertSee('identite/fondatrice.jpg', false)
            ->assertDontSee('PHOTO : À FOURNIR');
    }

    public function test_une_image_absente_du_disque_n_est_pas_affichee(): void
    {
        Parametre::where('cle', 'logo')->update(['valeur' => 'identite/disparu.png']);

        $this->get('/')->assertDontSee('identite/disparu.png', false);
    }

    public function test_televerser_le_logo_depuis_les_parametres(): void
    {
        $logo = Parametre::where('cle', 'logo')->firstOrFail();

        Livewire::actingAs($this->admin())
            ->test(EditParametre::class, ['record' => $logo->getRouteKey()])
            ->fillForm(['valeur' => UploadedFile::fake()->image('logo.png', 200, 200)])
            ->call('save')
            ->assertHasNoFormErrors();

        $chemin = $logo->fresh()->valeur;

        $this->assertNotNull($chemin);
        Storage::disk('public')->assertExists($chemin);
        // Le logo s'affiche dans sa version allégée (WebP mis en cache), créée à partir du fichier téléversé.
        $this->get('/')->assertSee('optimisees/', false);
        $this->assertSame(1, count(Storage::disk('public')->files('optimisees')));
    }

    public function test_marquer_un_message_de_contact_traite_l_enregistre(): void
    {
        $message = DemandeContact::create([
            'nom' => 'Message test', 'message' => 'Message à marquer traité.', 'consentement_at' => now(),
        ]);

        Livewire::actingAs($this->admin())
            ->test(ListContacts::class)
            ->callTableAction('marquerTraitee', $message)
            ->callMountedAction()
            ->assertNotified('Message enregistré comme traité');

        $this->assertNotNull($message->fresh()->traitee_at);
    }

    public function test_supprimer_un_temoignage_depuis_la_liste(): void
    {
        $temoignage = Temoignage::create([
            'prenom' => 'Aminata', 'texte' => 'Témoignage à supprimer.', 'publie' => false,
        ]);

        Livewire::actingAs($this->admin())
            ->test(ListTemoignages::class)
            ->callTableAction(DeleteAction::getDefaultName(), $temoignage)
            ->callMountedAction()
            ->assertNotified('Témoignage supprimé');

        // Suppression douce : la ligne reste en base, mais n'est plus affichée.
        $this->assertSoftDeleted('temoignages', ['id' => $temoignage->id]);
        $this->get('/temoignages')->assertDontSee('Témoignage à supprimer.');
    }

    public function test_supprimer_une_realisation_la_retire_du_site(): void
    {
        $realisation = Realisation::create([
            'titre' => 'Réalisation à supprimer', 'type' => 'amelioration', 'anonymisee' => true,
            'publiee' => true, 'accord_at' => now(),
        ]);

        Livewire::actingAs($this->admin())
            ->test(ListRealisations::class)
            ->callTableAction(DeleteAction::getDefaultName(), $realisation)
            ->callMountedAction()
            ->assertNotified('Réalisation supprimée');

        $this->assertSoftDeleted('realisations', ['id' => $realisation->id]);
        $this->get('/realisations')->assertDontSee('Réalisation à supprimer');
    }
}
