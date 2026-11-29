<?php

use App\Models\User;

test('admin header offers a link to the site and a logout action', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    $response = $this->actingAs($admin)->get(route('admin.dashboard'));

    $response->assertOk()
        ->assertSee('Foto do perfil', false)
        ->assertSee('Alterar imagem de perfil')
        ->assertSee('href="'.route('profile.edit').'#foto"', false)
        ->assertSee('Abrir menu da conta', false)
        ->assertSee('Ir para o site')
        ->assertSee('Sair do admin')
        ->assertSee('href="'.route('home').'"', false)
        ->assertSee('action="'.route('logout').'"', false);
});
