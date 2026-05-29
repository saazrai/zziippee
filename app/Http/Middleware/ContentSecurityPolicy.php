<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ContentSecurityPolicy
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Build CSP directives based on environment
        $isLocal = app()->environment('local');

        $scriptSrc = [
            "'self'",
            // Hash for the inline theme detection script in app.blade.php
            "'sha256-QvzLuJRX33Ipk7BRBpaC860CCR6HVoPity+5h4iAaWY='",
            'https://www.google-analytics.com',
            'https://www.googletagmanager.com',
        ];

        $styleSrc = [
            "'self'",
            'https://fonts.googleapis.com',
            'https://fonts.bunny.net',
        ];

        // Vite HMR injects inline styles in dev — unsafe-inline is required locally
        if ($isLocal) {
            $styleSrc[] = "'unsafe-inline'";
        }

        $fontSrc = [
            "'self'",
            'https://fonts.gstatic.com',
            'https://fonts.bunny.net',
        ];

        // Add local development URLs
        if ($isLocal) {
            $scriptSrc[] = 'http://127.0.0.1:5173';
            $scriptSrc[] = 'http://localhost:5173';
            $scriptSrc[] = 'ws://127.0.0.1:5173';
            $scriptSrc[] = 'ws://localhost:5173';
            $scriptSrc[] = 'http://127.0.0.1:5174';
            $scriptSrc[] = 'http://localhost:5174';
            $scriptSrc[] = 'ws://127.0.0.1:5174';
            $scriptSrc[] = 'ws://localhost:5174';
        }

        $cspDirectives = [
            "default-src 'self'",
            'script-src '.implode(' ', $scriptSrc),
            'style-src '.implode(' ', $styleSrc),
            'font-src '.implode(' ', $fontSrc),
            "img-src 'self' data: https: blob:",
            "object-src 'none'",
            "base-uri 'self'",
            "form-action 'self'",
            "frame-ancestors 'none'",
        ];

        $connectSrc = [
            "'self'",
            'https://www.google-analytics.com',
            'https://analytics.google.com',
            'https://stats.g.doubleclick.net',
        ];

        // Add local development URLs to connect-src
        if ($isLocal) {
            $connectSrc[] = 'http://127.0.0.1:5173';
            $connectSrc[] = 'http://localhost:5173';
            $connectSrc[] = 'ws://127.0.0.1:5173';
            $connectSrc[] = 'ws://localhost:5173';
            $connectSrc[] = 'http://127.0.0.1:5174';
            $connectSrc[] = 'http://localhost:5174';
            $connectSrc[] = 'ws://127.0.0.1:5174';
            $connectSrc[] = 'ws://localhost:5174';
        }

        $cspDirectives[] = 'connect-src '.implode(' ', $connectSrc);

        $response->headers->set('Content-Security-Policy', implode('; ', $cspDirectives));
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'geolocation=(), microphone=(), camera=()');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');

        // HSTS on production (zziippee.com) and UAT (zziippee.laravel.cloud). Not on localhost.
        if (! $isLocal) {
            $response->headers->set('Strict-Transport-Security', 'max-age=31536000; includeSubDomains; preload');
        }

        return $response;
    }
}
