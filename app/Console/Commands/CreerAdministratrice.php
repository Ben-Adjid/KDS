<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

// Crée un compte administrateur nominatif. Le mot de passe est saisi à l'invite, jamais écrit dans le dépôt.
#[Signature('kds:creer-administratrice')]
#[Description('Crée un compte administrateur nominatif (sans inscription publique)')]
class CreerAdministratrice extends Command
{
    public function handle(): int
    {
        $nom = $this->ask('Nom complet');
        $email = $this->ask('Adresse e-mail');

        $validation = Validator::make(
            ['nom' => $nom, 'email' => $email],
            ['nom' => ['required', 'string', 'max:120'], 'email' => ['required', 'email', 'max:255', 'unique:users,email']],
        );

        if ($validation->fails()) {
            foreach ($validation->errors()->all() as $erreur) {
                $this->error($erreur);
            }

            return self::FAILURE;
        }

        $motDePasse = $this->secret('Mot de passe (12 caractères minimum)');

        if (strlen((string) $motDePasse) < 12) {
            $this->error('Le mot de passe doit contenir au moins 12 caractères.');

            return self::FAILURE;
        }

        if ($this->secret('Confirmez le mot de passe') !== $motDePasse) {
            $this->error('Les deux mots de passe ne correspondent pas.');

            return self::FAILURE;
        }

        User::create([
            'name' => $nom,
            'email' => $email,
            'password' => Hash::make($motDePasse),
            'role' => 'administratrice',
            'actif' => true,
        ]);

        $this->info('Compte administrateur créé.');

        return self::SUCCESS;
    }
}
