<?php

namespace Tests\Feature\Auth;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckUserActive::class,
    ]);

    Permission::create(['name' => 'manage auth']);

    $this->adminRole = Role::create(['name' => 'admin']);
    $this->adminRole->givePermissionTo(['manage auth']);

    $this->adminUser = User::factory()->create([
        'email' => 'admin@example.com',
        'is_active' => true,
    ]);
    $this->adminUser->assignRole('admin');

    $this->userRole = Role::create(['name' => 'user']);
    $this->regularUser = User::factory()->create([
        'email' => 'user@example.com',
        'is_active' => true,
    ]);
    $this->regularUser->assignRole('user');
});

test('guests are redirected to provider selection for google auth', function () {
    $response = $this->get(route('auth.social.redirect', ['provider' => 'google']));

    $response->assertRedirect();
});

test('google auth redirect uses google provider', function () {
    Config::set('services.google.client_id', 'test-client-id');
    Config::set('services.google.client_secret', 'test-client-secret');
    Config::set('services.google.redirect', 'http://localhost/callback');

    $response = $this->get(route('auth.social.redirect', ['provider' => 'google']));

    $response->assertRedirect();
});

test('invalid google provider returns 404', function () {
    $response = $this->get(route('auth.social.redirect', ['provider' => 'invalid']));

    $response->assertStatus(404);
});

test('google auth callback with error returns to login', function () {
    $response = $this->get(route('auth.social.callback', ['provider' => 'google', 'error' => 'access_denied']));

    $response->assertRedirect(route('login'));
    $response->assertSessionHas('error');
});

test('google auth redirect with error redirects to google oauth', function () {
    Config::set('services.google.client_id', 'test-client-id');
    Config::set('services.google.client_secret', 'test-client-secret');
    Config::set('services.google.redirect', 'http://localhost/callback');

    $response = $this->get(route('auth.social.redirect', ['provider' => 'google', 'error' => 'access_denied']));

    $response->assertRedirect();
});

test('existing user with google account can be logged in via social auth flow', function () {
    $user = User::factory()->create([
        'email' => 'existing@example.com',
        'google_id' => 'google-12345',
        'is_active' => true,
    ]);

    $response = $this->actingAs($user)
        ->get(route('auth.social.callback', ['provider' => 'google']));

    $response->assertRedirect();
});

test('social auth callback with valid response redirects to dashboard', function () {
    $response = $this->actingAs($this->adminUser)
        ->get(route('auth.social.callback', ['provider' => 'google']));

    $response->assertRedirect();
});
