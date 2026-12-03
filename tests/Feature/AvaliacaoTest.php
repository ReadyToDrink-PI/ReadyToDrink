<?php

use App\Models\Avaliacao;
use App\Models\Categoria;
use App\Models\Produto;
use App\Models\User;

function criarProdutoParaAvaliar(): Produto
{
    $categoria = Categoria::create(['nome' => 'Drinks']);

    return Produto::create([
        'nome' => 'Bebida Avaliada',
        'preco' => 50,
        'categoria_id' => $categoria->id,
        'ativo' => true,
        'destaque' => false,
    ]);
}

it('permite que o mesmo usuário publique vários comentários no mesmo produto', function () {
    $usuario = User::factory()->create(['tipo' => 'cliente']);
    $produto = criarProdutoParaAvaliar();

    $this->actingAs($usuario)
        ->post(route('produto.avaliar', $produto), ['nota' => 5, 'comentario' => 'Primeiro comentário'])
        ->assertRedirect();

    $this->actingAs($usuario)
        ->post(route('produto.avaliar', $produto), ['nota' => 5, 'comentario' => 'Segundo comentário'])
        ->assertRedirect();

    $avaliacoes = Avaliacao::where('user_id', $usuario->id)->where('produto_id', $produto->id)->get();

    expect($avaliacoes)->toHaveCount(2)
        ->and($avaliacoes->pluck('comentario')->all())->toContain('Primeiro comentário', 'Segundo comentário');
});

it('ignora o envio repetido do mesmo comentário feito em seguida', function () {
    $usuario = User::factory()->create(['tipo' => 'cliente']);
    $produto = criarProdutoParaAvaliar();

    $dados = ['nota' => 4, 'comentario' => 'Comentário único'];

    $this->actingAs($usuario)->post(route('produto.avaliar', $produto), $dados)->assertRedirect();
    $this->actingAs($usuario)->post(route('produto.avaliar', $produto), $dados)->assertRedirect();

    expect(Avaliacao::where('user_id', $usuario->id)->where('produto_id', $produto->id)->count())->toBe(1);
});
