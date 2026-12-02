<?php

test('registration screen can be rendered', function () {
    $response = $this->get('/register');

    $response->assertStatus(200);
});

test('registration screen offers cliente, distribuidora and vendedor', function () {
    $this->get('/register')
        ->assertOk()
        ->assertSee('Cliente')
        ->assertSee('Distribuidora')
        ->assertSee('Vendedor');
});

test('the selected role is sent with the registration form', function () {
    $this->get('/register')
        ->assertOk()
        ->assertSeeInOrder(['<form method="POST"', 'name="tipo"', '</form>'], false);
});

test('the birth year can be typed instead of only selected', function () {
    $this->get('/register')
        ->assertOk()
        ->assertSee('type="number" name="ano"', false)
        ->assertDontSee('<select name="ano"', false);
});

test('new users can register', function () {
    $response = $this->post('/register', [
        'name' => 'Test User',
        'cpf' => '529.982.247-25',
        'dia' => 1,
        'mes' => 1,
        'ano' => 1990,
        'tipo' => 'cliente',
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

test('registration normalizes an email typed with uppercase letters', function () {
    $this->post('/register', [
        'name' => 'Test User',
        'cpf' => '529.982.247-25',
        'dia' => 1,
        'mes' => 1,
        'ano' => 1990,
        'tipo' => 'cliente',
        'email' => 'Teste.Maiusculo@Example.COM',
        'password' => 'password',
        'password_confirmation' => 'password',
        'termos' => '1',
    ])->assertRedirect(route('login'));

    $this->assertDatabaseHas('users', [
        'email' => 'teste.maiusculo@example.com',
    ]);
});

test('registration saves the selected public role', function (string $tipo) {
    $this->post('/register', [
        'name' => 'Test User',
        'cpf' => '529.982.247-25',
        'dia' => 1,
        'mes' => 1,
        'ano' => 1990,
        'tipo' => $tipo,
        'email' => "{$tipo}@example.com",
        'password' => 'password',
        'password_confirmation' => 'password',
        'termos' => '1',
    ])->assertRedirect(route('login'));

    $this->assertDatabaseHas('users', [
        'email' => "{$tipo}@example.com",
        'tipo' => $tipo,
    ]);
})->with(['cliente', 'distribuidora', 'vendedor']);

test('registration rejects the admin role', function () {
    // O ADM só pode ser criado por seeder/administração, nunca pelo cadastro público.

    $this->post('/register', [
        'name' => 'Admin Falso',
        'cpf' => '529.982.247-25',
        'dia' => 1,
        'mes' => 1,
        'ano' => 1990,
        'tipo' => 'admin',
        'email' => 'admin-falso@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'termos' => '1',
    ])->assertSessionHasErrors('tipo');

    $this->assertDatabaseMissing('users', ['email' => 'admin-falso@example.com']);
});

test('registration requires a role', function () {
    $this->post('/register', [
        'name' => 'Test User',
        'cpf' => '529.982.247-25',
        'dia' => 1,
        'mes' => 1,
        'ano' => 1990,
        'email' => 'sem-tipo@example.com',
        'password' => 'password',
        'password_confirmation' => 'password',
        'termos' => '1',
    ])->assertSessionHasErrors('tipo');

    $this->assertDatabaseMissing('users', ['email' => 'sem-tipo@example.com']);
});
