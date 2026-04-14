# Coding Standards (FINAL)

**Purpose**: Enforce consistent, secure, scalable code for humans and AI.

---

## 🚨 Non‑Negotiables

### Migrations
- DEV → modify existing migrations
- PROD → create new migrations

```php
// ✅ DEV
Schema::create('pbqs', fn (Blueprint $t) => $t->id());
```

### Security
- Never disable CSRF/auth/validation
- Never expose sensitive data
- Always validate ownership

```php
// ❌
return ['password' => $user->password];
// ✅
return new UserResource($user);
```

### Controllers
- Web → Inertia
- API → JSON

```php
// Web
return Inertia::render('exam/Index');
// API
return response()->json(['data' => $exam]);
```

---

## 🏷️ Naming

- Backend: PascalCase (classes), camelCase (methods), snake_case (DB)
- Frontend:
  - folders → lowercase (kebab-case)
  - Vue → PascalCase.vue
  - TS → camelCase.ts

```ts
// ✅
PBQCard.vue
useExamTimer.ts
```

⚠️ Case sensitivity matters (Linux):
```ts
// ❌
import Card from '@/Components/Card.vue'
// ✅
import Card from '@/components/Card.vue'
```

---

## 📁 Structure

```
resources/js/
├── pages/
│   └── exam/Index.vue
├── components/
├── layouts/
├── composables/
├── stores/      # Pinia
├── services/    # API layer
├── utils/
└── types/
```

---

## 🔗 Imports (MANDATORY)

- Use aliases ONLY (`@/`)
- No relative paths

```ts
// ✅
import Card from '@/components/pbq/QuestionCard.vue'
// ❌
import Card from '../../../components/...'
```

### Config
```ts
// vite.config.ts
alias: { '@': path.resolve(__dirname, 'resources/js') }
```
```json
// tsconfig.json
"paths": { "@/*": ["resources/js/*"] }
```

---

## 🧠 Architecture

- State → Pinia only
- API → services only
- No API calls in components

```ts
// services/examService.ts
export const getExams = () => axios.get('/api/exams')
```

---

## 🛣️ Routes

- Use route() helper
- Naming: domain.resource.action

```vue
<Link :href="route('assessments.index')" />
```

---

## 🎨 UI

- Tailwind only
- No inline styles
- Use rounded-2xl

---

## 🧪 Testing

- Use Pest
- Test services + core logic

```php
it('creates exam', function () {
    expect(true)->toBeTrue();
});
```

---

## 🚫 Forbidden

- New migrations in DEV
- Relative imports
- Inline styles
- Direct DB queries
- Deleting features without approval

---

## 🤖 AI Rules

- Follow this document strictly
- Reject violating code
- Use TypeScript + services + Pinia
- Do not delete existing functionality

---

## 🧼 Clean Code (MANDATORY)

- Functions → one responsibility, small (≤15 lines)
- Names → intention‑revealing (no abbreviations)
- No duplication (DRY)
- Prefer self‑documenting code over comments
- Fail fast → explicit error handling
- No magic values → use constants

### Example
```ts
// ❌ Bad
function proc(u:any){ if(u.s===1){ send(u) } }

// ✅ Good
const ACTIVE_STATUS = 1

function sendWelcomeEmail(user: User) {
  if (!isActive(user)) throw new Error('Inactive user')
  emailService.sendWelcome(user)
}

function isActive(user: User) {
  return user.status === ACTIVE_STATUS
}
```
---

## ✅ Checklist

- Correct controller type
- No new migrations (DEV)
- Naming correct
- Secure code
- Uses aliases + services

---

**STATUS: FINAL**