<?php

use App\Http\Middleware\AdminAccess;
use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use App\Http\Middleware\ContentSecurityPolicy;
use App\Http\Middleware\EnforceAbsoluteSessionLifetime;
use App\Http\Middleware\EnforceConsentForAnalyticsAndMarketing;
use App\Http\Middleware\EnsureUserEnrolled;
use App\Http\Middleware\ForceHttps;
use App\Http\Middleware\HandleAppearance;
use App\Http\Middleware\HandleInertiaRequests;
use App\Http\Middleware\LogAdminAttempts;
use App\Http\Middleware\NoCacheHeadersIfAuthenticated;
use App\Http\Middleware\SecurityHeaders;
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
        channels: __DIR__.'/../routes/channels.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->encryptCookies(except: ['appearance', 'sidebar_state', 'cookie_consent']);

        // ASVS V12.2.1 / V15.3.4: intentionally NOT calling $middleware->trustProxies()
        // here. Laravel Cloud's specific edge/load-balancer IP range is not yet known —
        // trustProxies(at: '*') was tried and reverted because it trusts a
        // client-forged X-Forwarded-For/X-Forwarded-Proto from ANY source, which lets
        // an attacker spoof $request->ip() (defeating LoginRequest's per-IP rate limit)
        // and $request->secure() (defeating ForceHttps below). Once the platform's real
        // proxy CIDR is known, configure it explicitly here (or via a new
        // `security.trusted_proxies` config value read from env — see CLAUDE.md's env()
        // rule) rather than trusting '*'. Until then, $request->ip() reports the LB's
        // address rather than the true client — a known, documented limitation, not a
        // spoofing hole.

        $middleware->web(append: [
            ForceHttps::class,
            SecurityHeaders::class,
            ContentSecurityPolicy::class,
            EnforceAbsoluteSessionLifetime::class,
            NoCacheHeadersIfAuthenticated::class,
            HandleAppearance::class,
            LogAdminAttempts::class,
            HandleInertiaRequests::class,
            AddLinkHeadersForPreloadedAssets::class,
            CheckPrivacyConsent::class,
            CheckCookieConsent::class,
            CheckUserActive::class,
        ]);

        $middleware->api(append: [
            SecurityHeaders::class,
            NoCacheHeadersIfAuthenticated::class,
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
