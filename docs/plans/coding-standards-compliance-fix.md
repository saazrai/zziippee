# Coding Standards Compliance Fix Plan

**Date**: 2026-04-15  
**Status**: Ready for Implementation  
**Priority**: High

---

## 🎯 Objective

Bring the codebase into full compliance with `/docs/CODING-STANDARDS.md` by addressing 4 key violations:

1. Remove all inline styles (20+ instances)
2. Create service layer for frontend API calls
3. Verify migration compliance
4. Ensure consistent naming conventions

---

## 📋 Implementation Plan

### Phase 1: Create Service Layer (Priority: HIGH)

**Goal**: Move all API calls from components to dedicated service files

**Tasks**:
1. Create `resources/js/services/` directory structure
2. Create `pbqService.ts` for PBQ-related API calls
3. Create `orderService.ts` for order/payment API calls
4. Create `toolService.ts` for crypto tool API calls
5. Create `adminService.ts` for admin dashboard API calls
6. Create `domainService.ts` for domain/assessment API calls
7. Update all components to use services instead of direct API calls

**Files to Update**:
- `resources/js/pages/pbq/Index.vue` → `pbqService.ts`
- `resources/js/pages/commerce/OrderHistory.vue` → `orderService.ts`
- `resources/js/pages/commerce/Checkout.vue` → `orderService.ts`
- `resources/js/pages/tools/Bcrypt.vue` → `toolService.ts`
- `resources/js/pages/tools/AES.vue` → `toolService.ts`
- `resources/js/pages/tools/RSA.vue` → `toolService.ts`
- `resources/js/pages/admin/Dashboard.vue` → `adminService.ts`
- `resources/js/pages/learn/domains/Test.vue` → `domainService.ts`

---

### Phase 2: Remove Inline Styles (Priority: HIGH)

**Goal**: Replace all inline styles with Tailwind classes

**Tasks**:
1. Identify all inline style patterns
2. Create utility classes for dynamic values
3. Replace inline styles with Tailwind equivalents

**Files to Fix**:
- `resources/js/pages/certifications/Show.vue` (4 instances)
- `resources/js/pages/Index.vue` (2 instances)
- `resources/js/pages/products/Show.vue` (2 instances)
- `resources/js/pages/settings/Appearance.vue` (3 instances)
- `resources/js/pages/commerce/OrderStatus.vue` (2 instances)
- `resources/js/pages/commerce/Checkout.vue` (7 instances)
- `resources/js/pages/learn/topics/Index.vue` (1 instance)
- `resources/js/pages/learn/StudyFlowMobile.vue` (1 instance)
- `resources/js/pages/learn/StudyFlow.vue` (4 instances)
- `resources/js/pages/settings/Password.vue` (1 instance)
- `resources/js/pages/learn/Dashboard.vue` (2 instances)

---

### Phase 3: Verify Migration Compliance (Priority: MEDIUM)

**Goal**: Ensure no new migration files were created in DEV

**Tasks**:
1. Review recent migration files for new table creation
2. Check if migrations modify existing tables
3. If violations found, refactor to modify original migrations
4. Document migration changes

**Migrations to Review**:
- `2026_04_07_000003_create_pbq_attempts_table.php`
- `2026_04_11_000003_create_learning_stages_table.php`
- `2026_04_11_093541_create_question_topic_table.php`
- `2026_04_11_000001_create_product_types_table.php`
- `2026_04_11_000002_create_product_product_type_table.php`
- `2026_04_11_000005_create_study_note_block_stages_table.php`

---

### Phase 4: Final Verification (Priority: LOW)

**Goal**: Ensure all standards are met

**Tasks**:
1. Run Grep to verify no remaining inline styles
2. Verify all API calls go through services
3. Confirm no relative imports in Vue/TS files
4. Test all updated components

---

## ✅ Acceptance Criteria

- [ ] No inline styles in Vue components (except dynamic values that require CSS variables)
- [ ] All API calls use service layer
- [ ] No relative imports (`../`) in Vue/TS files
- [ ] All components use `@/` aliases
- [ ] PascalCase for Vue components
- [ ] lowercase kebab-case for folders
- [ ] Web controllers return Inertia, API controllers return JSON

---

## 📊 Estimated Effort

| Phase | Complexity | Estimated Time |
|-------|------------|----------------|
| Phase 1: Service Layer | Medium | 2-3 hours |
| Phase 2: Inline Styles | Medium | 1-2 hours |
| Phase 3: Migration Review | Low | 30-60 min |
| Phase 4: Verification | Low | 30 min |
| **Total** | | **4-6 hours** |

---

## 🔧 Implementation Notes

### Service Layer Pattern

```typescript
// resources/js/services/pbqService.ts
import axios from 'axios';

export const getPbqs = async (params?: { per_page?: number }) => {
    const { data } = await axios.get<{ pbqs: PbqListItem[] }>('/api/v1/pbqs', { params });
    return data.pbqs;
};

// Component usage
import { getPbqs } from '@/services/pbqService';

const fetchList = async () => {
    items.value = await getPbqs({ per_page: 50 });
};
```

### Inline Style Replacement

**Before**:
```vue
<div style="font-size:10px">Text</div>
<div :style="`grid-template-columns: repeat(${count}, 1fr)`">
```

**After**:
```vue
<div class="text-[10px]">Text</div>
<div :style="{ gridTemplateColumns: `repeat(${count}, 1fr)` }" class="grid gap-1.5">
```

---

## 🚨 Non-Negotiables

- **DO NOT** create new migration files in DEV
- **DO NOT** use inline styles (use Tailwind or CSS variables)
- **DO NOT** make API calls directly in components
- **DO** use `@/` aliases for all imports
- **DO** follow folder naming conventions

---

## 📝 Pre-Implementation Checklist

- [ ] Backup current branch
- [ ] Review all files to be modified
- [ ] Create feature branch for changes
- [ ] Set up testing environment

---

**STATUS**: Ready for implementation
