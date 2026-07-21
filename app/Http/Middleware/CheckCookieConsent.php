<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckCookieConsent
{
    /**
     * Handle an incoming request.
     *
     * This middleware is now NON-BLOCKING. It only provides consent status
     * for the cookie banner to display. It does NOT redirect users.
     *
     * For blocking access until privacy consent is given, use CheckPrivacyConsent.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        // Store consent status in response headers for frontend access
        if (Auth::check()) {
            $user = Auth::user();
            $consentStatus = $user->getConsentStatus();

            $response = $next($request);

            // Symfony responses (e.g. StreamedResponse) use HeaderBag; Laravel's header() helper is not available.
            $response->headers->set('X-Consent-Given', $consentStatus['consent_given'] ? 'true' : 'false');
            $response->headers->set('X-Consent-Date', $consentStatus['consent_date'] ?? '');

            return $response;
        }

        return $next($request);
    }
}
