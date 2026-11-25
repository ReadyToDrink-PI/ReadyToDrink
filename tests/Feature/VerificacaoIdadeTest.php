<?php

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Tag;
use App\Models\User;

/** Cria uma bebida publicada para testar o aviso de idade. */
function criarBebidaParaIdade(string $nomeCategoria = 'Cervejas', array $tags = []): Produto
{
    $categoria = Categoria::firstOrCreate(['nome' => $nomeCategoria]);

    $produto = Produto::create([
        'nome' => 'Bebida Teste Idade',
        'preco' => 10,
        'categoria_id' => $categoria->id,
        'destaque' => false,
        'ativo' => true,
    ]);

    $produto->tags()->sync(
        collect($tags)->map(fn (string $nome) => Tag::firstOrCreate(['nome' => $nome])->id)
    );

    return $produto;
}

it('exibe o aviso de idade na página de bebida alcoólica para visitantes', function () {
    $produto = criarBebidaParaIdade();

    $this->get(route('produto.show', $produto))
        ->assertOk()
        ->assertSee('Você tem 18 anos ou mais?');
});

it('não exibe o aviso para bebida com tag não alcoólica', function () {
    $produto = criarBebidaParaIdade('Bebidas Naturais', ['não alcoólica']);

    $this->get(route('produto.show', $produto))
        ->assertOk()
        ->assertDontSee('Você tem 18 anos ou mais?');
});

it('não exibe o aviso para bebida da categoria sem álcool', function () {
    $produto = criarBebidaParaIdade('Sem Álcool');

    $this->get(route('produto.show', $produto))
        ->assertOk()
        ->assertDontSee('Você tem 18 anos ou mais?');
});

it('não pergunta de novo quando o visitante já confirmou que é maior de idade', function () {
    $produto = criarBebidaParaIdade();

    $this->withUnencryptedCookie('maior18', 'sim')
        ->get(route('produto.show', $produto))
        ->assertOk()
        ->assertDontSee('Você tem 18 anos ou mais?');
});

it('devolve o visitante para a página anterior quando ele nega ter 18 anos', function () {
    $produto = criarBebidaParaIdade();

    $this->from(route('home'))
        ->withUnencryptedCookie('maior18', 'nao')
        ->get(route('produto.show', $produto))
        ->assertRedirect(route('home'));
});

it('não exige idade de usuários cadastrados', function () {
    $usuario = User::factory()->create();
    $produto = criarBebidaParaIdade();

    $this->actingAs($usuario)
        ->get(route('produto.show', $produto))
        ->assertOk()
        ->assertDontSee('Você tem 18 anos ou mais?');
});
