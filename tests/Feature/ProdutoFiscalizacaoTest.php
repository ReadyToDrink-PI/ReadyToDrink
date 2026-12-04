<?php

use App\Models\Produto;
use App\Models\ProdutoDenuncia;
use App\Models\User;

it('permite que adm acesse a fiscalizacao de produtos', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    $this->actingAs($admin)
        ->get(route('admin.fiscalizacao.produtos.index'))
        ->assertOk()
        ->assertSee('Fiscalização de produtos');
});

it('impede cliente, distribuidora e vendedor de acessar a fiscalizacao', function (string $tipo) {
    $user = User::factory()->create(['tipo' => $tipo]);

    $this->actingAs($user)
        ->get(route('admin.fiscalizacao.produtos.index'))
        ->assertForbidden();
})->with(['cliente', 'distribuidora', 'vendedor']);

it('permite pesquisar e ordenar produtos na fiscalizacao', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    $dono = User::factory()->create(['tipo' => 'distribuidora']);

    $maisCurtido = Produto::factory()->create(['user_id' => $dono->id, 'nome' => 'Gin Alpha', 'curtidas' => 50, 'visualizacoes' => 10, 'ativo' => true]);
    $maisVisto = Produto::factory()->create(['user_id' => $dono->id, 'nome' => 'Vodka Beta', 'curtidas' => 5, 'visualizacoes' => 200, 'ativo' => true]);
    $maisDenunciado = Produto::factory()->create(['user_id' => $dono->id, 'nome' => 'Rum Gamma', 'curtidas' => 1, 'visualizacoes' => 1, 'ativo' => true]);

    ProdutoDenuncia::query()->create(['produto_id' => $maisDenunciado->id, 'user_id' => User::factory()->create(['tipo' => 'cliente'])->id]);
    ProdutoDenuncia::query()->create(['produto_id' => $maisDenunciado->id, 'user_id' => User::factory()->create(['tipo' => 'vendedor'])->id]);

    $this->actingAs($admin)
        ->get(route('admin.fiscalizacao.produtos.index', ['busca' => 'Gin']))
        ->assertOk()
        ->assertSee('Gin Alpha')
        ->assertDontSee('Vodka Beta');

    $this->actingAs($admin)
        ->get(route('admin.fiscalizacao.produtos.index', ['ordenar' => 'curtidas']))
        ->assertOk()
        ->assertSeeInOrder(['Gin Alpha', 'Vodka Beta', 'Rum Gamma']);

    $this->actingAs($admin)
        ->get(route('admin.fiscalizacao.produtos.index', ['ordenar' => 'visualizacoes']))
        ->assertOk()
        ->assertSeeInOrder(['Vodka Beta', 'Gin Alpha', 'Rum Gamma']);

    $this->actingAs($admin)
        ->get(route('admin.fiscalizacao.produtos.index', ['ordenar' => 'denuncias']))
        ->assertOk()
        ->assertSeeInOrder(['Rum Gamma', 'Vodka Beta', 'Gin Alpha']);
});

it('permite adm abrir e excluir produto pela fiscalizacao', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    $produto = Produto::factory()->create(['nome' => 'Produto Fiscalizado']);

    $this->actingAs($admin)
        ->get(route('produto.show', $produto))
        ->assertOk()
        ->assertSee('Produto Fiscalizado');

    $this->actingAs($admin)
        ->delete(route('admin.fiscalizacao.produtos.destroy', $produto))
        ->assertRedirect(route('admin.fiscalizacao.produtos.index'));

    $this->assertDatabaseMissing('produtos', ['id' => $produto->id]);
});
