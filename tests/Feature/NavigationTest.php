<?php

use App\Models\User;
use Illuminate\Support\Str;

test('admin sees the public navbar on the catalog', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    $response = $this->actingAs($admin)->get(route('ecommerce'));

    $response->assertOk()
        ->assertSee('Bebidas</a>', false)
        ->assertDontSee('Menu do administrador')
        ->assertDontSee('Estoque</a>', false);

    $nav = Str::between($response->getContent(), '<nav ', '</nav>');

    expect($nav)->not->toContain('Meu perfil');
});

test('admin still sees the admin navbar on admin pages', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    $response = $this->actingAs($admin)->get(route('admin.produtos.index'));

    $response->assertOk()
        ->assertSee('Menu do administrador')
        ->assertSee('Estoque</a>', false);
});
