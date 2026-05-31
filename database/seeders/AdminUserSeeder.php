<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Crée un compte administrateur de base.
     * Les identifiants viennent du .env pour éviter d'avoir un mot de passe en dur.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@aux4saisons.fr');
        $name = env('ADMIN_NAME', 'Administrateur');
        $password = env('ADMIN_PASSWORD', 'ChangeMoi2026!');

        User::updateOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => Hash::make($password),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        $this->command->info("✓ Compte admin créé/mis à jour : {$email}");
    }
}
