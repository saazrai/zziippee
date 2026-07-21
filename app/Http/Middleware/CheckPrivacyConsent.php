<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckPrivacyConsent
{
    /**
     * Handle an incoming request.
     *
     * Blocks access until user has accepted the Privacy Policy and Terms of Service.
     */
    public function handle(Request $request, Closure $next): mixed
    {
        // Skip for unauthenticated users
        if (! Auth::check()) {
            return $next($request);
        }

        $user = Auth::user();

        // Skip consent page and legal pages (allow access to view them)
        if ($request->is([
            'privacy/consent',
            'privacy',
            'terms',
            'cookies',
            'about',
        ])) {
            return $next($request);
        }

        // Check if user has given privacy consent
        if (! $user->hasGivenPrivacyConsent()) {
            // Store intended URL for redirect after consent
            session(['url.intended' => $request->url()]);

            return redirect()->route('privacy.consent')
                ->with('message', 'Please review and accept our Privacy Policy and Terms of Service to continue.');
        }

        return $next($request);
    }
}
