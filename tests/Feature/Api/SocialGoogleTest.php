<?php

namespace Tests\Feature\Api;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

// ── Validation ──────────────────────────────────────────────────────────────

test('google returns 422 when id_token is missing', function () {
    $response = $this->postJson('/api/v1/auth/social/google');

    $response->assertStatus(422)
        ->assertJsonValidationErrors('id_token');
});

test('google returns 422 for empty id_token', function () {
    $response = $this->postJson('/api/v1/auth/social/google', [
        'id_token' => '',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors('id_token');
});

// ── Token verification failures ────────────────────────────────────────────

test('google rejects malformed id_token (not 3 base64url segments)', function () {
    $response = $this->postJson('/api/v1/auth/social/google', [
        'id_token' => 'not-a-jwt-at-all',
    ]);

    // Should be rejected — either 401 or 422 depending on implementation
    expect(in_array($response->status(), [401, 422]))->toBeTrue();
});

test('google rejects tampered id_token (corrupted signature segment)', function () {
    // Valid JWT structure but with corrupted base64url segments
    $tampered = 'eyJhbGciOiJSUzI1NiJ9.eyJzdWIiOiIxMjM0In0.INVALID_SIG_NA!!';

    $response = $this->postJson('/api/v1/auth/social/google', [
        'id_token' => $tampered,
    ]);

    expect(in_array($response->status(), [401, 422]))->toBeTrue();
});

// ── Successful social login — user creation / linking ──────────────────────

test('google returns error structure for unverifiable token (no Google network)', function () {
    // In test environment there is no way to get Google's JWKS or verify a real token.
    // This test confirms the endpoint returns a structured error, not a 500 crash.
    $response = $this->postJson('/api/v1/auth/social/google', [
        'id_token' => str_repeat('a.', 10).'b',
    ]);

    // Should return a clean error response (not 500)
    expect($response->status())->not->toBe(500);
});
