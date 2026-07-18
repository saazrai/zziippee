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
use Illuminate\Http\Request;
use Spatie\Permission\Middleware\PermissionMiddleware;
use Spatie\Permission\Middleware\RoleMiddleware;
use Spatie\Permission\Middleware\RoleOrPermissionMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: [__DIR__.'/../routes/api.php', __DIR__.'/../routes/api_v1.php'],
        commands: __DIR__.'/../routes/console.php',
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
        // routes/api.php and routes/api_v1.php are stateless JSON-only
        // namespaces (mobile app, PBQ, Content Agents). Always render JSON
        // there regardless of the client's Accept header — a bare curl or a
        // misconfigured HTTP client has no Accept header and would otherwise
        // fall through to Laravel's default web redirect-to-login behavior.
        $exceptions->shouldRenderJsonWhen(function (Request $request) {
            return $request->is('api/*') || $request->expectsJson();
        });
    })->create();
