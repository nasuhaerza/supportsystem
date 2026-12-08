<?php

use App\Livewire\Admin\DivisionManagement;
use App\Models\Division;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\RoleSeeder;
use Livewire\Livewire;

function makeAdminUser(): User
{
    // Seed roles & permissions once
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();

    $admin = User::factory()->create(['is_active' => true]);
    $role = Role::where('name', 'admin')->first();
    $admin->roles()->attach($role->id, ['assigned_by' => $admin->id, 'assigned_at' => now()]);

    return $admin;
}

test('admin can view division management page', function () {
    $admin = makeAdminUser();
    $this->actingAs($admin)->get(route('admin.divisions'))->assertOk();
});

test('admin can create a division', function () {
    $admin = makeAdminUser();

    Livewire::actingAs($admin)
        ->test(DivisionManagement::class)
        ->set('name', 'Engineering')
        ->set('code', 'ENG')
        ->set('description', 'Engineering division')
        ->set('isActive', true)
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('divisions', ['code' => 'ENG']);
});

test('duplicate division code is rejected', function () {
    $admin = makeAdminUser();
    Division::factory()->create(['code' => 'DUP']);

    Livewire::actingAs($admin)
        ->test(DivisionManagement::class)
        ->set('name', 'Another Division')
        ->set('code', 'DUP')
        ->call('save')
        ->assertHasErrors(['code']);
});

test('admin can update a division', function () {
    $admin = makeAdminUser();
    $division = Division::factory()->create(['name' => 'Old Name', 'code' => 'OLD']);

    Livewire::actingAs($admin)
        ->test(DivisionManagement::class)
        ->set('editingId', $division->id)
        ->set('name', 'New Name')
        ->set('code', 'OLD')
        ->set('isActive', true)
        ->call('save')
        ->assertHasNoErrors();

    expect($division->fresh()->name)->toBe('New Name');
});

test('division with members cannot be deleted', function () {
    $admin = makeAdminUser();
    $division = Division::factory()->create();
    User::factory()->create(['division_id' => $division->id]);

    Livewire::actingAs($admin)
        ->test(DivisionManagement::class)
        ->set('deleteId', $division->id)
        ->call('delete');

    $this->assertDatabaseHas('divisions', ['id' => $division->id]);
});

test('admin can toggle division active status', function () {
    $admin = makeAdminUser();
    $division = Division::factory()->create(['is_active' => true]);

    Livewire::actingAs($admin)
        ->test(DivisionManagement::class)
        ->call('toggleActive', $division->id);

    expect($division->fresh()->is_active)->toBeFalse();
});

test('non-admin cannot access division management', function () {
    (new RoleSeeder)->run();
    (new PermissionSeeder)->run();

    $user = User::factory()->create(['is_active' => true]);
    $role = Role::where('name', 'requester')->first();
    $user->roles()->attach($role->id, ['assigned_by' => $user->id, 'assigned_at' => now()]);

    $this->actingAs($user)->get(route('admin.divisions'))->assertForbidden();
});
