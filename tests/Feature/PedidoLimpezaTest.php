<?php

use App\Models\Pedido;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;

it('permite cliente limpar pedido entregue individualmente', function () {
    $user = User::factory()->create(['tipo' => 'cliente']);
    $pedido = Pedido::create([
        'user_id' => $user->id,
        'status' => 'entregue',
        'total' => 10,
    ]);

    $this->actingAs($user)
        ->delete(route('pedidos.limpar', $pedido))
        ->assertRedirect();

    expect($pedido->fresh()->oculto_cliente_em)->not->toBeNull();
});

it('permite cliente limpar todos os pedidos entregues', function () {
    $user = User::factory()->create(['tipo' => 'cliente']);
    $entregue1 = Pedido::create(['user_id' => $user->id, 'status' => 'entregue', 'total' => 10]);
    $entregue2 = Pedido::create(['user_id' => $user->id, 'status' => 'entregue', 'total' => 20]);
    $pendente = Pedido::create(['user_id' => $user->id, 'status' => 'pendente', 'total' => 30]);

    $this->actingAs($user)
        ->delete(route('pedidos.limpar-entregues'))
        ->assertRedirect();

    expect($entregue1->fresh()->oculto_cliente_em)->not->toBeNull()
        ->and($entregue2->fresh()->oculto_cliente_em)->not->toBeNull()
        ->and($pendente->fresh()->oculto_cliente_em)->toBeNull();
});

it('nao permite limpar pedido de outra conta nem pedido não entregue', function () {
    $user = User::factory()->create(['tipo' => 'cliente']);
    $outro = User::factory()->create(['tipo' => 'cliente']);
    $pedidoAlheio = Pedido::create(['user_id' => $outro->id, 'status' => 'entregue', 'total' => 10]);
    $pedidoPendente = Pedido::create(['user_id' => $user->id, 'status' => 'pendente', 'total' => 10]);

    $this->actingAs($user)->delete(route('pedidos.limpar', $pedidoAlheio))->assertForbidden();
    $this->actingAs($user)->delete(route('pedidos.limpar', $pedidoPendente))->assertRedirect();

    expect($pedidoAlheio->fresh()->oculto_cliente_em)->toBeNull()
        ->and($pedidoPendente->fresh()->oculto_cliente_em)->toBeNull();
});

it('rotina automatica da distribuidora oculta apenas pedidos entregues', function () {
    $entregue = Pedido::create(['user_id' => User::factory()->create()->id, 'status' => 'entregue', 'total' => 10]);
    $pendente = Pedido::create(['user_id' => User::factory()->create()->id, 'status' => 'pendente', 'total' => 20]);
    $preparando = Pedido::create(['user_id' => User::factory()->create()->id, 'status' => 'preparando', 'total' => 30]);

    Artisan::call('pedidos:limpar-entregues-distribuidora');

    expect($entregue->fresh()->oculto_distribuidora_em)->not->toBeNull()
        ->and($pendente->fresh()->oculto_distribuidora_em)->toBeNull()
        ->and($preparando->fresh()->oculto_distribuidora_em)->toBeNull();
});
