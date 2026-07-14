<?php

use App\Http\Controllers\Admin\Catalog\VendorController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\Master\ProductTypeController;
use App\Http\Controllers\Admin\PBQAdminController;
use App\Http\Controllers\Api\AgentController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PBQController;
use App\Http\Controllers\Api\PBQSessionController;
use App\Http\Controllers\Api\ProfilePreferencesController;
use App\Http\Controllers\Learn\StudyNotesController;
use App\Http\Middleware\AuthenticateAgent;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them of
| be assigned to the "api" middleware group. Make something great!
|
*/

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Application API routes to /api/* endpoints.
|
*/

// PBQ (Performance-Based Question) API Routes

// Public PBQ endpoints (no auth required for assessments)
Route::prefix('pbqs')->group(function () {
    // List PBQs
    Route::get('/', [PBQController::class, 'index'])
        ->name('api.pbqs.index');

    // User's own attempt history — must be declared before /{id} wildcard to avoid shadowing
    Route::get('/attempts', [PBQController::class, 'userAttempts'])
        ->middleware(['auth', 'verified'])
        ->name('api.pbqs.user-attempts');

    // Get single PBQ
    Route::get('/{id}', [PBQController::class, 'show'])
        ->name('api.pbqs.show');

    // Submit answers (guest and authenticated users)
    Route::post('/{id}/submit', [PBQController::class, 'submit'])
        ->middleware('throttle:pbq-submit')
        ->name('api.pbqs.submit');

    // Get attempts for a PBQ (admin only)
    Route::get('/{id}/attempts', [PBQController::class, 'attempts'])
        ->middleware('auth')
        ->name('api.pbqs.attempts');

    // Delete PBQ (admin)
    Route::delete('/{id}', [PBQAdminController::class, 'destroy'])
        ->middleware('admin')
        ->name('api.pbqs.destroy');
});

// PBQ Session API Routes
Route::prefix('pbq-sessions')->middleware(['auth'])->group(function () {
    // Start new session
    Route::post('/', [PBQSessionController::class, 'store'])
        ->name('api.pbq-sessions.store');

    // Load session
    Route::get('/{id}', [PBQSessionController::class, 'show'])
        ->name('api.pbq-sessions.show');

    // Save progress (auto-save)
    Route::patch('/{id}/progress', [PBQSessionController::class, 'updateProgress'])
        ->name('api.pbq-sessions.progress');

    // Submit for scoring
    Route::post('/{id}/submit', [PBQSessionController::class, 'submit'])
        ->name('api.pbq-sessions.submit');
});

// Admin PBQ builder endpoints
Route::prefix('admin/pbqs')->middleware(['auth', 'admin'])->group(function () {
    // Builder interface
    Route::get('/builder/{id?}', [PBQAdminController::class, 'builder'])
        ->name('api.admin.pbqs.builder');

    // Store new PBQ
    Route::post('/', [PBQAdminController::class, 'store'])
        ->name('api.admin.pbqs.store');

    // Update PBQ
    Route::put('/{id}', [PBQAdminController::class, 'update'])
        ->name('api.admin.pbqs.update');

    // Preview PBQ
    Route::get('/{id}/preview', [PBQAdminController::class, 'preview'])
        ->name('api.admin.pbqs.preview');

    // Save component position (drag-and-drop)
    Route::post('/{id}/component-position', [PBQAdminController::class, 'saveComponentPosition'])
        ->name('api.admin.pbqs.component-position');

    // Upload background image
    Route::post('/upload-background', [PBQAdminController::class, 'uploadBackground'])
        ->name('api.admin.pbqs.upload-background');

    // Duplicate PBQ
    Route::post('/{id}/duplicate', [PBQAdminController::class, 'duplicate'])
        ->name('api.admin.pbqs.duplicate');
});

// User preferences (web + auth: session + CSRF for Inertia/axios same-origin; plain api group has no session)
Route::prefix('profile')->middleware(['web', 'auth'])->group(function () {
    Route::get('/ui-preferences', [ProfilePreferencesController::class, 'show'])
        ->name('api.profile.ui-preferences.show');
    Route::patch('/ui-preferences', [ProfilePreferencesController::class, 'update'])
        ->name('api.profile.ui-preferences.update');
});

// Order API Routes
Route::prefix('orders')->middleware(['web', 'auth'])->group(function () {
    // List orders
    Route::get('/', [OrderController::class, 'index'])
        ->name('api.orders.index');

    // Create order
    Route::post('/', [OrderController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('api.orders.store');

    // Get single order
    Route::get('/{order}', [OrderController::class, 'show'])
        ->name('api.orders.show');
});

Route::prefix('payments')->middleware(['web', 'auth'])->group(function () {
    Route::get('/gateways', [OrderController::class, 'getGateways'])
        ->name('api.payments.gateways');
    Route::post('/verify', [PaymentController::class, 'verify'])
        ->name('api.payments.verify');
});

// Product Types API
Route::prefix('product-types')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [ProductTypeController::class, 'index'])
        ->name('api.product-types.index');
    Route::post('/', [ProductTypeController::class, 'store'])
        ->name('api.product-types.store');
    Route::get('/{productType}', [ProductTypeController::class, 'show'])
        ->name('api.product-types.show');
    Route::put('/{productType}', [ProductTypeController::class, 'update'])
        ->name('api.product-types.update');
    Route::delete('/{productType}', [ProductTypeController::class, 'destroy'])
        ->name('api.product-types.destroy');
    Route::post('/{productType}/toggle-status', [ProductTypeController::class, 'toggleStatus'])
        ->name('api.product-types.toggle-status');
});

// Enrollments API (admin panel; same controller as web admin enrollments)
Route::prefix('enrollments')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [EnrollmentController::class, 'index'])
        ->name('api.enrollments.index');
    Route::get('/{enrollment}', [EnrollmentController::class, 'show'])
        ->name('api.enrollments.show');
    Route::post('/{enrollment}/update-status', [EnrollmentController::class, 'updateStatus'])
        ->name('api.enrollments.update-status');
    Route::post('/{enrollment}/revoke', [EnrollmentController::class, 'revoke'])
        ->name('api.enrollments.revoke');
    Route::post('/{enrollment}/reactivate', [EnrollmentController::class, 'reactivate'])
        ->name('api.enrollments.reactivate');
    Route::post('/{enrollment}/expire', [EnrollmentController::class, 'expire'])
        ->name('api.enrollments.expire');
});

// Vendors API
Route::prefix('vendors')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [VendorController::class, 'index'])
        ->name('api.vendors.index');
    Route::post('/{vendor}/remove-logo', [VendorController::class, 'removeLogo'])
        ->name('api.vendors.remove-logo');
});

// Backend-only admin routes (not versioned, internal use)
// Note: These routes are duplicated in routes/admin.php - keep only in one place

// Study note block interaction tracking (fire-and-forget, returns plain JSON)
Route::prefix('learn/{product}')->middleware(['web', 'auth', 'verified', 'enrolled'])->group(function () {
    Route::post('study-notes/blocks/{block}/track-interaction', [StudyNotesController::class, 'trackInteraction'])
        ->name('api.study-note-blocks.track-interaction');
});

// Agent Registry & Task Queue API
Route::prefix('agent')->group(function () {
    Route::post('/register', [AgentController::class, 'register'])->name('api.agent.register');

    Route::middleware(AuthenticateAgent::class)->group(function () {
        Route::post('/heartbeat', [AgentController::class, 'heartbeat'])->name('api.agent.heartbeat');
        Route::post('/tasks/claim', [AgentController::class, 'claim'])->name('api.agent.tasks.claim');
        Route::post('/tasks/{task}/start', [AgentController::class, 'start'])->name('api.agent.tasks.start');
        Route::post('/tasks/{task}/events', [AgentController::class, 'events'])->name('api.agent.tasks.events');
        Route::post('/tasks/{task}/result', [AgentController::class, 'result'])->name('api.agent.tasks.result');
    });
});
