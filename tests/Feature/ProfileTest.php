<?php

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

test('profile page is displayed', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->get('/profile');

    $response->assertOk()
        ->assertSee('ConfiguraÃ§Ãµes da conta')
        ->assertSee('Atualize seus dados, endereço e senha')
        ->assertSee('border-b-[1.5px] border-[#A61C1C]')
        ->assertSee('modal-produto')
        ->assertSee('InformaÃ§Ãµes do Perfil')
        ->assertSee('Foto do perfil')
        ->assertSee('name="foto"', false)
        ->assertSee('Atualizar Senha')
        ->assertSee('Excluir Conta');
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => 'test@example.com',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    $this->assertSame('Test User', $user->name);
    $this->assertSame('test@example.com', $user->email);
    $this->assertNull($user->email_verified_at);
});

test('profile photo can be uploaded and replaced', function () {
    Storage::fake('public');

    $user = User::factory()->create(['foto' => 'perfis/antiga.png']);
    Storage::disk('public')->put('perfis/antiga.png', 'antiga');

    // PNG 1x1 real: evita depender da extensÃ£o GD do PHP para montar o arquivo falso.
    $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==');

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'foto' => UploadedFile::fake()->createWithContent('nova.png', $png),
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $user->refresh();

    expect($user->foto)->toStartWith('perfis/')
        ->and($user->foto)->not->toBe('perfis/antiga.png');

    Storage::disk('public')->assertExists($user->foto);
    Storage::disk('public')->assertMissing('perfis/antiga.png');
});

test('profile photo must be an image', function () {
    Storage::fake('public');

    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => $user->name,
            'email' => $user->email,
            'foto' => UploadedFile::fake()->create('nota.txt', 10, 'text/plain'),
        ]);

    $response->assertSessionHasErrors('foto');

    expect($user->fresh()->foto)->toBeNull();
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Test User',
            'email' => $user->email,
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    $this->assertNotNull($user->refresh()->email_verified_at);
});

test('user cannot change their own role to admin through the profile', function () {
    $user = User::factory()->create(['tipo' => 'cliente']);

    $response = $this
        ->actingAs($user)
        ->patch('/profile', [
            'name' => 'Tentativa de Admin',
            'email' => 'tentativa-admin@example.com',
            'tipo' => 'admin',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/profile');

    expect($user->fresh()->tipo)->toBe('cliente');
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->delete('/profile', [
            'password' => 'password',
        ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    $this->assertNull($user->fresh());
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    $response = $this
        ->actingAs($user)
        ->from('/profile')
        ->delete('/profile', [
            'password' => 'wrong-password',
        ]);

    $response
        ->assertSessionHasErrorsIn('userDeletion', 'password')
        ->assertRedirect('/profile');

    $this->assertNotNull($user->fresh());
});
