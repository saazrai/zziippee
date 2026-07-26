<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use Inertia\Response;

class AuthenticatedSessionController extends Controller
{
    /**
     * Show the login page.
     */
    public function create(Request $request): Response
    {
        return Inertia::render('auth/Login', [
            'canResetPassword' => Route::has('password.request'),
            'status' => $request->session()->get('status'),
        ]);
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $user = Auth::user();

        if ($user->hasTwoFactorEnabled()) {
            $userId = $user->id;
            Auth::guard('web')->logout(); // undo Auth::attempt()'s full login
            $request->session()->put('login.2fa.user_id', $userId);
            $request->session()->regenerate();

            return redirect()->route('two-factor.challenge');
        }

        $request->session()->regenerate();
        // ASVS V7.3.2: session()->regenerate() keeps existing session data, so
        // without this the absolute-lifetime clock (EnforceAbsoluteSessionLifetime)
        // would keep counting from whenever this session cookie was first issued
        // (e.g. anonymous browsing before login) rather than from authentication.
        $request->session()->put('_session_created_at', now()->timestamp);

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
