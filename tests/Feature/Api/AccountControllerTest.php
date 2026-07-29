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

// ── Privacy consent ──────────────────────────────────────────────────────────

test('storePrivacyConsent requires authentication', function () {
    $response = $this->postJson('/api/v1/account/privacy-consent', ['consent_given' => true]);

    $response->assertStatus(401);
});

test('storePrivacyConsent returns 422 when consent_given is missing', function () {
    $user = User::factory()->create();
    $token = $user->createToken('Test Device');

    $response = $this->withToken($token->plainTextToken)
        ->postJson('/api/v1/account/privacy-consent');

    $response->assertStatus(422)
        ->assertJsonValidationErrors('consent_given');
});

test('storePrivacyConsent returns 422 when consent_given is false', function () {
    $user = User::factory()->create();
    $token = $user->createToken('Test Device');

    $response = $this->withToken($token->plainTextToken)
        ->postJson('/api/v1/account/privacy-consent', ['consent_given' => false]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors('consent_given');

    $this->assertDatabaseMissing('privacy_consents', ['user_id' => $user->id]);
});

test('storePrivacyConsent records a GDPR consent for the authenticated user', function () {
    $user = User::factory()->create();
    $token = $user->createToken('Test Device');

    $response = $this->withToken($token->plainTextToken)
        ->postJson('/api/v1/account/privacy-consent', ['consent_given' => true]);

    $response->assertStatus(201)
        ->assertJsonStructure(['success', 'data', 'message', 'timestamp']);

    $this->assertDatabaseHas('privacy_consents', [
        'user_id' => $user->id,
        'regulation' => 'GDPR',
        'is_consent_given' => true,
        'consent_version' => config('privacy.current_version'),
    ]);

    expect($user->fresh()->hasGivenPrivacyConsent())->toBeTrue();
});
