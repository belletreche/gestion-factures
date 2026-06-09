<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        $roles = [
            ['name' => 'ROLE_ADMIN', 'label' => 'Administrateur'],
            ['name' => 'ROLE_USER', 'label' => 'Utilisateur'],
            ['name' => 'ROLE_FACTURE', 'label' => 'Gestionnaire Factures'],
            ['name' => 'ROLE_SECRETAIRE', 'label' => 'Secrétaire'],
            ['name' => 'ROLE_DIRECTEUR', 'label' => 'Directeur'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(
                ['name' => $role['name']],
                ['label' => $role['label']]
            );
        }
    }
}
