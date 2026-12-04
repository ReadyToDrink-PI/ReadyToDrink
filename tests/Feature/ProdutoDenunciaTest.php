<?php

use App\Models\Produto;
use App\Models\ProdutoDenuncia;
use App\Models\User;

it('permite cliente e vendedor denunciar produto', function (string $tipo) {
    $user = User::factory()->create(['tipo' => $tipo]);
    $produto = Produto::factory()->create(['ativo' => true]);

    $this->actingAs($user)
        ->post(route('produto.denunciar', $produto))
        ->assertRedirect();

    $this->assertDatabaseHas('produto_denuncias', [
        'produto_id' => $produto->id,
        'user_id' => $user->id,
    ]);
})->with(['cliente', 'vendedor']);

it('impede mesma conta de denunciar o mesmo produto duas vezes', function () {
    $user = User::factory()->create(['tipo' => 'cliente']);
    $produto = Produto::factory()->create(['ativo' => true]);

    $this->actingAs($user)->post(route('produto.denunciar', $produto))->assertRedirect();
    $this->actingAs($user)->post(route('produto.denunciar', $produto))->assertRedirect();

    expect(ProdutoDenuncia::query()->where('produto_id', $produto->id)->where('user_id', $user->id)->count())->toBe(1);
});

it('impede distribuidora e adm de denunciar produtos', function (string $tipo) {
    $user = User::factory()->create(['tipo' => $tipo]);
    $produto = Produto::factory()->create(['ativo' => true]);

    $this->actingAs($user)
        ->post(route('produto.denunciar', $produto))
        ->assertForbidden();
})->with(['distribuidora', 'admin']);

it('remove produto automaticamente ao atingir 20 denuncias válidas', function () {
    $produto = Produto::factory()->create(['ativo' => true]);

    foreach (range(1, 19) as $i) {
        $u = User::factory()->create(['tipo' => $i % 2 === 0 ? 'cliente' : 'vendedor']);
        $this->actingAs($u)->post(route('produto.denunciar', $produto))->assertRedirect();
    }

    $produto->refresh();
    expect($produto->ativo)->toBeTrue()->and($produto->removido_por_denuncias_em)->toBeNull();

    $ultimo = User::factory()->create(['tipo' => 'cliente']);
    $this->actingAs($ultimo)->post(route('produto.denunciar', $produto))->assertRedirect();

    $produto->refresh();
    expect($produto->ativo)->toBeFalse()
        ->and($produto->removido_por_denuncias_em)->not->toBeNull()
        ->and($produto->denuncias()->count())->toBe(20);
});
