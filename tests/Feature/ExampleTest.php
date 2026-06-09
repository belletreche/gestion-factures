<?php

use App\Models\Role;
use App\Models\User;

beforeEach(function () {
    $this->withoutViews();
});

test('guest is redirected to login from home', function () {
    $this->get('/')
        ->assertRedirect(route('login'));
});

test('authenticated user can view the dashboard', function () {
    $role = Role::create(['name' => 'ROLE_USER', 'label' => 'Utilisateur']);
    $user = User::factory()->create(['role_id' => $role->id]);

    $this->actingAs($user)
        ->get('/dashboard')
        ->assertOk()
        ->assertSee('Tableau de bord');
});

test('regular user cannot access admin pages', function () {
    $role = Role::create(['name' => 'ROLE_USER', 'label' => 'Utilisateur']);
    $user = User::factory()->create(['role_id' => $role->id]);

    $this->actingAs($user)
        ->get('/invoices/create')
        ->assertForbidden();
});

test('admin can access users management', function () {
    $role = Role::create(['name' => 'ROLE_ADMIN', 'label' => 'Administrateur']);
    $admin = User::factory()->create(['role_id' => $role->id]);

    $this->actingAs($admin)
        ->get('/users')
        ->assertOk()
        ->assertSee('Utilisateurs');
});
