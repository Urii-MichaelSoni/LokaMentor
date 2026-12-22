<?php

use App\Enums\ProfileStatus;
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

test('new users can register as mentor and get a draft profile', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Bu Mentor',
        'email' => 'mentor@example.com',
        'role' => 'mentor',
        'password' => 'password',
        'password_confirmation' => 'password',
    ]);

    $response->assertSessionHasNoErrors()
        ->assertRedirect(route('dashboard', absolute: false));

    $this->assertAuthenticated();

    $user = User::where('email', 'mentor@example.com')->first();
    expect($user->role)->toBe(UserRole::Mentor);
    expect($user->mentorProfile)->not->toBeNull();
    expect($user->mentorProfile->status)->toBe(ProfileStatus::Draf);
    expect($user->mentorProfile->slug)->toBe('bu-mentor');
});

test('new users can register as murid without a mentor profile', function () {
    $this->post(route('register.store'), [
        'name' => 'Murid Baru',
        'email' => 'murid@example.com',
        'role' => 'murid',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasNoErrors();

    $user = User::where('email', 'murid@example.com')->first();
    expect($user->role)->toBe(UserRole::Murid);
    expect($user->mentorProfile)->toBeNull();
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

test('mentors with the same name get unique profile slugs', function () {
    foreach (['satu@example.com', 'dua@example.com'] as $email) {
        $this->post(route('register.store'), [
            'name' => 'Budi Santoso',
            'email' => $email,
            'role' => 'mentor',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasNoErrors();

        $this->post(route('logout'));
    }

    $slugs = User::whereIn('email', ['satu@example.com', 'dua@example.com'])
        ->get()->map(fn ($u) => $u->mentorProfile->slug)->sort()->values()->all();

    expect($slugs)->toBe(['budi-santoso', 'budi-santoso-2']);
});

test('designer accounts cannot be created through the registration form', function () {
    $this->post(route('register.store'), [
        'name' => 'Calon Designer',
        'email' => 'designer@example.com',
        'role' => 'designer',
        'password' => 'password',
        'password_confirmation' => 'password',
    ])->assertSessionHasErrors('role');

    $this->assertGuest();
    expect(User::where('email', 'designer@example.com')->exists())->toBeFalse();
});
