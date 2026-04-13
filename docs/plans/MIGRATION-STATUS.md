# Product System Migration Status

**Date:** 2026-04-09  
**Version:** 2.1  
**Status:** Ready for Migration

---

## Summary

Upgraded zziippee from **course-based pricing** to **product-based commerce system** with:

- Explicit price plan selection (`product_price_id`)
- Duration-based access (`duration_days`, `access_type`)
- Product-specific access control
- Expiry enforcement

---

## Files Changed

### Migrations (Created)

| File | Purpose |
|------|---------|
| `database/migrations/2026_04_09_120001_add_product_price_id_to_order_items_and_enrollments.php` | Add `product_price_id` FK to `order_items` + `enrollments` |
| `database/migrations/2026_04_09_120002_add_duration_and_access_type_to_products.php` | Add `duration_days` + `access_type` to `products` |

---

### Models (Updated)

| File | Changes |
|------|---------|
| `app/Models/Product.php` | Added `duration_days`, `access_type` to fillable + casts |
| `app/Models/OrderItem.php` | Added `product_price_id` to fillable, added `productPrice()` relation |
| `app/Models/Enrollment.php` | Added `product_price_id` to fillable, added `productPrice()` relation |

---

### Services (Updated)

| File | Changes |
|------|---------|
| `app/Services/OrderService.php` | - Removed `lowestPrice()` dependency<br>- Added availability validation (`is_active`, `starts_at`, `ends_at`)<br>- Added duplicate order guard<br>- Epsilon comparison for zero-check<br>- Idempotency guard in `handlePaymentConfirmed()`<br>- Float comparison fix in `processRefund()` |
| `app/Services/EnrollmentService.php` | - Accept `product_price_id` parameter<br>- Set `expires_at` based on `duration_days`<br>- Updated `revokeEnrollmentsForOrder()` to use `product_id` + `product_price_id`<br>- Event firing on reinstatement |

---

### Controllers (Updated)

| File | Changes |
|------|---------|
| `app/Http/Controllers/Api/OrderController.php` | - Added `product_price_ids` validation<br>- Added price plan validation (belongs to product, is_active)<br>- Pass `currency` to OrderService |

---

### Middleware (Created)

| File | Purpose |
|------|---------|
| `app/Http/Middleware/EnsureProductIsAccessible.php` | Validates user has active enrollment for course with matching `product_id` + `product_price_id`, checks expiry |

---

## Key Changes

### 1. Explicit Price Selection

**Before:**
```php
$price = $product->lowestPrice('USD'); // WRONG: picks cheapest
```

**After:**
```php
// Frontend sends:
{
    "product_ids": [1, 2],
    "product_price_ids": [5, 10]  // Explicit selection
}

// Backend uses:
$price = ProductPrice::find($productPriceId);
```

### 2. Access Control by Product + Price

**Before:**
```php
Enrollment::where('course_id', $courseId)->first(); // WRONG: ignores product
```

**After:**
```php
Enrollment::where('course_id', $courseId)
    ->where('product_id', $productId)
    ->where('product_price_id', $priceId)
    ->where('status', 'active')
    ->first();
```

### 3. Expiry Enforcement

**Before:**
```php
$enrollment->expires_at = null; // Never set
```

**After:**
```php
if ($product->duration_days) {
    $enrollment->expires_at = now()->addDays($product->duration_days);
}
```

---

## Migration Steps

1. **Run migrations:**
   ```bash
   php artisan migrate
   ```

2. **Update frontend:**
   - Add price selector UI to course/product pages
   - Pass `product_price_ids` to API

3. **Update admin:**
   - Add `duration_days` input to product Create/Edit
   - Add `access_type` dropdown to product Create/Edit

4. **Test:**
   - Order creation with explicit price plan
   - Access control with product_price_id
   - Expiry enforcement
   - Refund by product_price_id

---

## Remaining Tasks

- [ ] Run `php artisan migrate`
- [ ] Frontend: Price selector UI
- [ ] Frontend: Pass `product_price_ids` to API
- [ ] Admin: `duration_days` input
- [ ] Admin: `access_type` dropdown
- [ ] Tests: Order flow with price plans
- [ ] Tests: Access control with expiry
