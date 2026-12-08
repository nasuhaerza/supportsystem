<?php

use App\Models\User;
use Illuminate\Support\Facades\Hash;

test('registration screen can be rendered', function () {
    $this->get(route('register'))->assertOk();
});

test('new users can register', function () {
    $this->post(route('register.store'), [
        'name' => 'Test User',
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertRedirect();

    $this->assertDatabaseHas('users', ['email' => 'test@example.com']);
});

test('registered user has no role by default', function () {
    $this->post(route('register.store'), [
        'name' => 'No Role User',
        'email' => 'norole@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $user = User::where('email', 'norole@example.com')->first();
    expect($user->roles)->toHaveCount(0);
});

test('duplicate email is rejected on registration', function () {
    User::factory()->create(['email' => 'taken@example.com']);

    $this->post(route('register.store'), [
        'name' => 'Another User',
        'email' => 'taken@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasErrors('email');
});

test('password is hashed on registration', function () {
    $this->post(route('register.store'), [
        'name' => 'Hash Test',
        'email' => 'hash@example.com',
        'password' => 'secret123',
        'password_confirmation' => 'secret123',
    ]);

    $user = User::where('email', 'hash@example.com')->first();
    expect($user->password)->not->toBe('secret123');
    expect(Hash::check('secret123', $user->password))->toBeTrue();
});
