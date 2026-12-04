<?php

use App\Models\User;
use App\Notifications\TwoFactorCodeNotification;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

test('user must confirm two factor code before accessing protected routes', function () {
    $user = User::factory()->twoFactorPending()->create([
        'two_factor_code' => Hash::make('123456'),
        'two_factor_expires_at' => now()->addMinutes(3),
        'two_factor_attempts' => 0,
        'two_factor_last_sent_at' => now(),
    ]);

    $this->actingAs($user)
        ->get(route('profile.edit'))
        ->assertRedirect(route('two-factor.challenge'));

    $this->withSession([
        'two_factor_user_id' => $user->id,
        'two_factor_intended' => route('profile.edit', absolute: false),
    ])->post(route('two-factor.challenge.store'), ['code' => '123456'])
        ->assertRedirect(route('profile.edit', absolute: false));

    $this->assertAuthenticatedAs($user->fresh());
    expect($user->fresh()->two_factor_confirmed_at)->not->toBeNull();
});

test('two factor code expires and can be resent with cooldown', function () {
    Notification::fake();
    $user = User::factory()->twoFactorPending()->create([
        'two_factor_code' => Hash::make('123456'),
        'two_factor_expires_at' => now()->subMinute(),
        'two_factor_attempts' => 0,
        'two_factor_last_sent_at' => now(),
    ]);

    $this->withSession(['two_factor_user_id' => $user->id])
        ->post(route('two-factor.challenge.store'), ['code' => '123456'])
        ->assertSessionHasErrors('code');

    $this->withSession(['two_factor_user_id' => $user->id])
        ->post(route('two-factor.challenge.resend'))
        ->assertSessionHas('erro');

    $this->travel(61)->seconds();
    $user->refresh();

    $this->withSession(['two_factor_user_id' => $user->id])
        ->post(route('two-factor.challenge.resend'))
        ->assertSessionHas('status');

    expect(session('two_factor_code_alert'))->not->toBeNull();
    Notification::assertNothingSent();
});

test('two factor locks after five invalid attempts', function () {
    $user = User::factory()->twoFactorPending()->create([
        'two_factor_code' => Hash::make('123456'),
        'two_factor_expires_at' => now()->addMinutes(3),
        'two_factor_attempts' => 4,
        'two_factor_last_sent_at' => now(),
    ]);

    $this->withSession(['two_factor_user_id' => $user->id])
        ->post(route('two-factor.challenge.store'), ['code' => '000000'])
        ->assertSessionHasErrors('code');

    expect($user->fresh()->two_factor_attempts)->toBe(5);

    $this->withSession(['two_factor_user_id' => $user->id])
        ->post(route('two-factor.challenge.store'), ['code' => '123456'])
        ->assertSessionHasErrors('code');
});

