<?php

use App\Http\Controllers\Admin\AdminOrderController;
use App\Http\Controllers\Admin\AdminStatsController;
use App\Http\Controllers\Admin\Catalog\ConceptController;
use App\Http\Controllers\Admin\Catalog\ConceptImportController;
use App\Http\Controllers\Admin\Catalog\CourseCompareController;
use App\Http\Controllers\Admin\Catalog\CourseController;
use App\Http\Controllers\Admin\Catalog\CourseImportController;
use App\Http\Controllers\Admin\Catalog\CourseLevelController;
use App\Http\Controllers\Admin\Catalog\CurriculumImportController;
use App\Http\Controllers\Admin\Catalog\DomainController;
use App\Http\Controllers\Admin\Catalog\PBQController;
use App\Http\Controllers\Admin\Catalog\TopicController;
use App\Http\Controllers\Admin\Catalog\VendorController;
use App\Http\Controllers\Admin\Catalog\VendorImportController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EnrollmentController;
use App\Http\Controllers\Admin\ExamSettingController;
use App\Http\Controllers\Admin\ExamTypeController;
use App\Http\Controllers\Admin\Inventory\AgentsController as InventoryAgentsController;
use App\Http\Controllers\Admin\Inventory\CourseController as InventoryCourseController;
use App\Http\Controllers\Admin\Inventory\DashboardController as InventoryDashboardController;
use App\Http\Controllers\Admin\Inventory\ScanController as InventoryScanController;
use App\Http\Controllers\Admin\Master\BloomController;
use App\Http\Controllers\Admin\Master\DifficultyLevelController;
use App\Http\Controllers\Admin\Master\ProductTypeController;
use App\Http\Controllers\Admin\Master\ProductTypeImportController;
use App\Http\Controllers\Admin\Master\QuestionLevelController;
use App\Http\Controllers\Admin\Master\QuestionTypeController;
use App\Http\Controllers\Admin\PaymentGatewayController;
use App\Http\Controllers\Admin\PaymentTransactionController;
use App\Http\Controllers\Admin\PermissionController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProductImportController;
use App\Http\Controllers\Admin\QuestionController;
use App\Http\Controllers\Admin\QuestionImportController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\StudyNoteBlockController;
use App\Http\Controllers\Admin\StudyNoteController;
use App\Http\Controllers\Admin\SyncController;
use App\Http\Controllers\Admin\System\LogController;
use App\Http\Controllers\Admin\UserController;
use App\Models\Course;
use App\Models\PBQ;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
|
| Here is where you can register admin routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" and "admin" middleware groups.
|
*/

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
});

// Dashboard
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Data & Course Content Sync
Route::prefix('sync')->name('sync.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.sync.masters.index');
    })->name('index');

    Route::get('/masters', [SyncController::class, 'index'])->name('masters.index');
    Route::post('/masters/compare', [SyncController::class, 'compare'])->name('masters.compare');

    Route::get('/courses', [CourseCompareController::class, 'index'])->name('courses.index');
    Route::post('/courses/{course}', [CourseCompareController::class, 'compare'])->name('courses.run');
});

// PBQ visual builder (protected by auth + AdminAccess via web.php)
Route::get('pbq-builder/{pbq?}', function (?PBQ $pbq = null) {
    return Inertia::render('Admin/PBQBuilder', ['pbq' => $pbq]);
})->name('pbq-builder');

// User Management
Route::resource('users', UserController::class);
Route::post('users/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('users.toggle-status');
Route::post('users/{user}/terminate-sessions', [UserController::class, 'terminateSessions'])->name('users.terminate-sessions');
Route::post('users/bulk-delete', [UserController::class, 'bulkDelete'])->name('users.bulk-delete');

// Permission Management
Route::resource('permissions', PermissionController::class);
Route::post('permissions/{permission}/assign-role', [PermissionController::class, 'assignRole'])->name('permissions.assign-role');
Route::post('permissions/{permission}/revoke-role', [PermissionController::class, 'revokeRole'])->name('permissions.revoke-role');

// Master Data Management
Route::prefix('master')->name('master.')->group(function () {
    Route::resource('difficulty-levels', DifficultyLevelController::class)->except(['create', 'store']);
    Route::post('difficulty-levels/{difficultyLevel}/toggle-status', [DifficultyLevelController::class, 'toggleStatus'])->name('difficulty-levels.toggle-status');
    Route::post('difficulty-levels/update-order', [DifficultyLevelController::class, 'updateSortOrder'])->name('difficulty-levels.update-order');
    Route::resource('question-levels', QuestionLevelController::class);
    Route::post('question-levels/{questionLevel}/toggle-status', [QuestionLevelController::class, 'toggleStatus'])->name('question-levels.toggle-status');
    Route::post('question-levels/update-order', [QuestionLevelController::class, 'updateSortOrder'])->name('question-levels.update-order');
    Route::resource('question-types', QuestionTypeController::class);
    Route::get('blooms', [BloomController::class, 'index'])->name('blooms.index');
    Route::put('blooms/{id}', [BloomController::class, 'update'])->name('blooms.update');
    Route::post('blooms/{id}/toggle-status', [BloomController::class, 'toggleStatus'])->name('blooms.toggle-status');

});

// Certification Catalog (Products)
Route::prefix('catalog')->name('catalog.')->middleware('can:manage catalog')->group(function () {
    Route::post('vendors/sync-from-sheets', [VendorImportController::class, 'syncFromSheets'])->name('vendors.sync-from-sheets');
    Route::get('vendors/import/status/{importId}', [VendorImportController::class, 'status'])->name('vendors.import-status');
    Route::get('vendors/import/stream/{importId}', [VendorImportController::class, 'stream'])->name('vendors.import-stream');
    Route::resource('vendors', VendorController::class);
    Route::post('vendors/{vendor}/remove-logo', [VendorController::class, 'removeLogo'])->name('vendors.remove-logo');
    Route::post('courses/sync-catalog', [CourseImportController::class, 'syncFromSheets'])->name('courses.sync-catalog');
    Route::get('courses/sync-catalog/status/{importId}', [CourseImportController::class, 'status'])->name('courses.sync-catalog-status');
    Route::get('courses/sync-catalog/stream/{importId}', [CourseImportController::class, 'stream'])->name('courses.sync-catalog-stream');
    Route::get('courses/compare', function () {
        return redirect()->route('admin.sync.courses.index', request()->query());
    })->name('courses.compare.index');
    Route::get('courses/{course}/import-curriculum', [CourseController::class, 'importCurriculum'])->name('courses.import-curriculum');
    Route::post('courses/{course}/import-curriculum', [CurriculumImportController::class, 'importAsync'])->name('courses.import-curriculum.store');
    Route::get('courses/{course}/import-curriculum/status/{importId}', [CurriculumImportController::class, 'status'])->name('courses.import-curriculum.status');
    Route::get('courses/{course}/import-curriculum/stream/{importId}', [CurriculumImportController::class, 'stream'])->name('courses.import-curriculum.stream');
    Route::post('courses/{course}/sync-from-sheets', [CurriculumImportController::class, 'syncFromSheets'])->name('courses.sync-from-sheets');
    // Global curriculum sync (from shared Curriculum spreadsheet)
    Route::post('curriculum/sync-from-sheets', [CurriculumImportController::class, 'syncFromSheetsGlobal'])->name('curriculum.sync-from-sheets');
    Route::get('curriculum/import/status/{importId}', [CurriculumImportController::class, 'statusGlobal'])->name('curriculum.import-status');
    Route::get('curriculum/import/stream/{importId}', [CurriculumImportController::class, 'streamGlobal'])->name('curriculum.import-stream');
    Route::resource('courses', CourseController::class);
    Route::post('courses/{course}/toggle-status', [CourseController::class, 'toggleStatus'])->name('courses.toggle');
    Route::resource('course-levels', CourseLevelController::class);
    Route::post('course-levels/{courseLevel}/toggle-status', [CourseLevelController::class, 'toggleStatus'])->name('course-levels.toggle');
    Route::post('course-levels/update-order', [CourseLevelController::class, 'updateSortOrder'])->name('course-levels.sort-order');
    Route::resource('domains', DomainController::class)->only(['store', 'update', 'destroy'])->where(['id' => '[0-9]+']);
    Route::get('domains/{domain}/edit', [DomainController::class, 'edit'])->name('domains.edit');
    Route::resource('topics', TopicController::class)->only(['store', 'update', 'destroy'])->where(['id' => '[0-9]+']);
    Route::get('topics/{topic}/edit', [TopicController::class, 'edit'])->name('topics.edit');

    Route::resource('concepts', ConceptController::class)->except(['show']);
    Route::post('concepts/{concept}/toggle-status', [ConceptController::class, 'toggleStatus'])->name('concepts.toggle-status');
    Route::patch('concepts/{concept}/details', [ConceptController::class, 'updateDetails'])->name('concepts.update-details');
    Route::patch('concepts/{concept}/assign-topic', [ConceptController::class, 'assignTopic'])->name('concepts.assign-topic');

    // Concept Import
    Route::get('courses/{course}/import-concepts', [ConceptController::class, 'importForm'])->name('courses.import-concepts');
    Route::post('courses/{course}/import-concepts', [ConceptImportController::class, 'importAsync'])->name('courses.import-concepts.store');
    Route::get('courses/{course}/import-concepts/status/{importId}', [ConceptImportController::class, 'status'])->name('courses.import-concepts.status');
    Route::get('courses/{course}/import-concepts/stream/{importId}', [ConceptImportController::class, 'stream'])->name('courses.import-concepts.stream');

    // PBQ Management
    Route::get('pbqs/preview-window', [PBQController::class, 'previewWindow'])->name('pbqs.preview-window');
    Route::resource('pbqs', PBQController::class);
    Route::post('pbqs/{pbq}/toggle-status', [PBQController::class, 'toggleStatus'])->name('pbqs.toggle-status');
    Route::post('pbqs/{pbq}/toggle-published', [PBQController::class, 'togglePublished'])->name('pbqs.toggle-published');
    Route::get('pbqs/{pbq}/preview', [PBQController::class, 'preview'])->name('pbqs.preview');
    Route::get('pbqs/{pbq}/json', [PBQController::class, 'getJson'])->name('pbqs.get-json');
    Route::post('pbqs/{pbq}/duplicate', [PBQController::class, 'duplicate'])->name('pbqs.duplicate');
    Route::post('pbqs/import', [PBQController::class, 'import'])->name('pbqs.import');
    Route::post('pbqs/{pbq}/sync-courses', [PBQController::class, 'syncCourses'])->name('pbqs.sync-courses');
    Route::post('pbqs/upload-background', [PBQController::class, 'uploadBackground'])->name('pbqs.upload-background');
    Route::post('pbqs/upload-modal-image', [PBQController::class, 'uploadModalImage'])->name('pbqs.upload-modal-image');
});

// Study notes workspace: /admin/learn/{product-slug}/study-notes
Route::prefix('learn/{product:slug}/study-notes')->name('learn.study-notes.')->group(function () {
    Route::get('/', [StudyNoteController::class, 'workspace'])->name('workspace');
    Route::get('/{topicSlug}', [StudyNoteController::class, 'workspaceTopic'])
        ->where('topicSlug', '[a-zA-Z0-9][a-zA-Z0-9\-]*')
        ->name('workspace.topic');
});

// Questions Management
Route::prefix('content')->name('content.')->group(function () {
    Route::prefix('questions')->name('questions.')->group(function () {
        Route::get('/', [QuestionController::class, 'index'])->name('index');
        Route::get('/import', [QuestionController::class, 'import'])->name('import');
        Route::post('/import', [QuestionImportController::class, 'importAsync'])
            ->middleware(['throttle:question-import'])
            ->name('import.store');
        // Global questions sync routes
        Route::post('/sync-from-sheets', [QuestionImportController::class, 'syncFromSheets'])->name('sync-from-sheets');
        Route::get('/import/status/{importId}', [QuestionImportController::class, 'status'])->name('import-status');
        Route::get('/import/stream/{importId}', [QuestionImportController::class, 'stream'])->name('import-stream');
        Route::get('/{question}/preview', [QuestionController::class, 'preview'])->name('preview');
        Route::get('/{question}', [QuestionController::class, 'show'])->name('show');
        Route::get('/{question}/edit', [QuestionController::class, 'edit'])->name('edit');
        Route::post('/domains-by-course', [QuestionController::class, 'domainsByCourse'])->name('domains-by-course');
        Route::post('/lessons-by-domain', [QuestionController::class, 'lessonsByDomain'])->name('lessons-by-domain');
        Route::post('/topics-by-lesson', [QuestionController::class, 'topicsByLesson'])->name('topics-by-lesson');
    });

    Route::prefix('study-notes')->name('study-notes.')->group(function () {
        Route::get('/', [StudyNoteController::class, 'index'])->name('index');
        Route::get('/course/{course}', function (Course $course) {
            $product = Product::query()
                ->where('course_id', $course->id)
                ->where('is_active', true)
                ->orderBy('name')
                ->first()
                ?? Product::query()->where('course_id', $course->id)->orderBy('name')->first();
            abort_unless($product !== null, 404);

            return redirect()->route('admin.learn.study-notes.workspace', ['product' => $product->slug], 301);
        })->name('study-notes.workspace-redirect');
        Route::get('/course/{course}/{topicSlug}', function (Course $course, string $topicSlug) {
            $product = Product::query()
                ->where('course_id', $course->id)
                ->where('is_active', true)
                ->orderBy('name')
                ->first()
                ?? Product::query()->where('course_id', $course->id)->orderBy('name')->first();
            abort_unless($product !== null, 404);

            return redirect()->route('admin.learn.study-notes.workspace.topic', [
                'product' => $product->slug,
                'topicSlug' => $topicSlug,
            ], 301);
        })->name('study-notes.workspace-topic-redirect');
        Route::post('/upload-image', [StudyNoteBlockController::class, 'uploadImageForPreview'])->name('upload-image');
        Route::get('/create', [StudyNoteController::class, 'create'])->name('create');
        Route::post('/', [StudyNoteController::class, 'store'])->name('store');
        Route::get('/{studyNote}', [StudyNoteController::class, 'show'])->name('show');
        Route::get('/{studyNote}/edit', [StudyNoteController::class, 'edit'])->name('edit');
        Route::patch('/{studyNote}', [StudyNoteController::class, 'update'])->name('update');
        Route::delete('/{studyNote}', [StudyNoteController::class, 'destroy'])->name('destroy');
        Route::patch('/{studyNote}/status', [StudyNoteController::class, 'toggleStatus'])->name('status.toggle');

        Route::prefix('{studyNote}/blocks')->name('blocks.')->group(function () {
            Route::post('/upload-image', [StudyNoteBlockController::class, 'uploadImage'])->name('upload-image');
            Route::post('/', [StudyNoteBlockController::class, 'store'])->name('store');
            Route::patch('/reorder', [StudyNoteBlockController::class, 'reorder'])->name('reorder');
            Route::patch('/{block}', [StudyNoteBlockController::class, 'update'])->name('update');
            Route::delete('/{block}', [StudyNoteBlockController::class, 'destroy'])->name('destroy');
            Route::post('/{block}/duplicate', [StudyNoteBlockController::class, 'duplicate'])->name('duplicate');
        });
    });
});

// Product Management
Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/create', [ProductController::class, 'create'])->name('create');
    Route::post('/', [ProductController::class, 'store'])->name('store');
    Route::post('/sync-catalog', [ProductImportController::class, 'syncFromSheets'])->name('sync-catalog');
    Route::get('/sync-catalog/status/{importId}', [ProductImportController::class, 'status'])->name('sync-catalog-status');
    Route::get('/sync-catalog/stream/{importId}', [ProductImportController::class, 'stream'])->name('sync-catalog-stream');
    Route::get('/{product}', [ProductController::class, 'show'])->name('show');
    Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
    Route::put('/{product}', [ProductController::class, 'update'])->name('update');
    Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
    Route::post('/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('toggle-status');
});

// Product Types Management
Route::prefix('master/product-types')->name('master.product-types.')->group(function () {
    Route::get('/', [ProductTypeController::class, 'index'])->name('index');
    Route::get('/create', [ProductTypeController::class, 'create'])->name('create');
    Route::post('/', [ProductTypeController::class, 'store'])->name('store');
    Route::get('/{productType}', [ProductTypeController::class, 'show'])->name('show');
    Route::get('/{productType}/edit', [ProductTypeController::class, 'edit'])->name('edit');
    Route::put('/{productType}', [ProductTypeController::class, 'update'])->name('update');
    Route::delete('/{productType}', [ProductTypeController::class, 'destroy'])->name('destroy');
    Route::post('/{productType}/status', [ProductTypeController::class, 'toggleStatus'])->name('status.toggle');

    Route::post('/sync-from-sheets', [ProductTypeImportController::class, 'syncFromSheets'])->name('sync-from-sheets');
    Route::get('/sync-from-sheets/status/{importId}', [ProductTypeImportController::class, 'status'])->name('import-status');
    Route::get('/sync-from-sheets/stream/{importId}', [ProductTypeImportController::class, 'stream'])->name('import-stream');
});

// Enrollments
Route::prefix('enrollments')->name('enrollments.')->group(function () {
    Route::get('/', [EnrollmentController::class, 'index'])->name('index');
    Route::get('export', [EnrollmentController::class, 'export'])->name('export');
    Route::get('/{enrollment}', [EnrollmentController::class, 'show'])->name('show');
    Route::post('/{enrollment}/update-status', [EnrollmentController::class, 'updateStatus'])->name('update-status');
    Route::post('/{enrollment}/revoke', [EnrollmentController::class, 'revoke'])->name('revoke');
    Route::post('/{enrollment}/reactivate', [EnrollmentController::class, 'reactivate'])->name('reactivate');
    Route::post('/{enrollment}/expire', [EnrollmentController::class, 'expire'])->name('expire');
});

// Admin Stats API
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/stats', [AdminStatsController::class, 'index'])->name('api.admin.stats');
    Route::get('/orders/recent', [AdminStatsController::class, 'recentOrders'])->name('api.admin.orders.recent');
    Route::get('/api/products', [AdminStatsController::class, 'products'])->name('api.admin.products');
});

// Admin Orders
Route::prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [AdminOrderController::class, 'index'])->name('index');
    Route::get('/{order}', [AdminOrderController::class, 'show'])->name('show');
    Route::post('/{order}/update-status', [AdminOrderController::class, 'updateStatus'])->name('update-status');
    Route::get('/export', [AdminOrderController::class, 'export'])->name('export');
});

// Payment Gateway Management
Route::prefix('payment-gateways')->name('payment-gateways.')->middleware('admin')->group(function () {
    Route::get('/', [PaymentGatewayController::class, 'index'])->name('index');
    Route::post('/settings', [PaymentGatewayController::class, 'updateSettings'])->name('update-settings');
    Route::post('/{gateway}/config', [PaymentGatewayController::class, 'updateGatewayConfig'])->name('update-config');
    Route::post('/{gateway}/test-connection', [PaymentGatewayController::class, 'testConnection'])->name('test-connection');
    Route::get('/{gateway}/webhook-info', [PaymentGatewayController::class, 'getWebhookInfo'])->name('webhook-info');
});

// API routes for payment gateway testing (frontend calls)
Route::prefix('api/payment-gateways')->name('api.payment-gateways.')->middleware('admin')->group(function () {
    Route::post('/{gateway}/test-connection', [PaymentGatewayController::class, 'testConnection'])->name('test-connection');
});

// Payment Transactions
Route::prefix('payment-transactions')->name('payment-transactions.')->middleware('admin')->group(function () {
    Route::get('/', [PaymentTransactionController::class, 'index'])->name('index');
    Route::get('/{payment}', [PaymentTransactionController::class, 'show'])->name('show');
    Route::get('/api', [PaymentTransactionController::class, 'getTransactions'])->name('api');
    Route::get('/export', [PaymentTransactionController::class, 'export'])->name('export');
    Route::get('/stats', [PaymentTransactionController::class, 'getStats'])->name('stats');
});

// API routes for payment transactions (frontend calls)
Route::prefix('api/payment-transactions')->name('api.payment-transactions.')->middleware('admin')->group(function () {
    Route::get('/', [PaymentTransactionController::class, 'getTransactions'])->name('get');
    Route::get('/stats', [PaymentTransactionController::class, 'getStats'])->name('stats');
});

// Refunds
Route::prefix('refunds')->name('refunds.')->middleware('admin')->group(function () {
    Route::get('/', [RefundController::class, 'index'])->name('index');
    Route::post('/{payment}/process', [RefundController::class, 'process'])->name('process');
    Route::post('/{payment}/partial', [RefundController::class, 'partialRefund'])->name('partial');
    Route::post('/{payment}/full', [RefundController::class, 'fullRefund'])->name('full');
    Route::get('/eligible', [RefundController::class, 'getEligiblePayments'])->name('eligible');
    Route::get('/{payment}/history', [RefundController::class, 'getRefundHistory'])->name('history');
    Route::get('/stats', [RefundController::class, 'getStats'])->name('stats');
});

// Exam Settings Management
Route::prefix('exam-settings')->name('exam-settings.')->middleware('admin')->group(function () {
    Route::get('/', [ExamSettingController::class, 'index'])->name('index');
    Route::get('/create', [ExamSettingController::class, 'create'])->name('create');
    Route::post('/', [ExamSettingController::class, 'store'])->name('store');
    Route::get('/{examSetting}', [ExamSettingController::class, 'show'])->name('show');
    Route::get('/{examSetting}/edit', [ExamSettingController::class, 'edit'])->name('edit');
    Route::put('/{examSetting}', [ExamSettingController::class, 'update'])->name('update');
    Route::delete('/{examSetting}', [ExamSettingController::class, 'destroy'])->name('destroy');
    Route::post('/{examSetting}/toggle-status', [ExamSettingController::class, 'toggleStatus'])->name('toggle-status');
});

// System logs
Route::prefix('system')->name('system.')->middleware('admin')->group(function () {
    Route::get('logs', [LogController::class, 'index'])->name('logs.index');
});

// Exam Types Management
Route::prefix('exam-types')->name('exam-types.')->middleware('admin')->group(function () {
    Route::get('/', [ExamTypeController::class, 'index'])->name('index');
    Route::get('/create', [ExamTypeController::class, 'create'])->name('create');
    Route::post('/', [ExamTypeController::class, 'store'])->name('store');
    Route::get('/{examType}', [ExamTypeController::class, 'show'])->name('show');
    Route::get('/{examType}/edit', [ExamTypeController::class, 'edit'])->name('edit');
    Route::put('/{examType}', [ExamTypeController::class, 'update'])->name('update');
    Route::delete('/{examType}', [ExamTypeController::class, 'destroy'])->name('destroy');
    Route::post('/{examType}/toggle-status', [ExamTypeController::class, 'toggleStatus'])->name('toggle-status');
});

// API routes for refunds (frontend calls)
Route::prefix('api/refunds')->name('api.refunds.')->middleware('admin')->group(function () {
    Route::post('/{payment}/process', [RefundController::class, 'process'])->name('process');
    Route::post('/{payment}/partial', [RefundController::class, 'partialRefund'])->name('partial');
    Route::post('/{payment}/full', [RefundController::class, 'fullRefund'])->name('full');
    Route::get('/stats', [RefundController::class, 'getStats'])->name('stats');
});

// Course Inventory & Management Plane
Route::prefix('inventory')->name('inventory.')->middleware('can:manage catalog')->group(function () {
    Route::get('/', function () {
        return redirect()->route('admin.inventory.dashboard');
    });
    Route::get('/dashboard', [InventoryDashboardController::class, 'index'])->name('dashboard');
    Route::post('/refresh', [InventoryDashboardController::class, 'refresh'])->name('refresh');
    Route::get('/courses', [InventoryCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/{course}', [InventoryCourseController::class, 'show'])->name('courses.show');
    Route::post('/courses/{course}/refresh', [InventoryCourseController::class, 'refresh'])->name('courses.refresh');
    Route::post('/courses/{course}/link-catalog', [InventoryCourseController::class, 'linkCatalogCourse'])->name('courses.link-catalog');
    Route::post('/worksheets/{worksheet}/refresh', [InventoryCourseController::class, 'refreshWorksheet'])->name('worksheets.refresh');
    Route::post('/worksheets/{worksheet}/import', [InventoryCourseController::class, 'importWorksheet'])->name('worksheets.import');
    Route::post('/worksheets/{worksheet}/generate', [InventoryCourseController::class, 'generateWorksheet'])->name('worksheets.generate');
    Route::post('/worksheets/{worksheet}/validate', [InventoryCourseController::class, 'validateWorksheet'])->name('worksheets.validate');
    Route::post('/worksheets/{worksheet}/regenerate', [InventoryCourseController::class, 'regenerateWorksheet'])->name('worksheets.regenerate');
    Route::post('/tasks/{task}/assign', [InventoryCourseController::class, 'assignTask'])->name('tasks.assign');
    Route::get('/agents', [InventoryAgentsController::class, 'index'])->name('agents.index');
    Route::post('/agents', [InventoryAgentsController::class, 'store'])->name('agents.store');
    Route::post('/agents/{agent}/reset-enrollment', [InventoryAgentsController::class, 'resetEnrollment'])->name('agents.reset-enrollment');
    Route::get('/scans/{scan}/status', [InventoryScanController::class, 'status'])->name('scans.status');
    Route::get('/scans/{scan}/stream', [InventoryScanController::class, 'stream'])->name('scans.stream');
});
