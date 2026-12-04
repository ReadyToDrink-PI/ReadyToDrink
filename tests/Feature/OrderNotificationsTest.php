<?php

use App\Models\Pedido;
use App\Models\Produto;
use App\Models\User;
use App\Notifications\NewOrderNotification;
use App\Notifications\OrderStatusUpdatedNotification;
use Illuminate\Support\Facades\Notification;

test('owner receives database notification when their product is purchased', function () {
    Notification::fake();

    $cliente = User::factory()->create(['tipo' => 'cliente']);
    $dono = User::factory()->create(['tipo' => 'distribuidora']);
    $outroDono = User::factory()->create(['tipo' => 'vendedor']);

    $produto = Produto::factory()->for($dono)->create(['preco' => 10, 'quantidade' => 10, 'ativo' => true]);
    $produtoOutro = Produto::factory()->for($outroDono)->create(['preco' => 20, 'quantidade' => 10, 'ativo' => true]);

    $this->actingAs($cliente)->post(route('cart.add'), ['produto_id' => $produto->id, 'quantidade' => 2]);
    $this->actingAs($cliente)->post(route('cart.add'), ['produto_id' => $produtoOutro->id, 'quantidade' => 1]);
    $this->actingAs($cliente)->post(route('cart.checkout'), ['endereco' => 'Rua A, 123, Centro, Cidade - CEP 12345-678']);
    $this->actingAs($cliente)->post(route('payment.confirm'), ['metodo' => 'pix'])->assertRedirect(route('pedidos.index'));

    Notification::assertSentTo($dono, NewOrderNotification::class, function ($notification) use ($produto) {
        $data = $notification->toArray($notification->pedido->user);

        return $data['pedido_id'] === $notification->pedido->id
            && collect($data['itens'])->contains(fn ($i) => $i['nome'] === $produto->nome && $i['quantidade'] === 2);
    });

    Notification::assertSentTo($outroDono, NewOrderNotification::class);
});

test('client receives database notification when admin updates order status', function () {
    Notification::fake();

    $admin = User::factory()->create(['tipo' => 'admin']);
    $cliente = User::factory()->create(['tipo' => 'cliente']);
    $pedido = Pedido::query()->create([
        'user_id' => $cliente->id,
        'status' => 'pendente',
        'total' => 10,
        'endereco' => 'Rua A, 123',
        'frete' => 0,
        'desconto' => 0,
        'pagamento' => 'pix',
        'pago' => true,
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.pedidos.update', $pedido), ['status' => 'recebido'])
        ->assertRedirect();

    Notification::assertSentTo($cliente, OrderStatusUpdatedNotification::class, function ($notification) use ($pedido) {
        return $notification->pedido->id === $pedido->id && $notification->statusNovo === 'recebido';
    });
});
