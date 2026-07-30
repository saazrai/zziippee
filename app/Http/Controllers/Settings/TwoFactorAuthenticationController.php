<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\Settings\ConfirmTwoFactorRequest;
use App\Services\TwoFactorAuthenticationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class TwoFactorAuthenticationController extends Controller
{
    public function __construct(private readonly TwoFactorAuthenticationService $twoFactor) {}

    public function edit(Request $request): Response
    {
        $user = $request->user();

        return Inertia::render('settings/TwoFactorAuthentication', [
            'enabled' => $user->hasTwoFactorEnabled(),
            'hasPassword' => $user->hasUsablePassword(),
        ]);
    }

    /**
     * Start enrollment: generate (or regenerate, if unconfirmed) a secret and return its QR code.
     *
     * Rejects with a 422 if two-factor is already confirmed for this user — re-keying must go
     * through disable() then enable() rather than silently overwriting a live enrollment.
     */
    public function enable(Request $request): JsonResponse
    {
        $user = $request->user();

        // OAuth-only accounts don't know their (randomly generated) password —
        // don't ask them to confirm a credential they can never have. See
        // User::hasUsablePassword().
        if ($user->hasUsablePassword()) {
            $request->validate(['current_password' => ['required', 'current_password']]);
        }

        if ($user->hasTwoFactorEnabled()) {
            throw ValidationException::withMessages([
                'two_factor' => 'Two-factor authentication is already enabled. Disable it first to set up a new authenticator.',
            ]);
        }

        $secret = $this->twoFactor->generateSecret();
        $user->update(['two_factor_secret' => $secret, 'two_factor_confirmed_at' => null]);

        return response()->json([
            'svg' => $this->twoFactor->qrCodeSvg($user->email, $secret),
            'secret' => $secret,
        ]);
    }

    public function confirm(ConfirmTwoFactorRequest $request): RedirectResponse
    {
        $user = $request->user();

        if (! $user->two_factor_secret || ! $this->twoFactor->verifyCode($user->two_factor_secret, $request->validated('code'))) {
            throw ValidationException::withMessages(['code' => 'The provided code is invalid.']);
        }

        $recoveryCodes = $this->twoFactor->generateRecoveryCodes();

        $user->update([
            'two_factor_confirmed_at' => now(),
            'two_factor_recovery_codes' => $recoveryCodes,
        ]);

        return back()->with('recovery_codes', $recoveryCodes);
    }

    public function disable(Request $request): RedirectResponse
    {
        if ($request->user()->hasUsablePassword()) {
            $request->validate(['current_password' => ['required', 'current_password']]);
        }

        $request->user()->update([
            'two_factor_secret' => null,
            'two_factor_recovery_codes' => null,
            'two_factor_confirmed_at' => null,
        ]);

        return back();
    }
}
