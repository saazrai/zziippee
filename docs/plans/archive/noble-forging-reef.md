# Admin Section Overhaul Plan

## Context

The codebase has undergone a major schema migration: all `Diagnostic*` and `SampleQuiz*` models, controllers, and commands have been deleted (visible in git status). The platform is now pivoting to a Vendor/Course/Domain/Topic catalogue schema (migrations and models already exist, seeded by the plans doc at `docs/plans/vendors-courses-domains-topics.md`). The admin panel still references the deleted models in several places, causing runtime crashes and dead navigation. Additionally, the new certification catalogue has zero admin UI.

**Outcome**: Remove all dead Diagnostic/SampleQuiz admin code, fix runtime-crashing references, replace stale dashboard stats with real enrollment/catalogue data, and build full CRUD admin UI for Vendors, Courses, Domains, and Topics.

---

## Critical Bugs to Fix First (Phase 1)

### 1. `UserController.php` — Runtime Crash
**File**: `app/Http/Controllers/Admin/UserController.php:118`

`show()` calls `$user->diagnosticResponses()` — this relation no longer exists on the User model (DiagnosticResponse was deleted). This will throw a `BadMethodCallException` whenever any admin views a user.

**Fix**: Replace the `assessments` prop with `enrollments`. Load the user's course enrollments instead:
```php
// REMOVE:
'assessments' => $user->diagnosticResponses()->latest()->take(5)->get(),

// REPLACE WITH:
'enrollments' => $user->courseEnrollments()
    ->with('course.vendor')
    ->latest('enrolled_at')
    ->take(5)
    ->get(['id', 'course_id', 'status', 'enrolled_at']),
```

### 2. `AdminLayout.vue` — Dead Navigation Groups
**File**: `resources/js/layouts/AdminLayout.vue:162–178`

Two nav groups reference routes that do not exist:
- `"Diagnostics"` group (lines 162–170): `admin.diagnostics.domains.index`, `admin.diagnostics.assessments.index`, `admin.diagnostics.items.index`, `admin.diagnostics.phases.index`
- `"Sample Quiz"` group (lines 171–178): `admin.sample-quiz.index`, `admin.sample-quiz.assessments.index`

**Fix**: Delete both groups entirely from the `menuItems` computed array. They produce dead `#` links via `safeRoute()`.

### 3. `AuditController.php` — Stale Model References
**File**: `app/Http/Controllers/Admin/AuditController.php:112–118`

`getAvailableModels()` lists three deleted model classes as filter options. They're strings so they won't crash, but the filter returns no results and shows phantom options in the UI.

**Fix**: Replace with the new model set:
```php
// REMOVE:
'App\Models\Diagnostic'        => 'Diagnostics',
'App\Models\DiagnosticProfile' => 'Diagnostic Profiles',
'App\Models\DiagnosticResponse'=> 'Diagnostic Responses',

// REPLACE WITH:
'App\Models\Vendor'               => 'Vendors',
'App\Models\Course'               => 'Courses',
'App\Models\Domain'         => 'Domains',
'App\Models\Topic'          => 'Topics',
'App\Models\UserCourseEnrollment' => 'Enrollments',
```

### 4. `routes/admin.php` — Missing Bloom Route
**File**: `routes/admin.php`

`BloomController` exists at `app/Http/Controllers/Admin/Master/BloomController.php` and `Admin/Master/Blooms/Index.vue` exists, but no route is registered. The nav item `admin.master.blooms.index` resolves to `#`.

**Fix**: Add inside the `master` prefix group in `routes/admin.php`:
```php
use App\Http\Controllers\Admin\Master\BloomController;

Route::prefix('master')->name('master.')->group(function () {
    Route::resource('question-types', QuestionTypeController::class);
    // ADD:
    Route::get('blooms', [BloomController::class, 'index'])->name('blooms.index');
    Route::put('blooms/{id}', [BloomController::class, 'update'])->name('blooms.update');
    Route::post('blooms/{id}/toggle-status', [BloomController::class, 'toggleStatus'])->name('blooms.toggle-status');
});
```

---

## Dashboard Overhaul (Phase 2)

### 5. `DashboardController.php` — Replace Placeholder Stats
**File**: `app/Http/Controllers/Admin/DashboardController.php`

Replace all zero-placeholder assessment stats with real catalogue/enrollment counts. Add recent enrollments data. Remove unused `recentAssessments` prop (was never passed by controller; dashboard default is `[]`).

**Updated `index()` method logic**:
```php
use App\Models\Course;
use App\Models\Vendor;
use App\Models\UserCourseEnrollment;

$stats = [
    'total_users'         => User::count(),
    'active_users'        => User::where('is_active', true)->count(),
    'new_users_today'     => User::whereDate('created_at', Carbon::today())->count(),
    'new_users_week'      => User::where('created_at', '>=', Carbon::now()->subWeek())->count(),

    'total_enrollments'   => UserCourseEnrollment::count(),
    'active_enrollments'  => UserCourseEnrollment::where('status', 'active')->count(),
    'enrollments_week'    => UserCourseEnrollment::where('enrolled_at', '>=', Carbon::now()->subWeek())->count(),
    'total_courses'       => Course::where('is_active', true)->count(),
    'total_vendors'       => Vendor::where('is_active', true)->count(),
];

$recentEnrollments = UserCourseEnrollment::with(['user:id,name,email', 'course:id,name,code'])
    ->latest('enrolled_at')
    ->take(5)
    ->get();

// Enrollment status distribution (replaces assessment completion chart)
$enrollmentStatusDistribution = UserCourseEnrollment::selectRaw('status, COUNT(*) as count')
    ->groupBy('status')
    ->get();

// Vendor course distribution (replaces unused completion data)
$vendorCourseDistribution = Vendor::withCount('courses')
    ->where('is_active', true)
    ->orderBy('courses_count', 'desc')
    ->take(5)
    ->get(['id', 'name', 'code']);
```

Return: `stats`, `recentUsers`, `recentEnrollments`, `enrollmentStatusDistribution`, `vendorCourseDistribution`, `roleDistribution`.

### 6. `Dashboard.vue` — Update Template
**File**: `resources/js/pages/Admin/Dashboard.vue`

Replace the two broken stat cards and two broken data panels:

**Stat cards (4-grid)**:
| Old | New |
|-----|-----|
| Total Users | Total Users (keep) |
| Active Users | Active Users (keep) |
| Total Assessments (`stats.total_assessments`) | Total Enrollments (`stats.total_enrollments`) with `BookOpen` icon |
| Average Score (`stats.average_score`) | Active Courses (`stats.total_courses`) with `GraduationCap` icon |

**Bottom two panels**:
| Old | New |
|-----|-----|
| Assessment Completion Rate (Last 7 Days) — iterated over `completionData` prop | Enrollment Status Distribution — iterated over `enrollmentStatusDistribution` showing status + count as bar segments |
| Recent Assessments — iterated over `recentAssessments` prop | Recent Enrollments — iterated over `recentEnrollments` showing user name, course code, status badge, enrolled_at |

Remove `recentAssessments` and `completionData` from `defineProps`. Add `recentEnrollments`, `enrollmentStatusDistribution`, `vendorCourseDistribution`.

Status badge colors for enrollments: active=green, paused=yellow, completed=blue, withdrawn=gray.

---

## User Show Page (Phase 3)

### 7. `Users/Show.vue` — Replace Assessment Section
**File**: `resources/js/pages/Admin/Users/Show.vue`

Replace the two "Assessment Statistics" and "Recent Assessments" sections with a single "Course Enrollments" section.

**Remove props**: `user.diagnostics_count`, `user.completed_diagnostics_count`, `user.average_score`, `user.last_assessment_at`, `user.recent_diagnostics`.

**Add prop**: `enrollments` (array, passed from controller).

**New section template** (replaces lines 131–195):
```html
<!-- Course Enrollments -->
<div class="rounded-lg shadow-sm p-6 mt-6" :class="...">
  <h3 class="text-lg font-semibold mb-4">Course Enrollments</h3>
  <div v-if="enrollments.length > 0" class="space-y-3">
    <div v-for="enrollment in enrollments" :key="enrollment.id"
         class="flex items-center justify-between p-3 rounded-lg" :class="...">
      <div>
        <p class="font-medium">{{ enrollment.course?.name }}</p>
        <p class="text-sm text-gray-500">{{ enrollment.course?.vendor?.name }} · {{ enrollment.course?.code }}</p>
      </div>
      <div class="flex items-center gap-3">
        <span class="status-badge" :class="statusColor(enrollment.status)">
          {{ enrollment.status }}
        </span>
        <span class="text-xs text-gray-400">{{ formatDate(enrollment.enrolled_at) }}</span>
      </div>
    </div>
  </div>
  <p v-else class="text-sm text-gray-400">No course enrollments found.</p>
</div>
```

---

## New Certification Catalog Admin CRUD (Phase 4)

### 8. New Routes in `routes/admin.php`

Add after the existing Master Data block:

```php
use App\Http\Controllers\Admin\Catalog\VendorController;
use App\Http\Controllers\Admin\Catalog\CourseController;
use App\Http\Controllers\Admin\Catalog\DomainController;
use App\Http\Controllers\Admin\Catalog\TopicController;

// Certification Catalog
Route::prefix('catalog')->name('catalog.')->group(function () {
    Route::resource('vendors', VendorController::class);
    Route::resource('courses', CourseController::class);
    // Domains nested under a course
    Route::resource('courses.domains', DomainController::class)
        ->only(['store', 'update', 'destroy']);
    // Topics nested under a domain
    Route::resource('domains.topics', TopicController::class)
        ->only(['store', 'update', 'destroy']);
});
```

Named routes will be:
- `admin.catalog.vendors.index`, `.create`, `.store`, `.show`, `.edit`, `.update`, `.destroy`
- `admin.catalog.courses.index`, `.create`, `.store`, `.show`, `.edit`, `.update`, `.destroy`
- `admin.catalog.courses.domains.store`, `.update`, `.destroy`
- `admin.catalog.domains.topics.store`, `.update`, `.destroy`

### 9. `VendorController.php`
**File**: `app/Http/Controllers/Admin/Catalog/VendorController.php`

Permission check: `manage catalog` on all methods (constructor middleware).

Methods:
- `index(Request $request)` — paginate 15, search by name/code, filter by is_active; eager load `courses_count`; return `Admin/Catalog/Vendors/Index`
- `create()` — return `Admin/Catalog/Vendors/Create`
- `store(Request $request)` — validate name (unique), slug (auto-generated from name via `Str::slug`), code (unique, max 10, uppercase), description, website (url), logo_url, is_active, sort_order; redirect to vendors.index
- `show(Vendor $vendor)` — load `courses.with('domains_count')`, return `Admin/Catalog/Vendors/Show`
- `edit(Vendor $vendor)` — return `Admin/Catalog/Vendors/Edit`
- `update(Request $request, Vendor $vendor)` — same validation as store (unique excluding self); redirect to vendors.show
- `destroy(Vendor $vendor)` — prevent deletion if vendor has active courses; redirect to vendors.index

### 10. `CourseController.php`
**File**: `app/Http/Controllers/Admin/Catalog/CourseController.php`

Permission check: `manage catalog`.

Methods:
- `index(Request $request)` — paginate 15, search by name/code, filter by vendor_id and is_active; eager load `vendor:id,name`; return `Admin/Catalog/Courses/Index`
- `create()` — return list of all active vendors; return `Admin/Catalog/Courses/Create`
- `store(Request $request)` — validate vendor_id (exists:vendors,id), name, slug (auto from name), code (unique, max 20), description, level (enum: foundation, associate, professional, expert), exam_duration_minutes, passing_score (integer 0-100), total_questions, is_active, sort_order
- `show(Course $course)` — load `vendor`, `domains.topics`; return `Admin/Catalog/Courses/Show`
- `edit(Course $course)` — load vendors list; return `Admin/Catalog/Courses/Edit`
- `update(Request $request, Course $course)` — same validation; redirect to courses.show
- `destroy(Course $course)` — prevent if course has enrollments; redirect to courses.index

### 11. `DomainController.php`
**File**: `app/Http/Controllers/Admin/Catalog/DomainController.php`

No index/show/create/edit views — domains are managed inline within `Courses/Show.vue`.

Methods:
- `store(Request $request, Course $course)` — validate name, slug (auto), description, weight_percentage (numeric 0-100), sort_order, is_active; return JSON or redirect back to course show
- `update(Request $request, Course $course, Domain $domain)` — validate same; return JSON
- `destroy(Course $course, Domain $domain)` — prevent if domain has topics; return JSON

All return `response()->json(...)` for inline AJAX from the Course Show page.

### 12. `TopicController.php`
**File**: `app/Http/Controllers/Admin/Catalog/TopicController.php`

Methods (all JSON responses):
- `store(Request $request, Domain $domain)` — validate name, slug (auto), description, sort_order, is_active
- `update(Request $request, Domain $domain, Topic $topic)`
- `destroy(Domain $domain, Topic $topic)`

### 13. Vue Pages — Vendors

**`resources/js/pages/Admin/Catalog/Vendors/Index.vue`**:
- Search input (debounced 300ms)
- Status filter (All / Active / Inactive)
- Table: Name, Code, Courses Count, Status badge, Sort Order, Actions (View, Edit, Delete)
- "New Vendor" button → `/admin/catalog/vendors/create`
- Pagination
- Empty state with icon
- Dark mode support

**`resources/js/pages/Admin/Catalog/Vendors/Show.vue`**:
- Vendor header: name, code, website link, description
- Status badge, sort_order display
- Courses table below: name, code, level badge, total_questions, passing_score, domains_count, is_active toggle, link to course show
- Back to Vendors link
- Edit Vendor button

**`resources/js/pages/Admin/Catalog/Vendors/Create.vue`** and **`Edit.vue`**:
- Fields: Name, Code (uppercase hint), Description, Website URL, Logo URL, Sort Order, Active toggle
- Slug auto-previews from name (display-only field)
- Standard form with cancel/back link

### 14. Vue Pages — Courses

**`resources/js/pages/Admin/Catalog/Courses/Index.vue`**:
- Search input (debounced)
- Vendor filter dropdown (all vendors)
- Status filter
- Table: Name, Code, Vendor, Level badge, Questions, Pass Score, Status, Actions
- "New Course" button
- Pagination
- Dark mode

**`resources/js/pages/Admin/Catalog/Courses/Show.vue`**:
- Course header: name, code, vendor name/link, level badge, duration, pass score, total questions, is_active
- Domains & Topics accordion/table:
  - Each domain row shows: name, weight_percentage, is_active, sort_order, Actions (Edit inline, Delete, Expand topics)
  - Expandable: list of topics for that domain (name, sort_order, Actions)
  - "Add Domain" inline form at bottom of domains list
  - Per domain, "Add Topic" inline form
- All domain/topic add/edit/delete call the JSON API controllers via `axios` (not Inertia navigation)
- Course Edit button → courses.edit
- Back to vendor show link (if vendor_id present)

**`resources/js/pages/Admin/Catalog/Courses/Create.vue`** and **`Edit.vue`**:
- Fields: Vendor (select from active vendors), Name, Code, Description, Level (select: foundation/associate/professional/expert), Exam Duration (minutes), Passing Score (%), Total Questions, Sort Order, Active toggle

### 15. Admin Navigation Update
**File**: `resources/js/layouts/AdminLayout.vue`

Add new icon imports: `BookOpen`, `Store` (or `Building2`), `GraduationCap` from `lucide-vue-next`.

Replace the dead "Diagnostics" and "Sample Quiz" groups with a "Certification Catalog" group:

```js
// REMOVE groups at lines 162-178 (Diagnostics and Sample Quiz)

// ADD new group after User Management:
{
    title: 'Certification Catalog',
    key: 'catalog',
    items: [
        { title: 'Vendors', href: safeRoute('admin.catalog.vendors.index'), icon: Building2 },
        { title: 'Courses', href: safeRoute('admin.catalog.courses.index'), icon: GraduationCap },
    ]
},
```

---

## Permissions (Phase 5)

### 16. Add `manage catalog` Permission
**File**: `database/seeders/RolesAndPermissionsSeeder.php` (or equivalent — check the actual seeder filename)

Add `'manage catalog'` to the permissions array. Assign it to `super-admin` and `admin` roles.

All four catalog controllers should check this permission at constructor via:
```php
$this->middleware('can:manage catalog');
```

---

## Files Modified Summary

| File | Action |
|------|--------|
| `app/Http/Controllers/Admin/UserController.php` | Fix `show()`: remove `diagnosticResponses()`, add `courseEnrollments()` |
| `app/Http/Controllers/Admin/AuditController.php` | Fix `getAvailableModels()`: replace deleted model strings |
| `app/Http/Controllers/Admin/DashboardController.php` | Replace placeholder stats, add enrollment/catalog stats, add recentEnrollments |
| `routes/admin.php` | Add Bloom routes, add Catalog routes + imports |
| `resources/js/layouts/AdminLayout.vue` | Remove Diagnostics + SampleQuiz groups, add Certification Catalog group, add icon imports |
| `resources/js/pages/Admin/Dashboard.vue` | Update stat cards and panels to use enrollment/catalog data |
| `resources/js/pages/Admin/Users/Show.vue` | Replace Assessment section with Course Enrollments section |
| `database/seeders/RolesAndPermissionsSeeder.php` | Add `manage catalog` permission |

## Files Created Summary

| File | Purpose |
|------|---------|
| `app/Http/Controllers/Admin/Catalog/VendorController.php` | Vendor CRUD |
| `app/Http/Controllers/Admin/Catalog/CourseController.php` | Course CRUD |
| `app/Http/Controllers/Admin/Catalog/DomainController.php` | Domain CRUD (JSON API, inline in course show) |
| `app/Http/Controllers/Admin/Catalog/TopicController.php` | Topic CRUD (JSON API, inline in course show) |
| `resources/js/pages/Admin/Catalog/Vendors/Index.vue` | Vendor list page |
| `resources/js/pages/Admin/Catalog/Vendors/Show.vue` | Vendor detail + courses |
| `resources/js/pages/Admin/Catalog/Vendors/Create.vue` | Create vendor form |
| `resources/js/pages/Admin/Catalog/Vendors/Edit.vue` | Edit vendor form |
| `resources/js/pages/Admin/Catalog/Courses/Index.vue` | Course list page |
| `resources/js/pages/Admin/Catalog/Courses/Show.vue` | Course detail + domains/topics inline editor |
| `resources/js/pages/Admin/Catalog/Courses/Create.vue` | Create course form |
| `resources/js/pages/Admin/Catalog/Courses/Edit.vue` | Edit course form |

---

## Verification

1. **Bug fix verification**: Navigate to any user's show page in admin — should no longer throw. Check audit log filters — Diagnostic* options gone, new model options appear.
2. **Navigation**: Admin sidebar shows "Certification Catalog" group with Vendors and Courses. Bloom Levels link works.
3. **Dashboard**: Stats show real enrollment numbers (not hardcoded 0). Recent Enrollments panel shows data after seeding.
4. **Vendor CRUD**: Create a vendor → appears in list → view shows courses → edit updates name → delete blocked if courses exist.
5. **Course CRUD**: Create a course under a vendor → appears in list → show page lets you add domains → add topics to a domain — all inline without page refresh.
6. **Run seeders**: `php artisan db:seed --class=VendorsSeeder` (and related) to populate test data, then verify dashboard numbers update.
7. **Permissions**: Log in as `moderator` → should not see Catalog nav items (no `manage catalog` permission). Log in as `admin` → can access catalog.
