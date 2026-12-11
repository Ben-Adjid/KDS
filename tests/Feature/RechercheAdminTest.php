<?php

namespace Tests\Feature;

use App\Filament\Resources\Commandes\Pages\ListCommandes;
use App\Filament\Resources\Contacts\Pages\ListContacts;
use App\Filament\Resources\Realisations\Pages\ListRealisations;
use App\Filament\Resources\Temoignages\Pages\ListTemoignages;
use App\Models\Commande;
use App\Models\DemandeContact;
use App\Models\Realisation;
use App\Models\Service;
use App\Models\Temoignage;
use App\Models\User;
use App\Support\StatutCommande;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class RechercheAdminTest extends TestCase
{
    use RefreshDatabase;

    private function connecter(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->actingAs(User::factory()->create(['actif' => true]));
    }

    public function test_les_contacts_se_cherchent_par_email_et_telephone(): void
    {
        $this->connecter();
        $ami = DemandeContact::create(['nom' => 'Awa', 'email' => 'awa@exemple.td', 'telephone' => '66111222', 'message' => 'Bonjour', 'consentement_at' => now()]);
        $autre = DemandeContact::create(['nom' => 'Bakary', 'email' => 'bakary@exemple.td', 'telephone' => '99333444', 'message' => 'Salut', 'consentement_at' => now()]);

        Livewire::test(ListContacts::class)->searchTable('awa@exemple')
            ->assertCanSeeTableRecords([$ami])->assertCanNotSeeTableRecords([$autre]);

        Livewire::test(ListContacts::class)->searchTable('99333')
            ->assertCanSeeTableRecords([$autre])->assertCanNotSeeTableRecords([$ami]);
    }

    public function test_les_temoignages_se_cherchent_par_ville(): void
    {
        $this->connecter();
        $ndjamena = Temoignage::create(['prenom' => 'Fatimé', 'ville' => 'N\'Djamena', 'texte' => 'Bien', 'note' => 5, 'publie' => false]);
        $autre = Temoignage::create(['prenom' => 'Hawa', 'ville' => 'Moundou', 'texte' => 'Bien', 'note' => 4, 'publie' => false]);

        Livewire::test(ListTemoignages::class)->searchTable('Moundou')
            ->assertCanSeeTableRecords([$autre])->assertCanNotSeeTableRecords([$ndjamena]);
    }

    public function test_les_commandes_se_cherchent_par_email_et_service(): void
    {
        $this->connecter();
        $service = Service::where('slug', 'cv-professionnel')->firstOrFail();
        $commande = Commande::create([
            'numero' => 'KDS-TEST-1', 'jeton_demande' => 'jeton-test-1', 'service_id' => $service->id, 'format' => 'pdf', 'description' => 'Test',
            'nom' => 'Hawa', 'telephone' => '66000001', 'email' => 'hawa@exemple.td', 'pays' => 'TD',
            'statut' => StatutCommande::NOUVELLE, 'montant_fcfa' => 4500, 'consentement_at' => now(),
        ]);
        $autre = Commande::create([
            'numero' => 'KDS-TEST-2', 'jeton_demande' => 'jeton-test-2', 'service_id' => $service->id, 'format' => 'pdf', 'description' => 'Test',
            'nom' => 'Moussa', 'telephone' => '66000002', 'email' => 'moussa@exemple.td', 'pays' => 'TD',
            'statut' => StatutCommande::NOUVELLE, 'montant_fcfa' => 4500, 'consentement_at' => now(),
        ]);

        Livewire::test(ListCommandes::class)->searchTable('hawa@exemple')
            ->assertCanSeeTableRecords([$commande])->assertCanNotSeeTableRecords([$autre]);

        Livewire::test(ListCommandes::class)->searchTable($service->nom)
            ->assertCanSeeTableRecords([$commande, $autre]);
    }

    public function test_les_realisations_se_cherchent_par_service(): void
    {
        $this->connecter();
        $service = Service::where('slug', 'cv-professionnel')->firstOrFail();
        $avecService = Realisation::create(['titre' => 'Exemple A', 'type' => 'cv', 'service_id' => $service->id, 'anonymisee' => false, 'publiee' => false]);
        $sansService = Realisation::create(['titre' => 'Exemple B', 'type' => 'cv', 'anonymisee' => false, 'publiee' => false]);

        Livewire::test(ListRealisations::class)->searchTable($service->nom)
            ->assertCanSeeTableRecords([$avecService])->assertCanNotSeeTableRecords([$sansService]);
    }
}
