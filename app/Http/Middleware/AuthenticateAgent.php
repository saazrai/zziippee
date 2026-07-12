<?php

namespace App\Http\Middleware;

use App\Models\Agent;
use Closure;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthenticateAgent
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken();

        if (! $token) {
            return new JsonResponse(['message' => 'Unauthorized. Bearer token missing.'], 401);
        }

        $hashed = hash('sha256', $token);
        $agent = Agent::where('api_token_hash', $hashed)->first();

        if (! $agent) {
            return new JsonResponse(['message' => 'Unauthorized. Invalid token.'], 401);
        }

        $agent->update(['last_seen_at' => now()]);

        $request->attributes->set('agent', $agent);

        return $next($request);
    }
}
