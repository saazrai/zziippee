<?php

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Models\User;
use Illuminate\Support\Facades\Log;
use Spatie\Permission\Models\Permission;

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
    ]);
});

// ASVS V16.2.5 regression guard: AdminAccess builds its own log context arrays
// rather than going through LoggingService::enrichContext()'s auto-added
// user_email field, so a caller-supplied 'email' key was landing in the
// security log unredacted.

test('unauthorized admin access attempt logs a redacted email, not the raw address', function () {
    Permission::firstOrCreate(['name' => 'access admin panel']);
    $user = User::factory()->create(['email' => 'sensitive-user@example.com']);

    $loggedEmail = null;
    Log::shouldReceive('channel')->with('security')->andReturnSelf();
    Log::shouldReceive('warning')->once()->withArgs(function ($message, $context) use (&$loggedEmail) {
        $loggedEmail = $context['email'] ?? null;

        return true;
    });

    $this->actingAs($user)->get('/admin/dashboard');

    expect($loggedEmail)->not->toBeNull()
        ->and($loggedEmail)->not->toBe('sensitive-user@example.com');
});
