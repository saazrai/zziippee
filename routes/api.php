<?php

use App\Http\Controllers\Admin\PBQAdminController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PBQController;
use App\Http\Controllers\Api\PBQSessionController;
use App\Http\Controllers\Api\ProfilePreferencesController;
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
| API Version 1 Routes
|--------------------------------------------------------------------------
|
| Versioned API routes to prevent breaking changes for frontend/mobile consumers.
|
*/
Route::prefix('v1')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | PBQ (Performance-Based Question) API Routes
    |--------------------------------------------------------------------------
    */

    // Public PBQ endpoints (no auth required for assessments)
    Route::prefix('pbqs')->group(function () {
        // List PBQs
        Route::get('/', [PBQController::class, 'index'])
            ->name('api.v1.pbqs.index');

        // Get single PBQ
        Route::get('/{id}', [PBQController::class, 'show'])
            ->name('api.v1.pbqs.show');

        // Submit answers (guest and authenticated users)
        Route::post('/{id}/submit', [PBQController::class, 'submit'])
            ->name('api.v1.pbqs.submit');

        // Get attempts for a PBQ (admin only)
        Route::get('/{id}/attempts', [PBQController::class, 'attempts'])
            ->middleware('auth')
            ->name('api.v1.pbqs.attempts');
    });

    // PBQ Session API Routes
    Route::prefix('pbq-sessions')->middleware(['auth'])->group(function () {
        // Start new session
        Route::post('/', [PBQSessionController::class, 'store'])
            ->name('api.v1.pbq-sessions.store');

        // Load session
        Route::get('/{id}', [PBQSessionController::class, 'show'])
            ->name('api.v1.pbq-sessions.show');

        // Save progress (auto-save)
        Route::patch('/{id}/progress', [PBQSessionController::class, 'updateProgress'])
            ->name('api.v1.pbq-sessions.progress');

        // Submit for scoring
        Route::post('/{id}/submit', [PBQSessionController::class, 'submit'])
            ->name('api.v1.pbq-sessions.submit');
    });

    // Protected PBQ endpoints (auth required)
    Route::prefix('pbqs')->middleware(['auth', 'verified'])->group(function () {
        // Get user's attempts
        Route::get('/attempts', [PBQController::class, 'userAttempts'])
            ->name('api.v1.pbqs.user-attempts');

        // Delete PBQ (admin)
        Route::delete('/{id}', [PBQAdminController::class, 'destroy'])
            ->middleware('admin')
            ->name('api.v1.pbqs.destroy');
    });

    // Admin PBQ builder endpoints
    Route::prefix('admin/pbqs')->middleware(['auth', 'admin'])->group(function () {
        // Builder interface
        Route::get('/builder/{id?}', [PBQAdminController::class, 'builder'])
            ->name('api.v1.admin.pbqs.builder');

        // Store new PBQ
        Route::post('/', [PBQAdminController::class, 'store'])
            ->name('api.v1.admin.pbqs.store');

        // Update PBQ
        Route::put('/{id}', [PBQAdminController::class, 'update'])
            ->name('api.v1.admin.pbqs.update');

        // Preview PBQ
        Route::get('/{id}/preview', [PBQAdminController::class, 'preview'])
            ->name('api.v1.admin.pbqs.preview');

        // Save component position (drag-and-drop)
        Route::post('/{id}/component-position', [PBQAdminController::class, 'saveComponentPosition'])
            ->name('api.v1.admin.pbqs.component-position');

        // Upload background image
        Route::post('/upload-background', [PBQAdminController::class, 'uploadBackground'])
            ->name('api.v1.admin.pbqs.upload-background');

        // Duplicate PBQ
        Route::post('/{id}/duplicate', [PBQAdminController::class, 'duplicate'])
            ->name('api.v1.admin.pbqs.duplicate');
    });

    // User preferences endpoints
    Route::prefix('profile')->middleware(['auth'])->group(function () {
        Route::get('/ui-preferences', [ProfilePreferencesController::class, 'show'])
            ->name('api.v1.profile.ui-preferences.show');
        Route::patch('/ui-preferences', [ProfilePreferencesController::class, 'update'])
            ->name('api.v1.profile.ui-preferences.update');
    });

    /*
    |--------------------------------------------------------------------------
    | Order API Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('orders')->middleware(['web', 'auth'])->group(function () {
        // List orders
        Route::get('/', [OrderController::class, 'index'])
            ->name('api.v1.orders.index');

        // Create order
        Route::post('/', [OrderController::class, 'store'])
            ->middleware('throttle:10,1')
            ->name('api.v1.orders.store');
        Route::post('/enrollments/free/{course}', [OrderController::class, 'enrollFree'])
            ->name('api.v1.orders.enroll-free');

        // Get single order
        Route::get('/{order}', [OrderController::class, 'show'])
            ->name('api.v1.orders.show');
    });

    Route::prefix('payments')->middleware(['web', 'auth'])->group(function () {
        Route::get('/gateways', [OrderController::class, 'getGateways'])
            ->name('api.v1.payments.gateways');
        Route::post('/verify', [PaymentController::class, 'verify'])
            ->name('api.v1.payments.verify');
    });

    // Product Types API
    Route::prefix('product-types')->middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\ProductTypeController::class, 'index'])
            ->name('api.v1.product-types.index');
        Route::post('/', [App\Http\Controllers\Admin\ProductTypeController::class, 'store'])
            ->name('api.v1.product-types.store');
        Route::get('/{productType}', [App\Http\Controllers\Admin\ProductTypeController::class, 'show'])
            ->name('api.v1.product-types.show');
        Route::put('/{productType}', [App\Http\Controllers\Admin\ProductTypeController::class, 'update'])
            ->name('api.v1.product-types.update');
        Route::delete('/{productType}', [App\Http\Controllers\Admin\ProductTypeController::class, 'destroy'])
            ->name('api.v1.product-types.destroy');
        Route::post('/{productType}/toggle-status', [App\Http\Controllers\Admin\ProductTypeController::class, 'toggleStatus'])
            ->name('api.v1.product-types.toggle-status');
    });

    // Enrollments API
    Route::prefix('enrollments')->middleware(['auth'])->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\EnrollmentController::class, 'index'])
            ->name('api.v1.enrollments.index');
        Route::get('/{enrollment}', [App\Http\Controllers\Admin\EnrollmentController::class, 'show'])
            ->name('api.v1.enrollments.show');
        Route::post('/{enrollment}/update-status', [App\Http\Controllers\Admin\EnrollmentController::class, 'updateStatus'])
            ->name('api.v1.enrollments.update-status');
        Route::post('/{enrollment}/revoke', [App\Http\Controllers\Admin\EnrollmentController::class, 'revoke'])
            ->name('api.v1.enrollments.revoke');
        Route::post('/{enrollment}/reactivate', [App\Http\Controllers\Admin\EnrollmentController::class, 'reactivate'])
            ->name('api.v1.enrollments.reactivate');
        Route::post('/{enrollment}/expire', [App\Http\Controllers\Admin\EnrollmentController::class, 'expire'])
            ->name('api.v1.enrollments.expire');
    });

    // Courses API
    Route::prefix('courses')->middleware(['auth'])->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\Catalog\CourseController::class, 'index'])
            ->name('api.v1.courses.index');
        Route::get('/{course}', [App\Http\Controllers\Admin\Catalog\CourseController::class, 'show'])
            ->name('api.v1.courses.show');
        Route::post('/{course}/toggle-status', [App\Http\Controllers\Admin\Catalog\CourseController::class, 'toggleStatus'])
            ->name('api.v1.courses.toggle-status');
    });

    // Vendors API
    Route::prefix('vendors')->middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [App\Http\Controllers\Admin\Catalog\VendorController::class, 'index'])
            ->name('api.v1.vendors.index');
        Route::post('/{vendor}/remove-logo', [App\Http\Controllers\Admin\Catalog\VendorController::class, 'removeLogo'])
            ->name('api.v1.vendors.remove-logo');
    });

});

// Backward-compatible, unversioned API aliases used by older frontend bundles.
Route::prefix('orders')->middleware(['web', 'auth'])->group(function () {
    Route::get('/', [OrderController::class, 'index']);
    Route::post('/', [OrderController::class, 'store'])
        ->middleware('throttle:10,1');
    Route::post('/enrollments/free/{course}', [OrderController::class, 'enrollFree']);
    Route::get('/{order}', [OrderController::class, 'show']);
});

Route::prefix('payments')->middleware(['web', 'auth'])->group(function () {
    Route::get('/gateways', [OrderController::class, 'getGateways']);
    Route::post('/verify', [PaymentController::class, 'verify']);
});

// Backend-only admin routes (not versioned, internal use)
Route::middleware(['web', 'auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/stats', [App\Http\Controllers\Admin\AdminStatsController::class, 'index'])
        ->name('api.admin.stats');
    Route::get('/orders/recent', [App\Http\Controllers\Admin\AdminOrderController::class, 'recentOrders'])
        ->name('api.admin.orders.recent');
    Route::get('/api/products', [App\Http\Controllers\Admin\AdminStatsController::class, 'products'])
        ->name('api.admin.products');
});
