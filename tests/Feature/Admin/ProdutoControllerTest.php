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
        ->and($produto->valor_total)->toBe(749.50)
        ->and($produto->user_id)->toBe($admin->id)
        ->and($produto->oficial)->toBeTrue()
        ->and(collect($produto->selos)->pluck('titulo'))->toContain('Bebida Oficial');
});

test('non admin cannot create or change featured and official classifications', function () {
    $distribuidora = User::factory()->create(['tipo' => 'distribuidora']);
    $categoria = Categoria::create(['nome' => 'Sem Alcool']);

    $this->actingAs($distribuidora)->post(route('admin.produtos.store'), [
        'nome' => 'Produto Comum',
        'preco' => '10,00',
        'quantidade' => '2',
        'categoria_id' => $categoria->id,
        'ativo' => '1',
        'destaque' => '1',
        'oficial' => '1',
    ])->assertRedirect(route('admin.produtos.index'));

    $produto = Produto::where('nome', 'Produto Comum')->firstOrFail();

    expect($produto->destaque)->toBeFalse()
        ->and($produto->oficial)->toBeFalse()
        ->and(collect($produto->selos)->pluck('titulo'))->not->toContain('Bebida Oficial');

    $produto->update(['destaque' => true, 'oficial' => true]);

    $this->actingAs($distribuidora)->patch(route('admin.produtos.update', $produto), [
        'nome' => 'Produto Comum Editado',
        'preco' => '11,00',
        'quantidade' => '3',
        'categoria_id' => $categoria->id,
        'ativo' => '1',
    ])->assertRedirect(route('admin.produtos.index'));

    expect($produto->fresh()->destaque)->toBeTrue()
        ->and($produto->fresh()->oficial)->toBeTrue();
});

test('admin can mark a product as featured and official', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    $categoria = Categoria::create(['nome' => 'Champagnes']);

    $this->actingAs($admin)->post(route('admin.produtos.store'), [
        'nome' => 'Produto do ADM',
        'preco' => '99,90',
        'quantidade' => '1',
        'categoria_id' => $categoria->id,
        'ativo' => '1',
        'destaque' => '1',
    ])->assertRedirect(route('admin.produtos.index'));

    $produto = Produto::where('nome', 'Produto do ADM')->firstOrFail();

    expect($produto->destaque)->toBeTrue()
        ->and($produto->oficial)->toBeTrue();
});

test('distribuidora can edit her own product', function () {
    $distribuidora = User::factory()->create(['tipo' => 'distribuidora']);
    $categoria = Categoria::create(['nome' => 'Cervejas']);

    $produto = Produto::create([
        'user_id' => $distribuidora->id,
        'nome' => 'Cerveja da Casa',
        'preco' => 10,
        'quantidade' => 3,
        'categoria_id' => $categoria->id,
        'ativo' => true,
    ]);

    $this->actingAs($distribuidora)
        ->get(route('admin.produtos.edit', $produto))
        ->assertOk();

    $this->actingAs($distribuidora)
        ->patch(route('admin.produtos.update', $produto), [
            'nome' => 'Cerveja Atualizada',
            'preco' => '12,50',
            'quantidade' => '4',
            'categoria_id' => $categoria->id,
            'ativo' => '1',
        ])
        ->assertRedirect(route('admin.produtos.index'));

    expect($produto->fresh()->nome)->toBe('Cerveja Atualizada');
});

test('distribuidora cannot edit a product from another seller', function () {
    $distribuidora = User::factory()->create(['tipo' => 'distribuidora']);
    $outra = User::factory()->create(['tipo' => 'distribuidora']);
    $categoria = Categoria::create(['nome' => 'Destilados']);

    $produto = Produto::create([
        'user_id' => $outra->id,
        'nome' => 'Produto de Outra Pessoa',
        'preco' => 20,
        'quantidade' => 1,
        'categoria_id' => $categoria->id,
        'ativo' => true,
    ]);

    $this->actingAs($distribuidora)
        ->get(route('admin.produtos.edit', $produto))
        ->assertForbidden();

    $this->actingAs($distribuidora)
        ->patch(route('admin.produtos.update', $produto), [
            'nome' => 'Tentativa de Alteração',
            'preco' => '99,90',
            'quantidade' => '1',
            'categoria_id' => $categoria->id,
            'ativo' => '1',
        ])
        ->assertForbidden();

    expect($produto->fresh()->nome)->toBe('Produto de Outra Pessoa');
});

test('stock page shows each product value and its total in stock', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    Produto::create(['nome' => 'Produto A', 'preco' => 100, 'quantidade' => 2, 'ativo' => true]);
    Produto::create(['nome' => 'Produto B', 'preco' => 50.50, 'quantidade' => 3, 'ativo' => true]);

    $response = $this->actingAs($admin)->get(route('admin.produtos.index'));

    $response->assertOk()
        ->assertSee('Valor</th>', false)
        ->assertSee('Qtd.</th>', false)
        ->assertSee('Valor total em estoque')
        ->assertSee('R$ 200,00')
        ->assertSee('R$ 151,50');

    expect($response->getContent())
        ->not->toContain('id="total-unidades"')
        ->not->toContain('Valor investido');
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
