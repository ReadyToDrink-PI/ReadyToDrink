<?php

use App\Models\CarrinhoItem;
use App\Models\Categoria;
use App\Models\Pedido;
use App\Models\Produto;
use App\Models\User;

/** Cria um produto publicado e o coloca no carrinho do usuário. */
function prepararCarrinho(User $usuario): Produto
{
    $categoria = Categoria::create(['nome' => 'Drinks']);

    $produto = Produto::create([
        'nome' => 'Gin Teste',
        'preco' => 100,
        'categoria_id' => $categoria->id,
        'ativo' => true,
        'destaque' => false,
    ]);

    CarrinhoItem::create([
        'user_id' => $usuario->id,
        'produto_id' => $produto->id,
        'quantidade' => 2,
    ]);

    return $produto;
}

it('abre a tela de pagamento depois que o cliente informa o endereço', function () {
    $usuario = User::factory()->create(['tipo' => 'cliente']);
    $produto = prepararCarrinho($usuario);

    $this->actingAs($usuario)
        ->post(route('cart.checkout'), ['endereco' => 'Rua das Bebidas, 10, Centro, São Paulo'])
        ->assertRedirect(route('payment'));

    $this->actingAs($usuario)
        ->get(route('payment'))
        ->assertOk()
        ->assertSee('Pagamento')
        ->assertSee($produto->nome)
        ->assertSee('Confirmar pedido');
});

it('confirma o pedido pela tela de pagamento e esvazia o carrinho', function () {
    $usuario = User::factory()->create(['tipo' => 'cliente']);
    $produto = prepararCarrinho($usuario);

    $this->actingAs($usuario)
        ->post(route('cart.checkout'), ['endereco' => 'Rua das Bebidas, 10, Centro, São Paulo']);

    $this->actingAs($usuario)
        ->post(route('payment.confirm'), ['metodo' => 'pix'])
        ->assertRedirect(route('pedidos.index'));

    $pedido = Pedido::firstOrFail();

    expect($pedido->user_id)->toBe($usuario->id)
        ->and($pedido->status)->toBe('pendente')
        ->and($pedido->pagamento)->toBe('pix')
        ->and($pedido->pago)->toBeTrue()
        ->and($pedido->itens)->toHaveCount(1)
        ->and($pedido->itens->first()->nome)->toBe($produto->nome);

    expect(CarrinhoItem::where('user_id', $usuario->id)->exists())->toBeFalse();
});

it('exige um endereço antes de seguir para o pagamento', function () {
    $usuario = User::factory()->create(['tipo' => 'cliente']);
    prepararCarrinho($usuario);

    $this->actingAs($usuario)
        ->post(route('cart.checkout'), ['endereco' => 'curto'])
        ->assertSessionHasErrors('endereco');
});

it('permite que cliente e vendedor adicionem ao carrinho', function (string $tipo) {
    $usuario = User::factory()->create(['tipo' => $tipo]);
    $produto = prepararCarrinho($usuario);

    $this->actingAs($usuario)
        ->post(route('cart.add'), ['produto_id' => $produto->id, 'quantidade' => 1])
        ->assertRedirect();

    expect(CarrinhoItem::where('user_id', $usuario->id)->where('produto_id', $produto->id)->value('quantidade'))->toBe(3);
})->with(['cliente', 'vendedor']);

it('permite que o ADM compre como um vendedor', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    $produto = prepararCarrinho($admin);

    $this->actingAs($admin)
        ->post(route('cart.add'), ['produto_id' => $produto->id])
        ->assertRedirect();

    expect(CarrinhoItem::where('user_id', $admin->id)->where('produto_id', $produto->id)->value('quantidade'))->toBe(3);
});

it('bloqueia a distribuidora ao adicionar produtos ao carrinho', function () {
    $distribuidora = User::factory()->create(['tipo' => 'distribuidora']);
    $produto = prepararCarrinho($distribuidora);

    $this->actingAs($distribuidora)
        ->post(route('cart.add'), ['produto_id' => $produto->id, 'quantidade' => 1])
        ->assertForbidden();

    expect(CarrinhoItem::where('user_id', $distribuidora->id)->where('produto_id', $produto->id)->value('quantidade'))->toBe(2);
});
