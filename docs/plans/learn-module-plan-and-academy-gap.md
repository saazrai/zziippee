# Learn Module Plan and Academy Gap Analysis

## Objective
- Stabilize and complete the Learn module so enrolled users can reliably access lessons, study notes, resources, study plans, and exam flows.
- Close the highest-impact parity gaps with `../academy` without importing non-V1 or social features by default.

## MVP scope (approved)
- Working entry: `/learn/{product}` loads for enrolled users.
- Working navigation and render for: `ProductHome`, `Lessons`, `StudyNotes`, `Resources` (videos/documents/flashcards), and `Exams` index.
- Empty-state compatible pages (no hard dependencies on full progress analytics or adaptive learning).
- No social/gamification/stage engine in MVP.

## Current blockers (must-fix first)
- `learn.product` route points to a missing controller method in `app/Http/Controllers/Api/CourseController.php`.
- Enrollment middleware expects `course` route param while Learn route uses `product`.
- Enrollment timestamp usage is inconsistent (`enrolled_at` in controller usage vs `purchased_at` in migration).
- Learn pages reference route names that are not fully defined in `routes/web.php`.

## Implementation plan

### Phase 1 - Entry flow and routing integrity
1. Implement `learn(Product $product)` in `app/Http/Controllers/Api/CourseController.php`.
2. Decide one access-control pattern:
   - use `EnsureProductIsAccessible` for product routes, or
   - update `EnsureUserEnrolled` to resolve both `course` and `product`.
3. Define all Learn named routes used by frontend pages in `resources/js/pages/Learn/**`.
4. Verify route-model binding and Ziggy route generation for all Learn links.

### Phase 2 - Data contract alignment
1. Standardize enrollment date field usage across migration, model serialization, and controller queries.
2. Add safe defaults/null handling for Learn page props (progress, study plan, resources).
3. Fix runtime issue in `resources/js/pages/Courses/Progress.vue` (`props` usage without assignment).

### Phase 3 - Learn feature wiring
1. Wire controller methods for:
   - lessons index,
   - study notes list/show,
   - resources index/videos/documents/flashcards,
   - study plan index/wizard/tasks,
   - domains index/show,
   - exams index.
2. Ensure each page receives minimal required payloads for initial render (no hard failures on empty data).
3. Remove/retire duplicate backup frontend files after active-import verification.

### Phase 4 - Validation and hardening
1. Run route smoke checks for guest, authenticated-not-enrolled, and enrolled users.
2. Run frontend build and fix import case-sensitivity issues for Linux CI parity.
3. Add/update targeted feature tests for Learn entry and core route protections.

## To-do list (execution order)
- [ ] Implement `CourseController::learn(Product $product)` and return Learn landing page.
- [ ] Fix middleware mismatch for product-based Learn routes.
- [ ] Add missing Learn named routes in `routes/web.php` used by active pages.
- [ ] Normalize enrollment timestamp field (`enrolled_at` vs `purchased_at`) and usages.
- [ ] Fix `resources/js/pages/Courses/Progress.vue` props runtime bug.
- [ ] Add controller handlers for MVP sub-sections: lessons, study notes, resources, exams.
- [ ] Provide fallback payload shapes for empty datasets to prevent page crashes.
- [ ] Validate all Learn links from Dashboard/MyCourses/Course pages.
- [ ] Add integration tests for Learn access and core route availability.
- [ ] Defer StudyPlan advanced flows and stage/progression engines to post-MVP.

## MVP file import shortlist from `../academy`

Only import/create these first. Everything else remains deferred.

### Must-have (MVP)
- Controllers:
  - `app/Http/Controllers/Learn/CourseController.php`
  - `app/Http/Controllers/Learn/LessonController.php`
  - `app/Http/Controllers/Learn/StudyNotesController.php`
  - `app/Http/Controllers/Learn/ResourceController.php`
  - `app/Http/Controllers/Learn/ExamController.php`
- Models:
  - `app/Models/Video.php`
  - `app/Models/Flashcard.php`
  - `app/Models/Resource.php`
- Migrations:
  - `database/migrations/2024_06_14_205108_create_question_topic_table.php`
  - `database/migrations/2024_07_05_201114_create_resources_table.php`
  - `database/migrations/2024_07_06_130428_create_videos_table.php`
  - `database/migrations/2024_07_19_024822_create_flashcards_table.php`
- Seeders:
  - `database/seeders/StudyNoteSeeder.php` (or `StudyNotesSeeder.php`, choose one canonical entrypoint)
  - `database/seeders/VideoSeeder.php`
  - `database/seeders/FlashCardSeeder.php`
  - `database/seeders/ResourceSeeder.php`

### Nice-to-have (post-MVP)
- `app/Models/StudyPlan.php`, `app/Models/StudyPlanDailyTask.php`, `app/Models/StudySession.php`
- `database/migrations/2024_12_01_000002_create_study_plans_table.php`
- `database/migrations/2024_12_01_000002_create_study_sessions_table.php`
- `database/migrations/2025_05_24_082643_create_tasks_table.php`
- `database/seeders/LearningStagesSeeder.php`, `database/seeders/AdaptiveStudyNotesSeeder.php`

---

## Missing files from `../academy` (Learn-relevant)

This list is intentionally focused on Learn functionality and excludes broad admin/social/ecommerce surfaces unless directly needed.

### A) Missing controllers
High-priority parity candidates:
- `app/Http/Controllers/Learn/CourseController.php`
- `app/Http/Controllers/Learn/LessonController.php`
- `app/Http/Controllers/Learn/StudyNotesController.php`
- `app/Http/Controllers/Learn/ResourceController.php`
- `app/Http/Controllers/Learn/StudyPlanController.php`
- `app/Http/Controllers/Learn/DomainController.php`
- `app/Http/Controllers/Learn/ExamController.php`
- `app/Http/Controllers/Learn/TopicController.php`

API parity candidates used by richer Learn pages:
- `app/Http/Controllers/Api/ProgressController.php`
- `app/Http/Controllers/Api/StudyNotesController.php`
- `app/Http/Controllers/Api/StudyPlanController.php`
- `app/Http/Controllers/Api/ActivityTrackingController.php`

### B) Missing models
Core Learn models likely needed for current page expectations:
- `app/Models/StudyPlan.php`
- `app/Models/StudyPlanDailyTask.php`
- `app/Models/Video.php`
- `app/Models/Flashcard.php`
- `app/Models/Resource.php`
- `app/Models/TopicProgress.php`
- `app/Models/UserLessonProgress.php`
- `app/Models/UserCourseProgress.php`
- `app/Models/UserProductProgress.php`
- `app/Models/UserActivity.php`
- `app/Models/StudySession.php`
- `app/Models/StudyNoteView.php`

### C) Missing migrations
Directly relevant Learn schema gaps:
- `database/migrations/2024_06_14_205108_create_question_topic_table.php`
- `database/migrations/2024_06_14_1650004_create_lesson_topic_table.php`
- `database/migrations/2024_07_05_201114_create_resources_table.php`
- `database/migrations/2024_07_06_130428_create_videos_table.php`
- `database/migrations/2024_07_19_024822_create_flashcards_table.php`
- `database/migrations/2024_12_01_000002_create_study_plans_table.php`
- `database/migrations/2024_12_01_000002_create_study_sessions_table.php`
- `database/migrations/2024_12_08_000003_create_study_note_views_table.php`
- `database/migrations/2024_12_09_000006_create_topic_progress_table.php`
- `database/migrations/2025_05_06_135208_create_user_lesson_progress_table.php`
- `database/migrations/2025_05_06_135249_create_user_course_progress_table.php`
- `database/migrations/2025_05_06_140710_create_user_product_progress_table.php`
- `database/migrations/2025_05_24_000002_create_domain_tests_table.php`
- `database/migrations/2025_05_24_082643_create_tasks_table.php`
- `database/migrations/2025_06_28_160748_create_learning_stages_table.php`
- `database/migrations/2025_06_28_160751_create_user_stage_progress_table.php`

### D) Missing seeders
Seeders that back Learn data-rich pages:
- `database/seeders/StudyNoteSeeder.php` and `database/seeders/StudyNotesSeeder.php`
- `database/seeders/VideoSeeder.php`
- `database/seeders/FlashCardSeeder.php`
- `database/seeders/ResourceSeeder.php`
- `database/seeders/LessonsSeeder.php`
- `database/seeders/LessonContentSeeder.php`
- `database/seeders/TopicContentSeeder.php`
- `database/seeders/LearningStagesSeeder.php`
- `database/seeders/AdaptiveStudyNotesSeeder.php`

## Import guidance
- Do not bulk-copy all missing files from `academy`.
- Start with MVP shortlist only, then expand after all MVP routes/pages are stable.
- Keep social/peer/gamification migrations and controllers out unless explicitly in scope.
