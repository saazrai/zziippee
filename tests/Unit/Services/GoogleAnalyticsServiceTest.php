<?php

use App\Models\PrivacyConsent;
use App\Models\User;
use App\Services\GoogleAnalyticsService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    config([
        'app.debug' => false,
        'services.google_analytics.measurement_id' => 'G-TEST123',
    ]);
});

test('is disabled for a guest regardless of measurement id being configured', function () {
    // ASVS V14.2.3: guests have no server-visible consent signal (consent
    // lives only in browser localStorage) — GA must default to disabled,
    // never enabled, when there's nothing to check.
    expect(GoogleAnalyticsService::isEnabled())->toBeFalse();
});

test('is disabled for an authenticated user with no consent record', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    expect(GoogleAnalyticsService::isEnabled())->toBeFalse();
});

test('is disabled for an authenticated user who declined analytics consent', function () {
    $user = User::factory()->create();
    PrivacyConsent::factory()->create(['user_id' => $user->id]);
    $this->actingAs($user);

    expect(GoogleAnalyticsService::isEnabled())->toBeFalse();
});

test('is enabled for an authenticated user who granted analytics consent', function () {
    $user = User::factory()->create();
    PrivacyConsent::factory()->given()->create(['user_id' => $user->id]);
    $this->actingAs($user);

    expect(GoogleAnalyticsService::isEnabled())->toBeTrue();
});

test('is disabled when app.debug is true even with consent granted', function () {
    config(['app.debug' => true]);
    $user = User::factory()->create();
    PrivacyConsent::factory()->given()->create(['user_id' => $user->id]);
    $this->actingAs($user);

    expect(GoogleAnalyticsService::isEnabled())->toBeFalse();
});
