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
            $connectSrc[] = 'ws://127.0.0.1:8080';
            $connectSrc[] = 'ws://localhost:8080';
            // Echo uses wss when REVERB_SCHEME=https; allow common local ports CSP would otherwise block
            $connectSrc[] = 'wss://127.0.0.1:8080';
            $connectSrc[] = 'wss://localhost:8080';
            $connectSrc[] = 'wss://127.0.0.1:80';
            $connectSrc[] = 'wss://localhost:80';
            $connectSrc[] = 'wss://127.0.0.1:443';
            $connectSrc[] = 'wss://localhost:443';
        }

        // Add WebSocket support for broadcasting (browser must match REVERB_HOST / REVERB_PORT)
        if (config('broadcasting.default') === 'reverb' && env('VITE_ENABLE_WEBSOCKETS') === 'true') {
            $reverbHost = env('REVERB_HOST') ?: parse_url((string) config('app.url'), PHP_URL_HOST) ?: 'localhost';
            $reverbPort = (int) env('REVERB_PORT', (int) config('reverb.servers.reverb.port', 8080));
            $connectSrc[] = "ws://{$reverbHost}:{$reverbPort}";
            $connectSrc[] = "wss://{$reverbHost}:{$reverbPort}";
        }

        // Add WebSocket origins for known environments (production + UAT).
        $host = parse_url(config('app.url'), PHP_URL_HOST) ?: '';
        if ($host === 'zziippee.com' || str_ends_with($host, '.zziippee.com')) {
            $connectSrc[] = 'wss://zziippee.com:6001';
        }
        if (str_ends_with($host, '.laravel.cloud')) {
            $connectSrc[] = "wss://{$host}:6001";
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
