<?php

use App\Http\Middleware\AdminAccess;
use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Http\Middleware\ContentSecurityPolicy;
use App\Http\Middleware\EnforceConsentForAnalyticsAndMarketing;
use App\Http\Middleware\EnsureUserEnrolled;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\LogAdminAttempts;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Middleware\AddLinkHeadersForPreloadedAssets;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state', 'cookie_consent']);

        $middleware->web(append: [
            ContentSecurityPolicy::class,
            HandleAppearance::class,
            LogAdminAttempts::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
            CheckPrivacyConsent::class,
            CheckCookieConsent::class,
            CheckUserActive::class,
        ]);

        // Single alias() call: each invocation replaces the entire custom alias map.
        $middleware->alias([
            'privacy.consent' => CheckPrivacyConsent::class,
            'cookie.consent' => CheckCookieConsent::class,
            'consent.analytics' => EnforceConsentForAnalyticsAndMarketing::class.':analytics',
            'consent.marketing' => EnforceConsentForAnalyticsAndMarketing::class.':marketing',
            'admin' => AdminAccess::class,
            'active' => CheckUserActive::class,
            'role' => RoleMiddleware::class,
            'permission' => PermissionMiddleware::class,
            'role_or_permission' => RoleOrPermissionMiddleware::class,
            'enrolled' => EnsureUserEnrolled::class,
        ]);

        $middleware->validateCsrfTokens(except: [

            'webhooks/razorpay',
            'webhooks/stripe',
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
