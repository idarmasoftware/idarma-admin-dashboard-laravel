<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('login page can be rendered', function () {
    $this->get(route('login'))
        ->assertOk()
        ->assertSee('Selamat datang kembali');
});

test('guests are redirected from the dashboard to the login page', function () {
    $this->get(route('dashboard'))->assertRedirect(route('login'));
});

test('users can authenticate via ajax with valid credentials', function () {
    $user = User::factory()->create();

    $this->postJson(route('ajax.login'), [
        'email' => $user->email,
        'password' => 'password',
    ])
        ->assertOk()
        ->assertJson([
            'redirect' => route('dashboard', absolute: false),
        ]);

    $this->assertAuthenticatedAs($user);
});

test('users cannot authenticate via ajax with an invalid password', function () {
    $user = User::factory()->create();

    $this->postJson(route('ajax.login'), [
        'email' => $user->email,
        'password' => 'wrong-password',
    ])
        ->assertUnprocessable()
        ->assertJsonValidationErrors('email');

    $this->assertGuest();
});

test('authenticated users can view the dashboard', function () {
    $user = User::factory()->create(['name' => 'Rina Kartika']);

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('Halo, Rina Kartika!')
        ->assertSee('Ringkasan Pendapatan');
});

test('authenticated users are redirected away from the login page', function () {
    $this->actingAs(User::factory()->create())
        ->get(route('login'))
        ->assertRedirect(route('dashboard', absolute: false));
});

test('users can logout via ajax', function () {
    $this->actingAs(User::factory()->create())
        ->postJson(route('ajax.logout'))
        ->assertOk()
        ->assertJson([
            'redirect' => route('login', absolute: false),
        ]);

    $this->assertGuest();
});
