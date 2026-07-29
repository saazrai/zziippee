<?php

namespace App\Services;

use App\Models\User;

class PrivacyConsentService
{
    /**
     * Record that a user has accepted the Privacy Policy / Terms of Service.
     * Shared by the web consent gate (PrivacyController) and the mobile API
     * equivalent (AccountController) so both write an identical consent shape.
     */
    public function grantConsent(User $user, ?string $ip, ?string $userAgent): void
    {
        $user->privacyConsents()->create([
            'regulation' => 'GDPR',
            'consent_version' => config('privacy.current_version'),
            'is_consent_given' => true,
            'consent_given_at' => now(),
            'consented_at' => now(),
            'ip_address' => $ip,
            'user_agent' => $userAgent,
            'consent_preferences' => [
                'cookie_consent_given' => true,
                'essential' => true,
                'analytics' => false,
                'marketing' => false,
            ],
        ]);
    }

    /**
     * Get the user's full consent status for the cookie banner.
     *
     * @return array{consent_given: bool, consent_date: mixed, categories: array{strictly_necessary: bool, functional: bool, analytics: bool, marketing: bool}}
     */
    public function getConsentStatus(User $user): array
    {
        $latestConsent = $user->privacyConsents()
            ->where('regulation', 'GDPR')
            ->latest()
            ->first();

        if (! $latestConsent) {
            return [
                'consent_given' => false,
                'consent_date' => null,
                'categories' => [
                    'strictly_necessary' => true,
                    'functional' => false,
                    'analytics' => false,
                    'marketing' => false,
                ],
            ];
        }

        $preferences = $latestConsent->consent_preferences ?? [];

        return [
            'consent_given' => $latestConsent->is_consent_given && ($preferences['cookie_consent_given'] ?? false),
            'consent_date' => $preferences['cookie_consent_date'] ?? $latestConsent->consent_given_at,
            'categories' => [
                'strictly_necessary' => $preferences['strictly_necessary'] ?? true,
                'functional' => $preferences['functional'] ?? false,
                'analytics' => $preferences['analytics'] ?? false,
                'marketing' => $preferences['marketing'] ?? false,
            ],
        ];
    }

    /**
     * Check whether the user has accepted the mandatory privacy policy.
     */
    public function hasGivenPrivacyConsent(User $user): bool
    {
        $consent = $user->privacyConsents()
            ->where('regulation', 'GDPR')
            ->where('is_consent_given', true)
            ->latest()
            ->first();

        return (bool) $consent;
    }

    /**
     * Check whether the user still needs to provide cookie consent.
     *
     * Returns true if no consent record exists, cookie consent was not
     * explicitly given, or the existing consent is older than one year.
     *
     * @deprecated Use hasGivenPrivacyConsent() for privacy policy consent checks.
     */
    public function needsConsent(User $user): bool
    {
        $latestConsent = $user->privacyConsents()
            ->where('regulation', 'GDPR')
            ->latest()
            ->first();

        if (! $latestConsent) {
            return true;
        }

        $preferences = $latestConsent->consent_preferences ?? [];

        if (! ($preferences['cookie_consent_given'] ?? false)) {
            return true;
        }

        if ($latestConsent->consent_given_at && $latestConsent->consent_given_at->lt(now()->subYear())) {
            return true;
        }

        return false;
    }
}
