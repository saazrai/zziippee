<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterUserRequest;
use App\Services\CountryDetectionService;
use App\Services\UserRegistrationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class RegisteredUserController extends Controller
{
    public function __construct(
        protected UserRegistrationService $userRegistrationService
    ) {}

    /**
     * Show the registration page.
     */
    public function create(): Response
    {
        return Inertia::render('auth/Register');
    }

    /**
     * Detect the requester's country from their IP, for pre-selecting the
     * country dropdown during registration. Mirrors the fallback detection
     * UserRegistrationService::register() already performs at submit time.
     */
    public function detectCountry(Request $request, CountryDetectionService $countryDetectionService): JsonResponse
    {
        return response()->json([
            'country_code' => $countryDetectionService->detectFromIp($request->ip()),
        ]);
    }

    /**
     * Handle an incoming registration request.
     */
    public function store(RegisterUserRequest $request): RedirectResponse
    {
        $user = $this->userRegistrationService->register($request->validated(), $request->ip());

        Auth::login($user);

        return to_route('dashboard');
    }
}
