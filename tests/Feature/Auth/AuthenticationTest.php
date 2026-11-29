<?php

use App\Models\User;

test('login screen can be rendered', function () {
    $response = $this->get('/login');

    $response->assertStatus(200)
        ->assertDontSee('Distribuidora')
        ->assertDontSee('Vendedor');
});

test('users can authenticate using the login screen', function () {
    $user = User::factory()->create();

    $response = $this->post('/login', [
        'email' => $user->email,
        'password' => 'password',
    ]);

    $this->assertAuthenticated();
    $response->assertRedirect(route('dashboard', absolute: false));
});

test('users can not authenticate with invalid password', function () {
    $user = User::factory()->create();

    $this->post('/login', [
        'email' => $user->email,
        'password' => 'wrong-password',
    ]);

    $this->assertGuest();
});

test('invalid credentials show an error on both login fields', function () {
    $user = User::factory()->create();

    $response = $this->from(route('login'))
        ->followingRedirects()
        ->post('/login', [
            'email' => $user->email,
            'password' => 'wrong-password',
        ]);

    $response->assertOk()
        ->assertSee('E-mail ou senha incorretos.');
});

test('users can logout', function () {
    $user = User::factory()->create();

    $response = $this->actingAs($user)->post('/logout');

    $this->assertGuest();
    $response->assertRedirect(route('login'));
});
