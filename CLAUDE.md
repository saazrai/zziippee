# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

zziippee is a Laravel 13 + Inertia.js + Vue 3 + TypeScript e-learning platform selling certification exam prep products. The stack includes Laravel Reverb for WebSockets, spatie/laravel-permission for RBAC, Razorpay + Stripe for payments, and Laravel Auditing for compliance.

## Key Commands

```bash
# PHP backend
Composer install && cp .env.example .env && php artisan key:generate
php artisan migrate:fresh --seed          # Reset database
php artisan serve                          # Start dev server (port 8000)
./vendor/bin/pest                          # Run all tests
./vendor/bin/pest tests/Feature/SomeTest.php  # Single test file
./vendor/bin/pest --filter=test_name       # Single test
php artisan pint --test                   # Format code
./vendor/bin/phpstan                      # Static analysis

# JavaScript/Vue frontend
npm run dev                                # Vite dev server (port 5173)
npm run build                              # Production build
npm run test                               # Vitest (run once)
npm run test:watch                         # Vitest (watch mode)
npm run lint                               # ESLint with fix
npm run format                             # Prettier format

# Full stack development
# Vite runs on 5173, Laravel on 8000. Vite proxies to Laravel for SSR.
# Run both: npm run dev & php artisan serve
```

## Architecture

### Backend (PHP/Laravel)

- **Routes**: `routes/web.php` (web + Inertia pages), `routes/api.php` (REST API under `/api/*`), `routes/admin.php` (admin panel, included from web.php), `routes/auth.php`, `routes/settings.php`
- **Controllers**: Namespaced by area — `App\Http\Controllers\Admin\` (admin panel), `App\Http\Controllers\Api\` (REST API), `App\Http\Controllers\Learn\` (learning hub), `App\Http\Controllers\Auth\` (auth flows), `App\Http\Controllers\Tools\` (crypto tools), `App\Http\Controllers\WebhookController\` (payment webhooks)
- **Models**: 28+ Eloquent models in `app/Models/`. Core domain: `Product` → `Course` → `Domain`/`Topic` → `Lesson`/`Concept` → `Question`/`PBQ`. Commerce: `Order` → `OrderItem` → `Payment`/`Enrollment`. All models extend `App\Models\BaseModel`
- **Enums**: `EnrollmentStatus`, `OrderStatus`, `PaymentGateway`, `PaymentStatus`
- **Middleware**: `AdminAccess`, `EnsureUserEnrolled`, `CheckCookieConsent`, `CheckPrivacyConsent`, `ContentSecurityPolicy`, `HandleInertiaRequests` (shares props with Inertia)
- **Events/Listeners**: Domain events (`EnrollmentCreatedEvent`, `PaymentConfirmedEvent`, `RefundProcessedEvent`) with listener classes in `app/Listeners/`
- **Requests**: Form request validation in `app/Http/Requests/`

### Frontend (Vue 3 + Inertia)

- **Entry**: `resources/js/app.ts` — Inertia app with Pinia stores, Ziggy routing
- **Pages**: `resources/js/pages/` — Inertia page components organized by area (`Admin/`, `Learn/`, `auth/`, `tools/`, `pbq/`, `commerce/`)
- **Components**: Shared UI in `resources/js/components/`, shadcn/ui primitives under `components/shadcn/ui/`
- **Stores**: Pinia stores in `resources/js/stores/` (e.g., `sidebarStore`)
- **Styling**: Tailwind CSS 4 + @tailwindcss/forms + @tailwindcss/typography, theme system with dark mode support

### Admin Panel

Admin routes under `/admin/*`, protected by `AdminAccess` middleware + spatie roles/permissions. Sections: dashboard, users, permissions, catalog (vendors/courses/domains/topics/PBQs), questions, products, enrollments, orders, payments/refunds, exam settings, system logs.

### Key Domain Flows

1. **Purchase**: Product browse → Checkout → Payment (Razorpay/Stripe) → Webhook → Enrollment created
2. **Learning**: `/learn/{product}` → study notes, lessons, flashcards, videos, exams, study plan — gated by `EnsureUserEnrolled` middleware
3. **PBQs**: Performance-based questions with session tracking (`PBQAttempt`), drag-and-drop builder in admin

### Testing

- PHP: Pest (extends PHPUnit) in `tests/Feature/`, `tests/Unit/`, `tests/Browser/` (Laravel Dusk). All tests use `RefreshDatabase` trait with PostgreSQL
- JS: Vitest in `tests/js/`. Setup at `tests/js/setup.ts`. Tests cover Vue components (`AppShell`, `AppearanceTabs`) and composables (`useInitials`, `useToast`, `useTheme`)

### Important Conventions

- **Migrations**: During development, modify original migration files rather than creating new ones (see `.cursor/rules/laravel-migrations.mdc`). After changes: `php artisan migrate:fresh --seed`
- **API versioning**: All public API routes are under `/api/*`
- **PBQ model**: Central to the assessment system — stores JSON question definition, links to courses/topics via pivot tables, tracks attempts
- **PII**: `App\Helpers\PIIRedaction` helper for data anonymization
