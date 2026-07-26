<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\TwoFactorAuthenticationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Inertia\Inertia;
use Inertia\Response;

class TwoFactorChallengeController extends Controller
{
    public function __construct(private readonly TwoFactorAuthenticationService $twoFactor) {}

    public function create(Request $request): Response|RedirectResponse
    {
        if (! $request->session()->has('login.2fa.user_id')) {
            return redirect()->route('login');
        }

        return Inertia::render('auth/TwoFactorChallenge');
    }

    public function store(Request $request): RedirectResponse
    {
        $userId = $request->session()->get('login.2fa.user_id');

        if (! $userId) {
            return redirect()->route('login');
        }

        $user = User::findOrFail($userId);

        $request->validate([
            'code' => ['nullable', 'string', 'size:6'],
            'recovery_code' => ['nullable', 'string'],
        ]);

        $verified = false;

        if ($request->filled('code')) {
            $verified = $this->twoFactor->verifyCode($user->two_factor_secret, $request->string('code'));
        } elseif ($request->filled('recovery_code')) {
            $recoveryCode = $request->string('recovery_code')->toString();
            $codes = $user->two_factor_recovery_codes ?? [];
            if (in_array($recoveryCode, $codes, true)) {
                $verified = true;
                $user->update([
                    'two_factor_recovery_codes' => array_values(array_diff($codes, [$recoveryCode])),
                ]);
            }
        }

        if (! $verified) {
            throw ValidationException::withMessages(['code' => 'The provided code is invalid.']);
        }

        $request->session()->forget('login.2fa.user_id');
        Auth::login($user);
        $request->session()->regenerate();
        // ASVS V7.3.2: see AuthenticatedSessionController::store() for why this
        // is needed — regenerate() doesn't clear the absolute-lifetime stamp.
        $request->session()->put('_session_created_at', now()->timestamp);

        return redirect()->intended(route('dashboard', absolute: false));
    }
}
