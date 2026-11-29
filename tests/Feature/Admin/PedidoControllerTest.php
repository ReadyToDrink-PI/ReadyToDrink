<?php

use App\Models\Pedido;
use App\Models\User;

test('admin sees orders with the customer and the status form', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    $cliente = User::factory()->create(['tipo' => 'cliente', 'name' => 'Cliente Teste']);

    $pedido = Pedido::create([
        'user_id' => $cliente->id,
        'status' => 'recebido',
        'total' => 149.90,
    ]);

    $pedido->itens()->create([
        'produto_id' => null,
        'nome' => 'Vinho Teste',
        'quantidade' => 1,
        'preco' => 149.90,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.pedidos.index'));

    $response->assertOk()
        ->assertSee('#'.str_pad((string) $pedido->id, 2, '0', STR_PAD_LEFT))
        ->assertSee('Cliente Teste')
        ->assertSee('Atualizar');
});

test('admin orders page uses the dark table layout with status badges', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    $cliente = User::factory()->create(['tipo' => 'cliente', 'name' => 'Bruno Martins']);

    $preparando = Pedido::create([
        'user_id' => $cliente->id,
        'status' => 'preparando',
        'total' => 190,
    ]);
    $preparando->itens()->create([
        'produto_id' => null,
        'nome' => 'RedLabel',
        'quantidade' => 2,
        'preco' => 95,
    ]);

    $pronto = Pedido::create([
        'user_id' => $cliente->id,
        'status' => 'pronto',
        'total' => 2300,
    ]);
    $pronto->itens()->create([
        'produto_id' => null,
        'nome' => 'Vinho Tinto',
        'quantidade' => 1,
        'preco' => 2300,
    ]);

    $response = $this->actingAs($admin)->get(route('admin.pedidos.index'));

    $response->assertOk()
        ->assertSee('Acompanhe e atualize os pedidos')
        ->assertSee('Todos os pedidos')
        ->assertSee('Todos os status')
        ->assertSee('bg-[#5C5C1A] text-[#EAB308]')
        ->assertSee('bg-[#2E6B24] text-[#84CC16]')
        ->assertSee('aria-label="Atualizar status"', false)
        ->assertSee('#'.str_pad((string) $preparando->id, 2, '0', STR_PAD_LEFT))
        ->assertSee('2x RedLabel')
        ->assertSee('R$ 190,00');
});

test('admin updates the order status', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    $cliente = User::factory()->create(['tipo' => 'cliente']);

    $pedido = Pedido::create([
        'user_id' => $cliente->id,
        'status' => 'recebido',
        'total' => 50,
    ]);

    $response = $this->actingAs($admin)->patch(route('admin.pedidos.update', $pedido), [
        'status' => 'preparando',
    ]);

    $response->assertSessionHasNoErrors();
    expect($pedido->fresh()->status)->toBe('preparando');
});

test('admin cannot set an unknown order status', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    $cliente = User::factory()->create(['tipo' => 'cliente']);

    $pedido = Pedido::create([
        'user_id' => $cliente->id,
        'status' => 'recebido',
        'total' => 50,
    ]);

    $response = $this->actingAs($admin)->patch(route('admin.pedidos.update', $pedido), [
        'status' => 'status-invalido',
    ]);

    $response->assertSessionHasErrors('status');
    expect($pedido->fresh()->status)->toBe('recebido');
});

test('client cannot access the admin orders page', function () {
    $cliente = User::factory()->create(['tipo' => 'cliente']);

    $response = $this->actingAs($cliente)->get(route('admin.pedidos.index'));

    $response->assertForbidden();
});
