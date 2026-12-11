<?php

namespace Tests\Feature;

use App\Filament\Resources\Realisations\Pages\CreateRealisation;
use App\Filament\Resources\Realisations\Pages\ListRealisations;
use App\Filament\Resources\Realisations\RealisationResource;
use App\Models\Realisation;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FormulaireRealisationTest extends TestCase
{
    use RefreshDatabase;

    private function administratrice(): User
    {
        $this->seed(DatabaseSeeder::class);

        return User::factory()->create(['actif' => true]);
    }

    public function test_un_titre_vide_affiche_le_message_obligatoire(): void
    {
        $this->actingAs($this->administratrice());

        Livewire::test(CreateRealisation::class)
            ->fillForm(['titre' => '', 'type' => 'cv'])
            ->call('create')
            ->assertHasFormErrors(['titre' => 'required']);
    }

    public function test_publier_sans_accord_est_impossible(): void
    {
        $this->actingAs($this->administratrice());

        Livewire::test(CreateRealisation::class)
            ->fillForm([
                'titre' => 'CV test',
                'type' => 'cv',
                'service_id' => Service::where('slug', 'cv-professionnel')->firstOrFail()->id,
                'publiee' => true,
                'anonymisee' => true,
            ])
            ->call('create');

        // « Publiée » est grisée sans accord : elle est enregistrée à faux, la réalisation est créée non publiée.
        $this->assertDatabaseHas('realisations', ['titre' => 'CV test', 'publiee' => false]);
    }

    public function test_publiee_reste_grisee_sans_accord_ecrit(): void
    {
        $this->actingAs($this->administratrice());

        Livewire::test(CreateRealisation::class)
            ->fillForm(['anonymisee' => true])
            ->assertFormFieldIsDisabled('publiee');
    }

    public function test_publiee_se_debloque_quand_les_conditions_sont_reunies(): void
    {
        $this->actingAs($this->administratrice());

        Livewire::test(CreateRealisation::class)
            ->fillForm(['anonymisee' => true, 'accord_at' => now()->toDateString()])
            ->assertFormFieldIsEnabled('publiee');
    }

    public function test_une_realisation_complete_est_enregistree(): void
    {
        $this->actingAs($this->administratrice());

        Livewire::test(CreateRealisation::class)
            ->fillForm([
                'titre' => 'CV test',
                'type' => 'cv',
                'service_id' => Service::where('slug', 'cv-professionnel')->firstOrFail()->id,
                'anonymisee' => true,
                'accord_at' => now()->toDateString(),
                'publiee' => true,
            ])
            ->call('create')
            ->assertHasNoFormErrors()
            ->assertRedirect(RealisationResource::getUrl('index'));

        $this->assertDatabaseHas('realisations', ['titre' => 'CV test', 'publiee' => true]);
        $this->assertInstanceOf(Realisation::class, Realisation::first());
    }

    public function test_la_liste_affiche_le_statut_de_chaque_realisation(): void
    {
        $this->actingAs($this->administratrice());

        Realisation::create([
            'titre' => 'Prête', 'type' => 'cv', 'anonymisee' => true, 'accord_at' => now()->toDateString(), 'publiee' => false,
        ]);

        Livewire::test(ListRealisations::class)
            ->assertOk()
            ->assertSee('Prête à publier');
    }
}
