<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'cpf' => '529.982.247-25',
        'dia' => 1,
        'mes' => 1,
        'ano' => 1990,
        'email' => 'test@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'termos' => '1',
    ]);

    // O cadastro não faz login automático: volta para a tela de login.
    $this->assertGuest();
    $response->assertRedirect(route('login'));

    $this->assertDatabaseHas('users', [
        'email' => 'test@example.com',
        'tipo' => 'cliente',
    ]);
});
