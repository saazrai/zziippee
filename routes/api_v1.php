<?php

use App\Http\Controllers\Api\V1\AccountController;
use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\CatalogController;
use App\Http\Controllers\Api\V1\CommerceController;
use App\Http\Controllers\Api\V1\CurriculumController;
use App\Http\Controllers\Api\V1\ExamController;
use App\Http\Controllers\Api\V1\PracticeController;
use App\Http\Controllers\Api\V1\StatsController;
use App\Http\Controllers\Api\V1\StudyController;
use App\Http\Middleware\EnsureEnrolledApi;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Mobile API v1 Routes
|--------------------------------------------------------------------------
|
| Stateless bearer-token routes for the native React Native mobile app.
| Public (no-token) endpoints live outside the auth:sanctum group.
|
*/

Route::prefix('v1')->group(function () {

    // ─── Public auth endpoints (no token required) ───────────────────────

    Route::prefix('auth')->group(function () {
        Route::post('register', [AuthController::class, 'register']);
        Route::post('login', [AuthController::class, 'login']);
        Route::post('social/google', [AuthController::class, 'google']);
        Route::post('forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('reset-password', [AuthController::class, 'resetPassword']);

        // Email verification (pre-registration code + resend)
        Route::post('email/send-code', [AuthController::class, 'sendVerificationCode'])
            ->middleware('throttle:3,1');
        Route::post('email/verify-code', [AuthController::class, 'verifyCode'])
            ->middleware('throttle:5,1');

        // Authenticated auth endpoints (need token)
        Route::middleware('auth:sanctum')->group(function () {
            Route::get('me', [AuthController::class, 'me']);
            Route::post('logout', [AuthController::class, 'logout']);
            Route::post('logout-all', [AuthController::class, 'logoutAll']);

            // Password change (authenticated, not reset)
            Route::put('password', [AuthController::class, 'updatePassword']);

            // Device management
            Route::get('devices', [AuthController::class, 'devices']);
            Route::delete('devices/{token_id}', [AuthController::class, 'revokeDevice']);

            // Email change verification
            Route::post('email/change', [AuthController::class, 'changeEmail'])
                ->middleware('throttle:3,1');
        });
    });

    // ─── Protected endpoints (require Sanctum token) ──────────────────────

    Route::middleware(['auth:sanctum'])->group(function () {
        // Throttle group — default 60/min; exam endpoints override below
        Route::middleware('throttle:api')->group(function () {

            // Account (GDPR export + anonymize)
            Route::get('/account/export', [AccountController::class, 'export']);
            Route::delete('/account', [AccountController::class, 'destroy']);
            Route::post('/account/privacy-consent', [AccountController::class, 'storePrivacyConsent']);

            // Dashboard / enrollments
            Route::get('/dashboard', [CurriculumController::class, 'dashboard']);
            Route::get('/enrollments', [CurriculumController::class, 'enrollments']);

            // Catalog (browse products; not enrollment-gated — access is a flag, not a 403)
            Route::get('/products', [CatalogController::class, 'index']);
            Route::get('/products/{product:slug}', [CatalogController::class, 'show']);

            // Curriculum (course home, domains, objectives)
            Route::prefix('learn/{product}')->middleware(EnsureEnrolledApi::class)->group(function () {
                Route::get('/', [CurriculumController::class, 'courseHome']);

                // Domains
                Route::get('/domains', [CurriculumController::class, 'domains']);
                Route::get('/domains/{domain}', [CurriculumController::class, 'domainDetail'])->where('domain', '[a-z0-9\-]+');

                // Objectives (adaptive practice entry point)
                Route::get('/objectives', [CurriculumController::class, 'objectives']);
                Route::get('/objectives/{objective}', [CurriculumController::class, 'objectiveDetail'])->where('objective', '[a-z0-9\-]+');
                Route::get('/objectives/{objective}/attempts', [CurriculumController::class, 'objectiveAttempts'])->where('objective', '[a-z0-9\-]+');
            });

            // Adaptive practice (objective + domain tests)
            Route::prefix('learn/{product}')->middleware(EnsureEnrolledApi::class)->group(function () {
                // Objective adaptive practice
                Route::post('/practice/objectives/{objective}/start', [PracticeController::class, 'startObjective'])->where('objective', '[a-z0-9\-]+');
                // Domain test start
                Route::post('/practice/domains/{domain}/start', [PracticeController::class, 'startDomain'])->where('domain', '[a-z0-9\-]+');

                // Assessment-level endpoints (generic — same for objective or domain)
                Route::get('/assessments/{assessment}', [PracticeController::class, 'resume']);
                Route::post('/assessments/{assessment}/answer', [PracticeController::class, 'saveAnswer']);
                Route::post('/assessments/{assessment}/pause', [PracticeController::class, 'pause'])
                    ->middleware('throttle:10,1');
                Route::post('/assessments/{assessment}/submit', [PracticeController::class, 'submit'])
                    ->middleware('throttle:10,1');
                Route::get('/assessments/{assessment}/review', [PracticeController::class, 'review']);
            });

            // Study content
            Route::prefix('learn/{product}')->middleware(EnsureEnrolledApi::class)->group(function () {
                Route::get('/study-notes', [StudyController::class, 'index']);
                Route::get('/study-notes/{topicSlug}', [StudyController::class, 'show']);
                Route::post('/study-notes/blocks/{block}/track-interaction', [StudyController::class, 'trackInteraction']);
                Route::get('/flashcards', [StudyController::class, 'flashcards']);
                Route::get('/videos', [StudyController::class, 'videos']);
                Route::get('/study-plan', [StudyController::class, 'studyPlan']);
            });

            // Commerce / Payments
            Route::get('/orders', [CommerceController::class, 'index']);
            Route::post('/orders', [CommerceController::class, 'store'])
                ->middleware('throttle:10,1');
            Route::get('/orders/{order}', [CommerceController::class, 'show']);
            Route::get('/payments/gateways', [CommerceController::class, 'gateways']);
            Route::post('/payments/verify', [CommerceController::class, 'verify'])
                ->middleware('throttle:10,1');

            // Progress / Stats
            Route::get('/me/stats', [StatsController::class, 'index']);
            Route::get('/me/notifications', [StatsController::class, 'notifications']);
        });

        // Exams — elevated throttle (matching web equivalents)
        Route::prefix('learn/{product}')->middleware(['throttle:api', EnsureEnrolledApi::class])->group(function () {
            Route::get('/exams', [ExamController::class, 'index']);
            Route::post('/exams/{examSetting}/start', [ExamController::class, 'start'])
                ->middleware('throttle:90,1');
            Route::get('/exams/{assessment}', [ExamController::class, 'resume'])
                ->middleware('throttle:90,1');
            Route::post('/exams/{assessment}/submit-answer', [ExamController::class, 'submitAnswer'])
                ->middleware('throttle:90,1');
            Route::post('/exams/{assessment}/pause', [ExamController::class, 'pause'])
                ->middleware('throttle:10,1');
            Route::get('/exams/{assessment}/resume', [ExamController::class, 'resume']);
            Route::post('/exams/{assessment}/heartbeat', [ExamController::class, 'heartbeat'])
                ->middleware('throttle:30,1');
            Route::post('/exams/{assessment}/end', [ExamController::class, 'end'])
                ->middleware('throttle:10,1');
            Route::get('/exams/{assessment}/results', [ExamController::class, 'results']);
            Route::get('/exams/{assessment}/review', [ExamController::class, 'review']);
        });

        // PBQ — migrate from /api/* to /api/v1/pbqs* (TODO: create Api\V1\PBQController and Api\V1\PBQSessionController that delegate to existing controllers)
        // Route::prefix('pbqs')->group(function () {
        //     Route::get('/', [App\Http\Controllers\Api\V1\PBQController::class, 'index']);
        //     Route::get('/{id}', [App\Http\Controllers\Api\V1\PBQController::class, 'show']);
        //     Route::post('/{id}/submit', [App\Http\Controllers\Api\V1\PBQController::class, 'submit'])
        //          ->middleware('throttle:pbq-submit');
        //     Route::post('/', [App\Http\Controllers\Api\V1\PBQSessionController::class, 'store']);
        //     Route::get('/{id}', [App\Http\Controllers\Api\V1\PBQSessionController::class, 'show']);
        //     Route::patch('/{id}/progress', [App\Http\Controllers\Api\V1\PBQSessionController::class, 'updateProgress']);
        //     Route::post('/{id}/submit', [App\Http\Controllers\Api\V1\PBQSessionController::class, 'submit']);
        // });

        // User profile / settings (authenticated)
        Route::patch('/profile', [AuthController::class, 'updateProfile']);
        Route::get('/me/progress/{product}', [StatsController::class, 'productProgress']);
    });
});
