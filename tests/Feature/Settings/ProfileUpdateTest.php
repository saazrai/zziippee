<?php

use App\Models\PrivacyConsent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('legacy profile url redirects to settings profile', function () {
    $user = User::factory()->create();

    PrivacyConsent::create([
        'user_id' => $user->id,
        'regulation' => 'GDPR',
        'consent_version' => '1.0',
        'is_consent_given' => true,
        'consent_given_at' => now(),
        'consent_preferences' => [
            'cookie_consent_given' => true,
            'strictly_necessary' => true,
            'functional' => true,
            'analytics' => true,
            'marketing' => true,
        ],
        'ip_address' => '127.0.0.1',
        'user_agent' => 'TestAgent',
    ]);

    $this
        ->actingAs($user)
        ->get('/profile')
        ->assertRedirect('/settings/profile');
});

test('profile page is displayed', function () {
    $user = User::factory()->create();

    // Create privacy consent for the user
    PrivacyConsent::create([
        'user_id' => $user->id,
        'regulation' => 'GDPR',
        'consent_version' => '1.0',
        'is_consent_given' => true,
        'consent_given_at' => now(),
        'consent_preferences' => [
            'cookie_consent_given' => true,
            'strictly_necessary' => true,
            'functional' => true,
            'analytics' => true,
            'marketing' => true,
        ],
        'ip_address' => '127.0.0.1',
        'user_agent' => 'TestAgent',
    ]);

    $response = $this
        ->actingAs($user)
        ->get('/settings/profile');

    $response->assertOk();
});

test('profile information can be updated', function () {
    $user = User::factory()->create();

    // Create privacy consent for the user
    PrivacyConsent::create([
        'user_id' => $user->id,
        'regulation' => 'GDPR',
        'consent_version' => '1.0',
        'is_consent_given' => true,
        'consent_given_at' => now(),
        'consent_preferences' => [
            'cookie_consent_given' => true,
            'strictly_necessary' => true,
            'functional' => true,
            'analytics' => true,
            'marketing' => true,
        ],
        'ip_address' => '127.0.0.1',
        'user_agent' => 'TestAgent',
    ]);

    $response = $this->actingAs($user)->patch('/settings/profile', [
        'name' => 'Test User',
        'email' => 'test@example.com',
        // ASVS V7.5.1: current_password is required when the email changes.
        'current_password' => 'password',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/settings/profile');

    $user->refresh();

    expect($user->name)->toBe('Test User');
    expect($user->email)->toBe('test@example.com');
});

test('email verification status is unchanged when the email address is unchanged', function () {
    $user = User::factory()->create();

    // Create privacy consent for the user
    PrivacyConsent::create([
        'user_id' => $user->id,
        'regulation' => 'GDPR',
        'consent_version' => '1.0',
        'is_consent_given' => true,
        'consent_given_at' => now(),
        'consent_preferences' => [
            'cookie_consent_given' => true,
            'strictly_necessary' => true,
            'functional' => true,
            'analytics' => true,
            'marketing' => true,
        ],
        'ip_address' => '127.0.0.1',
        'user_agent' => 'TestAgent',
    ]);

    $response = $this->actingAs($user)->patch('/settings/profile', [
        'name' => 'Test User',
        'email' => $user->email,
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/settings/profile');

    expect($user->refresh()->email_verified_at)->not->toBeNull();
});

test('user can delete their account', function () {
    $user = User::factory()->create();

    // Create privacy consent for the user
    PrivacyConsent::create([
        'user_id' => $user->id,
        'regulation' => 'GDPR',
        'consent_version' => '1.0',
        'is_consent_given' => true,
        'consent_given_at' => now(),
        'consent_preferences' => [
            'cookie_consent_given' => true,
            'strictly_necessary' => true,
            'functional' => true,
            'analytics' => true,
            'marketing' => true,
        ],
        'ip_address' => '127.0.0.1',
        'user_agent' => 'TestAgent',
    ]);

    $response = $this->actingAs($user)->delete('/settings/profile', [
        'password' => 'password',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $this->assertGuest();
    expect($user->fresh())->toBeNull();
});

test('correct password must be provided to delete account', function () {
    $user = User::factory()->create();

    // Create privacy consent for the user
    PrivacyConsent::create([
        'user_id' => $user->id,
        'regulation' => 'GDPR',
        'consent_version' => '1.0',
        'is_consent_given' => true,
        'consent_given_at' => now(),
        'consent_preferences' => [
            'cookie_consent_given' => true,
            'strictly_necessary' => true,
            'functional' => true,
            'analytics' => true,
            'marketing' => true,
        ],
        'ip_address' => '127.0.0.1',
        'user_agent' => 'TestAgent',
    ]);

    $response = $this->actingAs($user)->delete('/settings/profile', [
        'password' => 'wrong-password',
    ]);

    $response
        ->assertSessionHasErrors('password')
        ->assertRedirect('/');

    expect($user->fresh())->not->toBeNull();
});
