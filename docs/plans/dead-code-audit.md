# Dead Code Audit Report

**Date:** 2026-04-25
**Scope:** Full codebase scan (PHP backend, Vue/JS frontend, database, assets, tests)

---

## Summary

| Category | Count | Confidence |
|----------|-------|------------|
| Backup files (.bak, .disabled) | 39 | High |
| Unused page components (no route) | 40 | High |
| Unused components (never imported) | 22 | High |
| Unused controller methods | 1 | High |
| Unused middleware | 1 | High |
| Unused models (no production code) | 2 | High |
| Unused request classes | 2 | High |
| Unused services | 1 | High |
| Unused traits | 1 | High |
| Unused import classes | 7 | High |
| Unused seeders | ~65 | High |
| Unused env vars (.env.example) | 7 | High |
| Unused config sections | 17 | High |
| Dead data files | 1 | High |
| Unused JS utility files | 2 | High |
| Orphaned public images | ~45 | High |
| Duplicate migration timestamps | 1 pair | Medium |
| Broken enum references | 3 classes (missing) | High |
| Broken test references | 1 test file | High |

---

## 1. Backup Files (3 files) -- High Confidence

Stale copies with unresolved merge conflict markers or empty content.

| File | Issue |
|-----|-------|
| `resources/js/pages/tools/Hash.vue.bak` | Contains unresolved merge conflict markers (`<<<<<<< HEAD` / `>>>>>>>`) |
| `app/Http/Controllers/Admin/PBQAdminController.php.bak` | Stale backup copy |
| `resources/js/pages/admin/master/difficulty-levels/Index.vue.bak` | Empty file (0 lines) |

---

## 2. Disabled Vue Page Files (34 files) -- High Confidence

All files with `.disabled` suffix are excluded from Vite's glob import (`!./pages/**/*.disabled` in `app.ts`). These are dead code.

| Directory | Files |
|-----------|-------|
| `pages/admin/analytics/` | Courses.vue, Dashboard.vue, Engagement.vue, Revenue.vue, Users.vue (5) |
| `pages/admin/bot-monitoring/` | Dashboard.vue (1) |
| `pages/admin/course-difficulty-profiles/` | Create.vue, Edit.vue, Index.vue, Show.vue (4) |
| `pages/admin/instructors/` | Create.vue, Edit.vue, Index.vue, Show.vue (4) |
| `pages/admin/learner-progress/` | Index.vue, Show.vue (2) |
| `pages/admin/lessons/` | Create.vue, Edit.vue, Index.vue, Show.vue (4) |
| `pages/admin/level-indicators/` | Demo.vue (1) |
| `pages/admin/orders/` | Index.vue, Show.vue (2) |
| `pages/admin/pulse/` | Dashboard.vue (1, 1064 lines) |
| `pages/admin/proficiency-levels/` | Create.vue, Edit.vue, Index.vue, Show.vue (4) |
| `pages/admin/vouchers/` | Index.vue (1) |

Additionally, 2 have ` 2.disabled` variants (space in filename):
- `pages/admin/pulse/Dashboard.vue 2.disabled`
- `pages/admin/vouchers/Index.vue 2.disabled`

---

3. **Unused Page Components (no route renders them) (40 files)** -- High Confidence

These page-level Inertia components have no route pointing to them and no controller renders them.

| # | File |
|---|------|
| 1 | `pages/admin/Analytics.vue` |
| 2 | `pages/admin/ProductTypes.vue` |
| 3 | `pages/admin/SidebarLink.vue` |
| 4 | `pages/admin/UserDetailModal.vue` |
| 5 | `pages/admin/UserTracking.vue` |
| 6 | `pages/admin/user-tracking/Index.vue` |
| 7 | `pages/admin/user-tracking/OnlineUsers.vue` |
| 8 | `pages/admin/user-tracking/RecentActivities.vue` |
| 9 | `pages/admin/catalog/courses/EditDomain.vue` |
| 10 | `pages/admin/diagnostics/assessments/Show.vue` |
| 11 | `pages/admin/diagnostics/domains/Index.vue` |
| 12 | `pages/admin/diagnostics/items/Review.vue` |
| 13 | `pages/admin/diagnostics/items/Show.vue` |
| 14 | `pages/admin/diagnostics/items/Test.vue` |
| 15 | `pages/admin/master/difficulty-levels/DifficultyLevelModal.vue` |
| 16 | `pages/admin/master/question-levels/Index.vue` |
| 17 | `pages/admin/master/question-levels/QuestionLevelModal.vue` |
| 18 | `pages/admin/master/question-types/QuestionTypeModal.vue` |
| 19 | `pages/admin/master/usages/UsageModal.vue` |
| 20 | `pages/commerce/OrderHistory.vue` |
| 21 | `pages/learn/course/Exam.vue` |
| 22 | `pages/learn/course/Quiz.vue` |
| 23 | `pages/learn/course/Quiz1.vue` |
| 24 | `pages/learn/course/Results.vue` |
| 25 | `pages/learn/course/Review.vue` |
| 26 | `pages/learn/course/Review1.vue` |
| 27 | `pages/learn/domains/Review.vue` |
| 28 | `pages/learn/domains/Test.vue` |
| 29 | `pages/learn/initial-assessment/Prompt.vue` |
| 30 | `pages/learn/study-notes/KCGenerationHandler.vue` |
| 31 | `pages/learn/study-notes/Quiz.vue` |
| 32 | `pages/learn/study-notes/Sidebar.vue` |
| 33 | `pages/learn/study-notes/StudyNoteSidebar.vue` |
| 34 | `pages/learn/study-plan/AllTasks.vue` |
| 35 | `pages/learn/study-plan/SessionTracker.vue` |
| 36 | `pages/learn/study-plan/SettingsModal.vue` |
| 37 | `pages/learn/study-plan/Setup.vue` |
| 38 | `pages/learn/study-plan/Wizard.vue` |
| 39 | `pages/learn/StudyFlow.vue` |
| 40 | `pages/learn/StudyFlowMobile.vue` |

**Note:** `StudyFlow.vue` and `StudyFlowMobile.vue` both import `data/study.json` -- making that data file dead as well.

---

## 4. Unused Components (never imported) (22 files) -- High Confidence

### Standalone dead components (6)

| Component | File |
|-----------|------|
| KnowledgeMilestoneInertia | `components/learn/KnowledgeMilestoneInertia.vue` |
| CircularLevelIndicator | `components/level-indicators/CircularLevelIndicator.vue` |
| LevelVisualization | `components/level-indicators/LevelVisualization.vue` |
| CompactLevelIndicator | `components/level-indicators/CompactLevelIndicator.vue` |
| BarChartLevelIndicator | `components/level-indicators/BarChartLevelIndicator.vue` |
| RSADocumentation | `components/RSADocumentation.vue` |
| AESDocumentation | `components/AESDocumentation.vue` |
| BCryptDocumentation | `components/BCryptDocumentation.vue` |

### Barrel-exported shadcn/ui sub-components never individually imported (14)

These are exported from `index.ts` barrel files but never directly consumed by any rendered page or component:

- `shadcn/ui/sidebar/SidebarMenuButtonChild.vue`
- `shadcn/ui/sidebar/SidebarMenuAction.vue`
- `shadcn/ui/sidebar/SidebarMenuBadge.vue`
- `shadcn/ui/sidebar/SidebarMenuSkeleton.vue`
- `shadcn/ui/sidebar/SidebarSeparator.vue`
- `shadcn/ui/sidebar/SidebarInput.vue`
- `shadcn/ui/pagination/PaginationLast.vue`
- `shadcn/ui/calendar/CalendarCellTrigger.vue`
- `shadcn/ui/range-calendar/RangeCalendarCellTrigger.vue`
- `shadcn/ui/range-calendar/RangeCalendarNextButton.vue`
- `shadcn/ui/range-calendar/RangeCalendarPrevButton.vue`
- `shadcn/ui/carousel/CarouselNext.vue`
- `shadcn/ui/carousel/CarouselPrevious.vue`
- `shadcn/ui/command/CommandDialog.vue`
- `shadcn/ui/toggle-group/ToggleGroupItem.vue`
- `shadcn/ui/v-calendar/Calendar.vue`

---

## 5. Unused Controller Methods (1) -- High Confidence

| File | Method | Line |
|-----|--------|------|
| `app/Http/Controllers/Legal/PrivacyController.php` | `refund()` | 105 |

Renders `legal/RefundPolicy` but no route points to this method.

---

## 6. Unused Middleware (1) -- High Confidence

| File | Alias |
|-----|-------|
| `app/Http/Middleware/EnsureProductIsAccessible.php` | (not registered) |

Written as a reusable access-control middleware but never registered in `bootstrap/app.php` or used in any route.

---

## 7. Unused Models (no production code references) (2) -- High Confidence

| Model | File | Notes |
|-------|------|-------|
| `Ability` | `app/Models/Ability.php` | Only referenced in tests (`AbilityTest.php`, `UserAbilityServiceTest.php`). No other model has an `abilities()` relationship. |
| `LearningStage` | `app/Models/LearningStage.php` | Only referenced in seeders. No controller, service, or other model accesses it. |

Both have migrations and database tables but zero production code usage.

---

## 8. Unused Request Classes (2) -- High Confidence

| File | Notes |
|-----|-------|
| `app/Http/Requests/CreatePaymentRequest.php` | Validation rules for orders/gateways/billing -- never imported by any controller |
| `app/Http/Requests/StoreCourseRequest.php` | `CourseController::store()` uses inline `$request->validate()` instead |

---

## 9. Unused Services (1) -- High Confidence

| File | Notes |
|-----|-------|
| `app/Services/GoogleAnalyticsService.php` | Actually **IS used** -- referenced in `resources/views/app.blade.php` (line 30-31). NOT dead. |

Correction: After verification, GoogleAnalyticsService is live. No unused services found.

---

## 10. Unused Traits (1) -- High Confidence

| File | Notes |
|-----|-------|
| `app/Traits/AuditableModel.php` | Wraps `OwenIt\Auditing\Auditable` but no model `use`s it. `PrivacySetting` directly implements `Auditable` instead. |

---

## 11. Unused Import Classes (7) -- High Confidence

All classes in `app/Imports/` that are never instantiated or imported anywhere:

| Class | File |
|-------|------|
| `DiagnosticsImport` | `app/Imports/DiagnosticsImport.php` |
| `FlashcardsImport` | `app/Imports/FlashcardsImport.php` |
| `ResourcesImport` | `app/Imports/ResourcesImport.php` |
| `StudyNotesImport` | `app/Imports/StudyNotesImport.php` |
| `VideosImport` | `app/Imports/VideosImport.php` |
| `MultipleSheetImport` | `app/Imports/MultipleSheetImport.php` |
| `CoursesImport` | `app/Imports/CoursesImport.php` (only referenced by MultipleSheetImport) |

---

## 12. Unused Seeders (~65 files) -- High Confidence

### DomainsSeeder (1 file)
| File | Notes |
|-----|-------|
| `database/seeders/DomainsSeeder.php` | Legacy/renamed copy of `DomainSeeder`. Only `DomainSeeder::class` is called in DatabaseSeeder. |

### StudyNotes seeders (~60 files, permanently commented out)
| Directory | Notes |
|-----------|-------|
| `database/seeders/StudyNotes/` | All seeders are commented out in DatabaseSeeder (lines 72-93) with a TODO note. Includes ~60 concrete seeders (D1L1T1Seeder, etc.), abstract base class, and duplicate variants (D1L5Seeder vs D1L5Seeder_new.php, D1L6Seeder vs D1L6Seeder_new.php). |

### Questions seeders (~10 files)
| Directory | Notes |
|-----------|-------|
| `database/seeders/Questions/` | Contains JSON data files and subdirectories but no seeder references them. |

---

## 13. Unused Env Vars (.env.example) (7) -- High Confidence

| Env Var | Notes |
|---------|-------|
| `PHP_CLI_SERVER_WORKERS` | Laravel built-in server setting, not read via `env()` |
| `BCRYPT_ROUNDS` | Handled by bcrypt internally |
| `VITE_APP_NAME` | Used only in Vite/JS build, never in PHP |
| `POSTHOG_API_KEY` | Never referenced in any PHP file |
| `POSTHOG_API_HOST` | Never referenced in any PHP file |
| `POSTHOG_PROJECT_ID` | Never referenced in any PHP file |
| `POSTHOG_ENABLED` | Never referenced in any PHP file |

---

## 14. Unused Config Sections (17 keys) -- High Confidence

### config/privacy.php (11 keys)

Only `privacy.current_version`, `privacy.anonymization.*`, and `privacy.consent` (tests only) are used in production code.

| Unused Key |
|------------|
| `privacy.versions` |
| `privacy.retention` |
| `privacy.cleanup` |
| `privacy.consent` |
| `privacy.rights` |
| `privacy.access` |
| `privacy.portability` |
| `privacy.erasure` |
| `privacy.breach_response` |
| `privacy.notifications` |
| `privacy.contacts` |

### config/sentry.php (6 keys)

The entire Sentry config exists but is never used in application code.

| Unused Key |
|------------|
| `SENTRY_LARAVEL_DSN` |
| `SENTRY_RELEASE` |
| `SENTRY_SAMPLE_RATE` |
| `SENTRY_TRACING_ENABLED` |
| `SENTRY_TRACING_SAMPLE_RATE` |
| `SENTRY_THROW_EXCEPTION` |

---

## 15. Dead Data Files (1) -- High Confidence

| File | Notes |
|-----|-------|
| `resources/js/data/study.json` | Only imported by `StudyFlow.vue` and `StudyFlowMobile.vue` (both dead pages, no routes) |

---

## 16. Unused JS Utility Files (2) -- High Confidence

| File | Functions |
|-----|-----------|
| `resources/js/services/domainService.ts` | `getDomains`, `getDomain`, `getLessonsByDomain`, `getTopicsByLesson`, `startAssessment`, `submitAssessmentAnswer`, `completeAssessment` -- all unused |
| `resources/js/terminal/tokenize.ts` | `tokenize()` -- exported but never consumed |

---

## 17. Dead Composable Functions (3) -- High Confidence

| File | Dead Functions |
|-----|----------------|
| `resources/js/composables/useAppearance.ts` | `updateTheme()`, `initializeTheme()` -- both exported but never imported |
| `resources/js/composables/useTools.ts` | `csrfToken()` -- exported but never imported; all tool pages define their own local version |

---

## 18. Orphaned Public Images (~45 files) -- High Confidence

### Logo variants (4)
- `public/images/logo1.png`
- `public/images/logo2.png`
- `public/images/logo.jpg`
- `public/images/favicon.png`

### PBQ images (35)
- `public/images/PBQ1.png`
- `public/images/pbq_background.svg`
- `public/images/pbq/A.png` through `U.png` (26 letter images)
- `public/images/pbq/FA.png`, `FB.png`
- `public/images/pbq/PBQ1.png` through `PBQ5.png`
- `public/images/pbq/cysa1.png`

### Vendor logos (3)
- `public/images/vendors/isaca.png`
- `public/images/vendors/comptia.jpeg`
- `public/images/vendors/997c44fb-1cb3-42a8-af42-d3321865150b.png`

### Question images (1)
- `public/images/questions/1.png`

### Orphaned study-note images (3)
- `public/images/study-notes/1/lFsT0UM6vzr9tiyZ0ZKJCJFPZ4p9KXggJvcPi1yy.png`
- `public/images/study-notes/1/JfG3ShIBBGqdMAf5PmLKajg325ol5kanK2GWzi85.png`
- `public/images/study-notes/1/kDHV6iTbmez9RT2OgNHmvC5QmBXoIhJUFpuRmia4.png`

---

## 19. Duplicate Migration Timestamps (1 pair) -- Medium Confidence

| Migration 1 | Migration 2 |
|-------------|-------------|
| `database/migrations/2026_04_02_000001_create_course_levels_table.php` | `database/migrations/2026_04_02_000001_create_vendors_table.php` |

Timestamp collision may cause non-deterministic migration ordering if `course_levels` has a foreign key dependency on `vendors`.

---

## 20. Broken Enum References (3 missing classes) -- High Confidence

`app/Enums/PaymentGateway.php` references classes that **do not exist**:

| Line | Missing Class |
|------|---------------|
| 9 | `App\Http\Controllers\Webhook\StripeWebhookController` |
| 10 | `App\Http\Controllers\Webhook\RazorpayWebhookController` |
| 11 | `App\Http\Controllers\Webhook\PaypalWebhookController` |
| -- | `App\Services\PaypalPaymentService` |

These would cause fatal errors if the `PaymentGateway` enum's `webhookHandler()` or `paymentService()` methods are invoked for any of these cases.

---

## 21. Broken Test References (1 file) -- High Confidence

| File | Issue |
|-----|-------|
| `tests/Unit/UserAbilityServiceTest.php` | Imports `App\Services\UserAbilityService` which does not exist in `app/Services/` |

This test file will fail to autoload.

---

## 22. Miscellaneous

### .DS_Store files (19 scattered)
macOS metadata artifacts that should be in `.gitignore`.

### Duplicate Vue page files (2)
| File | Notes |
|-----|-------|
| `pages/learn/course/Quiz1.vue` | Apparent duplicate of `Quiz.vue` |
| `pages/learn/course/Review1.vue` | Apparent duplicate of `Review.vue` |

---

## Execution Plan

**Fix first** (actively broken):
1. `app/Enums/PaymentGateway.php` — references 3 missing webhook controllers + PaypalPaymentService. The `webhookHandler()` and `paymentService()` methods are dead code (never called). Remove the broken imports and the two dead methods.
2. `tests/Unit/UserAbilityServiceTest.php` — imports non-existent `UserAbilityService`, breaks test suite autoload. Also delete `Ability` model (zero production usage) and `LearningStage` model (zero production usage) with their seeders.
3. Duplicate migration timestamps (`2026_04_02_000001_*`) — rename vendors to `000002` to avoid non-deterministic ordering.

**Safe deletes** (low risk, big noise reduction ~130 files):
- .bak files (3)
- Unused pages with no routes (40)
- Unused standalone components (6: KnowledgeMilestoneInertia, level indicators, documentation components)
- Unused PHP files: EnsureProductIsAccessible middleware, AuditableModel trait, CreatePaymentRequest, StoreCourseRequest, all 7 app/Imports/
- `resources/js/data/study.json`, `domainService.ts`, `terminal/tokenize.ts`
- `DomainsSeeder.php`, the `StudyNotes/` seeders directory (~60 files), `database/seeders/Questions/`
- Dead composable exports (`updateTheme`, `initializeTheme`, `csrfToken`)

**Defer / discuss:**
- `.disabled` files (34) — intentionally parked V2 work. Keep for now.
- Orphaned images (~45) — need to verify none are loaded dynamically via DB paths before deleting.
- shadcn barrel-exported components — safe but noisy; low priority.
- Unused env vars and config keys — cosmetic, do last.

**Suggested order:** Fix broken enum → fix test → rename migration → batch-delete safe PHP dead code → batch-delete safe JS/Vue dead code.

## Estimated Impact

| Action | Files Affected | Risk |
|--------|---------------|------|
| **Safe to delete** | ~130 | Low -- all verified as unused |
| **Needs review before delete** | ~34 (.disabled files) | Medium -- may be intentionally disabled for future use |
| **Needs fix (not delete)** | 4 | High -- broken enum references, broken test, duplicate migration timestamps |
