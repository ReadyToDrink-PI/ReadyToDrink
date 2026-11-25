<?php

use App\Models\User;

it('permite que vendedor e distribuidora acessem o painel e cadastrem produtos', function (string $tipo) {
    $usuario = User::factory()->create(['tipo' => $tipo]);

    $this->actingAs($usuario)->get(route('admin.dashboard'))->assertOk();
    $this->actingAs($usuario)->get(route('admin.produtos.create'))->assertOk();
})->with(['vendedor', 'distribuidora']);

it('bloqueia cliente no painel administrativo', function () {
    $usuario = User::factory()->create(['tipo' => 'cliente']);

    $this->actingAs($usuario)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($usuario)->get(route('admin.produtos.create'))->assertForbidden();
});
