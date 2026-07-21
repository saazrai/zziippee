<?php

namespace App\Http\Controllers\Legal;

use App\Http\Controllers\Controller;
use App\Services\DataAnonymizationService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PrivacyController extends Controller
{
    protected DataAnonymizationService $anonymizationService;

    public function __construct(DataAnonymizationService $anonymizationService)
    {
        $this->anonymizationService = $anonymizationService;
    }

    /**
     * Display privacy consent form (mandatory).
     */
    public function showConsent(Request $request): Response
    {
        return Inertia::render('privacy/Consent', [
            'policyVersion' => config('privacy.current_version'),
            'contactEmail' => config('mail.from.address'),
        ]);
    }

    /**
     * Store privacy consent.
     */
    public function storePrivacyConsent(Request $request): RedirectResponse
    {
        $request->validate([
            'consent_given' => 'required|boolean',
        ]);

        $user = $request->user();

        if (! $request->boolean('consent_given')) {
            return back()->withErrors(['consent_given' => 'You must agree to continue.']);
        }

        // Store privacy consent
        $user->privacyConsents()->create([
            'regulation' => 'GDPR',
            'consent_version' => config('privacy.current_version'),
            'is_consent_given' => true,
            'consent_given_at' => now(),
            'consented_at' => now(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'consent_preferences' => [
                'cookie_consent_given' => true,
                'essential' => true,
                'analytics' => false,
                'marketing' => false,
            ],
        ]);

        // Redirect to intended URL or dashboard
        return redirect()->intended(route('dashboard'))->with('success', 'Privacy policy accepted.');
    }

    /**
     * Display privacy policy.
     */
    public function policy(): Response
    {
        return Inertia::render('legal/PrivacyPolicy', [
            'lastUpdated' => '2024-01-01',
            'contactEmail' => config('mail.from.address'),
        ]);
    }

    /**
     * Display terms of service.
     */
    public function terms(): Response
    {
        return Inertia::render('legal/TermsOfService', [
            'lastUpdated' => '2024-01-01',
            'companyName' => config('app.company_name', 'Academy'),
        ]);
    }

    /**
     * Display cookie policy.
     */
    public function cookies(): Response
    {
        return Inertia::render('legal/CookiePolicy', [
            'lastUpdated' => '2024-01-01',
            'cookieTypes' => $this->getCookieTypes(),
        ]);
    }

    /**
     * Display refund policy.
     */
    public function refund(): Response
    {
        return Inertia::render('legal/RefundPolicy', [
            'lastUpdated' => '2024-01-01',
            'refundPeriod' => 30,
            'contactEmail' => config('mail.support.address'),
        ]);
    }

    /**
     * Display privacy settings for authenticated users.
     */
    public function settings(Request $request): Response
    {
        $user = $request->user();
        $privacySettings = $user->privacySetting;
        $consents = $user->privacyConsents()->latest()->get();

        return Inertia::render('legal/PrivacySettings', [
            'privacySettings' => $privacySettings,
            'consents' => $consents,
            'dataCategories' => $this->getDataCategories(),
        ]);
    }

    /**
     * Export user data (GDPR compliance).
     */
    public function exportData(Request $request): StreamedResponse
    {
        $user = $request->user();

        // Log the data export request
        // TODO: Add activity logging when package is installed
        // activity()
        //       ->performedOn($user)
        //       ->causedBy($user)
        //       ->withProperties(['action' => 'data_export_requested'])
        //       ->log('User requested data export');

        // Generate export data based on available relationships
        $exportData = [
            'profile' => $user->only(['name', 'email', 'created_at', 'updated_at', 'google_id', 'ui_preferences']),
            'privacy_consents' => $user->privacyConsents()->get(),
            'privacy_settings' => $user->privacySetting,
        ];

        $filename = 'user-data-export-'.$user->id.'-'.now()->format('Y-m-d').'.json';

        return response()->streamDownload(function () use ($exportData) {
            echo json_encode($exportData, JSON_PRETTY_PRINT);
        }, $filename, [
            'Content-Type' => 'application/json',
        ]);
    }

    /**
     * Request data deletion (GDPR compliance).
     */
    public function deleteData(Request $request): RedirectResponse
    {
        $request->validate([
            'password' => 'required|current_password',
            'confirmation' => 'required|in:DELETE',
        ]);

        $user = $request->user();

        // Log the deletion request
        // TODO: Add activity logging when package is installed
        // activity()
        //       ->performedOn($user)
        //       ->causedBy($user)
        //       ->withProperties(['action' => 'data_deletion_requested'])
        //       ->log('User requested data deletion');

        // Anonymize user data instead of hard delete
        $this->anonymizationService->anonymizeUser($user);

        // Log out the user
        auth()->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->with('status', 'Your data has been successfully deleted.');
    }

    /**
     * Get cookie types for the policy.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getCookieTypes(): array
    {
        return [
            [
                'name' => 'Essential Cookies',
                'description' => 'Required for the website to function properly',
                'required' => true,
                'cookies' => [
                    'laravel_session' => 'Maintains user session',
                    'XSRF-TOKEN' => 'Security token for form submissions',
                ],
            ],
            [
                'name' => 'Analytics Cookies',
                'description' => 'Help us understand how visitors use our website',
                'required' => false,
                'cookies' => [
                    '_ga' => 'Google Analytics tracking',
                    '_gid' => 'Google Analytics user identification',
                ],
            ],
            [
                'name' => 'Marketing Cookies',
                'description' => 'Used to deliver relevant advertisements',
                'required' => false,
                'cookies' => [
                    '_fbp' => 'Facebook Pixel tracking',
                ],
            ],
        ];
    }

    /**
     * Get data categories for privacy settings.
     *
     * @return array<int, array<string, mixed>>
     */
    private function getDataCategories(): array
    {
        return [
            [
                'id' => 'profile',
                'name' => 'Profile Information',
                'description' => 'Your name, email, and profile details',
                'deletable' => false,
            ],
            [
                'id' => 'learn',
                'name' => 'Learn progress',
                'description' => 'Your course progress, quiz scores, and certificates',
                'deletable' => false,
            ],
            [
                'id' => 'social',
                'name' => 'Social Activities',
                'description' => 'Your posts, comments, and social interactions',
                'deletable' => true,
            ],
            [
                'id' => 'analytics',
                'name' => 'Usage Analytics',
                'description' => 'Anonymous data about how you use the platform',
                'deletable' => true,
            ],
        ];
    }

    /**
     * Get consent status for cookie banner.
     */
    public function getConsentStatus(Request $request): JsonResponse
    {
        // Only for authenticated users
        if (! auth()->check()) {
            // Return default response for non-authenticated users
            return response()->json([
                'consent_given' => false,
                'consent_date' => null,
                'categories' => [
                    'strictly_necessary' => true,
                    'functional' => false,
                    'analytics' => false,
                    'marketing' => false,
                ],
                'needs_consent' => false, // Don't force banner for non-authenticated users
                'user_id' => null,
            ]);
        }

        try {
            $user = auth()->user();
            $consentStatus = $user->getConsentStatus();
            $needsConsent = $user->needsConsent();

            return response()->json([
                'consent_given' => $consentStatus['consent_given'],
                'consent_date' => $consentStatus['consent_date'],
                'categories' => $consentStatus['categories'],
                'needs_consent' => $needsConsent,
                'user_id' => $user->id,
            ]);
        } catch (\Exception $e) {
            \Log::error('Error getting consent status: '.$e->getMessage());

            return response()->json([
                'error' => 'Failed to get consent status',
                'consent_given' => false,
                'consent_date' => null,
                'categories' => [
                    'strictly_necessary' => true,
                    'functional' => false,
                    'analytics' => false,
                    'marketing' => false,
                ],
                'needs_consent' => false,
                'user_id' => null,
            ], 500);
        }
    }

    /**
     * Store cookie preferences (non-blocking).
     */
    public function storeCookiePreferences(Request $request): RedirectResponse
    {
        $user = $request->user();

        $user->privacyConsents()->create([
            'regulation' => 'GDPR',
            'consent_version' => '1.0',
            'is_consent_given' => true, // Cookie consent is a form of consent
            'consent_given_at' => now(),
            'consent_preferences' => [
                'cookie_consent_given' => true,
                'essential' => $request->boolean('essential'),
                'analytics' => $request->boolean('analytics'),
                'marketing' => $request->boolean('marketing'),
                'functional' => $request->boolean('functional'),
                'cookie_consent_date' => now()->toISOString(),
            ],
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('privacy.settings')->with('success', 'Cookie preferences saved successfully.');
    }

    /**
     * Update privacy settings.
     */
    public function updateSettings(Request $request): RedirectResponse
    {
        $request->validate([
            'marketing_consent' => 'boolean',
            'analytics_consent' => 'boolean',
            'third_party_consent' => 'boolean',
        ]);

        $user = $request->user();

        $user->privacySetting()->updateOrCreate(
            ['user_id' => $user->id],
            [
                'marketing_consent' => $request->boolean('marketing_consent'),
                'analytics_consent' => $request->boolean('analytics_consent'),
                'third_party_consent' => $request->boolean('third_party_consent'),
            ]
        );

        return redirect()->route('privacy.settings')->with('success', 'Settings updated successfully.');
    }
}
