<?php

use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

test('login redirects to two-factor challenge when MFA is enabled, without creating a full session', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password-123456')]);
    $user->forceFill([
        'two_factor_secret' => (new Google2FA)->generateSecretKey(),
        'two_factor_confirmed_at' => now(),
        'two_factor_recovery_codes' => ['recovery-code-one'],
    ])->save();

    $response = $this->post('/login', ['email' => $user->email, 'password' => 'correct-password-123456']);

    $response->assertRedirect(route('two-factor.challenge'));
    $this->assertGuest();
});

test('a valid TOTP code on the challenge completes login', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password-123456')]);
    $google2fa = new Google2FA;
    $secret = $google2fa->generateSecretKey();
    $user->forceFill([
        'two_factor_secret' => $secret,
        'two_factor_confirmed_at' => now(),
        'two_factor_recovery_codes' => ['recovery-code-one'],
    ])->save();

    $this->post('/login', ['email' => $user->email, 'password' => 'correct-password-123456']);

    $response = $this->post(route('two-factor.challenge.store'), ['code' => $google2fa->getCurrentOtp($secret)]);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
});

test('an invalid code on the challenge does not complete login', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password-123456')]);
    $user->forceFill([
        'two_factor_secret' => (new Google2FA)->generateSecretKey(),
        'two_factor_confirmed_at' => now(),
        'two_factor_recovery_codes' => ['recovery-code-one'],
    ])->save();

    $this->post('/login', ['email' => $user->email, 'password' => 'correct-password-123456']);
    $response = $this->post(route('two-factor.challenge.store'), ['code' => '000000']);

    $response->assertSessionHasErrors('code');
    $this->assertGuest();
});

test('a recovery code on the challenge completes login and consumes the code', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password-123456')]);
    $user->forceFill([
        'two_factor_secret' => (new Google2FA)->generateSecretKey(),
        'two_factor_confirmed_at' => now(),
        'two_factor_recovery_codes' => ['recovery-code-one', 'recovery-code-two'],
    ])->save();

    $this->post('/login', ['email' => $user->email, 'password' => 'correct-password-123456']);
    $response = $this->post(route('two-factor.challenge.store'), ['recovery_code' => 'recovery-code-one']);

    $response->assertRedirect(route('dashboard'));
    $this->assertAuthenticatedAs($user);
    expect($user->fresh()->two_factor_recovery_codes)->toBe(['recovery-code-two']);
});

test('the challenge is rate limited after 5 attempts in a window', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password-123456')]);
    $user->forceFill([
        'two_factor_secret' => (new Google2FA)->generateSecretKey(),
        'two_factor_confirmed_at' => now(),
        'two_factor_recovery_codes' => ['recovery-code-one'],
    ])->save();

    $this->post('/login', ['email' => $user->email, 'password' => 'correct-password-123456']);

    for ($i = 0; $i < 5; $i++) {
        $response = $this->post(route('two-factor.challenge.store'), ['code' => '000000']);
        $response->assertStatus(302);
    }

    $response = $this->post(route('two-factor.challenge.store'), ['code' => '000000']);
    $response->assertStatus(429);
    $this->assertGuest();
});
