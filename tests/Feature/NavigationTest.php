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

test('cliente menu offers account settings and logout without the panel link', function () {
    $cliente = User::factory()->create(['tipo' => 'cliente']);

    $response = $this->actingAs($cliente)->get(route('ecommerce'));

    $response->assertOk();

    $nav = Str::between($response->getContent(), '<nav ', '</nav>');

    expect($nav)->toContain('Meus pedidos')
        ->toContain('Configurações da conta')
        ->toContain('Sair da conta')
        ->not->toContain('Acessar painel administrativo');
});

test('distribuidora menu offers the panel and hides orders and cart', function () {
    $distribuidora = User::factory()->create(['tipo' => 'distribuidora']);

    $response = $this->actingAs($distribuidora)->get(route('faq'));

    $response->assertOk()
        ->assertSee('Acessar painel administrativo');

    $nav = Str::between($response->getContent(), '<nav ', '</nav>');

    expect($nav)->not->toContain('Meus pedidos')
        ->not->toContain('Carrinho de compras')
        ->toContain('Configurações da conta')
        ->toContain('Sair da conta');
});

test('distribuidora cannot open my orders directly', function () {
    $distribuidora = User::factory()->create(['tipo' => 'distribuidora']);

    $this->actingAs($distribuidora)
        ->get(route('pedidos.index'))
        ->assertForbidden();
});
