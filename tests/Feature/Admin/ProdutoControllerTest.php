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
        'categoria_id' => $categoria->id,
        'ativo' => '1',
    ]);

    $response->assertRedirect(route('admin.produtos.index'));

    $produto = Produto::where('nome', 'Vinho Teste')->first();

    expect($produto)->not->toBeNull()
        ->and($produto->imagem)->toBeNull()
        ->and((float) $produto->preco)->toBe(149.90);
});

test('admin can open tag manager inside the product form', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    $this->actingAs($admin)->get(route('admin.produtos.create'))
        ->assertOk()
        ->assertSee('Cadastrar novas tags')
        ->assertSee('Voltar ao produto')
        ->assertSee('tagsAbertas');
});
