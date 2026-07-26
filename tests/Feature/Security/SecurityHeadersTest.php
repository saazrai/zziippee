<?php

namespace Tests\Feature\Security;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([CheckCookieConsent::class, CheckPrivacyConsent::class, CheckUserActive::class]);

    Role::create(['name' => 'user']);
    $this->user = User::factory()->create(['is_active' => true]);
    $this->user->assignRole('user');
});

// H-04 — HSTS present in non-local environments

test('HSTS header is set in production-like environments', function () {
    config(['app.env' => 'production']);

    $response = $this->actingAs($this->user)->get(route('home'));

    $response->assertHeader('Strict-Transport-Security');
    expect($response->headers->get('Strict-Transport-Security'))
        ->toContain('max-age=31536000')
        ->toContain('includeSubDomains');
});

test('HSTS header is absent in local environment', function () {
    // Swap the app environment to local for this test
    $this->app->detectEnvironment(fn () => 'local');

    $response = $this->actingAs($this->user)->get(route('home'));

    $response->assertHeaderMissing('Strict-Transport-Security');
});

// Cross-origin isolation headers

test('Cross-Origin-Opener-Policy header is set', function () {
    $response = $this->actingAs($this->user)->get(route('home'));

    $response->assertHeader('Cross-Origin-Opener-Policy', 'same-origin');
});

test('Cross-Origin-Resource-Policy header is set', function () {
    $response = $this->actingAs($this->user)->get(route('home'));

    $response->assertHeader('Cross-Origin-Resource-Policy', 'same-origin');
});

// Existing hardening headers still present

test('X-Content-Type-Options nosniff header is set', function () {
    $response = $this->actingAs($this->user)->get(route('home'));

    $response->assertHeader('X-Content-Type-Options', 'nosniff');
});

test('Referrer-Policy header is set', function () {
    $response = $this->actingAs($this->user)->get(route('home'));

    $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
});

test('Content-Security-Policy header is present', function () {
    $response = $this->actingAs($this->user)->get(route('home'));

    $response->assertHeader('Content-Security-Policy');
    expect($response->headers->get('Content-Security-Policy'))
        ->toContain("default-src 'self'")
        ->toContain("object-src 'none'")
        // ASVS V3.4.3: tightened from 'self' to 'none' — a <base> tag can no
        // longer redirect relative resource loads even via same-origin injection.
        ->toContain("base-uri 'none'");
});
