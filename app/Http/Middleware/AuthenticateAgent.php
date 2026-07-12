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
        if (config('app.env') === 'production' && ! $request->secure()) {
            return new JsonResponse(['message' => 'HTTPS required.'], 403);
        }

        [$id, $secret] = explode('|', (string) $request->bearerToken(), 2) + [null, null];

        $agent = ($id !== null && $id !== '' && ctype_digit($id)) ? Agent::find((int) $id) : null;

        if (! $agent || ! $secret || ! $agent->api_token_hash
            || ! hash_equals($agent->api_token_hash, hash('sha256', $secret))) {
            return new JsonResponse(['message' => 'Unauthorized. Invalid token.'], 401);
        }

        $agent->update(['last_seen_at' => now()]);

        $request->attributes->set('agent', $agent);

        return $next($request);
    }
}
