<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageConnexionAdminTest extends TestCase
{
    public function test_la_connexion_admin_propose_un_retour_vers_le_site(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('Retour au site')
            ->assertSee(route('accueil'), false);
    }
}
