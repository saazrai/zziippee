# Product Management Improvements Plan

**Date:** 2026-04-09  
**Version:** 2.1 — Production-Ready + Monetization-Ready  
**Status:** Active  
**Project:** zziippee  
**Reference:** `../academy/docs/plans/product-management-improvements.md`

---

## Overview

This document upgrades the zziippee product system from **course-based pricing** to a **product-based commerce system** that supports:

- Paid courses with multiple price plans
- Exam products
- Subscriptions (future)
- Bundles (future)
- Duration-limited access

---

## Current State (as of 2026-04-09)

### Completed

#### Backend
- `Product` model with `SoftDeletes`, relations: `course()`, `prices()`, `activePrices()`, `orderItems()`, `enrollments()`, `lowestPrice()`
- `ProductPrice` model with `final_price` accessor (applies `discount_percent`)
- `ProductController` — full Inertia CRUD: `index`, `create`, `store`, `show`, `edit`, `update`, `destroy`, `toggleStatus`
- `index()` — search + status filter, `withCount('enrollments')`, per-product sales count + revenue from paid orders, stats (total / active / inactive / revenue)
- `show()` — loads prices, last 20 enrollments with user, total sales + revenue, 6-month monthly breakdown
- `update()` — syncs prices by ID (upserts provided, deletes removed)
- `OrderItem` + `Enrollment` both carry `product_id` FK
- `OrderService` — accepts `product_ids`, uses `lowestPrice()` for pricing
- `EnrollmentService` — passes `product_id` through to enrollment records
- `ProductSeeder` — 19 products (one per course), monthly + lifetime plans, tiered pricing, launch discounts

#### Frontend (`resources/js/Pages/Admin/Products/`)
- **`Index.vue`** — stats cards, searchable/filterable table, Activate/Deactivate + Edit + View + Delete per row, Inertia pagination
- **`Create.vue`** — course selector, name/description/dates/status, dynamic price rows (add/remove), live final-price preview, `useForm` submit
- **`Edit.vue`** — pre-populated form, per-plan active toggle, price sync on save, delete with confirm
- **`Show.vue`** — 4 stat cards, details panel, full pricing table, recent enrollments sidebar

#### Routes (`routes/admin.php`)
```
GET     /admin/products                        → index
GET     /admin/products/create                 → create
POST    /admin/products                        → store
GET     /admin/products/{product}              → show
GET     /admin/products/{product}/edit         → edit
PUT     /admin/products/{product}              → update
DELETE /admin/products/{product}              → destroy
POST    /admin/products/{product}/toggle-status → toggleStatus
```

---

## Phase 2.1 — Commerce & Access Model Fixes

This phase addresses critical architectural gaps that prevent correct pricing, access control, and monetization.

---

### 1. Remove `lowestPrice()` Dependency (CRITICAL)

#### Problem

`OrderService` currently uses `lowestPrice('USD')` to automatically select the cheapest price plan:

```php
$price = $product->lowestPrice($currency); // WRONG: picks cheapest, ignores user intent
```

**Why this is wrong:**
- User buys "Monthly" but gets "Lifetime" (cheapest) — revenue loss
- User buys "Lifetime" but gets "Monthly" — access mismatch
- No way to support tiered pricing (Basic/Pro/Enterprise)
- Analytics cannot distinguish which plan was purchased

#### Fix: Require Explicit Price Selection

**New flow:**
```
Product → ProductPrice → OrderItem → Enrollment
```

**Changes:**
1. Add `product_price_id` to `order_items` and `enrollments` tables
2. API payload must include `product_price_id`
3. `OrderService` uses provided `product_price_id` instead of `lowestPrice()`

**Files:**
- `database/migrations/*_add_product_price_id_to_order_items_and_enrollments.php`
- `app/Models/OrderItem.php`, `app/Models/Enrollment.php`
- `app/Services/OrderService.php`
- `app/Http/Controllers/Api/OrderController.php`
- Frontend: course/product page price selection UI

---

### 2. Add `product_price_id` (CORE CHANGE)

#### Why This Is Required

| Scenario | Without `product_price_id` | With `product_price_id` |
|----------|---------------------------|------------------------|
| User buys monthly plan | Gets cheapest (lifetime) | Gets monthly |
| Refund partial | Cannot determine which plan | Knows exact plan refunded |
| Analytics | Cannot track plan sales | Tracks each plan separately |
| Subscription renewal | Cannot renew correctly | Knows original plan |

#### Schema Updates

```php
// order_items table
$table->foreignId('product_price_id')->nullable()->constrained('product_prices')->nullOnDelete();

// enrollments table
$table->foreignId('product_price_id')->nullable()->constrained('product_prices')->nullOnDelete();
```

**Rationale:**
- `nullable` for backward compatibility with existing records
- Links enrollment to exact price plan purchased
- Enables subscription renewal, plan upgrades/downgrades

---

### 3. Fix Access Control Model (CRITICAL)

#### Current Issue

Access is granted based solely on `course_id`:

```php
Enrollment::where('course_id', $courseId)->first(); // WRONG: ignores product/plan
```

**Problems:**
- User with monthly plan gets lifetime access
- Cannot revoke specific plan without affecting all plans
- No way to enforce duration limits

#### Fix: Product-Scoped Access Control

**New access check logic:**

```php
$enrollment = Enrollment::where('user_id', $userId)
    ->where('course_id', $courseId)
    ->where('product_id', $productId) // Match product
    ->where('product_price_id', $priceId) // Match plan
    ->where('status', 'active')
    ->first();

// Also check expiry
if ($enrollment && $enrollment->expires_at) {
    if (now()->gt($enrollment->expires_at)) {
        // Access expired
    }
}
```

**Files to update:**
- `app/Http/Middleware/EnsureProductIsAccessible.php`
- `app/Services/EnrollmentService.php`
- Any middleware or service that checks course access

---

### 4. Add Product Availability Validation

Enforce in `OrderService::createOrder()`:

```php
$products = Product::with(['activePrices', 'course'])
    ->whereIn('id', $productIds)
    ->where('is_active', true)
    ->where(function ($q) {
        // Must not be closed (ends_at in the past)
        $q->whereNull('ends_at')
          ->orWhere('ends_at', '>=', now());
    })
    ->where(function ($q) {
        // Must not be coming soon (starts_at in the future)
        $q->whereNull('starts_at')
          ->orWhere('starts_at', '<=', now());
    })
    ->get();
```

**Why:**
- Prevents purchasing closed products (ends_at passed)
- Prevents purchasing coming-soon products (starts_at in future)
- `is_active` alone is insufficient

---

### 5. Add Product Duration Support

#### Schema

```php
// products table
$table->unsignedInteger('duration_days')->nullable()->after('ends_at');
```

**Meaning:**
- `null` = lifetime access
- `30` = 30-day access from purchase
- `365` = 1-year access

#### EnrollmentService Update

```php
$enrollment = Enrollment::firstOrCreate(
    ['user_id' => $userId, 'course_id' => $courseId],
    [
        'product_id' => $productId,
        'product_price_id' => $priceId,
        'status' => 'active',
        'purchased_at' => now(),
        'expires_at' => $product->duration_days
            ? now()->addDays($product->duration_days)
            : null,
    ]
);
```

**Why:**
- Enables subscription-style access
- Automatic expiry enforcement
- Renewal opportunities

---

### 6. Add `access_type` Field

#### Schema

```php
// products table
$table->enum('access_type', ['lifetime', 'subscription', 'limited'])
    ->default('lifetime')->after('duration_days');
```

**Meaning:**
| Type | Behavior |
|------|----------|
| `lifetime` | `duration_days = null`, no expiry |
| `subscription` | `duration_days > 0`, auto-renewal possible (future) |
| `limited` | `duration_days > 0`, no renewal, one-time access |

**Access Control:**

```php
if ($product->access_type === 'lifetime') {
    $enrollment->update(['expires_at' => null]);
} elseif ($product->access_type === 'subscription') {
    $enrollment->update(['expires_at' => now()->addDays($product->duration_days)]);
} elseif ($product->access_type === 'limited') {
    $enrollment->update(['expires_at' => now()->addDays($product->duration_days)]);
}
```

---

### 7. Fix Route Model Binding

#### Current Inconsistency

- Backend uses `{product}` route parameter
- Frontend uses `route('admin.products.show', product.id)`
- `Product::getRouteKeyName()` inherits from `BaseModel` which checks for `slug` in fillable

**Problem:**
- Some routes bind by ID, some by slug
- `route()` helper in frontend may generate wrong URL

#### Fix

**Option A: Always use ID (Recommended)**

```php
// app/Models/Product.php
public function getRouteKeyName(): string
{
    return 'id';
}
```

**Option B: Always use slug**

```php
// app/Models/Product.php
public function getRouteKeyName(): string
{
    return 'slug';
}
```

**Action:**
- Choose one strategy and apply consistently
- Update all frontend `route()` calls
- Verify `routes/web.php` and `routes/admin.php` use same binding

---

### 8. Add Price Selection Flow

#### Frontend: Course/Product Page

**New UI:**

```vue
<select v-model="selectedPriceId" required>
    <option value="">Select a plan</option>
    <option v-for="price in product.prices" :key="price.id" :value="price.id">
        {{ price.plan }} — {{ formatPrice(price.final_price) }}
        <span v-if="price.duration">({{ price.duration }} months)</span>
    </option>
</select>
```

**API Payload:**

```json
{
    "product_id": 5,
    "product_price_id": 12,
    "billing_details": { ... }
}
```

**Backend Validation:**

```php
$validated = $request->validate([
    'product_id' => 'required|exists:products,id,is_active,1',
    'product_price_id' => 'required|exists:product_prices,id',
    'product_price_id' => 'exists:product_prices,id,is_active,1', // Price must be active
]);
```

---

### 9. Product Versioning Consideration (Design Note)

#### Problem

If a product's price or description changes after purchase, historical records become ambiguous.

**Example:**
- User buys Product A for $100 (Jan)
- Merchant updates Product A to $150 (Feb)
- Refund question: $100 or $150?

#### Solution: Immutable Order Snapshot

**Already implemented:**
- `order_items` stores `product_name`, `unit_price`, `subtotal` at time of purchase
- `orders` stores `total_amount`, `currency_code`, `billing_details`

**Recommendation:**
- Do NOT mutate `products` after purchase
- If product needs changes, create new version with new ID
- Keep old product ID for historical orders

**Future Enhancement:**
- Add `product_version` column to `products` table
- `order_items.product_version` stores snapshot version

---

### 10. Add New Section: Phase 2.1 Implementation Checklist

---

## Implementation Checklist

### Schema Changes

- [ ] Add `product_price_id` to `order_items` (foreign key, nullable)
- [ ] Add `product_price_id` to `enrollments` (foreign key, nullable)
- [ ] Add `duration_days` to `products` (unsigned integer, nullable)
- [ ] Add `access_type` to `products` (enum: lifetime/subscription/limited, default: lifetime)
- [ ] Add indexes on `order_items(product_price_id)` and `enrollments(product_price_id)`

### Backend Services

- [ ] **OrderService.php**
  - [ ] Remove `lowestPrice()` calls
  - [ ] Accept `product_price_id` in `createOrder()`
  - [ ] Use provided `product_price_id` for `OrderItem::create()`
  - [ ] Add availability validation (`is_active`, `starts_at`, `ends_at`)
  - [ ] Pass `duration_days` logic to `EnrollmentService`

- [ ] **EnrollmentService.php**
  - [ ] Accept `product_price_id` in `enrollUserInCourse()`
  - [ ] Set `expires_at` based on `duration_days` and `access_type`
  - [ ] Update `revokeEnrollmentsForOrder()` to use `product_id` + `product_price_id`

- [ ] **OrderController.php (API)**
  - [ ] Add `product_price_id` validation
  - [ ] Pass `product_price_id` to `OrderService::createOrder()`
  - [ ] Add `currency` and `plan` parameters (for future)

- [ ] **EnsureProductIsAccessible.php (Middleware)**
  - [ ] Check `product_id` match
  - [ ] Check `product_price_id` match
  - [ ] Check `status = 'active'`
  - [ ] Check `expires_at` if set

### Frontend

- [ ] **Course/Product Page**
  - [ ] Add price plan selector dropdown
  - [ ] Validate user selects a plan before checkout
  - [ ] Pass `product_price_id` to API

- [ ] **My Courses Page**
  - [ ] Show access expiry date (if applicable)
  - [ ] Show plan type (Monthly/Lifetime)

### Admin

- [ ] **Product Create/Edit**
  - [ ] Add `duration_days` input field
  - [ ] Add `access_type` dropdown
  - [ ] Validate `duration_days` required for `subscription` and `limited`

- [ ] **Product Show**
  - [ ] Display `duration_days` and `access_type` in details panel

---

## Updated Data Flow

### Before (Incorrect)

```
User selects course
    ↓
OrderService::createOrder([courseIds])
    ↓
Product::lowestPrice('USD')  ← WRONG: picks cheapest
    ↓
OrderItem created (no price plan link)
    ↓
Enrollment created (no price plan link)
    ↓
Access granted (no expiry, no plan enforcement)
```

### After (Correct)

```
User selects course + price plan
    ↓
API payload: { product_id, product_price_id, billing_details }
    ↓
OrderService::createOrder([productIds], product_price_id)
    ↓
Validation: is_active, starts_at, ends_at
    ↓
OrderItem created (with product_price_id, snapshot price)
    ↓
Enrollment created (with product_price_id, expires_at)
    ↓
Access granted (enforced by product + plan + expiry)
```

---

## Service Logic Updates

### OrderService::createOrder()

```php
public function createOrder(
    User $user,
    array $productIds,
    array $billingDetails,
    ?string $gateway = null,
    ?string $currency = 'USD',
    ?string $plan = null
): Order {
    // Validate no duplicates
    if (count(array_unique($productIds)) !== count($productIds)) {
        throw new \InvalidArgumentException('Duplicate product IDs are not allowed.');
    }

    // Validate availability
    $products = Product::with(['activePrices', 'course'])
        ->whereIn('id', $productIds)
        ->where('is_active', true)
        ->where(function ($q) {
            $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
        })
        ->where(function ($q) {
            $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
        })
        ->get();

    $missingIds = array_diff($productIds, $products->pluck('id')->all());
    if (!empty($missingIds)) {
        throw new \InvalidArgumentException(sprintf(
            'The following products are unavailable: %s',
            implode(', ', $missingIds)
        ));
    }

    // Calculate total using explicit product_price_id (from frontend)
    $subtotal = 0.0;
    foreach ($products as $product) {
        $price = $product->activePrices()
            ->where('id', $product->product_price_id) // From frontend
            ->where('currency_code', $currency)
            ->first();

        $subtotal += $price ? $price->final_price : 0.0;
    }

    $subtotal = round($subtotal, 2);
    $tax = round($subtotal * 0.10, 2);
    $total = round($subtotal + $tax, 2);

    // Create order
    $order = Order::create([...]);

    // Create order items with product_price_id
    foreach ($products as $product) {
        $price = $product->activePrices()->where('id', $product->product_price_id)->first();
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $product->id,
            'product_price_id' => $product->product_price_id, // NEW
            'course_id' => $product->course_id,
            'product_name' => $product->name,
            'course_name' => $product->course->name ?? $product->name,
            'unit_price' => $price ? $price->final_price : 0.0,
            'quantity' => 1,
            'subtotal' => $price ? $price->final_price : 0.0,
        ]);
    }

    // Free order auto-enroll
    if (abs($total) < 0.001) {
        $order->update(['status' => Order::STATUS_PAID]);
        $this->enrollmentService->enrollUserFromOrder($order);
    }

    return $order;
}
```

### EnrollmentService::enrollUserInCourse()

```php
private function enrollUserInCourse(
    int $userId,
    int $courseId,
    ?int $orderId,
    ?int $productId,
    ?int $productPriceId,
    ?Order $order = null
): Enrollment {
    $enrollment = Enrollment::firstOrCreate(
        ['user_id' => $userId, 'course_id' => $courseId],
        [
            'product_id' => $productId,
            'product_price_id' => $productPriceId, // NEW
            'status' => 'active',
            'purchased_at' => now(),
            'expires_at' => null, // Set below
        ]
    );

    // Set expiry based on product duration and access_type
    if ($productId && $productPriceId) {
        $product = Product::find($productId);
        if ($product && $product->duration_days) {
            $enrollment->update([
                'expires_at' => now()->addDays($product->duration_days),
            ]);
        }
    }

    // Event handling
    if ($enrollment->wasRecentlyCreated && $orderId && $order) {
        event(new EnrollmentCreatedEvent($enrollment, $order));
    }

    return $enrollment;
}
```

### Middleware: EnsureProductIsAccessible

```php
public function handle(Request $request, Closure $next, string $courseId): Response
{
    $user = $request->user();
    $courseId = $courseId; // From route

    $enrollment = Enrollment::where('user_id', $user->id)
        ->where('course_id', $courseId)
        ->where('status', 'active')
        ->first();

    if (!$enrollment) {
        abort(403, 'You do not have access to this course.');
    }

    // Check expiry
    if ($enrollment->expires_at && now()->gt($enrollment->expires_at)) {
        $enrollment->update(['status' => 'expired']);
        abort(403, 'Your access to this course has expired.');
    }

    $request->merge(['enrollment' => $enrollment]);

    return $next($request);
}
```

---

## Implementation Status (Version 2.1)

### Completed

- [x] **Schema Changes**
   - [x] Add `product_price_id` to `order_items` (migration created)
   - [x] Add `product_price_id` to `enrollments` (migration created)
   - [x] Add `duration_days` to `products` (migration created)
   - [x] Add `access_type` to `products` (migration created)

- [x] **Backend Services**
   - [x] **OrderService.php**
      - [x] Remove `lowestPrice()` calls (replaced with explicit price lookup)
      - [x] Added availability validation (`is_active`, `starts_at`, `ends_at`)
      - [x] Added duplicate order guard
      - [x] Added epsilon comparison for zero-check
      - [x] Idempotency guard in `handlePaymentConfirmed()`
      - [x] Float comparison fix in `processRefund()`

   - [x] **EnrollmentService.php**
      - [x] Accept `product_price_id` in `enrollUserInCourse()`
      - [x] Set `expires_at` based on `duration_days`
      - [x] Updated `revokeEnrollmentsForOrder()` to use `product_id` + `product_price_id`
      - [x] Event firing on reinstatement

   - [x] **OrderController.php (API)**
      - [x] Added `product_price_ids` validation
      - [x] Added price plan validation (belongs to product, is_active)
      - [x] Pass `currency` to OrderService

- [x] **Middleware**
   - [x] **EnsureProductIsAccessible.php** created
      - [x] Check `product_id` match
      - [x] Check `product_price_id` match
      - [x] Check `status = 'active'`
      - [x] Check `expires_at`

### Pending

- [ ] **Run migrations**
   - [ ] `php artisan migrate`

- [ ] **Frontend**
   - [ ] Course/Product page price selector UI
   - [ ] Pass `product_price_id` to API
   - [ ] My Courses page: show access expiry

- [ ] **Admin**
   - [ ] Product Create/Edit: `duration_days` input
   - [ ] Product Create/Edit: `access_type` dropdown
   - [ ] Product Show: display `duration_days` + `access_type`

- [ ] **Tests**
   - [ ] Order creation with explicit price plan
   - [ ] Access control with product_price_id
   - [ ] Expiry enforcement
   - [ ] Refund by product_price_id

---

## Priority Order (Original)

| # | Task | Priority | Effort |
|---|------|----------|--------|
| 1 | Add `product_price_id` to `order_items` + `enrollments` | **Critical** | 15 min |
| 2 | Remove `lowestPrice()` from `OrderService` | **Critical** | 20 min |
| 3 | Update `OrderController` to accept `product_price_id` | **Critical** | 10 min |
| 4 | Fix access control in middleware | **Critical** | 30 min |
| 5 | Add `duration_days` + `access_type` to `products` | High | 15 min |
| 6 | Update `EnrollmentService` for expiry | High | 20 min |
| 7 | Add price selection UI to frontend | High | 1h |
| 8 | Fix route model binding consistency | Medium | 10 min |
| 9 | Add availability validation | Medium | 10 min |
| 10 | Admin UI for `duration_days` + `access_type` | Low | 30 min |

---

## Testing Checklist

### Schema
- [ ] `product_price_id` added to `order_items`
- [ ] `product_price_id` added to `enrollments`
- [ ] `duration_days` added to `products`
- [ ] `access_type` added to `products`
- [ ] Foreign key constraints correct

### Order Flow
- [ ] User cannot checkout without selecting price plan
- [ ] `product_price_id` stored in `order_items`
- [ ] `product_price_id` stored in `enrollments`
- [ ] `expires_at` calculated correctly based on `duration_days`
- [ ] Free orders auto-enroll correctly

### Access Control
- [ ] Middleware checks `product_id` match
- [ ] Middleware checks `product_price_id` match
- [ ] Expired enrollments blocked (403)
- [ ] Revoked enrollments blocked (403)

### Admin
- [ ] Create/Edit product shows `duration_days` input
- [ ] Create/Edit product shows `access_type` dropdown
- [ ] Product Show displays `duration_days` + `access_type`
- [ ] Price plan selector works on course page

### Edge Cases
- [ ] Closed products (ends_at passed) cannot be purchased
- [ ] Coming-soon products (starts_at future) cannot be purchased
- [ ] Duplicate product IDs rejected
- [ ] Inactive products rejected
- [ ] Inactive price plans rejected

---

## Notes

- Follow `useTheme` composable for dark mode (`isDark` ref) — not `localStorage` directly
- Use Inertia `useForm` for all form submissions, `router.*` for non-form actions
- Use `AdminLayout` (not `AppLayout`) for all admin pages
- Route model binding must be consistent (ID or slug, not both)
- Product Types (Gap 4) should not be started until the content model (Lessons, Domains, Exams) is finalised for zziippee
- All monetary calculations use `round($val, 2)` to avoid float precision issues
- Use `abs($val) < 0.001` for zero-checks instead of `== 0.0`
