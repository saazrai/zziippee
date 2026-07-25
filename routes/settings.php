<?php

use App\Http\Controllers\Settings\PasswordController;
use App\Http\Controllers\Settings\ProfileController;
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
    Route::post('settings/two-factor/enable', [TwoFactorAuthenticationController::class, 'enable'])->name('settings.two-factor.enable');
    Route::post('settings/two-factor/confirm', [TwoFactorAuthenticationController::class, 'confirm'])
        ->middleware('throttle:5,1')
        ->name('settings.two-factor.confirm');
    Route::delete('settings/two-factor', [TwoFactorAuthenticationController::class, 'disable'])->name('settings.two-factor.disable');

    Route::get('settings/appearance', function () {
        return Inertia::render('settings/Appearance');
    })->name('settings.appearance');
});
