<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class CountryDetectionService
{
    /**
     * Detect the ISO 3166-1 alpha-2 country code from an IP address.
     *
     * Uses ipapi.co (free tier, no key required). Returns null on any failure
     * so callers can gracefully degrade to "user fills manually".
     */
    public function detectFromIp(?string $ip): ?string
    {
        if (empty($ip) || $ip === '127.0.0.1' || $ip === '::1') {
            return null; // Skip for localhost / test environments
        }

        try {
            $response = Http::timeout(3)
                ->withoutRedirecting()
                ->get('https://ipapi.co/'.$ip.'/country/', [
                    'format' => 'json',
                ]);

            if (! $response->successful()) {
                return null;
            }

            $data = $response->json();
            $code = strtoupper($data['country_code'] ?? null);

            // Validate it looks like an ISO 3166-1 alpha-2 code (2 uppercase letters)
            if (! preg_match('/^[A-Z]{2}$/', $code)) {
                return null;
            }

            return $code;
        } catch (\Throwable $e) {
            // Log but do not throw -- this is a best-effort detection
            app(LoggingService::class)->error(
                'Country detection failed',
                ['ip' => $ip, 'error' => $e->getMessage()]
            );

            return null;
        }
    }
}
