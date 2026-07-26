<?php

namespace App\Listeners;

use App\Helpers\PIIRedaction;
use App\Models\User;
use App\Services\LoggingService;
use Illuminate\Auth\Events\Failed;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Auth\Events\Login;
use Illuminate\Auth\Events\Logout;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Events\Dispatcher;

/**
 * ASVS V16.3.1: Log all authentication operations.
 *
 * Handles Login (success), Failed (bad credentials), Logout, PasswordReset,
 * and Lockout events — writing structured entries to the security log channel
 * via LoggingService::authEvent(). Registered as a subscriber (not via
 * EventServiceProvider::$listen) because it maps five events to five distinct
 * methods, which $listen's stricter type can't express — see
 * EventServiceProvider::$subscribe.
 */
class LogAuthenticationEvents
{
    /**
     * @return array<class-string, string>
     */
    public function subscribe(Dispatcher $events): array
    {
        return [
            Login::class => 'handleLogin',
            Failed::class => 'handleFailed',
            Logout::class => 'handleLogout',
            PasswordReset::class => 'handlePasswordReset',
            Lockout::class => 'handleLockout',
        ];
    }

    public function handleLogin(Login $event): void
    {
        /** @var User $user */
        $user = $event->user;

        LoggingService::authEvent('login_success', [
            'user_id' => $user->id,
            'user_email' => PIIRedaction::redactEmail($user->email),
            'guard' => $event->guard,
            'remember' => $event->remember,
        ]);
    }

    public function handleFailed(Failed $event): void
    {
        LoggingService::authEvent('login_failed', [
            'user_email' => $event->credentials['email'] ?? null
                ? PIIRedaction::redactEmail($event->credentials['email'])
                : 'unknown',
            'guard' => $event->guard,
        ]);
    }

    public function handleLogout(Logout $event): void
    {
        if (! $event->user) {
            return;
        }

        /** @var User $user */
        $user = $event->user;

        LoggingService::authEvent('logout', [
            'user_id' => $user->id,
            'user_email' => PIIRedaction::redactEmail($user->email),
            'guard' => $event->guard,
        ]);
    }

    public function handlePasswordReset(PasswordReset $event): void
    {
        /** @var User $user */
        $user = $event->user;

        LoggingService::authEvent('password_reset', [
            'user_id' => $user->id,
            'user_email' => PIIRedaction::redactEmail($user->email),
        ]);
    }

    public function handleLockout(Lockout $event): void
    {
        LoggingService::authEvent('lockout', [
            'ip_address' => $event->request->ip(),
            'user_agent' => $event->request->userAgent(),
            'email' => $event->request->input('email')
                ? PIIRedaction::redactEmail($event->request->input('email'))
                : 'unknown',
        ]);
    }
}
