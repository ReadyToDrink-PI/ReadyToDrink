<?php

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\User;

test('admin creates a product without an image', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    $categoria = Categoria::create(['nome' => 'Vinhos']);

    $response = $this->actingAs($admin)->post(route('admin.produtos.store'), [
        'nome' => 'Vinho Teste',
        'descricao' => 'Um vinho para testar o cadastro.',
        'preco' => '149,90',
        'quantidade' => '5',
        'categoria_id' => $categoria->id,
        'ativo' => '1',
    ]);

    $response->assertRedirect(route('admin.produtos.index'));

    $produto = Produto::where('nome', 'Vinho Teste')->first();

    expect($produto)->not->toBeNull()
        ->and($produto->imagem)->toBeNull()
        ->and((float) $produto->preco)->toBe(149.90)
        ->and($produto->quantidade)->toBe(5)
        ->and($produto->valor_total)->toBe(749.50);
});

test('stock page shows the product count and the invested total', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    Produto::create(['nome' => 'Produto A', 'preco' => 100, 'quantidade' => 2, 'ativo' => true]);
    Produto::create(['nome' => 'Produto B', 'preco' => 50.50, 'quantidade' => 3, 'ativo' => true]);

    $response = $this->actingAs($admin)->get(route('admin.produtos.index'));

    $response->assertOk()
        ->assertSee('Quantidade em estoque')
        ->assertSee('Valor investido')
        ->assertSee('Valor</th>', false)
        ->assertSee('Valor total em estoque')
        ->assertSee('R$ 351,50')
        ->assertSee('2 produtos cadastrados');

    expect($response->getContent())
        ->toContain('id="total-unidades"')
        ->toContain('>5</p>');
});

test('admin can open tag manager inside the product form', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    $this->actingAs($admin)->get(route('admin.produtos.create'))
        ->assertOk()
        ->assertSee('Cadastrar novas tags')
        ->assertSee('Voltar ao produto')
        ->assertSee('tagsAbertas')
        ->assertSee('Quantidade em estoque')
        ->assertSee('name="quantidade"', false);
});
