<?php

use App\Http\Controllers\Admin\AuditController;
use App\Http\Controllers\Api\LibraryController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Catalog\CatalogController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Learn\DomainsController;
use App\Http\Controllers\Learn\ExamsController;
use App\Http\Controllers\Learn\FlashcardsController;
use App\Http\Controllers\Learn\LearnController;
use App\Http\Controllers\Learn\LessonsController;
use App\Http\Controllers\Learn\ObjectivesController;
use App\Http\Controllers\Learn\ResourcesController;
use App\Http\Controllers\Learn\StudyNotesController;
use App\Http\Controllers\Learn\StudyPlanController;
use App\Http\Controllers\Learn\VideosController;
use App\Http\Controllers\Legal\PrivacyController;
use App\Http\Controllers\Tools\AESController;
use App\Http\Controllers\Tools\BcryptController;
use App\Http\Controllers\Tools\DigitalSignatureController;
use App\Http\Controllers\Tools\ECCController;
use App\Http\Controllers\Tools\HashController;
use App\Http\Controllers\Tools\HMACController;
use App\Http\Controllers\Tools\JWTController;
use App\Http\Controllers\Tools\PGPController;
use App\Http\Controllers\Tools\RainbowTableController;
use App\Http\Controllers\Tools\RSAController;
use App\Http\Controllers\WebhookController;
use App\Http\Middleware\AdminAccess;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// Debug route to test auth
Route::get('/debug/auth', function () {
    $user = auth()->user();

    return response()->json([
        'authenticated' => auth()->check(),
        'user' => $user ? [
            'id' => $user->id,
            'name' => $user->name,
            'roles' => $user->roles->pluck('name'),
        ] : null,
        'session_id' => session()->getId(),
    ]);
})->middleware(['web', 'auth']);

// RSA Encryption/Decryption Tool
Route::get('/tools/rsa', function () {
    return Inertia::render('tools/RSA');
})->name('tools.rsa.index');

Route::prefix('tools/rsa')->middleware('throttle:crypto-tools')->group(function () {
    Route::post('/generate', [RSAController::class, 'generateKeys'])
        ->name('tools.rsa.generate');
    Route::post('/encrypt', [RSAController::class, 'encrypt'])
        ->name('tools.rsa.encrypt');
    Route::post('/decrypt', [RSAController::class, 'decrypt'])
        ->name('tools.rsa.decrypt');
    Route::post('/sign', [RSAController::class, 'sign'])
        ->name('tools.rsa.sign');
    Route::post('/verify', [RSAController::class, 'verify'])
        ->name('tools.rsa.verify');
});

// AES Encryption/Decryption Tool
Route::get('/tools/aes', function () {
    return Inertia::render('tools/AES');
})->name('tools.aes.index');

Route::prefix('tools/aes')->middleware('throttle:crypto-tools')->group(function () {
    Route::post('/encrypt', [AESController::class, 'encrypt'])
        ->name('tools.aes.encrypt');
    Route::post('/decrypt', [AESController::class, 'decrypt'])
        ->name('tools.aes.decrypt');
    Route::post('/generate-key', [AESController::class, 'generateKey'])
        ->name('tools.aes.generate-key');
});

// BCrypt Hash Generator & Verifier Tool
Route::get('/tools/bcrypt', function () {
    return Inertia::render('tools/Bcrypt');
})->name('tools.bcrypt.index');

Route::prefix('tools/bcrypt')->middleware('throttle:crypto-tools')->group(function () {
    Route::post('/generate', [BcryptController::class, 'generateHash'])
        ->name('tools.bcrypt.generate');
    Route::post('/verify', [BcryptController::class, 'verifyHash'])
        ->name('tools.bcrypt.verify');
    Route::post('/simulate', [BcryptController::class, 'simulateCost'])
        ->name('tools.bcrypt.simulate');
});

// Digital Signature Tool
Route::get('/tools/digital-signature', function () {
    return Inertia::render('tools/DigitalSignature');
})->name('tools.ds.index');

Route::prefix('tools/digital-signature')->middleware('throttle:crypto-tools')->group(function () {
    Route::post('/generate-keys', [DigitalSignatureController::class, 'generateKeys'])
        ->name('tools.ds.generate-keys');
    Route::post('/sign', [DigitalSignatureController::class, 'signMessage'])
        ->name('tools.ds.sign');
    Route::post('/verify', [DigitalSignatureController::class, 'verifySignature'])
        ->name('tools.ds.verify');
});

// HMAC Generator & Verifier Tool
Route::get('/tools/hmac', function () {
    return Inertia::render('tools/HMAC');
})->name('tools.hmac.index');

Route::prefix('tools/hmac')->middleware('throttle:crypto-tools')->group(function () {
    Route::post('/key', [HMACController::class, 'generateKey'])
        ->name('tools.hmac.key');
    Route::post('/generate', [HMACController::class, 'generateHmac'])
        ->name('tools.hmac.generate');
    Route::post('/verify', [HMACController::class, 'verifyHmac'])
        ->name('tools.hmac.verify');
});

// Hash Generator Tool (Text + File)
Route::get('/tools/hash', function () {
    return Inertia::render('tools/Hash');
})->name('tools.hash.index');

Route::prefix('tools/hash')->middleware('throttle:crypto-tools')->group(function () {
    Route::post('/text', [HashController::class, 'hashText'])
        ->name('tools.hash.text');
    Route::post('/files', [HashController::class, 'hashFiles'])
        ->name('tools.hash.files');
    Route::post('/verify', [HashController::class, 'verifyHash'])
        ->name('tools.hash.verify');
});

// Rainbow Table Simulation Tool
Route::get('/tools/rainbow', function () {
    return Inertia::render('tools/RainbowTable');
})->name('tools.rainbow.index');

Route::prefix('tools/rainbow')->middleware('throttle:crypto-tools')->group(function () {
    Route::post('/lookup', [RainbowTableController::class, 'lookupHash'])
        ->name('tools.rainbow.lookup');
    Route::get('/dataset', [RainbowTableController::class, 'getDataset'])
        ->name('tools.rainbow.dataset');
});

// PBQ showcase (must be before /pbq to avoid route shadowing)
Route::get('/pbq/showcase', function () {
    return Inertia::render('pbq/Showcase');
})->name('pbq.showcase');

// PBQ (Performance-Based Question) demo route
Route::get('/pbq', function () {
    return Inertia::render('pbq/Demo');
})->name('pbq.demo');

Route::get('/', function () {
    $products = Product::with(['course:id,name,code,vendor_id', 'course.examSetting:id,course_id,duration_minutes,passing_percentage,question_count', 'course.vendor:id,name,code', 'activePrices'])
        ->where('is_active', true)
        ->orderByDesc('created_at')
        ->limit(6)
        ->get();

    return Inertia::render('Index', [
        'user' => auth()->user(),
        'products' => $products,
    ]);
})->name('home');

// PUBLIC — product catalog (no auth required). Unified storefront for guests + members.
Route::get('/catalog', [CatalogController::class, 'index'])
    ->name('catalog.index');
Route::get('/catalog/{product}', [CatalogController::class, 'show'])
    ->name('catalog.show');

// Legacy storefront URLs → unified catalog (named 301 redirects for old bookmarks/links).
Route::get('/certifications', fn () => redirect()->route('catalog.index', request()->query(), 301))
    ->name('certifications.index');
Route::get('/certifications/{product}', fn (Product $product) => redirect()->route('catalog.show', $product, 301))
    ->name('certifications.show');

// AUTHENTICATED — certifications storefront + checkout + order API
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/checkout/{product}', [CheckoutController::class, 'show'])
        ->name('checkout.product');

    Route::get('/order-status/{order:order_number}', function (Order $order) {
        abort_if($order->user_id !== auth()->id(), 403);
        $order->load(['items.product', 'items.product.course', 'payment']);

        return Inertia::render('commerce/OrderStatus', ['order' => $order]);
    })->name('order.status');

    /*
    | Same-origin JSON for Inertia (fetch + CSRF). Lives under web middleware so
    | the session guard matches the rest of the storefront (avoids 401 on /api/*).
    */
    Route::prefix('api')->group(function () {
        Route::get('/orders', [OrderController::class, 'index']);
        Route::post('/orders', [OrderController::class, 'store'])
            ->middleware('throttle:10,1');
        Route::get('/orders/{order}', [OrderController::class, 'show']);
        Route::get('/payments/gateways', [OrderController::class, 'getGateways']);
        Route::post('/payments/verify', [PaymentController::class, 'verify']);
    });
});

// Member home (overview). Learn hub (enrolled courses) is /learn only.
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::get('/library', [LibraryController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('library.index');

// Static pages
Route::get('/about', fn () => Inertia::render('About'))->name('info.about');

// PBQ routes
Route::prefix('assessments')->name('assessments.')->group(function () {
    Route::get('/pbqs', fn () => Inertia::render('pbq/Index'))->name('pbqs.index');
});

// Legal pages
Route::get('/privacy', [PrivacyController::class, 'policy'])->name('privacy.policy');
Route::get('/privacy/consent', [PrivacyController::class, 'showConsent'])->middleware('auth')->name('privacy.consent');
Route::post('/privacy/consent', [PrivacyController::class, 'storePrivacyConsent'])->middleware('auth')->name('privacy.consent.store');
Route::get('/privacy/settings', [PrivacyController::class, 'settings'])->middleware('auth')->name('privacy.settings');
Route::post('/privacy/settings', [PrivacyController::class, 'updateSettings'])->middleware('auth')->name('privacy.settings.update');
Route::get('/privacy/export', [PrivacyController::class, 'exportData'])->middleware('auth')->name('privacy.export');
Route::delete('/privacy/delete', [PrivacyController::class, 'deleteAccount'])->middleware('auth')->name('privacy.delete');
Route::get('/terms', [PrivacyController::class, 'terms'])->name('terms');
Route::get('/cookies', [PrivacyController::class, 'cookies'])->name('cookies');

// Cookie consent routes - ensure session is started
Route::prefix('legal/privacy')->middleware(['web'])->group(function () {
    Route::get('/cookie-consent-status', [PrivacyController::class, 'getConsentStatus']);
    Route::post('/cookie-consent', [PrivacyController::class, 'storeCookiePreferences']);
});

// Admin routes (require admin permissions)
// Admin routes (protected with admin middleware)
Route::middleware(['auth', AdminAccess::class])->prefix('admin')->name('admin.')->group(function () {
    require __DIR__.'/admin.php';
});

Route::middleware(['auth', 'verified', AdminAccess::class])->prefix('admin')->name('admin.')->group(function () {
    // Audit logs (for compliance and debugging)
    Route::get('audits', [AuditController::class, 'index'])->name('audits.index');
    Route::get('audits/{audit}', [AuditController::class, 'show'])->name('audits.show');
});

// Learning path via product slug (preferred post-enrollment URL)
Route::get('/learn/{product}', [LearnController::class, 'show'])
    ->middleware(['auth', 'verified', 'enrolled'])
    ->name('learn.product');

// Learn sub-pages (all require enrollment in the product)
Route::prefix('learn/{product}')->middleware(['auth', 'verified', 'enrolled'])->scopeBindings()->group(function () {
    Route::get('study-notes', [StudyNotesController::class, 'index'])->name('learn.study-notes.index');
    Route::get('study-notes/{topicSlug}', [StudyNotesController::class, 'show'])->name('learn.study-notes.slug');
    Route::get('lessons', [LessonsController::class, 'index'])->name('learn.lessons.index');
    Route::get('practice-quiz', [ObjectivesController::class, 'index'])->name('learn.objectives.index');
    Route::get('practice-quiz/{objective}', [ObjectivesController::class, 'show'])->where('objective', '[a-z0-9\-]+')->name('learn.objectives.test.show');
    Route::post('practice-quiz/{objective}/start', [ObjectivesController::class, 'start'])->where('objective', '[a-z0-9\-]+')->name('learn.objectives.test.start');
    Route::get('practice-quiz/{objective}/quiz/{assessment}', [ObjectivesController::class, 'quiz'])->where('objective', '[a-z0-9\-]+')->name('learn.objectives.test.quiz');
    Route::post('practice-quiz/{objective}/quiz/{assessment}/answer', [ObjectivesController::class, 'saveAnswer'])->where('objective', '[a-z0-9\-]+')->name('learn.objectives.test.answer');
    Route::post('practice-quiz/{objective}/quiz/{assessment}/pause', [ObjectivesController::class, 'pause'])->where('objective', '[a-z0-9\-]+')->name('learn.objectives.test.pause');
    Route::post('practice-quiz/{objective}/quiz/{assessment}/submit', [ObjectivesController::class, 'submit'])->where('objective', '[a-z0-9\-]+')->name('learn.objectives.test.submit');
    Route::get('practice-quiz/{objective}/review/{assessment}', [ObjectivesController::class, 'review'])->where('objective', '[a-z0-9\-]+')->name('learn.objectives.test.review');
    Route::get('practice-quiz/{objective}/attempts', [ObjectivesController::class, 'attempts'])->where('objective', '[a-z0-9\-]+')->name('learn.objectives.test.attempts');
    Route::get('domains', [DomainsController::class, 'index'])->name('learn.domains.index');
    Route::get('domains/{domain}', [DomainsController::class, 'show'])->where('domain', '[a-z0-9\-]+')->name('learn.domains.test.show');
    Route::post('domains/{domain}/start', [DomainsController::class, 'start'])->where('domain', '[a-z0-9\-]+')->name('learn.domains.test.start');
    Route::get('domains/{domain}/quiz/{assessment}', [DomainsController::class, 'quiz'])->where('domain', '[a-z0-9\-]+')->name('learn.domains.test.quiz');
    Route::post('domains/{domain}/quiz/{assessment}/answer', [DomainsController::class, 'saveAnswer'])->where('domain', '[a-z0-9\-]+')->name('learn.domains.test.answer');
    Route::post('domains/{domain}/quiz/{assessment}/pause', [DomainsController::class, 'pause'])->where('domain', '[a-z0-9\-]+')->name('learn.domains.test.pause');
    Route::post('domains/{domain}/quiz/{assessment}/submit', [DomainsController::class, 'submit'])->where('domain', '[a-z0-9\-]+')->name('learn.domains.test.submit');
    Route::get('domains/{domain}/review/{assessment}', [DomainsController::class, 'review'])->where('domain', '[a-z0-9\-]+')->name('learn.domains.test.review');
    Route::get('domains/{domain}/attempts', [DomainsController::class, 'attempts'])->where('domain', '[a-z0-9\-]+')->name('learn.domains.test.attempts');
    Route::get('exams', [ExamsController::class, 'index'])->name('learn.exams.index');
    Route::get('exams/attempts', [ExamsController::class, 'attempts'])->name('learn.exams.attempts');
    Route::post('exams/{examSetting}/start', [ExamsController::class, 'start'])->name('learn.exams.start');
    Route::get('exams/{assessment}/resume', [ExamsController::class, 'resume'])->whereUuid('assessment')->name('learn.exams.resume.get');
    Route::post('exams/{assessment}/resume', [ExamsController::class, 'resume'])->whereUuid('assessment')->name('learn.exams.resume');
    Route::get('exams/take', [ExamsController::class, 'take'])->name('learn.exams.take');
    Route::post('exams/{assessment}/submit-answer', [ExamsController::class, 'submitAnswer'])
        ->whereUuid('assessment')
        ->middleware('throttle:90,1')
        ->name('exam.submitAnswer');
    Route::post('exams/{assessment}/pause', [ExamsController::class, 'pause'])
        ->whereUuid('assessment')
        ->middleware('throttle:10,1')
        ->name('exam.pause');
    Route::post('exams/{assessment}/end', [ExamsController::class, 'end'])
        ->whereUuid('assessment')
        ->middleware('throttle:10,1')
        ->name('exam.end');
    Route::post('exams/{assessment}/heartbeat', [ExamsController::class, 'heartbeat'])
        ->whereUuid('assessment')
        ->middleware('throttle:30,1')
        ->name('exam.heartbeat');
    Route::get('exams/{exam}/results', [ExamsController::class, 'results'])->whereUuid('exam')->name('learn.exams.results');
    Route::get('exams/{exam}/review', [ExamsController::class, 'review'])->whereUuid('exam')->name('learn.exams.review');
    Route::get('resources', [ResourcesController::class, 'index'])->name('learn.resources.index');
    Route::get('resources/flashcards', [FlashcardsController::class, 'index'])->name('learn.resources.flashcards');
    Route::get('resources/videos', [VideosController::class, 'index'])->name('learn.resources.videos');
    Route::get('study-plan', [StudyPlanController::class, 'index'])->name('learn.study-plan.index');
});

Route::post('/webhooks/razorpay', [WebhookController::class, 'razorpay'])->name('webhooks.razorpay');
Route::post('/webhooks/stripe', [WebhookController::class, 'stripe'])->name('webhooks.stripe');

// JWT Generator, Decoder & Verifier Tool
Route::get('/tools/jwt', function () {
    return Inertia::render('tools/JWT');
})->name('tools.jwt.index');

Route::prefix('tools/jwt')->middleware('throttle:crypto-tools')->group(function () {
    Route::post('/generate', [JWTController::class, 'generateToken'])
        ->name('tools.jwt.generate');
    Route::post('/decode', [JWTController::class, 'decodeToken'])
        ->name('tools.jwt.decode');
    Route::post('/verify', [JWTController::class, 'verifyToken'])
        ->name('tools.jwt.verify');
    Route::post('/generate-keys', [JWTController::class, 'generateRS256Keys'])
        ->name('tools.jwt.generate-keys');
    Route::post('/tamper', [JWTController::class, 'tamperToken'])
        ->name('tools.jwt.tamper');
    Route::post('/algorithm-confusion', [JWTController::class, 'algorithmConfusionAttack'])
        ->name('tools.jwt.algorithm-confusion');
});
require __DIR__.'/settings.php';
require __DIR__.'/auth.php';

// ECC (Elliptic Curve Cryptography) Tool
Route::get('/tools/ecc', function () {
    return Inertia::render('tools/ECC');
})->name('tools.ecc.index');

Route::prefix('tools/ecc')->middleware('throttle:crypto-tools')->group(function () {
    Route::post('/generate-keys', [ECCController::class, 'generateKeys'])
        ->name('tools.ecc.generate-keys');
    Route::post('/sign', [ECCController::class, 'sign'])
        ->name('tools.ecc.sign');
    Route::post('/verify', [ECCController::class, 'verify'])
        ->name('tools.ecc.verify');
    Route::post('/shared-secret', [ECCController::class, 'generateSharedSecret'])
        ->name('tools.ecc.shared-secret');
});

// PGP File Encryption/Decryption Tool
Route::get('/tools/pgp', function () {
    return Inertia::render('tools/PGP');
})->name('tools.pgp.index');

Route::prefix('tools/pgp')->middleware('throttle:crypto-tools')->group(function () {
    Route::post('/generate-key', [PGPController::class, 'generateKey'])
        ->name('tools.pgp.generate-key');
    Route::post('/encrypt', [PGPController::class, 'encrypt'])
        ->name('tools.pgp.encrypt');
    Route::post('/decrypt', [PGPController::class, 'decrypt'])
        ->name('tools.pgp.decrypt');
});
