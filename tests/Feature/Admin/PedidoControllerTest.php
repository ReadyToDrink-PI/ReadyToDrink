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
        ->assertSee('#'.$pedido->id)
        ->assertSee('Cliente Teste')
        ->assertSee('Atualizar');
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
