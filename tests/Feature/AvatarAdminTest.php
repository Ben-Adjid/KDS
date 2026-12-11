<?php

namespace Tests\Feature;

use App\Models\Parametre;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AvatarAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_l_avatar_de_l_admin_est_la_photo_de_la_fondatrice(): void
    {
        Storage::fake('public');
        Storage::disk('public')->put('identite/fondatrice.jpg', 'jpeg');
        Parametre::updateOrCreate(['cle' => 'photo_fondatrice'], ['valeur' => 'identite/fondatrice.jpg']);

        $utilisateur = User::factory()->make();

        $this->assertNotNull($utilisateur->getFilamentAvatarUrl());
    }

    public function test_sans_photo_l_avatar_reste_vide(): void
    {
        Storage::fake('public');

        $this->assertNull((new User)->getFilamentAvatarUrl());
    }
}
