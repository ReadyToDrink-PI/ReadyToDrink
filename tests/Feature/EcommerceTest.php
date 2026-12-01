<?php

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\Tag;

function criarProdutoEcommerce(array $dados = [], array $tags = []): Produto
{
    $nomeCategoria = $dados['categoria'] ?? 'Bebidas';
    unset($dados['categoria']);

    $categoria = Categoria::firstOrCreate(['nome' => $nomeCategoria]);

    $produto = Produto::create(array_merge([
        'nome' => 'Bebida Teste',
        'descricao' => null,
        'preco' => 100,
        'categoria_id' => $categoria->id,
        'destaque' => false,
        'ativo' => true,
    ], $dados));

    $ids = collect($tags)->map(
        fn (string $nome) => Tag::firstOrCreate(['nome' => $nome])->id
    );

    $produto->tags()->sync($ids);

    return $produto->load(['categoria', 'tags']);
}

it('avisa quando ainda não há produtos cadastrados no catálogo', function () {
    $this->get(route('ecommerce'))
        ->assertOk()
        ->assertSee('Ainda não há produtos cadastrados para aparecer nas pesquisas.')
        ->assertDontSee('Nenhuma bebida encontrada.');
});

it('distingue catálogo vazio de uma busca sem resultados', function () {
    criarProdutoEcommerce(['nome' => 'Gin Ativo']);

    $this->get(route('ecommerce', ['busca' => 'produto inexistente']))
        ->assertOk()
        ->assertSee('Nenhuma bebida encontrada.')
        ->assertDontSee('Ainda não há produtos cadastrados para aparecer nas pesquisas.');
});

it('lista os produtos ativos cadastrados no banco', function () {
    criarProdutoEcommerce(['nome' => 'Gin Ativo']);
    criarProdutoEcommerce(['nome' => 'Vodka Inativa', 'ativo' => false]);

    $this->get(route('ecommerce'))
        ->assertOk()
        ->assertSee('Gin Ativo')
        ->assertDontSee('Vodka Inativa');
});

it('pesquisa por palavra-chave no nome e nas tags', function () {
    criarProdutoEcommerce(['nome' => 'Gin Tônica Especial']);
    criarProdutoEcommerce(['nome' => 'Vinho Reserva'], ['uva']);
    criarProdutoEcommerce(['nome' => 'Cerveja Artesanal'], ['lúpulo']);

    $this->get(route('ecommerce', ['busca' => 'gin']))
        ->assertOk()
        ->assertSee('Gin Tônica Especial')
        ->assertDontSee('Vinho Reserva');

    $this->get(route('ecommerce', ['busca' => 'lúpulo']))
        ->assertOk()
        ->assertSee('Cerveja Artesanal')
        ->assertDontSee('Gin Tônica Especial');
});

it('filtra por categoria, preço, origem, ingrediente e restrição', function () {
    criarProdutoEcommerce(
        [
            'nome' => 'Drink Nacional',
            'preco' => 120,
            'categoria' => 'Drinks',
            'origem' => 'nacional',
            'ingredientes' => ['frutas cítricas'],
            'restricoes' => ['light'],
        ],
        ['nacional', 'frutas cítricas', 'light']
    );

    criarProdutoEcommerce(
        [
            'nome' => 'Drink Importado',
            'preco' => 800,
            'categoria' => 'Drinks',
            'origem' => 'internacional',
            'ingredientes' => ['chá'],
        ],
        ['internacional', 'chá']
    );

    criarProdutoEcommerce(
        [
            'nome' => 'Outra Categoria',
            'preco' => 120,
            'categoria' => 'Vinhos',
            'origem' => 'nacional',
            'ingredientes' => ['frutas cítricas'],
            'restricoes' => ['light'],
        ],
        ['nacional', 'frutas cítricas', 'light']
    );

    $categoriaDrinks = Categoria::where('nome', 'Drinks')->firstOrFail();

    $this->get(route('ecommerce', [
        'categories' => [$categoriaDrinks->id],
        'price_min' => 100,
        'price_max' => 200,
        'origin' => 'nacional',
        'ingredients' => ['frutas cítricas'],
        'restrictions' => ['light'],
    ]))
        ->assertOk()
        ->assertSee('Drink Nacional')
        ->assertDontSee('Drink Importado')
        ->assertDontSee('Outra Categoria');
});

it('exibe os selos de acordo com as tags do produto', function () {
    criarProdutoEcommerce(
        ['nome' => 'Bebida com selos'],
        ['oficial', 'distribuidora', 'não alcoólica']
    );

    $this->get(route('ecommerce'))
        ->assertOk()
        ->assertSee('selos-drinks/verificado_banner.svg')
        ->assertSee('selos-drinks/Distribuidora_banner.svg')
        ->assertSee('selos-drinks/naoalcoolicas_banner.svg');
});

it('volta para a seção de drinks ao navegar entre as páginas', function () {
    foreach (range(1, 10) as $numero) {
        criarProdutoEcommerce(['nome' => "Bebida {$numero}"]);
    }

    $this->get(route('ecommerce'))
        ->assertOk()
        ->assertSee('page=2#drinks', false);
});
