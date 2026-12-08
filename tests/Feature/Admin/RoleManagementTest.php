<?php

use App\Livewire\Admin\RoleManagement;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Livewire\Livewire;

function makeAdminWithAllPerms(): User
{
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();

    $admin = User::factory()->create(['is_active' => true]);
    $role = Role::where('name', 'admin')->first();
    $admin->roles()->attach($role->id, ['assigned_by' => $admin->id, 'assigned_at' => now()]);

    return $admin;
}

test('admin can view role management page', function () {
    $admin = makeAdminWithAllPerms();
    $this->actingAs($admin)->get(route('admin.roles'))->assertOk();
});

test('non-admin cannot access role management', function () {
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();

    $user = User::factory()->create(['is_active' => true]);
    $role = Role::where('name', 'requester')->first();
    $user->roles()->attach($role->id, ['assigned_by' => $user->id, 'assigned_at' => now()]);

    $this->actingAs($user)->get(route('admin.roles'))->assertForbidden();
});

test('admin can create a new role', function () {
    $admin = makeAdminWithAllPerms();

    Livewire::actingAs($admin)
        ->test(RoleManagement::class)
        ->set('name', 'supervisor')
        ->set('displayName', 'Supervisor')
        ->set('description', 'Manages team')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('roles', ['name' => 'supervisor']);
});

test('duplicate role slug is rejected', function () {
    $admin = makeAdminWithAllPerms();
    Role::create(['name' => 'existing_role', 'display_name' => 'Existing']);

    Livewire::actingAs($admin)
        ->test(RoleManagement::class)
        ->set('name', 'existing_role')
        ->set('displayName', 'Duplicate')
        ->call('save')
        ->assertHasErrors(['name']);
});

test('admin can assign permissions to a role', function () {
    $admin = makeAdminWithAllPerms();
    $role = Role::create(['name' => 'test_role', 'display_name' => 'Test Role']);
    $perm = Permission::firstOrCreate(
        ['name' => 'test.perm'],
        ['display_name' => 'Test Permission', 'module' => 'test']
    );

    Livewire::actingAs($admin)
        ->test(RoleManagement::class)
        ->set('permRoleId', $role->id)
        ->set('selectedPermissions', [$perm->id])
        ->call('savePermissions')
        ->assertHasNoErrors();

    expect($role->permissions()->where('permissions.id', $perm->id)->exists())->toBeTrue();
});

test('role with users cannot be deleted', function () {
    $admin = makeAdminWithAllPerms();
    $role = Role::create(['name' => 'occupied_role', 'display_name' => 'Occupied']);
    $user = User::factory()->create();
    $user->roles()->attach($role->id, ['assigned_by' => $admin->id, 'assigned_at' => now()]);

    Livewire::actingAs($admin)
        ->test(RoleManagement::class)
        ->set('deleteId', $role->id)
        ->call('delete');

    $this->assertDatabaseHas('roles', ['id' => $role->id]);
});

test('sdm cannot manage roles', function () {
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();

    $user = User::factory()->create(['is_active' => true]);
    $role = Role::where('name', 'sdm')->first();
    $user->roles()->attach($role->id, ['assigned_by' => $user->id, 'assigned_at' => now()]);

    $this->actingAs($user)->get(route('admin.roles'))->assertForbidden();
});

test('finance cannot manage roles', function () {
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();

    $user = User::factory()->create(['is_active' => true]);
    $role = Role::where('name', 'finance')->first();
    $user->roles()->attach($role->id, ['assigned_by' => $user->id, 'assigned_at' => now()]);

    $this->actingAs($user)->get(route('admin.roles'))->assertForbidden();
});

test('pimpinan cannot manage roles', function () {
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();

    $user = User::factory()->create(['is_active' => true]);
    $role = Role::where('name', 'pimpinan')->first();
    $user->roles()->attach($role->id, ['assigned_by' => $user->id, 'assigned_at' => now()]);

    $this->actingAs($user)->get(route('admin.roles'))->assertForbidden();
});
