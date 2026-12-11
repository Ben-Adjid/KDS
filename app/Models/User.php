<?php

namespace App\Models;

use App\Models\Concerns\Journalise;
use Database\Factories\UserFactory;
use Filament\Models\Contracts\FilamentUser;
use Filament\Models\Contracts\HasAvatar;
use Filament\Panel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// Administrateurs (cahier §9 : compte nominatif, pas d'inscription publique).
#[Fillable(['name', 'email', 'password', 'role', 'actif'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable implements FilamentUser, HasAvatar
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Journalise, Notifiable, SoftDeletes;

    protected function journalExclus(): array
    {
        return ['password', 'remember_token', 'tentatives_echouees', 'bloque_jusqu_a', 'derniere_connexion'];
    }

    // Cahier §9 : cinq tentatives erronées, puis blocage de 15 minutes.
    public const TENTATIVES_MAXIMUM = 5;

    public const DUREE_BLOCAGE_MINUTES = 15;

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'actif' => 'boolean',
            'bloque_jusqu_a' => 'datetime',
            'derniere_connexion' => 'datetime',
        ];
    }

    // Avatar de l'administration : la photo de la fondatrice (Paramètres), sinon les initiales.
    public function getFilamentAvatarUrl(): ?string
    {
        return image_optimisee('photo_fondatrice', 120);
    }

    public function canAccessPanel(Panel $panel): bool
    {
        return $this->actif && ! $this->estBloque();
    }

    public function estBloque(): bool
    {
        return $this->bloque_jusqu_a !== null && $this->bloque_jusqu_a->isFuture();
    }

    // Enregistre un échec de connexion ; le compte est bloqué à la cinquième erreur.
    public function enregistrerEchecConnexion(): void
    {
        $this->tentatives_echouees++;

        if ($this->tentatives_echouees >= self::TENTATIVES_MAXIMUM) {
            $this->bloque_jusqu_a = now()->addMinutes(self::DUREE_BLOCAGE_MINUTES);
            $this->tentatives_echouees = 0;
        }

        $this->save();
    }

    public function enregistrerConnexionReussie(): void
    {
        $this->forceFill([
            'tentatives_echouees' => 0,
            'bloque_jusqu_a' => null,
            'derniere_connexion' => now(),
        ])->save();
    }
}
