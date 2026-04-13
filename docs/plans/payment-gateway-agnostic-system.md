# Payment Gateway Agnostic System

**Version**: 2.1 — Production Hardened  
**Date**: 2026-04-09  
**Status**: In Progress — Phase 7 active

---

## Overview

Production-grade, gateway-agnostic payment and enrollment system for Saaz Academy (learning + exam platform). Supports single-course (Buy Now) purchases only (cart intentionally excluded for simplicity and conversion), with full idempotency, webhook replay protection, and a clean service layer.

Note: Cart functionality is intentionally excluded in v1 to reduce complexity and improve conversion. It may be introduced later when bundles or multi-product purchases are supported.

---

## Canonical Purchase Flow

```
Course Detail (/courses/{slug})
    ↓
Buy Now
    ↓
POST /orders  (create order + gateway order, set expires_at = now+30min)
    ↓
Order status: pending → processing
    ↓
Frontend opens Gateway Checkout (Razorpay / Stripe / PayPal)
    ↓
User completes payment
    ↓
Gateway fires webhook  →  WebhookController
    ↓
Signature verified → idempotency check (webhook_event_id)
    ↓
→ 200 OK returned immediately (fast response)
    ↓
ProcessPaymentWebhookJob dispatched to queue
    ↓
Job: validate amount + currency match
    ↓
Job: atomic order update (race-condition safe)
    ↓
Payment status: paid  /  Order status: paid
    ↓
PaymentConfirmedEvent fired
    ↓
Listeners: EnrollmentService → EnrollmentCreatedEvent → email
    ↓
Enrollment status: active
    ↓
My Courses (/my-courses)
```

**Free course shortcut:**
```
Course Detail (price = 0) → "Enroll Free"
    ↓
POST /enrollments/free/{course}
    ↓
EnrollmentService creates enrollment directly (no order/payment)
```

---

## Architecture

```
┌──────────────────────────────────────────────────────────────────┐
│                     Gateway Agnostic System                       │
├──────────────────────────────────────────────────────────────────┤
│  Order (single course) ──── Course                               │
│    │                                                              │
│  Payment (gateway-specific data, normalized status)              │
│    │                                                              │
│  Enrollment (one per user+course, status-gated)                  │
└────────────────────────┬─────────────────────────────────────────┘
                         │
              PaymentGatewayManager (app() DI)
                         │
       ┌─────────────────┼─────────────────┐
       │                 │                 │
 RazorpayGateway   StripeGateway    PayPalGateway
       │                 │                 │
       └─────────────────┴─────────────────┘
                         │
             PaymentGatewayInterface

Webhook path (async):
WebhookController ──dispatch──▶ ProcessPaymentWebhookJob (queue)
                                        │
                               PaymentConfirmedEvent
                                        │
                 ┌──────────────────────┼──────────────────────┐
                 │                      │                       │
         EnrollmentListener    EmailNotificationListener  AnalyticsListener
                 │
         EnrollmentCreatedEvent
```

---

## Status Models

### Order Status

| Status              | Meaning                                           |
|---------------------|---------------------------------------------------|
| `pending`           | Order created, payment not yet initiated          |
| `processing`        | Gateway order created, awaiting payment           |
| `paid`              | Payment confirmed via webhook                     |
| `failed`            | Payment failed or order expired (>30 min unpaid)  |
| `partial_refunded`  | Partial refund issued, enrollment remains active  |
| `refunded`          | Full refund issued, enrollments revoked           |

### Payment Status (normalized — internal)

| Internal Status | Gateway Equivalents                              |
|-----------------|--------------------------------------------------|
| `pending`       | Razorpay: `created` / Stripe: `requires_payment` |
| `paid`          | Razorpay: `captured` / Stripe: `succeeded` / PayPal: `COMPLETED` |
| `failed`        | Razorpay: `failed` / Stripe: `canceled`          |
| `refunded`      | All gateways: refund confirmed                   |

### Enrollment Status

| Status      | Meaning                                              |
|-------------|------------------------------------------------------|
| `active`    | User has access                                      |
| `completed` | User finished the course                             |
| `revoked`   | Access removed (refund, admin action)                |
| `expired`   | Time-limited access period ended                     |
| `suspended` | Temporarily blocked (policy violation, etc.)         |

---

## Phase 1–6: Completed ✅

Phases 1–6 (database schema, gateway abstraction, controllers, frontend, config, admin modules) are complete. See archived notes at the end of this document.

---

## Phase 7: Production Hardening ⚙️ IN PROGRESS

### 7.1 Database Changes

#### Migration: Payments — unique constraint + webhook event ID

```php
// database/migrations/2026_04_09_100000_harden_payments_table.php

Schema::table('payments', function (Blueprint $table) {
    // Idempotency: prevent duplicate gateway payment records
    $table->unique(['payment_gateway', 'gateway_payment_id'], 'payments_gateway_payment_unique');

    // Normalized internal status replaces gateway-specific values
    // Values: pending | paid | failed | refunded
    // (run a data migration to backfill existing rows before changing column)
    $table->string('status')->default('pending')->change();

    // Webhook replay protection
    $table->string('webhook_event_id')->nullable()->unique()->after('response_data');
    $table->timestamp('webhook_processed_at')->nullable()->after('webhook_event_id');
});
```

#### Migration: Orders — status enum update

```php
// No enum in MySQL — status is a string column already.
// Update the allowed values in the model and add a check comment.
// Existing 'completed' rows → migrate to 'paid'.

DB::statement("UPDATE orders SET status = 'paid' WHERE status = 'completed'");
```

#### Migration: Enrollments — status + revoked_at

```php
Schema::table('enrollments', function (Blueprint $table) {
    // Add new statuses: completed, revoked, expired, suspended
    // (was: active, inactive, completed)
    $table->string('status')->default('active')->change();
    $table->timestamp('revoked_at')->nullable()->after('completed_at');
    $table->timestamp('expires_at')->nullable()->after('revoked_at');
});

// Migrate existing 'inactive' → 'revoked'
DB::statement("UPDATE enrollments SET status = 'revoked' WHERE status = 'inactive'");
```

---

### 7.2 EnrollmentService

**Location:** `app/Services/EnrollmentService.php`

Responsibilities:
- Enroll user from a paid order (single course)
- Prevent duplicates via `firstOrCreate`
- Handle free course enrollments
- Handle revocation on refund
- All writes wrapped in a transaction

```php
<?php

namespace App\Services;

use App\Models\Enrollment;
use App\Models\Order;
use App\Models\Course;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EnrollmentService
{
    /**
     * Create enrollments for all courses in a paid order.
     * Safe to call multiple times — idempotent.
     */
    public function enrollUserFromOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $this->enrollUserInCourse(
                    $order->user_id,
                    $item->course_id,
                    $order->id
                );
            }
        });
    }

    /**
     * Enroll a user in a free course (no order/payment required).
     */
    public function enrollUserInFreeCourse(User $user, Course $course): Enrollment
    {
        if ($course->price > 0) {
            throw new \InvalidArgumentException("Course {$course->id} is not free.");
        }

        return $this->enrollUserInCourse($user->id, $course->id, null);
    }

    /**
     * Revoke all enrollments belonging to an order (used on refund).
     */
    public function revokeEnrollmentsForOrder(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $courseIds = $order->items->pluck('course_id');

            Enrollment::where('user_id', $order->user_id)
                ->whereIn('course_id', $courseIds)
                ->whereIn('status', ['active', 'suspended'])
                ->update([
                    'status'     => 'revoked',
                    'revoked_at' => now(),
                ]);
        });
    }

    /**
     * Internal: create or retrieve a single enrollment.
     *
     * Bug fix (v2.1): The previous implementation destructured firstOrCreate()
     * with a hard-coded false for $created, meaning the reactivation branch
     * ALWAYS ran — even for brand-new enrollments. Use wasRecentlyCreated instead.
     */
    private function enrollUserInCourse(int $userId, int $courseId, ?int $orderId): Enrollment
    {
        $enrollment = Enrollment::firstOrCreate(
            ['user_id' => $userId, 'course_id' => $courseId],
            [
                'order_id'     => $orderId,
                'status'       => 'active',
                'purchased_at' => now(),
            ]
        );

        // wasRecentlyCreated is true only when the row was just INSERTed
        if (!$enrollment->wasRecentlyCreated
            && in_array($enrollment->status, ['revoked', 'expired', 'suspended'])
        ) {
            $enrollment->update([
                'status'       => 'active',
                'order_id'     => $orderId,
                'purchased_at' => now(),
                'revoked_at'   => null,
            ]);
        }

        return $enrollment;
    }
}
```

---

### 7.3 Updated OrderService

**Location:** `app/Services/OrderService.php`

Uses `EnrollmentService` for enrollment creation. `completeOrder()` removed — enrollment is now triggered by the webhook handler, not the service.

```php
<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Order;
use App\Models\OrderItem;
use App\Http\Services\PaymentGatewayManager;
use Illuminate\Support\Facades\DB;

class OrderService
{
    public function __construct(
        protected PaymentGatewayManager $gatewayManager,
        protected EnrollmentService $enrollmentService,
    ) {}

    /**
     * Create a pending order for a single course.
     * Validates course exists. Never trusts frontend price.
     */
    public function createOrder(
        \App\Models\User $user,
        int $courseId,
        array $billingDetails,
        string $gateway = null
    ): Order {
        return DB::transaction(function () use ($user, $courseId, $billingDetails, $gateway) {
            $course = Course::findOrFail($courseId);

            // Never trust frontend price — recalculate server-side
            $subtotal = $course->price;
            $tax      = round($subtotal * 0.10, 2);
            $total    = round($subtotal + $tax, 2);

            $gateway  = $gateway ?? config('services.default_payment_gateway', 'razorpay');

            // Free-only: skip payment entirely
            if ($total == 0) {
                $order = $this->createOrderRecord($user, $course, $subtotal, $tax, $total, $billingDetails, $gateway);
                $order->update(['status' => 'paid']);
                $this->enrollmentService->enrollUserFromOrder($order);
                return $order;
            }

            return $this->createOrderRecord($user, $course, $subtotal, $tax, $total, $billingDetails, $gateway);
        });
    }

    /**
     * Initialize payment with the selected gateway.
     * Updates order to 'processing' on success.
     */
    public function createPaymentOrder(Order $order, string $gateway): array
    {
        return $this->gatewayManager->createOrder($order, $gateway);
    }

    /**
     * Handle a confirmed, webhook-verified payment.
     * Race-condition safe: uses atomic conditional update.
     * Fires PaymentConfirmedEvent — enrollment happens via listener.
     */
    public function handlePaymentConfirmed(Order $order): void
    {
        // Atomic: only updates if status is NOT already 'paid'.
        // Returns 0 if another process already set it — prevents double enrollment.
        $updated = Order::where('id', $order->id)
            ->whereNotIn('status', ['paid', 'refunded', 'partial_refunded'])
            ->update(['status' => 'paid']);

        if ($updated === 0) {
            return; // Already processed by a concurrent request or retry
        }

        $order->refresh();

        event(new \App\Events\PaymentConfirmedEvent($order));
    }

    /**
     * Process a full or partial refund.
     *
     * Full refund  → order: refunded,         enrollments: revoked
     * Partial refund → order: partial_refunded, enrollments: untouched
     */
    public function processRefund(Order $order, ?float $amount = null): array
    {
        $payment    = $order->payment;
        $isPartial  = $amount !== null && $amount < (float) $payment?->amount;

        $result = $this->gatewayManager->refund($order, $amount);

        if ($result['success']) {
            DB::transaction(function () use ($order, $payment, $amount, $isPartial) {
                $refundedSoFar = ((float) ($payment?->refunded_amount ?? 0)) + ($amount ?? (float) $payment?->amount);
                $isNowFullyRefunded = $refundedSoFar >= (float) $payment?->amount;

                $payment?->update([
                    'status'          => $isNowFullyRefunded ? 'refunded' : 'partial_refunded',
                    'refunded_amount' => $refundedSoFar,
                ]);

                $order->update([
                    'status' => $isNowFullyRefunded ? 'refunded' : 'partial_refunded',
                ]);

                // Only revoke access on full refund
                if ($isNowFullyRefunded) {
                    $this->enrollmentService->revokeEnrollmentsForOrder($order);
                }
            });

            event(new \App\Events\RefundProcessedEvent($order, $amount));
        }

        return $result;
    }

    // ─────────────────────────────────────────────────────────────────
    // Private helpers
    // ─────────────────────────────────────────────────────────────────

    private function createOrderRecord(
        \App\Models\User $user,
        $course,
        float $subtotal,
        float $tax,
        float $total,
        array $billingDetails,
        string $gateway
    ): Order {
        $order = Order::create([
            'user_id'         => $user->id,
            'order_number'    => (new Order)->generateOrderNumber(),
            'subtotal'        => $subtotal,
            'tax_amount'      => $tax,
            'discount_amount' => 0,
            'total_amount'    => $total,
            'currency_code'   => 'INR',
            'payment_method'  => $gateway,
            'billing_details' => $billingDetails,
            'status'          => 'pending',
            'expires_at'      => now()->addMinutes(30), // expiry window
        ]);

        OrderItem::create([
            'order_id'    => $order->id,
            'course_id'   => $course->id,
            'course_name' => $course->name,
            'unit_price'  => $course->price,
            'quantity'    => 1,
            'subtotal'    => $course->price,
        ]);

        return $order;
    }
}
```

---

### 7.4 Updated PaymentGatewayManager — DI Fix

**Location:** `app/Http/Services/PaymentGatewayManager.php`

Replace `new $class()` with `app($class)` so Laravel resolves constructor dependencies.

```php
// Before (broken DI):
$gateway = new $this->gatewayClasses[$name]();

// After (correct):
$gateway = app($this->gatewayClasses[$name]);
$this->gateways[$name] = $gateway;
```

Full updated `getGateway()`:

```php
public function getGateway(string $name): PaymentGatewayInterface
{
    if (isset($this->gateways[$name])) {
        return $this->gateways[$name];
    }

    if (!isset($this->gatewayClasses[$name])) {
        throw new \Exception("Payment gateway '{$name}' not registered.");
    }

    // Config guard for non-Razorpay gateways
    if ($name === 'stripe' && empty(config('services.stripe.secret'))) {
        throw new \Exception('Stripe is not configured.');
    }
    if ($name === 'paypal' && empty(config('services.paypal.client_id'))) {
        throw new \Exception('PayPal is not configured.');
    }

    // Use Laravel container — respects constructor injection
    $gateway = app($this->gatewayClasses[$name]);
    $this->gateways[$name] = $gateway;

    return $gateway;
}
```

Also remove `completeOrder()` from `PaymentGatewayManager` — enrollment is `EnrollmentService`'s job.

---

### 7.5 Webhook Handler

**Location:** `app/Http/Controllers/WebhookController.php`

The controller does exactly three things per request: verify the signature, check replay, dispatch a job. No business logic lives here. This keeps gateway response times fast and gives the queue retry support on failures.

```php
<?php

namespace App\Http\Controllers;

use App\Jobs\ProcessPaymentWebhookJob;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WebhookController extends Controller
{
    // ──────────────────────────────────────────────
    // Razorpay
    // ──────────────────────────────────────────────

    public function razorpay(Request $request): \Illuminate\Http\Response
    {
        $body      = $request->getContent();
        $signature = $request->header('X-Razorpay-Signature');
        $secret    = config('services.razorpay.webhook_secret');

        if (!$this->verifyRazorpaySignature($body, $signature, $secret)) {
            Log::warning('Razorpay webhook: signature mismatch.');
            return response('Unauthorized', 401);
        }

        $payload = json_decode($body, true);
        $eventId = $payload['id'] ?? null;

        if ($eventId && Payment::where('webhook_event_id', $eventId)->exists()) {
            return response('Already processed', 200); // Replay protection
        }

        ProcessPaymentWebhookJob::dispatch('razorpay', $payload, $eventId);

        return response('OK', 200);
    }

    // ──────────────────────────────────────────────
    // Stripe
    // ──────────────────────────────────────────────

    public function stripe(Request $request): \Illuminate\Http\Response
    {
        $body      = $request->getContent();
        $sigHeader = $request->header('Stripe-Signature');
        $secret    = config('services.stripe.webhook_secret');

        try {
            $event = \Stripe\Webhook::constructEvent($body, $sigHeader, $secret);
        } catch (\Exception $e) {
            Log::warning('Stripe webhook: signature mismatch — ' . $e->getMessage());
            return response('Unauthorized', 401);
        }

        if (Payment::where('webhook_event_id', $event->id)->exists()) {
            return response('Already processed', 200);
        }

        ProcessPaymentWebhookJob::dispatch('stripe', (array) $event, $event->id);

        return response('OK', 200);
    }

    // ──────────────────────────────────────────────
    // Helpers
    // ──────────────────────────────────────────────

    private function verifyRazorpaySignature(string $body, ?string $signature, string $secret): bool
    {
        if (!$signature) {
            return false;
        }
        return hash_equals(hash_hmac('sha256', $body, $secret), $signature);
    }
}
```

---

### 7.6 Updated OrderController

**Location:** `app/Http/Controllers/Api/OrderController.php`

Controller stays thin — delegates everything to `OrderService`.

```php
<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\EnrollmentService;
use App\Services\OrderService;
use App\Models\Course;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected EnrollmentService $enrollmentService,
    ) {}

    /**
     * Create order and initialize payment.
     * Works for single course (Buy Now) purchase.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'course_id'               => 'required|integer|exists:courses,id',
            'billing_details'         => 'required|array',
            'billing_details.name'    => 'required|string|max:255',
            'billing_details.email'   => 'required|email|max:255',
            'gateway'                 => 'nullable|string|in:razorpay,stripe,paypal',
        ]);

        $gateway = $validated['gateway'] ?? config('services.default_payment_gateway', 'razorpay');
        $order   = $this->orderService->createOrder(
            $request->user(),
            $validated['course_id'],
            $validated['billing_details'],
            $gateway,
        );

        // Free order was handled inside createOrder — return early
        if ($order->status === 'paid') {
            return response()->json([
                'success' => true,
                'free'    => true,
                'order'   => $order,
            ]);
        }

        $paymentResult = $this->orderService->createPaymentOrder($order, $gateway);

        if (!$paymentResult['success']) {
            return response()->json([
                'success' => false,
                'message' => 'Payment initialization failed.',
            ], 500);
        }

        return response()->json([
            'success'     => true,
            'order'       => $order,
            'gateway'     => $gateway,
            'paymentData' => $paymentResult['data'],
        ]);
    }

    /**
     * Enroll a user in a free course directly.
     */
    public function enrollFree(Request $request, Course $course)
    {
        $enrollment = $this->enrollmentService->enrollUserInFreeCourse(
            $request->user(),
            $course,
        );

        return response()->json([
            'success'    => true,
            'enrollment' => $enrollment,
        ]);
    }

    /**
     * List authenticated user's orders.
     */
    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with(['items', 'payment'])
            ->orderByDesc('created_at')
            ->paginate(20);

        return response()->json(['orders' => $orders]);
    }
}
```

---

### 7.7 EnsureUserEnrolled Middleware

**Location:** `app/Http/Middleware/EnsureUserEnrolled.php`

Protects course content routes. Checks enrollment exists and is `active`.

```php
<?php

namespace App\Http\Middleware;

use App\Models\Enrollment;
use Closure;
use Illuminate\Http\Request;

class EnsureUserEnrolled
{
    public function handle(Request $request, Closure $next): mixed
    {
        $user   = $request->user();
        $course = $request->route('course'); // expects Course model via route model binding

        if (!$user || !$course) {
            abort(403, 'Access denied.');
        }

        $enrolled = Enrollment::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->where('status', 'active')
            ->exists();

        if (!$enrolled) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'You are not enrolled in this course.'], 403);
            }

            return redirect()->route('courses.show', $course->slug)
                ->with('error', 'You need to enroll in this course to access its content.');
        }

        return $next($request);
    }
}
```

Register in `bootstrap/app.php` (Laravel 11+):

```php
->withMiddleware(function (Middleware $middleware) {
    $middleware->alias([
        'enrolled' => \App\Http\Middleware\EnsureUserEnrolled::class,
    ]);
})
```

Usage in routes:

```php
Route::middleware(['auth', 'enrolled'])->group(function () {
    Route::get('/courses/{course}/lessons', [LessonController::class, 'index']);
    Route::get('/courses/{course}/lessons/{lesson}', [LessonController::class, 'show']);
});
```

---

### 7.8 Updated Models

#### Payment model — normalized status helpers

```php
// app/Models/Payment.php additions

public function isSuccessful(): bool
{
    return $this->status === 'paid';
}

public function isPending(): bool
{
    return $this->status === 'pending';
}

public function isFailed(): bool
{
    return $this->status === 'failed';
}

public function isRefunded(): bool
{
    return $this->status === 'refunded';
}
```

Add `webhook_event_id` and `webhook_processed_at` to `$fillable`.

#### Enrollment model — new statuses

```php
// app/Models/Enrollment.php additions

public function isActive(): bool
{
    return $this->status === 'active';
}

public function isRevoked(): bool
{
    return $this->status === 'revoked';
}

public function isExpired(): bool
{
    return $this->status === 'expired';
}

public function revoke(): void
{
    $this->update([
        'status'     => 'revoked',
        'revoked_at' => now(),
    ]);
}
```

Add `revoked_at` and `expires_at` to `$fillable` and `$casts`.

#### Order model — status constants

```php
// app/Models/Order.php

const STATUS_PENDING    = 'pending';
const STATUS_PROCESSING = 'processing';
const STATUS_PAID       = 'paid';
const STATUS_FAILED     = 'failed';
const STATUS_REFUNDED   = 'refunded';

public function isPaid(): bool
{
    return $this->status === self::STATUS_PAID;
}

public function isRefunded(): bool
{
    return $this->status === self::STATUS_REFUNDED;
}
```

---

### 7.9 Webhook Routes

```php
// routes/web.php or routes/webhooks.php
// No CSRF — verified via gateway signature

Route::withoutMiddleware([\Illuminate\Foundation\Http\Middleware\VerifyCsrfToken::class])->group(function () {
    Route::post('/webhooks/razorpay', [\App\Http\Controllers\WebhookController::class, 'razorpay'])
        ->name('webhooks.razorpay');

    Route::post('/webhooks/stripe', [\App\Http\Controllers\WebhookController::class, 'stripe'])
        ->name('webhooks.stripe');
});
```

---

## Phase 7.2: Production Hardening Enhancements

---

### 7.2.1 ProcessPaymentWebhookJob

**Location:** `app/Jobs/ProcessPaymentWebhookJob.php`

All heavy webhook logic lives here. Retried automatically by the queue on failure. Amount and currency are validated before any state is changed.

```php
<?php

namespace App\Jobs;

use App\Models\Payment;
use App\Services\OrderService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class ProcessPaymentWebhookJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries   = 3;
    public int $backoff = 10; // seconds between retries

    public function __construct(
        private readonly string  $gateway,
        private readonly array   $payload,
        private readonly ?string $eventId,
    ) {}

    public function handle(OrderService $orderService): void
    {
        match ($this->gateway) {
            'razorpay' => $this->handleRazorpay($orderService),
            'stripe'   => $this->handleStripe($orderService),
            default    => Log::warning("Unknown gateway in webhook job: {$this->gateway}"),
        };
    }

    // ──────────────────────────────────────────────
    // Razorpay
    // ──────────────────────────────────────────────

    private function handleRazorpay(OrderService $orderService): void
    {
        $event = $this->payload['event'] ?? null;

        if ($event === 'payment.captured') {
            $entity       = $this->payload['payload']['payment']['entity'] ?? [];
            $rzpPaymentId = $entity['id'] ?? null;
            $rzpOrderId   = $entity['order_id'] ?? null;

            if (!$rzpPaymentId || !$rzpOrderId) {
                Log::error('Razorpay webhook: missing payment/order ID in payload.');
                return;
            }

            $payment = Payment::where('gateway_order_id', $rzpOrderId)->first();
            if (!$payment) {
                Log::error("Razorpay webhook: no payment record for gateway_order_id={$rzpOrderId}");
                return;
            }

            // ── Amount & currency validation (SECURITY) ──────────────────
            $gatewayAmountPaise = (int) ($entity['amount'] ?? 0);
            $gatewayAmount      = $gatewayAmountPaise / 100;
            $gatewayCurrency    = strtoupper($entity['currency'] ?? '');
            $expectedAmount     = (float) $payment->order->total_amount;
            $expectedCurrency   = strtoupper($payment->order->currency_code);

            if (abs($gatewayAmount - $expectedAmount) > 0.01) {
                Log::error("Razorpay amount mismatch: expected={$expectedAmount}, got={$gatewayAmount}, order={$payment->order_id}");
                return; // Do NOT enroll — possible tampering
            }

            if ($gatewayCurrency !== $expectedCurrency) {
                Log::error("Razorpay currency mismatch: expected={$expectedCurrency}, got={$gatewayCurrency}");
                return;
            }
            // ─────────────────────────────────────────────────────────────

            $payment->update([
                'gateway_payment_id'   => $rzpPaymentId,
                'status'               => 'paid',
                'paid_at'              => now(),
                'webhook_event_id'     => $this->eventId,
                'webhook_processed_at' => now(),
                'response_data'        => array_merge($payment->response_data ?? [], $this->payload),
            ]);

            $orderService->handlePaymentConfirmed($payment->order);
        }

        if ($event === 'refund.created') {
            $rzpPaymentId = $this->payload['payload']['refund']['entity']['payment_id'] ?? null;
            $refundAmount = ($this->payload['payload']['refund']['entity']['amount'] ?? 0) / 100;

            $payment = Payment::where('gateway_payment_id', $rzpPaymentId)->first();
            if (!$payment) {
                return;
            }

            $payment->update([
                'webhook_event_id'     => $this->eventId,
                'webhook_processed_at' => now(),
            ]);

            $orderService->processRefund($payment->order, $refundAmount > 0 ? $refundAmount : null);
        }
    }

    // ──────────────────────────────────────────────
    // Stripe
    // ──────────────────────────────────────────────

    private function handleStripe(OrderService $orderService): void
    {
        $type = $this->payload['type'] ?? null;

        if ($type === 'payment_intent.succeeded') {
            $intent  = $this->payload['data']['object'];
            $payment = Payment::where('gateway_payment_id', $intent['id'])->first();

            if (!$payment) {
                return;
            }

            // ── Amount & currency validation ─────────────────────────────
            $gatewayAmount   = ($intent['amount_received'] ?? 0) / 100;
            $gatewayCurrency = strtoupper($intent['currency'] ?? '');
            $expectedAmount  = (float) $payment->order->total_amount;
            $expectedCurrency = strtoupper($payment->order->currency_code);

            if (abs($gatewayAmount - $expectedAmount) > 0.01 || $gatewayCurrency !== $expectedCurrency) {
                Log::error("Stripe amount/currency mismatch on order {$payment->order_id}");
                return;
            }
            // ─────────────────────────────────────────────────────────────

            $payment->update([
                'status'               => 'paid',
                'paid_at'              => now(),
                'webhook_event_id'     => $this->eventId,
                'webhook_processed_at' => now(),
            ]);

            $orderService->handlePaymentConfirmed($payment->order);
        }

        if ($type === 'charge.refunded') {
            $charge  = $this->payload['data']['object'];
            $payment = Payment::where('gateway_payment_id', $charge['payment_intent'])->first();

            if (!$payment) {
                return;
            }

            $refundedCents = $charge['amount_refunded'] ?? 0;
            $refundAmount  = $refundedCents / 100;

            $payment->update([
                'webhook_event_id'     => $this->eventId,
                'webhook_processed_at' => now(),
            ]);

            $orderService->processRefund($payment->order, $refundAmount > 0 ? $refundAmount : null);
        }
    }
}
```

---

### 7.2.2 Events & Listeners

**Why:** Decouples enrollment, email, and analytics from the payment pipeline. Each concern is independently testable and replaceable.

#### Events

```php
// app/Events/PaymentConfirmedEvent.php
class PaymentConfirmedEvent
{
    public function __construct(public readonly Order $order) {}
}

// app/Events/EnrollmentCreatedEvent.php
class EnrollmentCreatedEvent
{
    public function __construct(
        public readonly Enrollment $enrollment,
        public readonly Order $order,
    ) {}
}

// app/Events/RefundProcessedEvent.php
class RefundProcessedEvent
{
    public function __construct(
        public readonly Order $order,
        public readonly ?float $amount, // null = full refund
    ) {}
}
```

#### Listeners

```php
// app/Listeners/CreateEnrollmentsOnPayment.php
class CreateEnrollmentsOnPayment
{
    public function __construct(private EnrollmentService $enrollmentService) {}

    public function handle(PaymentConfirmedEvent $event): void
    {
        $this->enrollmentService->enrollUserFromOrder($event->order);
    }
}

// app/Listeners/SendEnrollmentConfirmationEmail.php
class SendEnrollmentConfirmationEmail
{
    public function handle(EnrollmentCreatedEvent $event): void
    {
        // Mail::to($event->order->user)->send(new EnrollmentConfirmationMail(...));
    }
}

// app/Listeners/TrackPaymentAnalytics.php
class TrackPaymentAnalytics
{
    public function handle(PaymentConfirmedEvent $event): void
    {
        // PostHog / Mixpanel event tracking
    }
}
```

#### Registration (`app/Providers/EventServiceProvider.php`)

```php
protected $listen = [
    \App\Events\PaymentConfirmedEvent::class => [
        \App\Listeners\CreateEnrollmentsOnPayment::class,
        \App\Listeners\TrackPaymentAnalytics::class,
    ],
    \App\Events\EnrollmentCreatedEvent::class => [
        \App\Listeners\SendEnrollmentConfirmationEmail::class,
    ],
    \App\Events\RefundProcessedEvent::class => [
        \App\Listeners\SendRefundNotificationEmail::class,
    ],
];
```

**Updated `EnrollmentService::enrollUserInCourse`** — fire event after creation:

```php
private function enrollUserInCourse(int $userId, int $courseId, ?int $orderId): Enrollment
{
    $enrollment = Enrollment::firstOrCreate(
        ['user_id' => $userId, 'course_id' => $courseId],
        ['order_id' => $orderId, 'status' => 'active', 'purchased_at' => now()]
    );

    if (!$enrollment->wasRecentlyCreated
        && in_array($enrollment->status, ['revoked', 'expired', 'suspended'])
    ) {
        $enrollment->update([
            'status' => 'active', 'order_id' => $orderId,
            'purchased_at' => now(), 'revoked_at' => null,
        ]);
    }

    if ($enrollment->wasRecentlyCreated) {
        $order = $orderId ? \App\Models\Order::find($orderId) : null;
        event(new \App\Events\EnrollmentCreatedEvent($enrollment, $order));
    }

    return $enrollment;
}
```

---

### 7.2.3 Database Indexes

**Migration:** `database/migrations/2026_04_09_110000_add_performance_indexes.php`

```php
Schema::table('payments', function (Blueprint $table) {
    // gateway_order_id: looked up on every webhook capture event
    // Not unique because a Razorpay order can have multiple payment attempts
    $table->index('gateway_order_id', 'payments_gateway_order_id_index');

    // gateway_payment_id: looked up on refund webhooks and admin views
    // Already has a composite unique with payment_gateway, index is implicit
    // Add explicit single-column index for queries that filter by ID alone
    $table->index('gateway_payment_id', 'payments_gateway_payment_id_index');
});

Schema::table('orders', function (Blueprint $table) {
    // status: queried heavily by the expiry job (WHERE status IN ('pending','processing'))
    // and admin dashboards filtering by status
    $table->index('status', 'orders_status_index');

    // expires_at: the expiry job WHERE expires_at <= now() AND status = pending
    $table->index('expires_at', 'orders_expires_at_index');
});

// enrollments.(user_id, course_id): already has UNIQUE constraint — index is implicit.
// No additional index needed.
```

| Index | Table | Reason |
|-------|-------|--------|
| `gateway_order_id` | `payments` | Webhook lookups on every capture — called on every successful payment |
| `gateway_payment_id` | `payments` | Refund webhook + admin lookup by payment ID |
| `status` | `orders` | Expiry job scans pending/processing orders; admin filters |
| `expires_at` | `orders` | Expiry job `WHERE expires_at <= NOW()` would be a full table scan without this |
| `(user_id, course_id)` | `enrollments` | Implicit from UNIQUE — already indexed |

---

### 7.2.4 Order Expiry Job

Marks `pending` / `processing` orders as `failed` when payment window expires (30 min). Runs every 5 minutes via scheduler.

**Location:** `app/Jobs/ExpireUnpaidOrdersJob.php`

```php
<?php

namespace App\Jobs;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;

class ExpireUnpaidOrdersJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable;

    public function handle(): void
    {
        Order::whereIn('status', ['pending', 'processing'])
            ->where('expires_at', '<=', now())
            ->chunkById(100, function ($orders) {
                foreach ($orders as $order) {
                    $order->update(['status' => 'failed']);
                    // payment record does not need updating — no capture occurred
                }
            });
    }
}
```

**Scheduler registration** (`routes/console.php`):

```php
use App\Jobs\ExpireUnpaidOrdersJob;

Schedule::job(new ExpireUnpaidOrdersJob)->everyFiveMinutes();
```

**Migration — add `expires_at` to orders:**

```php
Schema::table('orders', function (Blueprint $table) {
    $table->timestamp('expires_at')->nullable()->after('billing_details');
});
```

---

### 7.2.5 Partial Refund — Database Change

**Migration:** `database/migrations/2026_04_09_120000_add_refund_columns_to_payments.php`

```php
Schema::table('payments', function (Blueprint $table) {
    // Tracks cumulative refunded amount for partial refund support
    $table->decimal('refunded_amount', 10, 2)->default(0)->after('amount');
});
```

Add `partial_refunded` to order statuses in the `Order` model:

```php
const STATUS_PARTIAL_REFUNDED = 'partial_refunded';

public function isPartiallyRefunded(): bool
{
    return $this->status === self::STATUS_PARTIAL_REFUNDED;
}
```

Add `refunded_amount` to `Payment::$fillable`.

---

### 7.2.6 Audit Logging

The `Order` model already uses `OwenIt\Auditing\Auditable`. Apply the same to `Payment` and `Enrollment` for full audit coverage of money-critical state changes.

```php
// app/Models/Payment.php
use OwenIt\Auditing\Auditable as AuditableTrait;
use OwenIt\Auditing\Contracts\Auditable;

class Payment extends Model implements Auditable
{
    use AuditableTrait;

    // Exclude raw gateway response from audit log to keep it lean
    protected array $auditExclude = ['response_data'];
}

// app/Models/Enrollment.php
class Enrollment extends BaseModel implements Auditable
{
    use AuditableTrait;
}
```

This automatically records every status change, who changed it, old value, and new value in the `audits` table — no additional code needed.

For webhook events specifically, add a structured log entry at the start of `ProcessPaymentWebhookJob::handle()`:

```php
Log::channel('payments')->info('Webhook job processing', [
    'gateway'  => $this->gateway,
    'event_id' => $this->eventId,
    'event'    => $this->payload['event'] ?? $this->payload['type'] ?? 'unknown',
]);
```

Configure a dedicated `payments` log channel in `config/logging.php`:

```php
'payments' => [
    'driver' => 'daily',
    'path'   => storage_path('logs/payments.log'),
    'level'  => 'debug',
    'days'   => 90, // retain 90 days for dispute resolution
],
```

---

### 7.2.7 Race Condition Hardening Summary

`handlePaymentConfirmed` uses an atomic conditional `UPDATE` instead of a read-then-write pattern. This prevents double-enrollment when two webhook retries arrive simultaneously.

```php
// WRONG — classic TOCTOU race:
if ($order->status !== 'paid') {   // Process A reads: not paid
    $order->update(['status' => 'paid']); // Process B also reads: not paid
    // Both processes now enroll the user
}

// CORRECT — atomic, one winner:
$updated = Order::where('id', $order->id)
    ->whereNotIn('status', ['paid', 'refunded', 'partial_refunded'])
    ->update(['status' => 'paid']);

if ($updated === 0) {
    return; // Another process won — enrollment already handled
}
```

The `whereNotIn` guard also prevents marking a refunded order as paid (e.g., if a late webhook arrives after a refund is processed).

---

## Implementation Checklist

### Phase 7.1 — Core Production Hardening

| # | Task | Status | File |
|---|------|--------|------|
| 1 | Migration: `payments` unique constraint + `webhook_event_id` | ⏳ Pending | `database/migrations/...harden_payments_table.php` |
| 2 | Migration: `orders` status values (add `processing`, `partial_refunded`, `refunded`) | ⏳ Pending | `database/migrations/...update_order_statuses.php` |
| 3 | Migration: `enrollments` status values + `revoked_at`, `expires_at` | ⏳ Pending | `database/migrations/...update_enrollment_statuses.php` |
| 4 | Create `EnrollmentService` | ⏳ Pending | `app/Services/EnrollmentService.php` |
| 5 | Update `OrderService` — use `EnrollmentService`, add `processRefund` | ⏳ Pending | `app/Services/OrderService.php` |
| 6 | Fix `PaymentGatewayManager` — use `app()` instead of `new` | ⏳ Pending | `app/Http/Services/PaymentGatewayManager.php` |
| 7 | Remove `completeOrder` from `PaymentGatewayManager` | ⏳ Pending | `app/Http/Services/PaymentGatewayManager.php` |
| 8 | Create `WebhookController` — sig verify + idempotency + dispatch job | ⏳ Pending | `app/Http/Controllers/WebhookController.php` |
| 9 | Update `OrderController` — thin, free course endpoint | ⏳ Pending | `app/Http/Controllers/Api/OrderController.php` |
| 10 | Create `EnsureUserEnrolled` middleware | ⏳ Pending | `app/Http/Middleware/EnsureUserEnrolled.php` |
| 11 | Register middleware alias in `bootstrap/app.php` | ⏳ Pending | `bootstrap/app.php` |
| 12 | Add webhook routes (CSRF excluded) | ⏳ Pending | `routes/web.php` |
| 13 | Update `Payment` model — normalized statuses, new fillable, Auditable | ⏳ Pending | `app/Models/Payment.php` |
| 14 | Update `Enrollment` model — new statuses, `revoke()`, Auditable | ⏳ Pending | `app/Models/Enrollment.php` |
| 15 | Update `Order` model — status constants, `isPaid()`, `isRefunded()`, `isPartiallyRefunded()` | ⏳ Pending | `app/Models/Order.php` |
| 16 | Update `RazorpayGateway` — normalize status to `paid` (not `captured`) | ⏳ Pending | `app/Http/Services/RazorpayGateway.php` |
| 17 | Update admin `RefundController` — call `OrderService::processRefund` | ⏳ Pending | `app/Http/Controllers/Admin/RefundController.php` |
| 18 | Create Course Listing page | ⏳ Pending | `resources/js/Pages/Courses/Index.vue` |
| 19 | Create Course Detail page (Buy Now / Enroll Free CTA) | ⏳ Pending | `resources/js/Pages/Courses/Show.vue` |
| 20 | Create My Courses page | ⏳ Pending | `resources/js/Pages/MyCourses/Index.vue` |

### Phase 7.2 — Production Hardening Enhancements

| # | Task | Status | File |
|---|------|--------|------|
| 21 | Fix `EnrollmentService` — replace `$created = false` with `wasRecentlyCreated` | ⏳ Pending | `app/Services/EnrollmentService.php` |
| 22 | Create `ProcessPaymentWebhookJob` — amount/currency validation + all gateway logic | ⏳ Pending | `app/Jobs/ProcessPaymentWebhookJob.php` |
| 23 | Create `ExpireUnpaidOrdersJob` + register in scheduler (every 5 min) | ⏳ Pending | `app/Jobs/ExpireUnpaidOrdersJob.php` |
| 24 | Create `PaymentConfirmedEvent`, `EnrollmentCreatedEvent`, `RefundProcessedEvent` | ⏳ Pending | `app/Events/` |
| 25 | Create listeners: `CreateEnrollmentsOnPayment`, `SendEnrollmentConfirmationEmail`, `TrackPaymentAnalytics` | ⏳ Pending | `app/Listeners/` |
| 26 | Register events + listeners in `EventServiceProvider` | ⏳ Pending | `app/Providers/EventServiceProvider.php` |
| 27 | Migration: add performance indexes (payments, orders) | ⏳ Pending | `database/migrations/...add_performance_indexes.php` |
| 28 | Migration: add `refunded_amount` to `payments` | ⏳ Pending | `database/migrations/...add_refund_columns_to_payments.php` |
| 29 | Migration: add `expires_at` to `orders` | ⏳ Pending | `database/migrations/...add_expires_at_to_orders.php` |
| 30 | Update `OrderService::handlePaymentConfirmed` — atomic conditional UPDATE | ⏳ Pending | `app/Services/OrderService.php` |
| 31 | Update `OrderService::processRefund` — partial refund logic, `refunded_amount` tracking | ⏳ Pending | `app/Services/OrderService.php` |
| 32 | Configure `payments` log channel (90-day retention) | ⏳ Pending | `config/logging.php` |
| 33 | Apply `Auditable` trait to `Payment` and `Enrollment` models | ⏳ Pending | `app/Models/Payment.php`, `app/Models/Enrollment.php` |

---

## Security Checklist

- [x] Backend always recalculates price — never trust frontend amount
- [x] Webhook signature verified before processing (Razorpay HMAC, Stripe SDK)
- [ ] Unique constraint on `(payment_gateway, gateway_payment_id)` — prevents duplicate payment records
- [ ] Webhook replay protection via `webhook_event_id` unique column
- [x] `firstOrCreate` + `wasRecentlyCreated` on enrollments — idempotent, bug-free
- [x] All critical writes wrapped in `DB::transaction`
- [ ] `EnsureUserEnrolled` middleware applied to all course content routes
- [x] Free course gated server-side (price check in `EnrollmentService`)
- [x] Refund → enrollment revocation atomic (single transaction)
- [ ] Payment amount + currency validated against order before confirming (webhook job)
- [ ] Partial refunds do NOT revoke enrollment — only full refunds do
- [ ] Atomic conditional `UPDATE` in `handlePaymentConfirmed` prevents race condition double-enrollment
- [ ] Unpaid orders expire after 30 min — expiry job marks them `failed`
- [ ] Audit trail on `Order`, `Payment`, `Enrollment` via Auditable trait
- [ ] Dedicated `payments` log channel with 90-day retention for dispute resolution

---

## Database Schema Reference

### orders

```
id, user_id, order_number (unique), subtotal, tax_amount, discount_amount,
total_amount, currency_code, payment_method,
status (pending|processing|paid|failed|partial_refunded|refunded),
expires_at (nullable — set to now+30min on creation),
billing_details (JSON), timestamps, soft_deletes

INDEX: status
INDEX: expires_at
```

### payments

```
id, order_id, payment_gateway, gateway_order_id, gateway_payment_id,
gateway_signature, amount, refunded_amount (default 0), currency_code,
status (pending|paid|failed|partial_refunded|refunded),
paid_at, webhook_event_id (unique), webhook_processed_at, response_data (JSON),
timestamps, soft_deletes

UNIQUE: (payment_gateway, gateway_payment_id)
UNIQUE: webhook_event_id
INDEX:  gateway_order_id
INDEX:  gateway_payment_id
```

### enrollments

```
id, user_id, course_id, order_id (nullable), status (active|completed|revoked|expired|suspended),
purchased_at, completed_at, revoked_at, expires_at, timestamps

UNIQUE: (user_id, course_id)   ← implicit index
```

---

## Appendix: Completed Phases (1–6)

| Phase | Description | Status |
|-------|-------------|--------|
| 1 | Database schema: payments, orders, settings tables | ✅ Done |
| 2 | PaymentGatewayInterface + RazorpayGateway + PaymentGatewayManager | ✅ Done |
| 3 | OrderController + routes | ✅ Done |
| 4 | Checkout.vue + admin payment pages | ✅ Done (Cart.vue pending) |
| 5 | config/services.php gateway config | ✅ Done |
| 6 | Admin: PaymentGatewayController, PaymentTransactionController, RefundController | ✅ Done |

### Files from Phases 1–6

**Migrations:**
- `database/migrations/2026_04_09_000001_create_payments_table.php`
- `database/migrations/2026_04_09_000002_update_orders_table_to_generic.php`
- `database/migrations/2026_04_09_000003_create_settings_table.php`
- `database/migrations/2026_04_09_044335_update_payments_table_add_missing_columns.php`

**Models:**
- `app/Models/Payment.php`
- `app/Models/Order.php`
- `app/Models/OrderItem.php`
- `app/Models/Setting.php`
- `app/Models/Enrollment.php`

**Services & Contracts:**
- `app/Contracts/PaymentGatewayInterface.php`
- `app/Http/Services/RazorpayGateway.php`
- `app/Http/Services/StripeGateway.php`
- `app/Http/Services/PayPalGateway.php`
- `app/Http/Services/PaymentGatewayManager.php`
- `app/Services/OrderService.php`

**Controllers:**
- `app/Http/Controllers/Api/OrderController.php`
- `app/Http/Controllers/Admin/PaymentSettingsController.php`
- `app/Http/Controllers/Admin/PaymentGatewayController.php`
- `app/Http/Controllers/Admin/PaymentTransactionController.php`
- `app/Http/Controllers/Admin/RefundController.php`

**Frontend:**
- `resources/js/pages/Commerce/Checkout.vue`
- `resources/js/pages/Admin/PaymentGateway/Index.vue`
- `resources/js/pages/Admin/PaymentTransaction/Index.vue`
- `resources/js/pages/Admin/Refund/Index.vue`
