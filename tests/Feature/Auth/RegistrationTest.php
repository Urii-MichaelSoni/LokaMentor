<?php

use App\Enums\UserRole;
use App\Models\User;
use Laravel\Fortify\Features;

beforeEach(function () {
    $this->skipUnlessFortifyHas(Features::registration());
});

test('registration screen can be rendered', function () {
    $response = $this->get(route('register'));

    $response->assertOk();
});

test('new users can register as guru', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Bu Guru',
        'email' => 'guru@example.com',
        'role' => 'guru',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();
    expect(User::where('email', 'guru@example.com')->first()->role)->toBe(UserRole::Guru);
});

test('new users can register as murid', function () {
    $this->post(route('register.store'), [
        'name' => 'Murid Baru',
        'email' => 'murid@example.com',
        'role' => 'murid',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasNoErrors();

    expect(User::where('email', 'murid@example.com')->first()->role)->toBe(UserRole::Murid);
});

test('registration requires a role', function () {
    $this->post(route('register.store'), [
        'name' => 'Tanpa Peran',
        'email' => 'tanpa@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasErrors('role');

    $this->assertGuest();
});

test('nobody can register as admin through the form', function () {
    $this->post(route('register.store'), [
        'name' => 'Penyusup',
        'email' => 'admin@example.com',
        'role' => 'admin',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasErrors('role');

    $this->assertGuest();
    expect(User::where('email', 'admin@example.com')->exists())->toBeFalse();
});
