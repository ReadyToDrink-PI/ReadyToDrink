<?php

use App\Models\Pedido;
use App\Models\PedidoItem;
use App\Models\Produto;
use App\Models\User;

it('mostra zeros e nenhuma venda quando ainda não há pedidos', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    $resposta = $this->actingAs($admin)->get(route('admin.dashboard'));

    $resposta->assertOk()
        ->assertSee('R$ 0,00')
        ->assertSee('Nenhuma venda no período.');
});

it('mostra as vendas e o produto mais vendido quando há pedidos', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    $cliente = User::factory()->create(['tipo' => 'cliente']);
    $produto = Produto::create(['nome' => 'Gin Bombay', 'preco' => 100, 'ativo' => true]);

    $pedido = Pedido::create([
        'user_id' => $cliente->id,
        'status' => 'recebido',
        'total' => 200,
        'frete' => 10,
        'desconto' => 5,
    ]);

    PedidoItem::create([
        'pedido_id' => $pedido->id,
        'produto_id' => $produto->id,
        'nome' => $produto->nome,
        'quantidade' => 2,
        'preco' => 100,
    ]);

    $resposta = $this->actingAs($admin)->get(route('admin.dashboard'));

    $resposta->assertOk()
        ->assertSee('Gin Bombay')
        ->assertSee('R$ 200,00')
        ->assertSee('R$ 15,00')
        ->assertSee('100%');
});
