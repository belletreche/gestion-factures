<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::where('name', 'ROLE_ADMIN')->first();
        $factureRole = Role::where('name', 'ROLE_FACTURE')->first();
        $secretaireRole = Role::where('name', 'ROLE_SECRETAIRE')->first();
        $userRole = Role::where('name', 'ROLE_USER')->first();

        User::updateOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Administrateur',
                'password' => bcrypt('password'),
                'role_id' => $adminRole?->id,
            ]
        );

        User::updateOrCreate(
            ['email' => 'gestionnaire@example.com'],
            [
                'name' => 'Gestionnaire Factures',
                'password' => bcrypt('password'),
                'role_id' => $factureRole?->id,
            ]
        );

        User::updateOrCreate(
            ['email' => 'secretaire@example.com'],
            [
                'name' => 'Secrétaire',
                'password' => bcrypt('password'),
                'role_id' => $secretaireRole?->id,
            ]
        );

        User::updateOrCreate(
            ['email' => 'user@user.com'],
            [
                'name' => 'Utilisateur',
                'password' => bcrypt('password'),
                'role_id' => $userRole?->id,
            ]
        );
    }
}
