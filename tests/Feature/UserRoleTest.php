<?php

use App\Models\User;

it('permite que adega e distribuidora acessem o painel e cadastrem produtos', function (string $tipo) {
    $usuario = User::factory()->create(['tipo' => $tipo]);

    $this->actingAs($usuario)->get(route('admin.dashboard'))->assertOk();
    $this->actingAs($usuario)->get(route('admin.produtos.create'))->assertOk();
})->with(['adega', 'distribuidora']);

it('bloqueia cliente e vendedor no painel administrativo', function (string $tipo) {
    $usuario = User::factory()->create(['tipo' => $tipo]);

    $this->actingAs($usuario)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($usuario)->get(route('admin.produtos.create'))->assertForbidden();
})->with(['cliente', 'vendedor']);
