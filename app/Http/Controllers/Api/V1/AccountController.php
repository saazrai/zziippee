<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Responses\ApiResponse;
use App\Services\DataAnonymizationService;
use App\Services\PrivacyConsentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function __construct(
        protected DataAnonymizationService $anonymizationService,
        protected PrivacyConsentService $privacyConsentService
    ) {}

    /**
     * GDPR data export (JSON mirror of PrivacyController::exportData, which
     * streams a file download — mobile has no equivalent, so this returns
     * the same payload in the envelope for the client to save/share).
     */
    public function export(Request $request): JsonResponse
    {
        $user = $request->user();

        $exportData = [
            'profile' => $user->only(['name', 'email', 'created_at', 'updated_at', 'google_id', 'ui_preferences']),
            'privacy_consents' => $user->privacyConsents()->get(),
            'privacy_settings' => $user->privacySetting,
        ];

        return ApiResponse::success($exportData, 'Export ready.');
    }

    /**
     * Record acceptance of the Privacy Policy / Terms of Service (mirrors
     * PrivacyController::storePrivacyConsent, the web-only Inertia route the
     * mandatory CheckPrivacyConsent gate redirects to — mobile has no session
     * to redirect, so the client calls this explicitly after registration).
     */
    public function storePrivacyConsent(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'consent_given' => 'required|boolean',
        ]);

        if (! $validated['consent_given']) {
            return ApiResponse::validationErrors(['consent_given' => ['You must agree to continue.']]);
        }

        $this->privacyConsentService->grantConsent($request->user(), $request->ip(), $request->userAgent());

        return ApiResponse::created(null, 'Privacy policy accepted.');
    }

    /**
     * Anonymize the account (mirrors PrivacyController::deleteData — the
     * backend anonymizes, it does not hard-delete). Revokes all Sanctum
     * tokens afterward since there's no session to invalidate here.
     */
    public function destroy(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'password' => ['required', 'current_password'],
            'confirmation' => ['required', 'in:DELETE'],
        ]);

        $user = $request->user();

        $this->anonymizationService->anonymizeUser($user);

        $user->tokens()->delete();

        return ApiResponse::success(null, 'Account anonymized successfully.');
    }
}
