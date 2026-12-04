<?php

use App\Models\Categoria;
use App\Models\Produto;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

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

test('admin can delete a product from the stock list', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    $produto = Produto::create([
        'nome' => 'Produto a Excluir',
        'preco' => 25,
        'quantidade' => 2,
        'ativo' => true,
    ]);

    $this->actingAs($admin)
        ->delete(route('admin.produtos.destroy', $produto))
        ->assertRedirect(route('admin.produtos.index'));

    expect(Produto::find($produto->id))->toBeNull();
});

test('distribuidora cannot delete a product from another seller', function () {
    $distribuidora = User::factory()->create(['tipo' => 'distribuidora']);
    $outra = User::factory()->create(['tipo' => 'distribuidora']);

    $produto = Produto::create([
        'user_id' => $outra->id,
        'nome' => 'Produto Protegido',
        'preco' => 40,
        'quantidade' => 1,
        'ativo' => true,
    ]);

    $this->actingAs($distribuidora)
        ->delete(route('admin.produtos.destroy', $produto))
        ->assertForbidden();

    expect($produto->fresh())->not->toBeNull();
});

test('admin can add up to four extra images to a product', function () {
    Storage::fake('public');

    $admin = User::factory()->create(['tipo' => 'admin']);
    $categoria = Categoria::create(['nome' => 'Drinks']);

    $this->actingAs($admin)->post(route('admin.produtos.store'), [
        'nome' => 'Produto com Galeria',
        'preco' => '20,00',
        'quantidade' => '3',
        'categoria_id' => $categoria->id,
        'ativo' => '1',
        'imagens' => [
            UploadedFile::fake()->image('frente.jpg', 200, 200),
            UploadedFile::fake()->image('lado.jpg', 200, 200),
        ],
    ])->assertRedirect(route('admin.produtos.index'));

    $produto = Produto::where('nome', 'Produto com Galeria')->firstOrFail();

    expect($produto->imagens)->toHaveCount(2);

    foreach ($produto->imagens as $imagem) {
        Storage::disk('public')->assertExists($imagem->caminho);
    }

    $this->actingAs($admin)
        ->get(route('produto.show', $produto))
        ->assertOk()
        ->assertSee($produto->imagens->first()->url, false);
});

test('product can have at most five images in total', function () {
    Storage::fake('public');

    $admin = User::factory()->create(['tipo' => 'admin']);
    $categoria = Categoria::create(['nome' => 'Vinhos']);

    $response = $this->actingAs($admin)->post(route('admin.produtos.store'), [
        'nome' => 'Produto com Imagens Demais',
        'preco' => '30,00',
        'quantidade' => '1',
        'categoria_id' => $categoria->id,
        'ativo' => '1',
        'imagens' => array_map(
            fn (int $i) => UploadedFile::fake()->image("foto{$i}.jpg", 100, 100),
            range(1, 5)
        ),
    ]);

    $response->assertSessionHasErrors('imagens');

    expect(Produto::where('nome', 'Produto com Imagens Demais')->exists())->toBeFalse();
});

test('admin can remove an extra image from a product', function () {
    Storage::fake('public');

    $admin = User::factory()->create(['tipo' => 'admin']);
    $categoria = Categoria::create(['nome' => 'Cervejas']);

    $produto = Produto::create([
        'nome' => 'Produto com Fotos',
        'preco' => 10,
        'quantidade' => 1,
        'categoria_id' => $categoria->id,
        'ativo' => true,
    ]);

    $manter = $produto->imagens()->create([
        'caminho' => UploadedFile::fake()->image('manter.jpg')->store('produtos', 'public'),
        'posicao' => 1,
    ]);

    $remover = $produto->imagens()->create([
        'caminho' => UploadedFile::fake()->image('remover.jpg')->store('produtos', 'public'),
        'posicao' => 2,
    ]);

    $this->actingAs($admin)->patch(route('admin.produtos.update', $produto), [
        'nome' => 'Produto com Fotos',
        'preco' => '10,00',
        'quantidade' => '1',
        'categoria_id' => $categoria->id,
        'ativo' => '1',
        'remover_imagens' => [$remover->id],
    ])->assertRedirect(route('admin.produtos.index'));

    expect($produto->imagens()->pluck('id')->all())->toBe([$manter->id]);
    Storage::disk('public')->assertMissing($remover->caminho);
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
        ->assertSee('Fotos adicionais (até 4)')
        ->assertSee('name="imagens[]"', false)
        ->assertSee('name="quantidade"', false);
});
