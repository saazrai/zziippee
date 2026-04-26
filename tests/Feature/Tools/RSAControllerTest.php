<?php

namespace Tests\Feature\Tools;

use App\Http\Middleware\CheckCookieConsent;
use App\Http\Middleware\CheckPrivacyConsent;
use App\Http\Middleware\CheckUserActive;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;

beforeEach(function () {
    $this->withoutMiddleware([
        CheckCookieConsent::class,
        CheckPrivacyConsent::class,
        CheckUserActive::class,
        VerifyCsrfToken::class,
        ValidateCsrfToken::class,
    ]);
});

test('rsa generate returns requested key size including 1024 bits', function () {
    foreach ([1024, 2048, 3072, 4096] as $keySize) {
        $response = $this->postJson(route('tools.rsa.generate'), [
            'key_size' => $keySize,
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.key_size', $keySize);

        $publicKey = $response->json('data.public_key');
        $privateKey = $response->json('data.private_key');

        expect($publicKey)->toBeString()->toContain('BEGIN PUBLIC KEY');
        expect($privateKey)->toBeString()->toContain('BEGIN PRIVATE KEY');

        $publicResource = openssl_pkey_get_public($publicKey);
        $privateResource = openssl_pkey_get_private($privateKey);

        expect($publicResource)->not->toBeFalse();
        expect($privateResource)->not->toBeFalse();

        $publicDetails = openssl_pkey_get_details($publicResource);
        $privateDetails = openssl_pkey_get_details($privateResource);

        expect($publicDetails)->toBeArray();
        expect($privateDetails)->toBeArray();
        expect($publicDetails['bits'] ?? null)->toBe($keySize);
        expect($privateDetails['bits'] ?? null)->toBe($keySize);
    }
});

