<?php

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;

uses(RefreshDatabase::class);

test('mobile forgot password does not return the raw reset token', function () {
    Notification::fake();

    $user = User::factory()->create(['email' => 'reset-me@example.com']);

    $response = $this->postJson('/api/v1/auth/forgot-password', [
        'email' => 'reset-me@example.com',
    ]);

    $response->assertOk();
    $response->assertJsonMissing(['reset_token']);
    $response->assertJsonMissingPath('data.reset_token');

    Notification::assertSentTo($user, ResetPassword::class);
});

test('mobile forgot password returns the same generic response for unknown emails', function () {
    Notification::fake();

    $response = $this->postJson('/api/v1/auth/forgot-password', [
        'email' => 'nobody-registered@example.com',
    ]);

    $response->assertOk();
    $response->assertJsonMissing(['reset_token']);
});

test('mobile forgot password returns 422 when email is missing', function () {
    $response = $this->postJson('/api/v1/auth/forgot-password');

    $response->assertStatus(422)
        ->assertJsonValidationErrors('email');
});

test('mobile password reset round trip: request link, receive email token, reset password', function () {
    Notification::fake();

    $user = User::factory()->create(['password' => Hash::make('OldP@ssw0rd!')]);

    $this->postJson('/api/v1/auth/forgot-password', [
        'email' => $user->email,
    ])->assertOk();

    Notification::assertSentTo($user, ResetPassword::class, function ($notification) use ($user) {
        $response = $this->postJson('/api/v1/auth/reset-password', [
            'reset_token' => $notification->token,
            'email' => $user->email,
            'password' => 'NewS3cur3P@ssw0rd!',
            'password_confirmation' => 'NewS3cur3P@ssw0rd!',
        ]);

        $response->assertOk();

        expect(Hash::check('NewS3cur3P@ssw0rd!', $user->fresh()->password))->toBeTrue();

        return true;
    });
});

test('mobile reset password rejects an invalid token', function () {
    Notification::fake();

    $user = User::factory()->create(['password' => Hash::make('OldP@ssw0rd!')]);

    $this->postJson('/api/v1/auth/forgot-password', [
        'email' => $user->email,
    ])->assertOk();

    $response = $this->postJson('/api/v1/auth/reset-password', [
        'reset_token' => 'a-completely-wrong-token',
        'email' => $user->email,
        'password' => 'NewS3cur3P@ssw0rd!',
        'password_confirmation' => 'NewS3cur3P@ssw0rd!',
    ]);

    $response->assertStatus(422);

    expect(Hash::check('OldP@ssw0rd!', $user->fresh()->password))->toBeTrue();
});
