<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\User;

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
    config(['session.absolute_lifetime' => 60]);
});

test('logs out and redirects once the absolute lifetime has elapsed', function () {
    $user = User::factory()->create(['password' => bcrypt('correct-password-123456')]);
    $this->actingAs($user);
    session(['_session_created_at' => now()->subMinutes(61)->timestamp]);

    $response = $this->get(route('settings.profile'));

    $response->assertRedirect(route('login'));
    $this->assertGuest();
});

test('allows the request through while still within the absolute lifetime', function () {
    $user = User::factory()->create();
    $this->actingAs($user);
    session(['_session_created_at' => now()->subMinutes(30)->timestamp]);

    // Not assertOk(): settings.profile renders a full Inertia page, which
    // needs a Vite build this test environment doesn't have (a known,
    // unrelated environment limitation). What matters here is that the
    // middleware didn't force a logout — confirmed by remaining authenticated.
    $this->get(route('settings.profile'));

    $this->assertAuthenticatedAs($user);
});

test('is a no-op when the absolute lifetime is disabled (0)', function () {
    config(['session.absolute_lifetime' => 0]);
    $user = User::factory()->create();
    $this->actingAs($user);
    session(['_session_created_at' => now()->subYears(5)->timestamp]);

    $this->get(route('settings.profile'));

    $this->assertAuthenticatedAs($user);
});

test('logging in resets the absolute-lifetime clock instead of inheriting a pre-login timestamp', function () {
    // ASVS V7.3.2 regression guard: session()->regenerate() at login keeps
    // existing session data, so without an explicit reset, a session that
    // existed anonymously before login (e.g. browsing, then signing in)
    // would carry that earlier _session_created_at through — measuring
    // "time since the cookie was issued" instead of "time since login".
    $user = User::factory()->create(['password' => bcrypt('correct-password-123456')]);

    // Simulate a session that already existed for a while before login —
    // old enough to prove the reset, but still within the 60-minute absolute
    // lifetime so the middleware doesn't intercept this very login request
    // (a guest session aging out mid-login-attempt is a separate concern).
    session(['_session_created_at' => now()->subMinutes(45)->timestamp]);

    $response = $this->post('/login', ['email' => $user->email, 'password' => 'correct-password-123456']);

    $response->assertRedirect(route('dashboard', absolute: false));
    $this->assertAuthenticatedAs($user);
    expect(session('_session_created_at'))->toBeGreaterThan(now()->subMinute()->timestamp);
});
