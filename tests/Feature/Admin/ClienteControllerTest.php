<?php

use App\Models\User;

test('admin sees all registered users in the dark table layout', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    $cliente = User::factory()->create([
        'tipo' => 'cliente',
        'name' => 'Bruno Martins',
        'email' => 'bruno@example.com',
    ]);
    User::factory()->create(['tipo' => 'vendedor', 'name' => 'Admin Oculto']);

    $response = $this->actingAs($admin)->get(route('admin.clientes.index'));

    $response->assertOk()
        ->assertSee('Todos os usuários')
        ->assertSee('Bruno Martins')
        ->assertSee('bruno@example.com')
        ->assertSee($cliente->created_at->format('d/m/Y'))
        ->assertSee('rounded-full bg-[#A61C1C] font-cinzel text-xs font-bold', false)
        ->assertSee('aria-label="Buscar usuários"', false)
        ->assertSee('Admin Oculto');
});

test('admin search filters users by name', function () {
    $admin = User::factory()->create(['tipo' => 'admin']);
    User::factory()->create(['tipo' => 'cliente', 'name' => 'Ana Silva', 'email' => 'ana.silva@example.com']);
    User::factory()->create(['tipo' => 'cliente', 'name' => 'Bruno Martins', 'email' => 'bruno.martins@example.com']);

    $response = $this->actingAs($admin)->get(route('admin.clientes.index', ['busca' => 'Ana']));

    $response->assertOk()
        ->assertSee('Ana Silva')
        ->assertDontSee('Bruno Martins');
});

test('client cannot access the admin clients page', function () {
    $cliente = User::factory()->create(['tipo' => 'cliente']);

    $this->actingAs($cliente)->get(route('admin.clientes.index'))
        ->assertForbidden();
});
