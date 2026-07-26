<?php

use App\Models\User;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;

function expectSecurityLogWrite(): void
{
    Log::shouldReceive('channel')->with('security')->andReturnSelf();
    Log::shouldReceive('warning')->once();
}

test('a successful login is logged to the security channel', function () {
    expectSecurityLogWrite();
    $user = User::factory()->create();

    event(new Login('web', $user, false));
});

test('a failed login attempt is logged without leaking the raw email', function () {
    $loggedEmail = null;
    Log::shouldReceive('channel')->with('security')->andReturnSelf();
    Log::shouldReceive('warning')->once()->withArgs(function ($message, $context) use (&$loggedEmail) {
        $loggedEmail = $context['user_email'] ?? null;

        return true;
    });

    event(new Failed('web', null, ['email' => 'someone@example.com', 'password' => 'secret']));

    expect($loggedEmail)->not->toBe('someone@example.com');
});

test('logout is logged to the security channel', function () {
    expectSecurityLogWrite();
    $user = User::factory()->create();

    event(new Logout('web', $user));
});

test('logout with no user does not error or log', function () {
    // Drives the real Auth::logout() path (SessionGuard::logout() dispatches
    // Logout with whatever $this->user() returns, which is null for a
    // guest) rather than constructing the event directly: Logout's own
    // constructor docblock claims $user is non-nullable even though
    // SessionGuard's actual runtime behavior passes null here.
    Log::shouldReceive('channel')->never();

    Auth::guard('web')->logout();
});

test('the subscriber is actually registered with the event dispatcher', function () {
    // Regression guard: registering via EventServiceProvider::$listen with a
    // [Class, 'method'] tuple silently fails PHPStan's property type check;
    // this confirms the $subscribe-based registration in
    // EventServiceProvider actually wires up, not just that the listener
    // class's methods work in isolation.
    expect(Event::hasListeners(Login::class))->toBeTrue();
    expect(Event::hasListeners(Failed::class))->toBeTrue();
    expect(Event::hasListeners(Logout::class))->toBeTrue();
    expect(Event::hasListeners(PasswordReset::class))->toBeTrue();
    expect(Event::hasListeners(Lockout::class))->toBeTrue();
});
