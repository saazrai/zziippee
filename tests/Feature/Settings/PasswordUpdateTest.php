<?php

use App\Models\PrivacyConsent;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('password can be updated', function () {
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

    $response = $this->actingAs($user)->put('/settings/password', [
        'current_password' => 'password',
        'password' => 'MyN3wS3cur3P@ss!',
        'password_confirmation' => 'MyN3wS3cur3P@ss!',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    expect(Hash::check('MyN3wS3cur3P@ss!', $user->refresh()->password))->toBeTrue();
});

test('correct password must be provided to update password', function () {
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

    $response = $this->actingAs($user)->put('/settings/password', [
        'current_password' => 'wrong-password',
        'password' => 'MyN3wS3cur3P@ss!',
        'password_confirmation' => 'MyN3wS3cur3P@ss!',
    ]);

    $response
        ->assertSessionHasErrors('current_password')
        ->assertRedirect('/');
});

test('oauth-only user can set a password without confirming a current one', function () {
    $user = User::factory()->create([
        'google_id' => 'google-12345',
        'password_set_at' => null,
    ]);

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

    $response = $this->actingAs($user)->put('/settings/password', [
        'password' => 'MyN3wS3cur3P@ss!',
        'password_confirmation' => 'MyN3wS3cur3P@ss!',
    ]);

    $response
        ->assertSessionHasNoErrors()
        ->assertRedirect('/');

    $user->refresh();
    expect(Hash::check('MyN3wS3cur3P@ss!', $user->password))->toBeTrue();
    expect($user->password_set_at)->not->toBeNull();
});
