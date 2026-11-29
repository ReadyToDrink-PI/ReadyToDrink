<?php

use App\Models\Tag;
use App\Models\User;

test('creating a tag from the product modal returns the saved tag as json', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    $response = $this->actingAs($admin)->postJson(route('admin.tags.store'), [
        'nome' => 'Sem Gluten',
    ]);

    $tag = Tag::where('nome', 'sem gluten')->firstOrFail();

    $response->assertCreated()
        ->assertJsonPath('id', $tag->id)
        ->assertJsonPath('nome', 'sem gluten');
});

test('creating a tag from the admin screen still redirects', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);

    $response = $this->actingAs($admin)
        ->from(route('admin.categorias.index'))
        ->post(route('admin.tags.store'), ['nome' => 'Vegano']);

    $response->assertRedirectBack();

    $this->assertDatabaseHas('tags', ['nome' => 'vegano']);
});
