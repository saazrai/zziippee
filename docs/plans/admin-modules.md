# Admin Modules Plan

## Overview

This document outlines the implementation plan for Admin modules to manage **Products**, **Product Pricings**, **Orders**, and **Enrollments** in the zziippee learning platform.

---

## Current State Analysis

### ✅ What Already Exists

**Backend (Laravel):**
- **Models**: `Product`, `ProductPrice`, `Order`, `OrderItem`, `Enrollment`, `Payment` (all complete with relationships)
- **Migrations**: All database tables created and migrated
- **ProductController**: Full CRUD with stats, sales analytics, price management
- **AdminOrderController**: Basic index/show/updateStatus
- **Services**: `OrderService`, `EnrollmentService` with business logic
- **Routes**: Admin routes defined in `routes/admin.php`

**Frontend (Vue 3 + Inertia + Shadcn UI):**
- **AdminLayout**: Complete with dark mode, sidebar navigation
- **Products Pages**: Index, Create, Edit, Show (all complete)
- **Orders Pages**: Basic Index and Show (using wrong layout - `AppLayout` instead of `AdminLayout`)
- **UI Components**: Full Shadcn UI library with forms, dialogs, tables

### ❌ What Needs to Be Built

**Critical Missing Components:**
1. **`EnrollmentController`** - Referenced in routes but file doesn't exist
2. **Admin Enrollments Pages** - No Index or Show pages exist
3. **Order pages layout fix** - Use `AdminLayout` instead of `AppLayout`

**Enhancements Needed:**
1. Product forms missing `duration_days` and `access_type` fields
2. API resource classes (currently using inline responses)
3. Enhanced order filtering and export functionality
4. Enrollment status management (revoke, reactivate)

---

## Module Specifications

### 1. Products Module

**Status**: ✅ Mostly Complete

**Existing Features:**
- Full CRUD operations
- Product listing with stats (total sales, revenue, enrollments)
- Product detail page with analytics (6-month revenue breakdown)
- Dynamic pricing management (create/edit multiple price plans)
- Status toggle (active/inactive)
- Search and filter

**Missing Features:**
- Add `duration_days` field to Create/Edit forms
- Add `access_type` field to Create/Edit forms
- Display `duration_days` and `access_type` on Show page

**Backend Routes:**
```php
Route::prefix('products')->name('products.')->group(function () {
    Route::get('/', [ProductController::class, 'index'])->name('index');
    Route::get('/create', [ProductController::class, 'create'])->name('create');
    Route::post('/', [ProductController::class, 'store'])->name('store');
    Route::get('/{product}', [ProductController::class, 'show'])->name('show');
    Route::get('/{product}/edit', [ProductController::class, 'edit'])->name('edit');
    Route::put('/{product}', [ProductController::class, 'update'])->name('update');
    Route::delete('/{product}', [ProductController::class, 'destroy'])->name('destroy');
    Route::patch('/{product}/toggle-status', [ProductController::class, 'toggleStatus'])
        ->name('toggle-status');
});
```

**Frontend Pages:**
- `resources/js/pages/Admin/Products/Index.vue` ✅
- `resources/js/pages/Admin/Products/Create.vue` ✅ (needs enhancement)
- `resources/js/pages/Admin/Products/Edit.vue` ✅ (needs enhancement)
- `resources/js/pages/Admin/Products/Show.vue` ✅ (needs enhancement)

---

### 2. Product Pricings Module

**Status**: ✅ Integrated with Products

**Architecture:**
- ProductPricing is embedded within Product management
- Each product can have multiple price plans (monthly, yearly, lifetime, etc.)
- Supports discount percentages per price plan
- Calculates `final_price` with discounts via accessor

**Existing Features:**
- Create multiple price plans when creating a product
- Edit price plans inline on product edit page
- Active/inactive toggle per price plan
- Final price calculation with discounts

**Price Plan Fields:**
```php
- currency_code (string)
- plan (string: 'monthly', 'yearly', 'lifetime', etc.)
- duration (integer: number of days/months)
- price (decimal: base price)
- discount_percent (decimal: 0-100)
- is_active (boolean)
```

**Enhancement Recommendations:**
1. Separate price management UI (optional drag-and-drop reorder)
2. Bulk price update functionality
3. Price history tracking (audit log)
4. Currency conversion support

---

### 3. Orders Module

**Status**: ⚠️ Basic Implementation (Needs Layout Fix)

**Existing Features:**
- Order listing with basic table
- Order detail view
- Status update functionality
- Order number generation (`ORD-YYYYMMDD-XXXX`)
- Payment method tracking

**Order Statuses:**
```php
const STATUS_PENDING = 'pending';     // Order created, awaiting payment
const STATUS_PROCESSING = 'processing'; // Payment verified, processing
const STATUS_PAID = 'paid';           // Payment completed
const STATUS_FAILED = 'failed';       // Payment failed
const STATUS_PARTIAL_REFUNDED = 'partial_refunded';
const STATUS_REFUNDED = 'refunded';
```

**Missing Features:**
1. **Fix Layout**: Change from `AppLayout` to `AdminLayout`
2. Enhanced filtering (date range, status, payment method, user)
3. Search by order number, customer name, email
4. Export to CSV/PDF
5. Order action bulk operations
6. Payment retry functionality
7. Refund processing UI

**Backend Routes:**
```php
Route::prefix('orders')->name('orders.')->group(function () {
    Route::get('/', [AdminOrderController::class, 'index'])->name('index');
    Route::get('/{order}', [AdminOrderController::class, 'show'])->name('show');
    Route::patch('/{order}/update-status', [AdminOrderController::class, 'updateStatus'])
        ->name('update-status');
    // Additional routes needed:
    Route::get('/{order}/export', [AdminOrderController::class, 'export'])
        ->name('export');
    Route::post('/{order}/refund', [AdminOrderController::class, 'refund'])
        ->name('refund');
});
```

**Frontend Pages (Needs Update):**
- `resources/js/pages/Admin/Orders/Index.vue` ⚠️ (use AdminLayout)
- `resources/js/pages/Admin/Orders/Show.vue` ⚠️ (use AdminLayout)

**Order Model Key Methods:**
```php
- generateOrderNumber(): string
- isPaid(): bool
- isRefunded(): bool
- scopeStatus($query, $status)
- scopeDateRange($query, $startDate, $endDate)
```

---

### 4. Enrollments Module

**Status**: ❌ Critical - Controller Missing

**Architecture:**
- Enrollment connects User + Course + Product + ProductPrice + Order
- Tracks learning access and expiration
- Supports status lifecycle: active → completed/expired/revoked/suspended

**Enrollment Statuses:**
```php
const STATUS_ACTIVE = 'active';
const STATUS_COMPLETED = 'completed';
const STATUS_REVOKED = 'revoked';
const STATUS_EXPIRED = 'expired';
const STATUS_SUSPENDED = 'suspended';
```

**Critical Missing Components:**

**1. EnrollmentController** (MUST CREATE):
- Location: `app/Http/Controllers/Admin/EnrollmentController.php`
- Methods:
  - `index()` - List all enrollments with filters
  - `show()` - Enrollment detail with user/course info
  - `revoke()` - Revoke access (set status = revoked)
  - `reactivate()` - Reactivate revoked enrollment
  - `expire()` - Mark as expired

**2. Frontend Pages (MUST CREATE):**

`resources/js/pages/Admin/Enrollments/Index.vue`:
- Table columns: User, Course, Product, Status, Enrolled Date, Expires Date, Actions
- Filters: Status dropdown, User search, Course search, Date range
- Pagination
- Export button

`resources/js/pages/Admin/Enrollments/Show.vue`:
- Enrollment detail card (user info, course info, product details)
- Status badge with action buttons (revoke, reactivate, mark completed)
- Timeline/activity log
- Related order information
- Access expiration warning

**Backend Routes:**
```php
Route::prefix('enrollments')->name('enrollments.')->group(function () {
    Route::get('/', [EnrollmentController::class, 'index'])->name('index');
    Route::get('/{enrollment}', [EnrollmentController::class, 'show'])->name('show');
    Route::post('/{enrollment}/revoke', [EnrollmentController::class, 'revoke'])
        ->name('revoke');
    Route::post('/{enrollment}/reactivate', [EnrollmentController::class, 'reactivate'])
        ->name('reactivate');
    Route::post('/{enrollment}/complete', [EnrollmentController::class, 'markAsCompleted'])
        ->name('complete');
});
```

**Enrollment Model Key Methods:**
```php
- isActive(): bool
- isRevoked(): bool
- markAsCompleted(): void
- revoke(): void
- scopeActive($query)
- scopeExpired($query)
```

---

## Implementation Priority

### Phase 1: Critical Fixes (Week 1)

1. **Create EnrollmentController**
   - Implement `index()` with pagination and filters
   - Implement `show()` with full enrollment details
   - Implement `revoke()` and `reactivate()` actions
   - Add to `routes/admin.php`

2. **Create Enrollment Frontend Pages**
   - `Admin/Enrollments/Index.vue`
   - `Admin/Enrollments/Show.vue`
   - Use `AdminLayout` with dark mode

3. **Fix Order Pages Layout**
   - Update `Admin/Orders/Index.vue` to use `AdminLayout`
   - Update `Admin/Orders/Show.vue` to use `AdminLayout`

### Phase 2: Product Enhancements (Week 1-2)

4. **Enhance Product Forms**
   - Add `duration_days` field to Create/Edit forms
   - Add `access_type` field to Create/Edit forms
   - Display fields on Show page
   - Add validation

5. **Enhance Product Stats**
   - Add price plan performance metrics
   - Show most popular price plans
   - Revenue breakdown by plan type

### Phase 3: Order Enhancements (Week 2)

6. **Enhance Order Admin**
   - Add advanced filters (date range, status, payment method)
   - Add search functionality
   - Add export to CSV
   - Add payment retry button

7. **Add Refund Processing**
   - Refund UI in order show page
   - Partial/full refund options
   - Refund status tracking

### Phase 4: Enrollment Enhancements (Week 2-3)

8. **Enhance Enrollment Management**
   - Add bulk actions (bulk revoke, bulk reactivate)
   - Add enrollment expiration warnings
   - Add automated expiration job
   - Add enrollment activity log

9. **Add Enrollment Analytics**
   - Active enrollments by course
   - Expiration forecast
   - Revenue per enrollment
   - Churn rate tracking

---

## Technical Specifications

### Database Schema Reference

**Products Table:**
```sql
id, course_id, name, slug, short_description, description,
starts_at, ends_at, duration_days, access_type, is_active,
soft deletes, timestamps
```

**Product Prices Table:**
```sql
id, product_id, currency_code, plan, duration, price,
discount_percent, is_active, timestamps
```

**Orders Table:**
```sql
id, order_number, user_id, subtotal, tax_amount, discount_amount,
total_amount, currency_code, payment_method, status,
expires_at, billing_details (JSON), timestamps
```

**Order Items Table:**
```sql
id, order_id, product_id, product_price_id, course_id,
product_name, course_name, unit_price, quantity, subtotal, timestamps
```

**Enrollments Table:**
```sql
id, user_id, course_id, product_id, product_price_id, order_id,
status, purchased_at, completed_at, revoked_at, expires_at,
timestamps
(unique: user_id, course_id)
```

### API Response Format

**Standard Paginated Response:**
```json
{
    "data": [...],
    "current_page": 1,
    "last_page": 10,
    "per_page": 15,
    "total": 150,
    "links": {
        "first": "/api/path?page=1",
        "last": "/api/path?page=10",
        "next": "/api/path?page=2",
        "prev": null
    }
}
```

### Vue Component Structure

**Admin Page Pattern:**
```vue
<script setup lang="ts">
import { Head, router, Link } from '@inertiajs/vue3'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { useTheme } from '@/composables/useTheme'
import { Card, CardContent, CardHeader, CardTitle } from '@/components/shadcn/ui/card'
import { Button } from '@/components/shadcn/ui/button'
import { Input } from '@/components/shadcn/ui/input'
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/shadcn/ui/select'

interface Enrollment {
    id: number
    user: { name: string; email: string }
    course: { name: string }
    product: { name: string }
    status: string
    purchased_at: string
    expires_at: string | null
}

const props = defineProps<{
    enrollments: PaginationResponse<Enrollment>
}>()

const { isDark } = useTheme()
const filterStatus = ref('')
const searchQuery = ref('')

const revokeEnrollment = (enrollment: Enrollment) => {
    if (confirm('Are you sure you want to revoke access?')) {
        router.post(route('admin.enrollments.revoke', enrollment.id))
    }
}
</script>

<template>
    <AdminLayout>
        <Head :title="`Enrollments - Admin`" />
        
        <div class="space-y-6">
            <!-- Page Header -->
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold">Enrollments</h1>
                <Button @click="exportEnrollments">Export</Button>
            </div>
            
            <!-- Filters -->
            <Card>
                <CardContent class="pt-6">
                    <div class="flex gap-4">
                        <Input v-model="searchQuery" placeholder="Search user, course..." />
                        <Select v-model="filterStatus">
                            <SelectTrigger class="w-[200px]">
                                <SelectValue placeholder="All Statuses" />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="active">Active</SelectItem>
                                <SelectItem value="completed">Completed</SelectItem>
                                <SelectItem value="revoked">Revoked</SelectItem>
                                <SelectItem value="expired">Expired</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </CardContent>
            </Card>
            
            <!-- Data Table -->
            <Card>
                <CardContent class="pt-6">
                    <Table>
                        <TableHeader>
                            <TableRow>
                                <TableHead>User</TableHead>
                                <TableHead>Course</TableHead>
                                <TableHead>Product</TableHead>
                                <TableHead>Status</TableHead>
                                <TableHead>Enrolled</TableHead>
                                <TableHead>Expires</TableHead>
                                <TableHead>Actions</TableHead>
                            </TableRow>
                        </TableHeader>
                        <TableBody>
                            <TableRow v-for="enrollment in enrollments.data" :key="enrollment.id">
                                <TableCell>{{ enrollment.user.name }}</TableCell>
                                <TableCell>{{ enrollment.course.name }}</TableCell>
                                <TableCell>{{ enrollment.product.name }}</TableCell>
                                <TableCell>
                                    <Badge :variant="getStatusVariant(enrollment.status)">
                                        {{ enrollment.status }}
                                    </Badge>
                                </TableCell>
                                <TableCell>{{ formatDate(enrollment.purchased_at) }}</TableCell>
                                <TableCell>{{ enrollment.expires_at ? formatDate(enrollment.expires_at) : 'N/A' }}</TableCell>
                                <TableCell>
                                    <Button variant="ghost" @click="showEnrollment(enrollment)">View</Button>
                                    <Button variant="ghost" v-if="enrollment.status === 'active'" @click="revokeEnrollment(enrollment)">Revoke</Button>
                                </TableCell>
                            </TableRow>
                        </TableBody>
                    </Table>
                    
                    <!-- Pagination -->
                    <Pagination :links="enrollments.links" :paginator="enrollments" />
                </CardContent>
            </Card>
        </div>
    </AdminLayout>
</template>
```

---

## Testing Requirements

### Backend Tests

**ProductController Tests:**
```php
// tests/Feature/Admin/ProductTest.php
class ProductTest extends TestCase
{
    public function test_can_view_product_index() {}
    public function test_can_create_product_with_prices() {}
    public function test_can_update_product() {}
    public function test_can_toggle_product_status() {}
    public function test_can_delete_product() {}
}
```

**EnrollmentController Tests:**
```php
// tests/Feature/Admin/EnrollmentTest.php
class EnrollmentTest extends TestCase
{
    public function test_can_view_enrollment_index() {}
    public function test_can_view_enrollment_detail() {}
    public function test_can_revoke_enrollment() {}
    public function test_can_reactivate_enrollment() {}
    public function test_cannot_revoke_already_revoked_enrollment() {}
}
```

**OrderController Tests:**
```php
// tests/Feature/Admin/OrderTest.php
class OrderTest extends TestCase
{
    public function test_can_view_order_index() {}
    public function test_can_view_order_detail() {}
    public function test_can_update_order_status() {}
    public function test_can_process_refund() {}
}
```

### Frontend Tests

**Enrollment Page Tests:**
```typescript
// tests/e2e/admin/enrollments.spec.ts
describe('Enrollments Admin', () => {
    it('displays enrollments list', async () => {})
    it('filters by status', async () => {})
    it('searches enrollments', async () => {})
    it('revokes enrollment', async () => {})
    it('navigates to enrollment detail', async () => {})
})
```

---

## Performance Considerations

### Database Optimization

1. **Eager Loading**: Always eager load relationships to avoid N+1 queries
   ```php
   Enrollment::with(['user', 'course', 'product', 'productPrice', 'order'])
             ->withCount('courseModules')
             ->get();
   ```

2. **Indexing**: Ensure indexes on frequently queried fields
   ```sql
   CREATE INDEX enrollments_user_id_course_id_index ON enrollments(user_id, course_id);
   CREATE INDEX enrollments_status_index ON enrollments(status);
   CREATE INDEX orders_status_index ON orders(status);
   CREATE INDEX orders_created_at_index ON orders(created_at);
   ```

3. **Pagination**: Always paginate large datasets (15-50 items per page)

4. **Caching**: Cache frequently accessed data (course lists, product lists)

### API Response Optimization

1. **Selective Fields**: Only return necessary fields
2. **Lazy Loading**: Use lazy collections for large datasets
3. **Transformers**: Use API Resources for consistent formatting

---

## Security Considerations

### Authorization

1. **Admin Middleware**: All admin routes require `can:admin` middleware
2. **Resource Ownership**: Users can only view their own orders/enrollments (API)
3. **Action Permissions**:
   - Products: Admin only
   - Orders: Admin can view all, users can view own
   - Enrollments: Admin can manage all, users can view own

### Validation

1. **Input Validation**: Laravel form requests for all POST/PUT/DELETE
2. **Price Validation**: Ensure prices are positive, discounts 0-100%
3. **Status Validation**: Only allow valid status transitions

### Audit Logging

1. **Enrollment Actions**: Log all revoke/reactivate actions
2. **Order Status Changes**: Log status transitions
3. **Price Changes**: Log price modifications

---

## Future Enhancements (Post-MVP)

1. **Multi-currency Support**: Automatic currency conversion
2. **Coupon System**: Discount codes with usage limits
3. **Subscription Management**: Recurring billing
4. **Affiliate Tracking**: Referral commissions
5. **Enrollment Bundles**: Multi-course packages
6. **Refund Workflow**: Automated refund approval process
7. **Revenue Analytics**: Dashboard with charts
8. **Export Reports**: PDF/Excel reports
9. **Email Notifications**: Enrollment expiry warnings
10. **Webhooks**: Third-party integrations

---

## Success Metrics

### Functional Completeness
- [ ] All CRUD operations working
- [ ] All filters and searches functional
- [ ] All status transitions valid
- [ ] All validations in place

### Performance
- [ ] Page load time < 2 seconds
- [ ] API response time < 500ms
- [ ] No N+1 queries in admin pages
- [ ] Pagination working correctly

### User Experience
- [ ] Responsive design (mobile-friendly)
- [ ] Dark mode support
- [ ] Clear status indicators
- [ ] Helpful error messages
- [ ] Confirmation dialogs for destructive actions

### Code Quality
- [ ] All routes tested
- [ ] All controllers tested
- [ ] Frontend components tested
- [ ] No PHPStan errors
- [ ] Consistent code style

---

## Appendix

### Related Documentation
- [Product Management Improvements](./product-management-improvements.md)
- [Coding Standards](./CODING-STANDARDS.md)
- [Project Guidelines](./CLAUDE.md)

### Key File Locations
- Admin Routes: `routes/admin.php`
- Product Controller: `app/Http/Controllers/Admin/ProductController.php`
- Product Model: `app/Models/Product.php`
- Admin Layout: `resources/js/layouts/AdminLayout.vue`
- Admin Products Pages: `resources/js/pages/Admin/Products/`

---

*Last Updated: 2026-04-10*
*Version: 1.0*
