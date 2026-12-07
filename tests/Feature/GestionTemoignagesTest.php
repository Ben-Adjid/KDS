<?php

namespace Tests\Feature;

use App\Filament\Resources\Temoignages\Pages\ListTemoignages;
use App\Filament\Resources\Temoignages\TemoignageResource;
use App\Models\Temoignage;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

// Gestion des témoignages par la fondatrice : publier, retirer du site, supprimer, restaurer.
class GestionTemoignagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
    }

    private function admin(): User
    {
        return User::create([
            'name' => 'Administratrice test', 'email' => 'admin.gestion@kds.test',
            'password' => 'motdepasse-de-test-1', 'role' => 'administratrice', 'actif' => true,
        ]);
    }

    private function temoignage(bool $publie = false): Temoignage
    {
        return Temoignage::create([
            'prenom' => 'Awa', 'texte' => 'Texte de test assez long.', 'note' => 5,
            'publie' => $publie, 'accord_at' => now(),
        ]);
    }

    public function test_on_peut_retirer_un_temoignage_publie_puis_le_republier(): void
    {
        $temoignage = $this->temoignage(publie: true);
        $liste = Livewire::actingAs($this->admin())->test(ListTemoignages::class);

        $liste->callTableAction('retirer', $temoignage)->callMountedAction();
        $this->assertFalse($temoignage->fresh()->publie);

        $liste->callTableAction('publier', $temoignage)->callMountedAction();
        $this->assertTrue($temoignage->fresh()->publie);
    }

    public function test_un_temoignage_supprime_disparait_puis_se_restaure(): void
    {
        $temoignage = $this->temoignage(publie: true);
        $liste = Livewire::actingAs($this->admin())->test(ListTemoignages::class);

        $liste->callTableAction('delete', $temoignage)->callMountedAction();
        $this->assertSoftDeleted('temoignages', ['id' => $temoignage->id]);
        $this->get('/temoignages')->assertDontSee('Texte de test assez long');

        $liste->callTableAction('restore', $temoignage);
        $this->assertNull($temoignage->fresh()->deleted_at);
        $this->assertFalse($temoignage->fresh()->publie, 'Un témoignage restauré n\'est pas republié automatiquement.');
    }

    public function test_le_badge_compte_les_temoignages_a_valider(): void
    {
        $this->temoignage(publie: false);
        $this->temoignage(publie: true);

        $this->assertSame('1', TemoignageResource::getNavigationBadge());
    }
}
