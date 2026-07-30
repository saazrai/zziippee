<?php

namespace App\Http\Controllers\Settings;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePasswordRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Inertia\Inertia;
use Inertia\Response;

class PasswordController extends Controller
{
    /**
     * Show the user's password settings page.
     */
    public function edit(Request $request): Response
    {
        return Inertia::render('settings/Password', [
            'hasPassword' => $request->user()->hasUsablePassword(),
        ]);
    }

    /**
     * Update the user's password.
     *
     * ASVS V7.4.3: Terminate all other sessions after password change
     * so a compromised session cannot outlive the credential rotation.
     */
    public function update(UpdatePasswordRequest $request): RedirectResponse
    {
        // V7.4.3: Terminate all other web sessions — must run BEFORE the
        // password update below. Auth::logoutOtherDevices() re-verifies the
        // given password against the user's currently stored hash; calling it
        // after update() would always fail (comparing the old current_password
        // against the just-changed hash), even though UpdatePasswordRequest's
        // 'current_password' rule already confirmed it was correct at the
        // start of this request.
        //
        // Skipped entirely for a user setting their first real password
        // (hasUsablePassword() false): there's no prior credential to prove
        // ownership of, and rehashUserPasswordForDeviceLogout() would throw
        // trying to match against the unguessable OAuth-signup hash.
        if ($request->user()->hasUsablePassword()) {
            Auth::logoutOtherDevices($request->validated('current_password'));
        }

        $request->user()->update([
            'password' => Hash::make($request->validated('password')),
            'password_set_at' => now(),
        ]);

        // V7.4.3: Revoke all Sanctum API tokens (mobile devices)
        $request->user()->tokens()->delete();

        return back();
    }
}
