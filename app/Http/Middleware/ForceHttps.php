<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ForceHttps
{
    /**
     * Handle an incoming request.
     * ASVS V4.1.2: Force HTTPS for web routes in non-local environments.
     *
     * DEPLOYMENT WARNING: $request->secure() depends on trustProxies() being
     * configured for the platform's real edge/LB IP range (see bootstrap/app.php —
     * intentionally left unconfigured pending that range). If Laravel Cloud
     * terminates TLS at the edge and forwards plain HTTP internally, and
     * trustProxies() is never configured, every request will look insecure to
     * this middleware and it will redirect forever. Verify Laravel Cloud's
     * TLS-termination behavior and configure trustProxies() with its real
     * proxy range BEFORE this middleware reaches production, or disable it.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 'testing' is excluded because Pest/PHPUnit's test HTTP client never
        // simulates HTTPS by default — without this, every web-route feature
        // test would be redirected before reaching the route or any downstream
        // middleware, which is exactly what happened when this was first added.
        if (! app()->environment(['local', 'testing']) && ! $request->secure()) {
            return redirect()->secure($request->getRequestUri());
        }

        return $next($request);
    }
}
