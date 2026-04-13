# Study Notes UI/UX Redesign Plan

## Context

Three targeted issues to fix, plus visual polish:
1. **Focus Mode button is broken** — provide/inject is wired backwards, so the button does nothing
2. **Light theme has no visual hierarchy** — everything renders the same off-white, sections are indistinguishable  
3. **Right blocks sidebar needs improvement** — keep it, but give it meaningful titles and fix misleading opacity on completed blocks
4. **Typography & spacing** — content is too dense for sustained reading

The second screenshot confirms: left sidebar collapse already works well. Keep the two-column layout (left nav + blocks sidebar). Fix the details.

---

## Bug Fix 1: Focus Mode Button Does Nothing (Critical)

### Root Cause

`StudyLayout.vue` calls `provide('isFocusMode', ...)` and `provide('toggleFocusMode', ...)`. `Show.vue` calls `inject('toggleFocusMode', () => {})`.

In Vue 3, `provide` gives data to **descendants**. `inject` searches **ancestors**. Since Show.vue is the **parent** of StudyLayout, Show.vue cannot inject what StudyLayout provides. The inject in Show.vue falls through to its default `() => {}` (no-op). Clicking the button does nothing.

### Fix

Lift `isFocusMode` state to Show.vue (the parent). Pass it down to StudyLayout as a prop.

**Step 1 — StudyLayout.vue:** Add `isFocusMode` to `defineProps`, use `props.isFocusMode` in `v-show` conditions instead of the local ref.

```js
// Add to defineProps:
isFocusMode: {
    type: Boolean,
    default: false
}

// Remove: const isFocusMode = ref(false) 
// Remove: provide('isFocusMode', isFocusMode)
// Remove: provide('toggleFocusMode', toggleFocusMode)
// Remove: const toggleFocusMode = () => { ... }
```

All `v-show` conditions referencing `isFocusMode` already use the reactive value — they'll pick up the prop automatically.

**Step 2 — Show.vue:** Own `isFocusMode` as a local ref. Pass it to layout. The button toggles it directly.

```js
// Show.vue <script setup>:
const isFocusMode = ref(false)  // local, not injected
const toggleFocusMode = () => { isFocusMode.value = !isFocusMode.value }

// Remove: inject('isFocusMode', ...)
// Remove: inject('toggleFocusMode', ...)
```

```html
<!-- Show.vue template — StudyLayout binding: -->
<StudyLayout
    ...
    :isFocusMode="isFocusMode"
>
```

The button at line 35 already calls `toggleFocusMode` — now it calls the local one that works.

**Files:**
- `resources/js/Layouts/StudyLayout.vue` — props, remove local ref + provide, lines 66, 409-411, 490-491
- `resources/js/Pages/Learn/StudyNotes/Show.vue` — replace inject with local ref, add prop binding, lines 673-674

---

## Fix 2: Light Theme Visual Distinction

### Problem

In light mode, `theme-base` is `bg-gray-50` (#F9FAFB) and block cards use `bg-white`. The 2-step value difference is invisible to users. The header, sidebar, content background, and block cards all look the same flat white/near-white.

### Fix

Use a clearly distinct 3-layer system:

| Layer | Current | New |
|---|---|---|
| Page background | `bg-gray-50` (#F9FAFB) | `#F2F2F7` (Apple system gray 6) |
| Sidebar + header | `bg-white` | `#FFFFFF` with `border-right: 1px solid #D1D1D6` |
| Content block cards | `bg-white border border-gray-200` | `#FFFFFF` with `box-shadow: 0 1px 4px rgba(0,0,0,0.08)` — elevated feel |
| Block header stripe | `bg-gray-50` | Remove stripe; replace with micro-label (see below) |

**Specific changes:**

```css
/* theme.css — light mode overrides */
:root:not(.dark) .theme-base {
  background-color: #F2F2F7 !important; /* Apple's gray-6 — clearly distinct from white */
}
```

In `StudyLayout.vue` scoped styles — update `.theme-base`:
```css
.theme-base {
    @apply bg-[#F2F2F7] dark:bg-gray-900;  /* was bg-gray-50 */
}
```

Block cards in `Show.vue` — update `.study-flow-container`:
```css
.study-flow-container {
    /* Light: white cards that float above the gray page background */
    background: #FFFFFF;
    border: 1px solid #E5E5EA;
    box-shadow: 0 1px 4px rgba(0,0,0,0.06), 0 0 0 0 transparent;
    border-radius: 16px;
}

.dark .study-flow-container {
    background: #2C2C2E;
    border-color: #3A3A3C;
}
```

**Also: Remove the gray block-header stripe.** The `bg-gray-50 dark:bg-gray-900` block-header band makes every block look like a form. Replace with a 10px micro-label above the content:

```css
/* Replace .block-header with: */
.block-label {
    font-size: 10px;
    font-weight: 600;
    letter-spacing: 0.1em;
    text-transform: uppercase;
    color: #8E8E93;  /* Apple gray */
    padding: 20px 24px 4px 24px;
}
```

**Files:**
- `resources/css/theme.css` — `:root:not(.dark) .theme-base`
- `resources/js/Layouts/StudyLayout.vue` — scoped `.theme-base`  
- `resources/js/Pages/Learn/StudyNotes/Show.vue` — `.study-flow-container`, `.block-header` → `.block-label`

---

## Fix 3: Right Blocks Sidebar — Improve Without Removing

### Problem A: Meaningful block titles
`getBlockTitle(block, index)` falls back to `"Content Block N"`. The block model has a `title` field; use it. Fallback: extract first line/heading from `block.content`.

```js
// StudyLayout.vue — update getBlockTitle():
const getBlockTitle = (block, index) => {
    if (block.title && block.title.trim()) return block.title
    // Try to extract heading from content
    const content = block.content
    if (typeof content === 'string') {
        const match = content.match(/^#+\s+(.+)|^(.{1,60})\b/)
        if (match) return (match[1] || match[2]).trim()
    }
    if (content?.text) {
        return String(content.text).slice(0, 55).trim()
    }
    return `Section ${index + 1}`
}
```

**File:** `resources/js/Layouts/StudyLayout.vue` — `getBlockTitle()` function

### Problem B: Completed blocks show `opacity-50` — backwards
A completed block is an achievement. It should show clearly with a checkmark. Lock opacity for inaccessible/locked blocks only.

```js
// StudyLayout.vue:897-898 — replace:
'opacity-50': block.is_completed
// With:
'opacity-40 pointer-events-none': block.is_accessible === false && !block.is_completed
```

**File:** `resources/js/Layouts/StudyLayout.vue:897-898`

### Problem C: Remove redundant right sidebar footer
The footer of the right sidebar has "Overall Progress" and "Up Next" that duplicate what the left sidebar and bottom-of-content already show. Remove both cards.

**File:** `resources/js/Layouts/StudyLayout.vue:924-947`

---

## Fix 4: Typography for Sustained Reading (Medium Priority)

The current prose text is too small (~14px) and too cramped. Study content needs reading-optimized typography.

```css
/* Show.vue — update .study-content and prose wrapper */
.study-content {
    padding: 32px;  /* was p-6 = 24px */
}

.block-prose-content {
    font-size: 16px;          /* up from ~14px */
    line-height: 1.75;        /* up from 1.5 */
    max-width: 70ch;          /* optimal line length */
    margin: 0 auto;
}

/* Between blocks */
.block-wrapper + .block-wrapper {
    margin-top: 40px;  /* was space-y-6 = 24px */
}
```

**File:** `resources/js/Pages/Learn/StudyNotes/Show.vue` — styles section

---

## Fix 5: Smart Left Sidebar Expand State

The watch at `StudyLayout.vue:516-539` already collapses to the current topic's path on `currentTopicId` CHANGE. But on **initial load**, it starts with empty arrays (all collapsed). The domain/lesson containing the active topic isn't auto-expanded on first load.

Add init logic inside `onMounted`:

```js
// StudyLayout.vue — add to onMounted:
onMounted(() => {
    if (props.currentTopicId && props.course?.domains) {
        const id = typeof props.currentTopicId === 'string' 
            ? parseInt(props.currentTopicId) : props.currentTopicId
        for (const domain of props.course.domains) {
            for (const lesson of domain.lessons || []) {
                if (lesson.topics?.some(t => t.id === id)) {
                    expandedDomains.value = [domain.id]
                    expandedLessons.value = [lesson.id]
                    return
                }
            }
        }
    }
})
```

**File:** `resources/js/Layouts/StudyLayout.vue` — `onMounted`

---

## Summary of File Changes

| File | Changes |
|---|---|
| `resources/js/Layouts/StudyLayout.vue` | Focus Mode: remove local ref + provide; add prop. Block titles: update `getBlockTitle()`. Opacity: fix completed blocks. Footer: remove redundant cards. Smart expand: add onMounted logic. |
| `resources/js/Pages/Learn/StudyNotes/Show.vue` | Focus Mode: replace inject with local ref; add `:isFocusMode` prop binding. Typography: spacing + font size. Block header: remove gray stripe. |
| `resources/css/theme.css` | Light mode: `theme-base` → `#F2F2F7`. |

---

## Verification

1. Click **Focus Mode** — left sidebar + blocks sidebar both hide; content expands; button turns blue; text shows "Exit Focus"
2. Click again — both sidebars reappear
3. Light mode: page background is clearly distinct from white block cards; block cards appear elevated with subtle shadow
4. Right sidebar blocks list: shows section names, not "Content Block N"
5. Completed blocks in the sidebar: full opacity green check, not faded
6. Right sidebar footer: no "Overall Progress" or "Up Next" cards
7. Load topic: left sidebar auto-expands to current topic's domain/lesson path
8. Dark mode: verify no regressions from theme changes
