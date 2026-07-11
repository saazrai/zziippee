# Product Types Implementation Plan

## Context

The `product_types` feature is referenced in seeders (`ProductTypeSeeder.php`, `ProductTypeLinksSeeder.php`) but the core components are missing:
- No migration for `product_types` table
- No migration for `product_product_type` pivot table
- No `ProductType` model
- No `ProductTypeController`
- No admin routes for product types
- No admin UI page

This plan copies the complete implementation from the `academy` project to `zziippee`.

---

## Files to Copy

### 1. Migrations

**From academy:**
- `database/migrations/2024_07_06_201601_create_product_types_table.php`
- `database/migrations/2024_07_06_204758_create_product_product_type_table.php`

**To zziippee:**
- `database/migrations/2026_04_11_000001_create_product_types_table.php`
- `database/migrations/2026_04_11_000002_create_product_product_type_table.php`

### 2. Seeders

**From academy:**
- `database/seeders/ProductTypeSeeder.php`
- `database/seeders/ProductTypeLinksSeeder.php`

**To zziippee:**
- `database/seeders/ProductTypeSeeder.php` (overwrite existing)
- `database/seeders/ProductTypeLinksSeeder.php` (overwrite existing)

### 3. Model

**From academy:**
- `app/Models/ProductType.php`

**To zziippee:**
- `app/Models/ProductType.php`

### 4. Controller

**From academy:**
- `app/Http/Controllers/Admin/ProductTypeController.php`

**To zziippee:**
- `app/Http/Controllers/Admin/ProductTypeController.php`

### 5. Routes

**Add to `routes/admin.php`:**

After the imports (line 22), add:
```php
use App\Http\Controllers\Admin\ProductTypeController;
```

At the end of the file (after line 219), add:
```php
// Product Types Management
Route::prefix('product-types')->name('product-types.')->group(function () {
    Route::get('/', [ProductTypeController::class, 'index'])->name('index');
    Route::post('/', [ProductTypeController::class, 'store'])->name('store');
    Route::put('/{productType}', [ProductTypeController::class, 'update'])->name('update');
    Route::delete('/{productType}', [ProductTypeController::class, 'destroy'])->name('destroy');
    Route::patch('/{productType}/status', [ProductTypeController::class, 'toggleStatus'])->name('status.toggle');
});
```

### 6. Admin UI (Vue)

**From academy:**
- `resources/js/Pages/Admin/ProductTypes.vue`

**To zziippee:**
- `resources/js/Pages/Admin/ProductTypes.vue`

---

## Existing Files to Update

### Update `app/Models/Product.php`

Add the many-to-many relationship:

```php
public function productTypes(): BelongsToMany
{
    return $this->belongsToMany(ProductType::class, 'product_product_type', 'product_id', 'product_type_id');
}
```

---

## Implementation Steps

1. **Copy migrations** (2 files)
2. **Copy seeders** (2 files - will overwrite existing)
3. **Copy ProductType model**
4. **Copy ProductTypeController**
5. **Add routes to admin.php** (import + routes)
6. **Copy ProductTypes.vue**
7. **Update Product.php model** with relationship

---

## Verification

After copying:

1. **Run migrations:**
    ```bash
    php artisan migrate
    ```

2. **Seed the database:**
    ```bash
    php artisan db:seed --class=ProductTypeSeeder
    php artisan db:seed --class=ProductTypeLinksSeeder
    ```

3. **Check routes:**
    ```bash
    php artisan route:list | grep product-types
    ```
   Expected routes:
    - `GET/POST /admin/product-types`
    - `PUT/PATCH /admin/product-types/{productType}`
    - `DELETE /admin/product-types/{productType}`
    - `PATCH /admin/product-types/{productType}/status`

4. **Access admin UI:** Navigate to `/admin/product-types`

5. **Verify model:** Check that `ProductType` extends `BaseModel` and has the `products()` relationship

---

## Notes

- The `ProductType` model extends `BaseModel` (like other models in this project)
- The controller uses Inertia.js for SPA navigation
- The controller requires `manage system settings` permission
- The Vue page supports dark mode via localStorage
- Soft deletes are enabled on the `product_types` table
