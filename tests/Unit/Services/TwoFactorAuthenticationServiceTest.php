<?php

use App\Services\TwoFactorAuthenticationService;
use PragmaRX\Google2FA\Google2FA;

test('generates a valid base32 TOTP secret', function () {
    $service = app(TwoFactorAuthenticationService::class);
    $secret = $service->generateSecret();

    expect($secret)->toMatch('/^[A-Z2-7]+$/');
    expect(strlen($secret))->toBeGreaterThanOrEqual(16);
});

test('verifies a correct TOTP code and rejects an incorrect one', function () {
    $service = app(TwoFactorAuthenticationService::class);
    $secret = $service->generateSecret();

    $google2fa = new Google2FA;
    $validCode = $google2fa->getCurrentOtp($secret);

    expect($service->verifyCode($secret, $validCode))->toBeTrue();
    expect($service->verifyCode($secret, '000000'))->toBeFalse();
});

test('generates 8 unique recovery codes', function () {
    $service = app(TwoFactorAuthenticationService::class);
    $codes = $service->generateRecoveryCodes();

    expect($codes)->toHaveCount(8);
    expect($codes)->toEqual(array_unique($codes));
});
