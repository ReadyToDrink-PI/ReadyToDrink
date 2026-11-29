<?php

use App\Models\Categoria;
use App\Models\User;

test('creating a category from the product modal returns the saved category as json', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    $response = $this->actingAs($admin)->postJson(route('admin.categorias.store'), [
        'nome' => 'Espumantes',
    ]);

    $categoria = Categoria::where('nome', 'Espumantes')->firstOrFail();

    $response->assertCreated()
        ->assertJsonPath('id', $categoria->id)
        ->assertJsonPath('nome', 'Espumantes');
});

test('creating a category from the admin screen still redirects', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    $response = $this->actingAs($admin)
        ->from(route('admin.categorias.index'))
        ->post(route('admin.categorias.store'), ['nome' => 'Destilados novos']);

    $response->assertRedirectBack();

    $this->assertDatabaseHas('categorias', ['nome' => 'Destilados novos']);
});
