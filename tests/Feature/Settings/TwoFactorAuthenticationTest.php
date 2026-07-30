<?php

use App\Models\PrivacyConsent;
use App\Models\User;
use PragmaRX\Google2FA\Google2FA;

/**
 * Every authenticated route is gated by CheckPrivacyConsent, which redirects to
 * /privacy/consent until the user has a recorded, given consent — see
 * tests/Feature/Settings/PasswordUpdateTest.php for the established pattern.
 */
function givePrivacyConsentTo(User $user): void
{
    PrivacyConsent::factory()->given()->create(['user_id' => $user->id]);
}

const MFA_TEST_PASSWORD = 'correct-password-123456';

/**
 * Convenience wrapper: enable() now requires current_password (ASVS 7.5.1), so every
 * test that needs an enrolled-but-unconfirmed user should create it with a known
 * password and go through this helper rather than repeating the boilerplate.
 */
function startMfaEnrollmentFor(User $user): void
{
    test()->actingAs($user)->post(route('settings.two-factor.enable'), ['current_password' => MFA_TEST_PASSWORD]);
}

test('starting MFA enrollment requires the current password', function () {
    $user = User::factory()->create(['password' => bcrypt(MFA_TEST_PASSWORD)]);
    givePrivacyConsentTo($user);

    $response = $this->actingAs($user)->post(route('settings.two-factor.enable'));

    $response->assertSessionHasErrors('current_password');
    expect($user->fresh()->two_factor_secret)->toBeNull();
});

test('starting MFA enrollment fails with an incorrect current password', function () {
    $user = User::factory()->create(['password' => bcrypt(MFA_TEST_PASSWORD)]);
    givePrivacyConsentTo($user);

    $response = $this->actingAs($user)->post(route('settings.two-factor.enable'), ['current_password' => 'wrong-password']);

    $response->assertSessionHasErrors('current_password');
    expect($user->fresh()->two_factor_secret)->toBeNull();
});

test('user can start MFA enrollment and receive a QR code', function () {
    $user = User::factory()->create(['password' => bcrypt(MFA_TEST_PASSWORD)]);
    givePrivacyConsentTo($user);

    $response = $this->actingAs($user)->post(route('settings.two-factor.enable'), ['current_password' => MFA_TEST_PASSWORD]);

    $response->assertOk();
    $response->assertJsonStructure(['svg', 'secret']);
    $user->refresh();
    expect($user->two_factor_secret)->not->toBeNull();
    expect($user->hasTwoFactorEnabled())->toBeFalse(); // not confirmed yet
});

test('user can confirm MFA enrollment with a valid code and receives recovery codes', function () {
    $user = User::factory()->create(['password' => bcrypt(MFA_TEST_PASSWORD)]);
    givePrivacyConsentTo($user);
    startMfaEnrollmentFor($user);
    $user->refresh();

    $validCode = (new Google2FA)->getCurrentOtp($user->two_factor_secret);

    $response = $this->actingAs($user)->post(route('settings.two-factor.confirm'), ['code' => $validCode]);

    $response->assertRedirect();
    $response->assertSessionHas('recovery_codes');
    $user->refresh();
    expect($user->hasTwoFactorEnabled())->toBeTrue();
    expect($user->two_factor_recovery_codes)->toHaveCount(8);
});

test('confirming with an invalid code fails and does not enable MFA', function () {
    $user = User::factory()->create(['password' => bcrypt(MFA_TEST_PASSWORD)]);
    givePrivacyConsentTo($user);
    startMfaEnrollmentFor($user);

    $response = $this->actingAs($user)->post(route('settings.two-factor.confirm'), ['code' => '000000']);

    $response->assertSessionHasErrors('code');
    expect($user->fresh()->hasTwoFactorEnabled())->toBeFalse();
});

test('confirm is rate limited after 5 attempts in a window', function () {
    $user = User::factory()->create(['password' => bcrypt(MFA_TEST_PASSWORD)]);
    givePrivacyConsentTo($user);
    startMfaEnrollmentFor($user);

    // Exhaust the 5-per-minute limit with incorrect codes.
    for ($i = 0; $i < 5; $i++) {
        $response = $this->actingAs($user)->post(route('settings.two-factor.confirm'), ['code' => '000000']);
        $response->assertStatus(302);
    }

    // 6th attempt should be rate limited.
    $response = $this->actingAs($user)->post(route('settings.two-factor.confirm'), ['code' => '000000']);
    $response->assertStatus(429);
});

test('enable rejects a request when two-factor is already confirmed', function () {
    $user = User::factory()->create(['password' => bcrypt(MFA_TEST_PASSWORD)]);
    givePrivacyConsentTo($user);
    startMfaEnrollmentFor($user);
    $user->refresh();
    $validCode = (new Google2FA)->getCurrentOtp($user->two_factor_secret);
    $this->actingAs($user)->post(route('settings.two-factor.confirm'), ['code' => $validCode]);
    $user->refresh();
    $originalSecret = $user->two_factor_secret;
    $originalConfirmedAt = $user->two_factor_confirmed_at;

    expect($user->hasTwoFactorEnabled())->toBeTrue();

    $response = $this->actingAs($user)->postJson(route('settings.two-factor.enable'), ['current_password' => MFA_TEST_PASSWORD]);

    $response->assertStatus(422);
    $user->refresh();
    expect($user->two_factor_secret)->toBe($originalSecret);
    expect($user->two_factor_confirmed_at)->toEqual($originalConfirmedAt);
});

test('user can disable MFA with their current password', function () {
    $user = User::factory()->create(['password' => bcrypt(MFA_TEST_PASSWORD)]);
    givePrivacyConsentTo($user);
    startMfaEnrollmentFor($user);
    $user->refresh();
    $validCode = (new Google2FA)->getCurrentOtp($user->two_factor_secret);
    $this->actingAs($user)->post(route('settings.two-factor.confirm'), ['code' => $validCode]);

    $response = $this->actingAs($user->fresh())
        ->delete(route('settings.two-factor.disable'), ['current_password' => MFA_TEST_PASSWORD]);

    $response->assertRedirect();
    expect($user->fresh()->hasTwoFactorEnabled())->toBeFalse();
    expect($user->fresh()->two_factor_secret)->toBeNull();
});

test('disabling MFA fails with an incorrect current password', function () {
    $user = User::factory()->create(['password' => bcrypt(MFA_TEST_PASSWORD)]);
    givePrivacyConsentTo($user);
    startMfaEnrollmentFor($user);
    $user->refresh();
    $validCode = (new Google2FA)->getCurrentOtp($user->two_factor_secret);
    $this->actingAs($user)->post(route('settings.two-factor.confirm'), ['code' => $validCode]);

    $response = $this->actingAs($user->fresh())
        ->delete(route('settings.two-factor.disable'), ['current_password' => 'wrong-password']);

    $response->assertSessionHasErrors('current_password');
    expect($user->fresh()->hasTwoFactorEnabled())->toBeTrue();
});

test('enable is rate limited after 6 attempts in a window', function () {
    $user = User::factory()->create(['password' => bcrypt(MFA_TEST_PASSWORD)]);
    givePrivacyConsentTo($user);

    // Exhaust the 6-per-minute limit with an incorrect password.
    for ($i = 0; $i < 6; $i++) {
        $response = $this->actingAs($user)->post(route('settings.two-factor.enable'), ['current_password' => 'wrong-password']);
        $response->assertStatus(302);
    }

    // 7th attempt should be rate limited.
    $response = $this->actingAs($user)->post(route('settings.two-factor.enable'), ['current_password' => 'wrong-password']);
    $response->assertStatus(429);
});

test('oauth-only user can start MFA enrollment without a current password', function () {
    $user = User::factory()->create([
        'google_id' => 'google-12345',
        'password_set_at' => null,
    ]);
    givePrivacyConsentTo($user);

    $response = $this->actingAs($user)->post(route('settings.two-factor.enable'));

    $response->assertOk();
    $response->assertJsonStructure(['svg', 'secret']);
    expect($user->fresh()->two_factor_secret)->not->toBeNull();
});

test('oauth-only user can disable MFA without a current password', function () {
    $user = User::factory()->create([
        'google_id' => 'google-12345',
        'password_set_at' => null,
    ]);
    givePrivacyConsentTo($user);
    $this->actingAs($user)->post(route('settings.two-factor.enable'));
    $user->refresh();
    $validCode = (new Google2FA)->getCurrentOtp($user->two_factor_secret);
    $this->actingAs($user)->post(route('settings.two-factor.confirm'), ['code' => $validCode]);

    $response = $this->actingAs($user->fresh())->delete(route('settings.two-factor.disable'));

    $response->assertRedirect();
    expect($user->fresh()->hasTwoFactorEnabled())->toBeFalse();
});

test('disable is rate limited after 6 attempts in a window', function () {
    $user = User::factory()->create(['password' => bcrypt(MFA_TEST_PASSWORD)]);
    givePrivacyConsentTo($user);
    startMfaEnrollmentFor($user);
    $user->refresh();
    $validCode = (new Google2FA)->getCurrentOtp($user->two_factor_secret);
    $this->actingAs($user)->post(route('settings.two-factor.confirm'), ['code' => $validCode]);
    $user->refresh();

    // Exhaust the 6-per-minute limit with an incorrect password.
    for ($i = 0; $i < 6; $i++) {
        $response = $this->actingAs($user)->delete(route('settings.two-factor.disable'), ['current_password' => 'wrong-password']);
        $response->assertStatus(302);
    }

    // 7th attempt should be rate limited.
    $response = $this->actingAs($user)->delete(route('settings.two-factor.disable'), ['current_password' => 'wrong-password']);
    $response->assertStatus(429);
});
