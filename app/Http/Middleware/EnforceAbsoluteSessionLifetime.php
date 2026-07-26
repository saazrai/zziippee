<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * ASVS V7.3.2: Enforce an absolute maximum session lifetime.
 *
 * Unlike Laravel's built-in idle-timeout (session.lifetime), which resets
 * on every request, this middleware enforces a hard cap. A session that
 * has been active longer than `session.absolute_lifetime` minutes —
 * regardless of continuous activity — is invalidated and the user must
 * re-authenticate.
 */
class EnforceAbsoluteSessionLifetime
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $absoluteLifetime = (int) config('session.absolute_lifetime', 720);

        // 0 = disabled (no absolute cap)
        if ($absoluteLifetime <= 0 || ! $request->hasSession()) {
            return $next($request);
        }

        $session = $request->session();
        $createdAt = $session->get('_session_created_at');

        if ($createdAt === null) {
            // First request in this session — stamp it
            $session->put('_session_created_at', now()->timestamp);

            return $next($request);
        }

        $elapsedMinutes = (now()->timestamp - $createdAt) / 60;

        if ($elapsedMinutes >= $absoluteLifetime) {
            // Session has exceeded its absolute lifetime — force re-auth
            auth()->guard('web')->logout();

            $session->invalidate();
            $session->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Your session has expired. Please log in again.',
                ], 401);
            }

            return redirect()->route('login')
                ->with('status', 'Your session has expired. Please log in again.');
        }

        return $next($request);
    }
}
