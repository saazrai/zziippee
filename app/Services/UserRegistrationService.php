<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserRegistrationService
{
    public function __construct(
        protected CountryDetectionService $countryDetectionService
    ) {}

    /**
     * Register a new user after verifying 3-step verification cache and detecting country code.
     *
     * @param  array<string, mixed>  $data
     *
     * @throws ValidationException
     */
    public function register(array $data, ?string $ip): User
    {
        $tempDataKey = "temp_registration_data_{$data['email']}";
        $tempData = Cache::get($tempDataKey);

        if (! is_array($tempData) || ! isset($tempData['email_verified']) || ! $tempData['email_verified']) {
            throw ValidationException::withMessages([
                'email' => ['Email verification is required. Please complete the verification process.'],
            ]);
        }

        $userProvidedCode = ! empty($data['country_code']) ? strtoupper((string) $data['country_code']) : null;
        $finalCountryCode = $userProvidedCode ?? $this->countryDetectionService->detectFromIp($ip);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make((string) $data['password']),
            'password_set_at' => now(),
            'country_code' => $finalCountryCode,
            'email_verified_at' => now(),
        ]);

        event(new Registered($user));

        Cache::forget($tempDataKey);

        return $user;
    }
}
