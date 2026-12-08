<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PageConnexionAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_la_connexion_admin_propose_un_retour_vers_le_site(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Retour au site')
            ->assertSee(route('accueil'), false);
    }
}
