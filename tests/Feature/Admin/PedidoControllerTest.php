<?php

use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Produto;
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

test('distribuidora sees only orders with her own products and cannot update status', function () {
    $distribuidora = User::factory()->create(['tipo' => 'distribuidora']);
    $outra = User::factory()->create(['tipo' => 'distribuidora']);
    $categoria = Categoria::create(['nome' => 'Bebidas']);

    $meuProduto = Produto::create([
        'user_id' => $distribuidora->id,
        'nome' => 'Produto Meu',
        'preco' => 10,
        'categoria_id' => $categoria->id,
        'ativo' => true,
    ]);

    $produtoAlheio = Produto::create([
        'user_id' => $outra->id,
        'nome' => 'Produto Alheio',
        'preco' => 20,
        'categoria_id' => $categoria->id,
        'ativo' => true,
    ]);

    $cliente = User::factory()->create(['tipo' => 'cliente', 'name' => 'Cliente do Meu Pedido']);
    $outroCliente = User::factory()->create(['tipo' => 'cliente', 'name' => 'Cliente do Pedido Alheio']);

    $pedidoMeu = Pedido::create(['user_id' => $cliente->id, 'status' => 'recebido', 'total' => 10]);
    $pedidoMeu->itens()->create([
        'produto_id' => $meuProduto->id,
        'nome' => $meuProduto->nome,
        'quantidade' => 1,
        'preco' => $meuProduto->preco,
    ]);

    $pedidoAlheio = Pedido::create(['user_id' => $outroCliente->id, 'status' => 'recebido', 'total' => 20]);
    $pedidoAlheio->itens()->create([
        'produto_id' => $produtoAlheio->id,
        'nome' => $produtoAlheio->nome,
        'quantidade' => 1,
        'preco' => $produtoAlheio->preco,
    ]);

    $response = $this->actingAs($distribuidora)->get(route('admin.pedidos.index'));

    $response->assertOk()
        ->assertSee('Cliente do Meu Pedido')
        ->assertSee('Produto Meu')
        ->assertDontSee('Cliente do Pedido Alheio')
        ->assertDontSee('Produto Alheio')
        ->assertDontSee('aria-label="Atualizar status"', false);

    $this->actingAs($distribuidora)
        ->patch(route('admin.pedidos.update', $pedidoMeu), ['status' => 'preparando'])
        ->assertForbidden();

    expect($pedidoMeu->fresh()->status)->toBe('recebido');
});
