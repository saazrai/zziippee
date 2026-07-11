# Plan: AI-Powered Study Notes Generation & Management System

## Status

**All phases complete.** The full pipeline — AI generation, structured block storage, learn-side rendering, admin workspace, and admin editing — is implemented and verified. This document is the reference spec for the Study Block Schema and system architecture.

---

## Study Block Schema (Canonical)

Every block's `content` JSON follows this structure. Core fields are required; optional fields are included only when they add exam value.

```json
{
  "subtopic_id": "D1L1T1.1",
  "opening": "1–2 sentence statement of the core concept, principle, rule, or definition.",
  "key_points": ["Supporting detail 1", "Supporting detail 2", "Supporting detail 3"],
  "exam_focus": ["What is tested", "Key distinction or interpretation", "Decision rule"],

  "must_know": "Exact wording to memorize (official definitions, canons).",
  "formula": "ALE = SLE × ARO",
  "mnemonic": "Memory aid or acronym expansion (e.g., STRIDE).",
  "comparison": [
    {"concept_a": "Label A", "concept_b": "Label B", "attribute": "Difference"}
  ],
  "process": ["Step one", "Step two", "Step three"],
  "table": [
    {"headers": ["Item", "Purpose", "Example"], "rows": [["...", "...", "..."]]}
  ],
  "example": "Brief real-world scenario illustrating the concept.",
  "cross_reference": "Related: D1L7T3 (Risk Assessment)",
  "caution": "⚠️ Critical warning, absolute rule, or dangerous assumption.",
  "exam_tip": "Common trap or elimination strategy."
}
```

**Design principles the AI prompt enforces:**
- No textbook narration — direct, concise language only
- No filler explanations — every word must earn its place
- Exam logic > theory — prioritize what's tested
- One block = one examinable idea
- Business/domain context always matters
- Optional fields: include only when they add exam value, not for completeness

**Usage rules:**
- Core elements (required every block): `subtopic_id`, `opening`, `key_points`, `exam_focus`
- Optional elements (use selectively): all remaining fields
- Block count per topic: 3–6 blocks unless topic demands more
- Estimated time per topic: 10–20 minutes

---

## What Is Already Implemented

### Backend (complete)

| Component | File | Status |
|---|---|---|
| AI config | `config/ai.php` | ✅ Done |
| AI providers | `app/Services/AI/{OpenAI,Anthropic,Ollama}Provider.php` | ✅ Done |
| AIService | `app/Services/AIService.php` | ✅ Done — with provider fallback |
| PromptBuilder | `app/Support/AI/PromptBuilder.php` | ✅ Done |
| AIResponseValidator | `app/Support/AI/AIResponseValidator.php` | ✅ Done |
| StudyNoteGenerationService | `app/Services/StudyNoteGenerationService.php` | ✅ Done |
| StudyNoteBlockService | `app/Services/StudyNoteBlockService.php` | ✅ Done |
| All Form Requests | `app/Http/Requests/Admin/Generate*`, `Store*`, `Update*`, `Reorder*` | ✅ Done |
| StudyNoteController | `app/Http/Controllers/Admin/StudyNoteController.php` | ✅ Done |
| StudyNoteBlockController | `app/Http/Controllers/Admin/StudyNoteBlockController.php` | ✅ Done |
| Admin routes | `routes/admin.php` | ✅ Done — prefix: `/admin/content/study-notes` |
| Learn routes | `routes/web.php` | ✅ Done — `/learn/{product}/study-notes/{topicSlug}` |
| StudyNote model | `app/Models/StudyNote.php` | ✅ Done |
| StudyNoteBlock model | `app/Models/StudyNoteBlock.php` | ✅ Done |

### Frontend (admin — complete)

| Component | File | Status |
|---|---|---|
| Index | `resources/js/pages/admin/study-notes/Index.vue` | ✅ Done — course tiles grid with stats |
| Create | `resources/js/pages/admin/study-notes/Create.vue` | ✅ Done |
| Edit | `resources/js/pages/admin/study-notes/Edit.vue` | ✅ Done |
| Show | `resources/js/pages/admin/study-notes/Show.vue` | ✅ Done |
| Generate | `resources/js/pages/admin/study-notes/Generate.vue` | ✅ Done — fixed CISSP generation (`advanced` + `exam_focused`) with provider/model controls |
| CourseWorkspace | `resources/js/pages/admin/study-notes/CourseWorkspace.vue` | ✅ Done |
| BlockEditor | `resources/js/components/study-notes/BlockEditor.vue` | ✅ Done |
| BlockCard | `resources/js/components/study-notes/BlockCard.vue` | ✅ Done — all 12 fields with collapsible optional section |

### Frontend (learn — complete)

| Component | File | Status |
|---|---|---|
| StudyLayout | `resources/js/layouts/StudyLayout.vue` | ✅ Done — left collapsible sidebar, right blocks sidebar; `getBlockTitle()` uses `subtopic_id` fallback |
| Show.vue | `resources/js/pages/learn/study-notes/Show.vue` | ✅ Done — detects structured JSON blocks, falls back to legacy markdown |
| StudyNoteBlockRenderer | `resources/js/components/learn/StudyNoteBlockRenderer.vue` | ✅ Done — renders all 12 template fields |

---

## Implementation Reference

All gaps identified in the initial review have been resolved. Below is the implementation reference for each component.

### PromptBuilder schema

**File**: `app/Support/AI/PromptBuilder.php` — `blockSchemaTemplate()`

All 12 fields are in the JSON schema string passed to the AI, including `formula` and `cross_reference`. The AI is instructed to omit null fields and include optional fields only when they add exam value. For this flow, generation is fixed to CISSP constraints: `level=advanced` and `mode=exam_focused`.

### StudyNoteBlockRenderer

**File**: `resources/js/components/learn/StudyNoteBlockRenderer.vue`

Renders all 12 template fields conditionally. Detection logic in `Show.vue`:

```js
v-if="block.content && typeof block.content === 'object' && block.content.opening"
```

Falls back to legacy `renderMarkdown(block.content?.markdown || block.content)` for manually authored markdown blocks.

### Sidebar title extraction

**File**: `resources/js/layouts/StudyLayout.vue` — `getBlockTitle()`

Uses `block.content.subtopic_id` as fallback title for structured blocks before falling through to `Section N`.

### Admin BlockCard editor

**File**: `resources/js/components/study-notes/BlockCard.vue`

- Always visible: `opening`, `key_points`, `exam_focus`
- Collapsible "Show optional fields" section: `must_know`, `formula`, `mnemonic`, `example`, `cross_reference`, `caution`, `exam_tip`, `process` (one per line → array), `comparison` (repeatable rows: concept_a / concept_b / attribute)

### Admin Edit.vue preview synthesis

**File**: `resources/js/pages/admin/study-notes/Edit.vue`

Preview markdown synthesis covers all populated fields including `must_know`, `formula`, `mnemonic`, and remaining optional sections.

---

## Admin Workspace (`/admin/content/study-notes`)

### Architecture

The admin study notes entry point is a course-tile index identical in UX to the learn hub. Clicking a tile opens a workspace that reuses `StudyLayout.vue` — same left collapsible sidebar (domain → lesson → topic), same right blocks sidebar, same breadcrumbs — but with admin controls overlaid.

**Routes (all registered under `admin.content.study-notes.*`):**

| Route | Name suffix | Controller method |
|---|---|---|
| `GET /admin/content/study-notes` | `.index` | `index()` — course tiles |
| `GET /admin/content/study-notes/course/{course}` | `.workspace` | `workspace(Course)` |
| `GET /admin/content/study-notes/course/{course}/{topicSlug}` | `.workspace.topic` | `workspaceTopic(Course, $topicSlug)` |

**`courseOutline()` returns** (compatible with StudyLayout props):
```
{id, name, code, slug, domains: [{id, name, number, slug, lessons: [{id, name, code, slug, topics: [{id, name, code, slug, study_notes: [{study_note_id, title}]|[]}]}]}]}
```

### Implementation Status (all complete)

| Component | File | Status |
|---|---|---|
| Course tiles index | `pages/admin/study-notes/Index.vue` | ✅ Done — grid with domains/products/notes counts |
| Backend workspace + workspaceTopic | `StudyNoteController.php` | ✅ Done |
| Workspace routes | `routes/admin.php` | ✅ Done |
| `CourseWorkspace.vue` | `pages/admin/study-notes/CourseWorkspace.vue` | ✅ Done |
| StudyLayout navigation override | `layouts/StudyLayout.vue` — `onTopicNavigate` prop | ✅ Done |
| Per-block admin controls | `CourseWorkspace.vue` | ✅ Done — Regenerate, Show/Hide, Delete |
| Workspace redirect after generate | `StudyNoteController.php` — `_source` param | ✅ Done |

### `CourseWorkspace.vue` — What It Does

Uses `StudyLayout` as the base with `:on-topic-navigate="handleTopicSelect"` to override sidebar navigation to admin workspace routes.

**State A — No topic selected**: Centered "Select a topic from the left sidebar" message.

**State B — Topic + no study note**: Topic header with Generate and Create links. Generate link passes `_source: 'workspace'` so `saveGenerated()` redirects back to the workspace instead of the edit page.

**State C — Topic + study note**: 
- Topic/note header with Generate, Edit, View (Show) action buttons
- Blocks rendered sequentially via `StudyNoteBlockRenderer` (exact same output as student learns side)
- Legacy markdown blocks rendered via `marked` + `DOMPurify` fallback
- Hidden blocks shown at 60% opacity with "Hidden" amber badge
- Per-block admin controls always visible: **Regenerate** (indigo), **Show/Hide** (gray), **Delete** (red with confirm dialog)
- All block mutations call API endpoints then `router.reload({ only: ['blocks', 'studyNote'] })`

**Navigation**: `handleTopicSelect(topicId, topic)` calls `router.visit(route('admin.content.study-notes.workspace.topic', {course, topicSlug}))` — no full page reload, Inertia SPA navigation.

**App integration**:
- `resources/js/app.ts` — `CourseWorkspace.vue` registered as lazy-loaded Inertia page
- `resources/js/layouts/AdminLayout.vue` — "Study Notes" nav item links to `admin.content.study-notes.index` (course tiles)
- `resources/js/layouts/StudyLayout.vue` — `onTopicNavigate` prop added at line 81; guard in `selectTopic()` at line 497–498

---

## Verification Checklist

### Learn side
1. Generate a study note at `/admin/content/study-notes/generate` for a CISSP topic, save it
2. Navigate to `/learn/{product-slug}/study-notes/{topic-slug}`
3. Confirm:
   - Left collapsible sidebar: domain → lesson → topic tree; block titles in right sidebar show `subtopic_id`
   - Each block renders: `subtopic_id` chip, opening, Key Points, Exam Focus
   - Optional sections render only when populated (Must Know, Formula, Mnemonic, Comparison, Process, Table, Example, Cross-Reference, Caution, Exam Tip)
   - Dark mode works; legacy markdown blocks still render via fallback
4. In admin `BlockCard.vue`: all 12 fields accessible; optional fields behind toggle
5. In admin `Edit.vue` preview: all optional fields appear in preview synthesis
6. Confirm generated note and blocks use `advanced` difficulty semantics and exam-focused wording.

### Admin workspace (after Gap 1–3 fixed)
1. Navigate to `/admin/content/study-notes` — see course tiles with domains/products/notes counts
2. Click a course → `/admin/content/study-notes/course/{id}`
   - Left sidebar shows domain → lesson → topic tree (same as learn side)
   - Topics with notes show note title in sidebar
   - Welcome state shown in main content
3. Click a topic with an existing study note → URL changes to workspace.topic route
   - Admin toolbar appears (Edit Note, Generate, View buttons)
   - Blocks render via `StudyNoteBlockRenderer` (same output as student sees)
   - Per-block Regenerate / Hide / Delete controls visible
   - Right sidebar shows block navigation
4. Click a topic with no study note → Generate / Create options shown
5. Generate inline → preview → Approve & Save → redirects back to workspace.topic
6. Dark mode, mobile sidebar overlay — inherited from StudyLayout
