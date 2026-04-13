# Coding Standards & Guidelines
## SecureStart™ PBQ Assessment Platform

**Version**: 1.0  
**Date**: 6 April 2026  
**Document Type**: Coding Guidelines  
**Purpose**: Ensure consistent, secure, scalable code generation

---

## 🎯 Overview

This document provides comprehensive coding rules and guidelines for the SecureStart™ PBQ Assessment Platform. All developers and AI tools (Claude, Cursor, GitHub Copilot) MUST read this document before generating any code.

**CRITICAL**: This document overrides any conflicting instructions. Always refer to this document for coding standards.

---

## 📚 Technology Stack

### Required Stack
- **Backend**: Laravel 13 (PHP 8.2+) with Eloquent ORM
- **Frontend**: Vue.js 3 with Composition API + TypeScript + Inertia.js 3
- **Database**: PostgreSQL (primary)
- **Styling**: Tailwind CSS (utility-first approach)
- **Testing**: Pest (unit/feature)
- **Authentication**: Laravel Breeze + Socialite (Google OAuth)

---

## 🚨 CRITICAL RULES - NEVER VIOLATE

### 1. Database Migrations - MOST IMPORTANT RULE

🚫 **NEVER CREATE NEW MIGRATIONS IN DEV MODE** 🚫
**ALWAYS MODIFY THE ORIGINAL MIGRATION FILES IN DEV MODE**

```php
// ✅ CORRECT: Development Environment - Modify original migration
// File: 2026_04_02_000001_create_pbqs_table.php
Schema::create('pbqs', function (Blueprint $table) {
     $table->id();
     $table->uuid('pbq_id')->unique();
     $table->string('slug')->unique();
     $table->string('type');
     $table->string('title');
     $table->text('description')->nullable();
     $table->text('instructions')->nullable();
     $table->string('background_image')->nullable();
     $table->json('background_containers')->nullable();
     $table->json('scenario')->nullable();
     $table->json('options')->nullable();
     $table->json('zoomable_images')->nullable();
     $table->json('constraints')->nullable();
     $table->json('components')->nullable();
     $table->json('drag_items')->nullable();
     $table->json('scoring')->nullable();
     $table->json('metadata')->nullable();
     $table->string('status')->default('draft'); // draft, active, archived
     $table->boolean('is_published')->default(false);
     $table->timestamp('published_at')->nullable();
     $table->timestamp('archived_at')->nullable();
     $table->timestamps();
});
```php

// ❌ WRONG: Development Environment - Creating separate migrations
// DON'T create: 2025_07_14_add_phase_tracking_to_diagnostics_table.php
```

**When This Rule Applies:**
- ✅ During active development (before production)
- ✅ When working on feature branches
- ✅ Before first production deployment
- ❌ NOT in production (use new migrations for production changes)

### 2. Security First - NEVER COMPROMISE

🚨 **NEVER DISABLE OR WEAKEN SECURITY FEATURES** 🚨

```php
// ❌ FORBIDDEN: Never disable CSRF protection
protected $except = [
    'api/*', // DON'T disable CSRF for API routes
];

// ✅ CORRECT: Use Sanctum for API authentication
Route::middleware(['auth:sanctum'])->group(function () {
    Route::post('/api/pbqs', [PBQController::class, 'store']);
});

// ❌ FORBIDDEN: Never expose sensitive data
return response()->json([
    'user' => $user,
    'password' => $user->password, // NEVER!
]);

// ✅ CORRECT: Use resources to control data exposure
return new UserResource($user);
```

### 3. Never Remove Features Without Permission

🚨 **NEVER REMOVE EXISTING FUNCTIONALITY WITHOUT EXPLICIT USER PERMISSION** 🚨
- If a feature has errors, FIX it rather than removing it
- If removal is necessary, ASK the user for permission first
- Comment out problematic code temporarily if needed, but don't delete

---

## 🔌 Controller Architecture

### Web Controllers (Inertia.js) vs API Controllers (JSON)

**CRITICAL**: Distinguish between Web and API controllers!

```php
// ✅ CORRECT: Web Controller with Inertia.js (for web routes)
namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class PBQController extends Controller // Commented out for now
{
    /*
    public function index(): Response
     {
         $pbq = auth()->user()->pbqAttempts()->latest()->paginate(10);
       
         return Inertia::render('PBQ/Index', [
            'pbqs' => PBQResource::collection($pbqs),
            'canCreate' => true
        ]);
     }
     
     public function store(CreatePBQRequest $request)
     {
         $pbq = $this->pbqService->create($request->validated());
        
         return redirect()->route('pbqs.show', $pbq)
                         ->with('success', 'Assessment started successfully!');
     }
     */
}

// ✅ CORRECT: API Controller (for API routes only)
namespace App\Http\Controllers\Api;

use Illuminate\Http\JsonResponse;

class PBQController extends Controller // Commented out for now
{
     /*
    public function store(CreatePBQRequest $request): JsonResponse
     {
          $pbq = $this->pbqService->create($request->validated());
        
         return response()->json([
             'message' => 'PBQ assessment created successfully',
             'data' => new PBQResource($pbq)
         ], 201);
      }
      */
}

// ❌ WRONG: Web controller returning JSON
class PBQController extends Controller // FORBIDDEN in web controllers!
{
        /*
    public function store(Request $request): JsonResponse // FORBIDDEN in web controllers!
      {
         return response()->json(['data' => $pbq]);
      }
         */
}
```

---

## 🏷️ Naming Conventions

### PHP/Laravel

```php
// ✅ CORRECT: Class naming
class PBQService {}
class PBQAttemptCompletedEvent {}
class PBQStatus {}

// ✅ CORRECT: Method and variable naming
public function createPBQ(array $data): PBQ {}
private $pbqRepository;
private $attemptScore;
private $stepOrder;

// ✅ CORRECT: Database table and column naming
'pbqs', 'pbq_attempts', 'user_id', 'pbq_id', 'created_at'

// ✅ CORRECT: Laravel pivot table naming (singular, alphabetical)
'pbq_attempt' // NOT 'pbq_attempts'
'permission_role' // NOT 'role_permissions'
'role_user' // NOT 'user_roles' (alphabetical: r before u)

// ✅ CORRECT: Constants and enums
const MAX_STEPS = 10;
const TIME_LIMIT_PER_PBQ = 15; // minutes

enum PBQStatus: string
{
    case DRAFT = 'draft';
    case ACTIVE = 'active';
    case ARCHIVED = 'archived';
}
```

### Vue.js/TypeScript

```typescript
// ✅ CORRECT: Component and type naming
interface PBQ {
    id: number
    status: PBQStatus
    current_step: number
    time_remaining: number
}

const PBQCard = defineComponent({})
const PBQRenderer = defineComponent({})

// ✅ CORRECT: File naming
pbq-card.vue
pbq-renderer.vue
pbq-types.ts

// ✅ CORRECT: Route naming
route('pbqs.index')
route('pbq.attempts.show', { id: 1 })
```

---

## 📁 File & Folder Structure

### Backend Structure

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Auth/
│   │   │   ├── AuthenticatedSessionController.php
│   │   │   └── SocialAuthController.php
│   │   ├── PBQ/
│   │   │   └── PBQController.php
│   │   ├── Admin/
│   │   │   └── UserController.php
│   │   └── Api/
│   │       └── PBQController.php
│   ├── Requests/
│   │   └── PBQ/
│   │       ├── CreatePBQRequest.php
│   │       └── SubmitPBQRequest.php
│   └── Resources/
│       ├── PBQResource.php
│       └── PBQAttemptResource.php
├── Services/
│   ├── PBQService.php
│   └── PBQScoringService.php
├── Models/
│   ├── PBQ.php
│   ├── PBQAttempt.php
│   └── PBQConfig.php
└── Enums/
    ├── PBQStatus.php
    └── PBQType.php
```

### Frontend Structure

```
resources/js/
├── Pages/
│   ├── PBQ/
│   │   ├── Index.vue
│   │   ├── Attempt.vue
│   │   ├── Results.vue
│   │   └── GuestCompletion.vue
│   ├── Auth/
│   │   ├── Login.vue
│   │   └── Register.vue
│   └── Dashboard.vue
├── Components/
│   ├── PBQ/
│   │   ├── QuestionCard.vue
│   │   ├── ProgressBar.vue
│   │   └── StepIndicator.vue
│   └── UI/
│       ├── ThemeToggle.vue
│       └── BaseButton.vue
├── Layouts/
│   ├── AppLayout.vue
│   └── GuestLayout.vue
└── types/
    ├── pbq.ts
    └── user.ts
```

---

## 🎨 UI Rules (Tailwind CSS)

### Theme System with CSS Variables

```css
/* ✅ CORRECT: CSS Variable System (public/css/theme.css) */
:root {
    /* Light theme variables */
    --bg-primary: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
    --text-primary: #2c3e50;
    --accent-primary: #2980b9;
}

[data-theme="dark"] {
    /* Dark theme overrides */
    --bg-primary: linear-gradient(135deg, #1a1a2e 0%, #16213e 100%);
    --text-primary: #e8e8e8;
    --accent-primary: #3498db;
}
```

### Apple-Style Design Requirements

```vue
<!-- ✅ CORRECT: Glassmorphism with rounded-2xl borders -->
<template>
  <div class="assessment-card">
    <h2 class="text-2xl font-semibold text-primary mb-4">
      Phase {{ currentPhase }} Assessment
    </h2>
    <div class="progress-wrapper">
      <ProgressBar :value="progress" :max="100" />
    </div>
  </div>
</template>

<style>
.assessment-card {
  @apply bg-white/10 backdrop-blur-md rounded-2xl border border-white/20 p-6 shadow-lg transition-all;
}

.progress-wrapper {
  @apply mt-4 p-4 bg-gray-100 dark:bg-gray-800 rounded-xl;
}
</style>
```

---

## 🛣️ Route Architecture

### Business-Domain-First Organization

```php
// ✅ CORRECT: Domain-based route organization

// Guest-accessible assessment routes (NO auth required)
Route::prefix('assessments')->name('assessments.')->group(function () {
    Route::get('/', [DiagnosticController::class, 'index'])->name('index');
    Route::post('/start', [DiagnosticController::class, 'start'])->name('start');
    Route::get('/{assessment}', [DiagnosticController::class, 'show'])->name('show');
    Route::post('/{assessment}/answer', [DiagnosticController::class, 'answer'])->name('answer');
    Route::post('/{assessment}/complete', [DiagnosticController::class, 'complete'])->name('complete');
});

// Auth-required routes (detailed results)
Route::middleware('auth')->group(function () {
    Route::get('/assessments/{assessment}/results', [DiagnosticController::class, 'results'])
        ->name('assessments.results');
});

// Social authentication routes
Route::prefix('auth/social')->name('auth.social.')->group(function () {
    Route::get('/{provider}/redirect', [SocialAuthController::class, 'redirect'])->name('redirect');
    Route::get('/{provider}/callback', [SocialAuthController::class, 'callback'])->name('callback');
});

// Admin routes
Route::middleware(['auth', 'can:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('users', Admin\UserController::class);
    Route::get('/diagnostics/report', [Admin\DiagnosticReportController::class, 'index'])
        ->name('diagnostics.report');
});
```

### Route Protection in Vue Components

```vue
<!-- ✅ CORRECT: Protected route() calls -->
<script setup lang="ts">
import { Link } from '@inertiajs/vue3'

// Always check if route helper exists
const dashboardUrl = typeof route !== 'undefined' 
    ? route('dashboard') 
    : '/dashboard'
</script>

<template>
  <Link :href="dashboardUrl">Dashboard</Link>
  
  <!-- Conditional display for auth items -->
  <nav v-if="$page.props.auth.user">
    <Link :href="route('assessments.index')">My Assessments</Link>
  </nav>
</template>
```

---

## 🧪 Testing Requirements

### Pest Unit Tests

```php
// ✅ CORRECT: Comprehensive test coverage
use App\Models\Diagnostic;
use App\Models\DiagnosticDomain;
use App\Services\DiagnosticService;

beforeEach(function () {
    $this->user = User::factory()->create();
    $this->service = app(DiagnosticService::class);
});

it('creates diagnostic with guest user', function () {
    $diagnostic = $this->service->createForGuest(session()->getId());
    
    expect($diagnostic)
        ->user_id->toBeNull()
        ->session_id->toBe(session()->getId())
        ->status->toBe('in_progress')
        ->current_phase->toBe(1);
});

it('maps domains to phases correctly', function () {
    $domains = DiagnosticDomain::with('phase')->get();
    
    $domains->each(function ($domain) {
        $expectedPhase = ceil($domain->id / 5);
        expect($domain->phase->order_sequence)->toBe($expectedPhase);
    });
});

it('converts guest diagnostic to user on registration', function () {
    $sessionId = 'test-session-123';
    $diagnostic = Diagnostic::factory()->guest()->create([
        'session_id' => $sessionId
    ]);
    
    $user = User::factory()->create();
    $this->service->convertGuestDiagnostics($sessionId, $user);
    
    expect($diagnostic->fresh())
        ->user_id->toBe($user->id)
        ->session_id->toBe($sessionId);
});
```

---

## 🚫 Forbidden Practices

### Database

```php
// ❌ FORBIDDEN: Creating new migrations in development
php artisan make:migration add_phase_to_diagnostics // DON'T DO THIS IN DEV!

// ❌ FORBIDDEN: Hardcoded values
$diagnostic->total_questions = 100; // Use config or constants

// ❌ FORBIDDEN: Direct DB queries
DB::table('diagnostics')->insert([...]); // Use Eloquent
```

### Security

```php
// ❌ FORBIDDEN: Disabling security features
$this->middleware('auth')->except(['store']); // DON'T bypass auth

// ❌ FORBIDDEN: Exposing sensitive data
return $user->makeVisible(['password']); // NEVER!

// ❌ FORBIDDEN: Trusting user input
$diagnostic = Diagnostic::find($request->diagnostic_id); // Validate ownership!
```

### Frontend

```vue
<!-- ❌ FORBIDDEN: Hardcoded URLs -->
<Link href="/assessments">Start</Link> <!-- Use route() helper -->

<!-- ❌ FORBIDDEN: Direct DOM manipulation -->
<script setup>
document.getElementById('theme').classList.add('dark') // Use reactive data
</script>

<!-- ❌ FORBIDDEN: Inline styles -->
<div style="background: blue; padding: 20px;"> <!-- Use Tailwind -->
```

---

## 📋 Code Review Checklist

### Before Submitting Code

- [ ] **Controllers**: Web use Inertia, API return JSON
- [ ] **Migrations**: Modified original files in dev (not created new)
- [ ] **Security**: No disabled features, proper validation
- [ ] **Routes**: Follow domain.resource.action pattern
- [ ] **Frontend**: TypeScript types defined, route() helper used
- [ ] **UI**: CSS variables used, rounded-2xl borders
- [ ] **Tests**: Comprehensive coverage with Pest
- [ ] **Documentation**: Business context in comments

---

## 🤖 AI Tool Instructions

When generating code for SecureStart™:

1. **ALWAYS** read this document first
2. **ALWAYS** check PRD.md for business requirements
3. **NEVER** create new migrations in development
4. **NEVER** disable security features
5. **ALWAYS** distinguish Web (Inertia) from API (JSON) controllers
6. **ALWAYS** use TypeScript for Vue components
7. **ALWAYS** include comprehensive tests

### Example Prompts

✅ **Good**: "Create DiagnosticService class for phase-based assessments following CODING-STANDARDS.md"
❌ **Bad**: "Build assessment system"

✅ **Good**: "Add phase_id to diagnostic_domains table by modifying original migration"
❌ **Bad**: "Create migration to add phase_id column"

---

**Remember**: Consistency and security are non-negotiable. When in doubt, refer to this document!