<?php

namespace Tests\Feature\Security;

use App\Http\Controllers\Auth\SocialAuthController;
use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Spatie\Permission\Models\Role;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutMiddleware([CheckCookieConsent::class, CheckUserActive::class]);
    Role::create(['name' => 'user']);
});

// M-02 — OAuth must not auto-verify unverified existing accounts

test('linking Google to an unverified account does not mark email as verified', function () {
    $unverifiedUser = User::factory()->create([
        'email' => 'test@example.com',
        'email_verified_at' => null, // deliberately unverified
        'google_id' => null,
        'is_active' => true,
    ]);
    $unverifiedUser->assignRole('user');

    $socialiteUser = Mockery::mock(SocialiteUser::class);
    $socialiteUser->shouldReceive('getEmail')->andReturn('test@example.com');
    $socialiteUser->shouldReceive('getId')->andReturn('google-uid-123');
    $socialiteUser->shouldReceive('getAvatar')->andReturn('https://example.com/avatar.jpg');
    $socialiteUser->shouldReceive('getName')->andReturn('Test User');

    Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

    $this->get(route('auth.social.callback', ['provider' => 'google']));

    $unverifiedUser->refresh();
    expect($unverifiedUser->email_verified_at)->toBeNull();
    expect($unverifiedUser->google_id)->toBe('google-uid-123');
});

test('linking Google to an already-verified account preserves verified_at timestamp', function () {
    $verifiedAt = now()->subDays(5);
    $verifiedUser = User::factory()->create([
        'email' => 'verified@example.com',
        'email_verified_at' => $verifiedAt,
        'google_id' => null,
        'is_active' => true,
    ]);
    $verifiedUser->assignRole('user');

    $socialiteUser = Mockery::mock(SocialiteUser::class);
    $socialiteUser->shouldReceive('getEmail')->andReturn('verified@example.com');
    $socialiteUser->shouldReceive('getId')->andReturn('google-uid-456');
    $socialiteUser->shouldReceive('getAvatar')->andReturn('https://example.com/avatar.jpg');
    $socialiteUser->shouldReceive('getName')->andReturn('Verified User');

    Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

    $this->get(route('auth.social.callback', ['provider' => 'google']));

    $verifiedUser->refresh();
    expect($verifiedUser->email_verified_at->timestamp)->toBe($verifiedAt->timestamp);
});

test('social login with unknown provider returns 404', function () {
    $response = $this->get(route('auth.social.redirect', ['provider' => 'facebook']));
    $response->assertStatus(404);
});

test('new user created via Google OAuth has email marked verified', function () {
    $socialiteUser = Mockery::mock(SocialiteUser::class);
    $socialiteUser->shouldReceive('getEmail')->andReturn('newuser@example.com');
    $socialiteUser->shouldReceive('getId')->andReturn('google-uid-new');
    $socialiteUser->shouldReceive('getAvatar')->andReturn('https://example.com/avatar.jpg');
    $socialiteUser->shouldReceive('getName')->andReturn('New User');
    $socialiteUser->shouldReceive('getNickname')->andReturn(null);

    Socialite::shouldReceive('driver->user')->andReturn($socialiteUser);

    $this->get(route('auth.social.callback', ['provider' => 'google']));

    $user = User::where('email', 'newuser@example.com')->first();
    expect($user)->not->toBeNull();
    expect($user->email_verified_at)->not->toBeNull();
    expect($user->google_id)->toBe('google-uid-new');
});
