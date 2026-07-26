<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * ASVS V3.2.1 / V3.4.1 / V3.4.4 / V3.4.5 / V3.4.6: Security headers on ALL responses.
 *
 * The existing ContentSecurityPolicy middleware only applies to the 'web' group,
 * leaving API responses (used by browser XHR) without HSTS, nosniff, Referrer-Policy,
 * or frame-ancestors. This middleware applies to both 'web' and 'api' groups.
 */
class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // HSTS on all non-local environments
        if (! app()->environment('local')) {
            $response->headers->set(
                'Strict-Transport-Security',
                'max-age=31536000; includeSubDomains; preload'
            );
        }

        // Frame protection — use CSP frame-ancestors rather than X-Frame-Options
        if (! $response->headers->has('Content-Security-Policy')) {
            $response->headers->set('Content-Security-Policy', "frame-ancestors 'none'");
        }

        return $response;
    }
}
