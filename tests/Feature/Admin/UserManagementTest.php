<?php

use App\Livewire\Admin\UserManagement;
use App\Models\Division;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Livewire\Livewire;

function makeAdmin(): User
{
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();

    $admin = User::factory()->create(['is_active' => true]);
    $role = Role::where('name', 'admin')->first();
    $admin->roles()->attach($role->id, ['assigned_by' => $admin->id, 'assigned_at' => now()]);

    return $admin;
}

function makeRole(string $name, string $display): Role
{
    return Role::firstOrCreate(['name' => $name], ['display_name' => $display]);
}

test('admin can view user management page', function () {
    $admin = makeAdmin();
    $this->actingAs($admin)->get(route('admin.users'))->assertOk();
});

test('non-admin cannot access user management', function () {
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();

    $user = User::factory()->create(['is_active' => true]);
    $role = Role::where('name', 'requester')->first();
    $user->roles()->attach($role->id, ['assigned_by' => $user->id, 'assigned_at' => now()]);

    $this->actingAs($user)->get(route('admin.users'))->assertForbidden();
});

test('admin can create a new user', function () {
    $admin = makeAdmin();
    $division = Division::factory()->create();
    $sdmRole = Role::where('name', 'sdm')->first();

    Livewire::actingAs($admin)
        ->test(UserManagement::class)
        ->set('name', 'John Doe')
        ->set('email', 'john@example.com')
        ->set('password', 'password123')
        ->set('divisionId', $division->id)
        ->set('roleId', $sdmRole->id)
        ->set('isActive', true)
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('users', ['email' => 'john@example.com']);
});

test('admin cannot create user with duplicate email', function () {
    $admin = makeAdmin();
    User::factory()->create(['email' => 'existing@example.com']);

    Livewire::actingAs($admin)
        ->test(UserManagement::class)
        ->set('name', 'Another')
        ->set('email', 'existing@example.com')
        ->set('password', 'password123')
        ->call('save')
        ->assertHasErrors(['email']);
});

test('admin can toggle user active status', function () {
    $admin = makeAdmin();
    $target = User::factory()->create(['is_active' => true]);
    $role = Role::where('name', 'requester')->first();
    $target->roles()->attach($role->id, ['assigned_by' => $admin->id, 'assigned_at' => now()]);

    Livewire::actingAs($admin)
        ->test(UserManagement::class)
        ->call('toggleActive', $target->id);

    expect($target->fresh()->is_active)->toBeFalse();
});

test('admin cannot deactivate their own account', function () {
    $admin = makeAdmin();

    Livewire::actingAs($admin)
        ->test(UserManagement::class)
        ->call('toggleActive', $admin->id);

    expect($admin->fresh()->is_active)->toBeTrue();
});

test('admin cannot delete the last admin', function () {
    $admin = makeAdmin();

    Livewire::actingAs($admin)
        ->test(UserManagement::class)
        ->set('deleteId', $admin->id)
        ->call('delete');

    $this->assertDatabaseHas('users', ['id' => $admin->id, 'deleted_at' => null]);
});

test('user cannot escalate their own privileges', function () {
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();

    $user = User::factory()->create(['is_active' => true]);
    $role = Role::where('name', 'requester')->first();
    $user->roles()->attach($role->id, ['assigned_by' => $user->id, 'assigned_at' => now()]);

    $this->actingAs($user)->get(route('admin.users'))->assertForbidden();
});
