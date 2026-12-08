<?php

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;

test('login screen can be rendered', function () {
    $this->get(route('login'))->assertOk();
});

test('user can login with correct credentials', function () {
    $user = User::factory()->create([
        'password' => bcrypt('password'),
        'is_active' => true,
    ]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirect();

    $this->assertAuthenticatedAs($user);
});

test('user cannot login with wrong password', function () {
    $user = User::factory()->create(['password' => bcrypt('correct')]);

    $this->post(route('login.store'), [
        'email' => $user->email,
        'password' => 'wrong',
    ])->assertSessionHasErrors();

    $this->assertGuest();
});

test('user without role is redirected to no-role page', function () {
    $user = User::factory()->create([
        'email_verified_at' => now(),
        'is_active' => true,
    ]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route('no-role'));
});

test('admin is redirected to admin dashboard', function () {
    (new RoleSeeder)->run();

    $admin = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $role = Role::where('name', 'admin')->first();
    $admin->roles()->attach($role->id, ['assigned_by' => $admin->id, 'assigned_at' => now()]);

    $this->actingAs($admin)
        ->get(route('dashboard'))
        ->assertRedirect(route('admin.dashboard'));
});

test('sdm is redirected to sdm dashboard', function () {
    (new RoleSeeder)->run();

    $user = User::factory()->create(['is_active' => true, 'email_verified_at' => now()]);
    $role = Role::where('name', 'sdm')->first();
    $user->roles()->attach($role->id, ['assigned_by' => $user->id, 'assigned_at' => now()]);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertRedirect(route('sdm.dashboard'));
});

test('unauthenticated user cannot access dashboard', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

test('user can logout', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    $this->post(route('logout'))->assertRedirect();

    $this->assertGuest();
});
