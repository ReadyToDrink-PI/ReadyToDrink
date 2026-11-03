<?php

use App\Models\User;

it('shows the home page to visitors without asking for age confirmation', function () {
    $this->get('/')
        ->assertOk()
        ->assertSee('Ready to')
        ->assertSee('Entrar')
        ->assertDontSee('Você tem 18 anos ou mais?');
});

it('recognizes a logged in customer on the home page', function () {
    $usuario = User::factory()->create();

    $this->actingAs($usuario)
        ->get('/')
        ->assertOk()
        ->assertSee('Meu perfil')
        ->assertSee('Sair')
        ->assertDontSee('Você tem 18 anos ou mais?');
});
