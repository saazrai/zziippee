<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Models\User;
use App\Services\CountryDetectionService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    /**
     * Show the registration page.
     */
    public function create(): Response
    {
        return Inertia::render('auth/Register');
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(RegisterUserRequest $request): RedirectResponse
    {
        // Check if email was verified through the 3-step process
        $tempDataKey = "temp_registration_data_{$request->email}";
        $tempData = Cache::get($tempDataKey);

        if (! $tempData || ! isset($tempData['email_verified']) || ! $tempData['email_verified']) {
            throw ValidationException::withMessages([
                'email' => ['Email verification is required. Please complete the verification process.'],
            ]);
        }

        // Determine final country code: user-provided > auto-detected > null
        $userProvidedCode = $request->filled('country_code') ? strtoupper($request->country_code) : null;
        $finalCountryCode = $userProvidedCode ?? app(CountryDetectionService::class)->detectFromIp($request->ip());

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'country_code' => $finalCountryCode,
            'password' => Hash::make($request->password),
            'email_verified_at' => now(), // Mark as verified since they completed the verification process
        ]);

        event(new Registered($user));

        // Clear the temporary registration data
        Cache::forget($tempDataKey);

        Auth::login($user);

        return to_route('dashboard');
    }
}
