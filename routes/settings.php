<?php

use App\Http\Controllers\Settings\PasswordController;
use App\Http\Controllers\Settings\ProfileController;
use App\Http\Controllers\Settings\SessionController;
use App\Http\Controllers\Settings\TwoFactorAuthenticationController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::middleware('auth')->group(function () {
    Route::redirect('settings', '/settings/profile');

    Route::get('settings/profile', [ProfileController::class, 'edit'])->name('settings.profile');
    Route::patch('settings/profile', [ProfileController::class, 'update'])->name('settings.profile.update');
    Route::delete('settings/profile', [ProfileController::class, 'destroy'])->name('settings.profile.destroy');

    Route::permanentRedirect('profile', '/settings/profile');

    Route::get('settings/password', [PasswordController::class, 'edit'])->name('settings.password');
    Route::put('settings/password', [PasswordController::class, 'update'])->name('settings.password.update');

    Route::get('settings/two-factor', [TwoFactorAuthenticationController::class, 'edit'])->name('settings.two-factor');
    Route::post('settings/two-factor/enable', [TwoFactorAuthenticationController::class, 'enable'])
        // Laravel's bare `throttle:max,decay` keys solely on the authenticated user ID (see
        // ThrottleRequests::resolveRequestSignature) — every route using it for the same user
        // shares one bucket unless given a distinct prefix (3rd param), so each two-factor
        // action gets its own to avoid enable/confirm/disable throttling each other.
        ->middleware('throttle:6,1,two-factor-enable')
        ->name('settings.two-factor.enable');
    Route::post('settings/two-factor/confirm', [TwoFactorAuthenticationController::class, 'confirm'])
        ->middleware('throttle:5,1,two-factor-confirm')
        ->name('settings.two-factor.confirm');
    Route::delete('settings/two-factor', [TwoFactorAuthenticationController::class, 'disable'])
        ->middleware('throttle:6,1,two-factor-disable')
        ->name('settings.two-factor.disable');

    Route::get('settings/appearance', function () {
        return Inertia::render('settings/Appearance');
    })->name('settings.appearance');

    Route::get('settings/sessions', [SessionController::class, 'index'])->name('settings.sessions');
    Route::delete('settings/sessions/{id}', [SessionController::class, 'destroy'])
        // Same unthrottled-password-oracle class of issue as two-factor enable/disable above.
        ->middleware('throttle:6,1,settings-sessions-destroy')
        ->name('settings.sessions.destroy');
});
