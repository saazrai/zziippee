# Plan: PBQ Visual Designer (PBQBuilder Overhaul)

## Context

The admin JSON editor at `/admin/catalog/pbqs/{id}/edit` lets power-users write PBQ JSON by hand.
This is error-prone for layout work (positioning components on a background image).

A basic `PBQBuilder.vue` already exists at `/admin/pbq-builder` but it has critical defects:
- Drag is bounded by 100px (ignores actual image dimensions)
- No component type system (adds one generic "component")
- Properties are below the canvas (not a side panel)
- No link from Edit.vue
- No loading an existing PBQ into the builder

**Goal:** Overhaul PBQBuilder.vue into a proper 3-panel visual designer:
- Left: component type palette + global options pool
- Center: canvas displaying the background image at natural pixel size, components draggable
- Right: context-sensitive properties (PBQ metadata when nothing selected; component props when selected)

The plan is also saved to `docs/plans/pbq-visual-designer.md` in the repo during execution.

---

## Layout

```
[100vw × 100vh, no admin sidebar]

┌─────────────────────────────────────────────────────────────────────┐
│ Header (h-12):  ← Edit  |  [title input]  | [type]  | Unsaved • | Save │
├────────────┬───────────────────────────────────────────┬────────────┤
│ LEFT w-52  │ CENTER (flex-1, overflow-auto)            │ RIGHT w-72 │
│ (overflow- │                                           │ (overflow- │
│ y auto)    │  [image URL bar]                          │ y auto)    │
│            │  ┌─────────────────────────────────┐     │            │
│  Add       │  │  background image @ natural px  │     │ No sel:    │
│  Component │  │  components absolutely positioned│    │ PBQ meta   │
│  ──────── │  │  on top; drag, click to select  │     │ panel      │
│  Dropdown  │  └─────────────────────────────────┘     │            │
│  TextInput │                                           │ Sel:       │
│  RadioGrp  │                                           │ Component  │
│  CheckGrp  │                                           │ props      │
│  DragTarget│                                           │ panel      │
│            │                                           │            │
│  ──────── │                                           │            │
│  Global    │                                           │            │
│  Options   │                                           │            │
│  (pool)    │                                           │            │
└────────────┴───────────────────────────────────────────┴────────────┘
```

---

## Files to Modify

| File | Change |
|------|--------|
| `resources/js/pages/admin/PBQBuilder.vue` | Complete rewrite — 3-panel designer |
| `routes/admin.php` | Add `{pbq?}` param to pbq-builder route |
| `resources/js/pages/admin/pbq/Edit.vue` | Add "↗ Designer" button (opens new tab) |

No new files required (plan document saved to `docs/plans/pbq-visual-designer.md` on execution).

---

## 1. Route Change — `routes/admin.php`

```php
// BEFORE:
Route::get('pbq-builder', fn () => Inertia::render('Admin/PBQBuilder'))->name('pbq-builder');

// AFTER (inside same admin middleware group):
Route::get('pbq-builder/{pbq?}', function (\App\Models\PBQ $pbq = null) {
    return Inertia::render('Admin/PBQBuilder', ['pbq' => $pbq ?? null]);
})->name('pbq-builder');
```

Laravel route model binding resolves `{pbq?}` by slug/id via the model's `resolveRouteBinding`.

---

## 2. Edit.vue — Add "↗ Designer" button

In the header toolbar of `resources/js/pages/admin/pbq/Edit.vue`, add a button after the existing "↗ Preview" button:

```html
<button
  @click="openDesigner"
  type="button"
  class="px-3 py-1.5 text-xs rounded border transition-colors ..."
  title="Open visual designer (new tab)"
>
  ↗ Designer
</button>
```

```ts
function openDesigner() {
  const url = route('admin.pbq-builder', { pbq: pbq.value.slug })
  window.open(url, '_blank')
}
```

Opens in a new browser tab so Edit.vue + designer can coexist. No postMessage needed.

---

## 3. PBQBuilder.vue — Complete Rewrite

### 3a. Props

```ts
const props = defineProps<{
  pbq: PBQ | null   // existing PBQ or null for create-new
}>()
```

### 3b. Data initialization

```ts
const pbqData = reactive<PBQBuilderData>(
  props.pbq
    ? structuredClone(toRaw(props.pbq))
    : {
        title: 'Untitled PBQ',
        instructions: '',
        background_image: '',
        metadata: { type: 'diagram_control_mapping' },
        options: [],
        constraints: { unique_options: true, options_per_component: 2 },
        components: [],
        scoring: { method: 'component_based', per_component_correct: 1, per_component_partial: 0.5 },
      }
)
```

### 3c. Canvas — pixel-accurate sizing

```ts
const imageNaturalSize = ref({ width: 0, height: 0 })

function onImageLoad(e: Event) {
  const img = e.target as HTMLImageElement
  imageNaturalSize.value = { width: img.naturalWidth, height: img.naturalHeight }
}

const canvasContainerStyle = computed(() => ({
  position: 'relative' as const,
  width: imageNaturalSize.value.width > 0 ? `${imageNaturalSize.value.width}px` : 'auto',
  height: imageNaturalSize.value.height > 0 ? `${imageNaturalSize.value.height}px` : 'auto',
}))
```

The `<img>` is display:block inside this container; components are `position:absolute` on top.

### 3d. Drag — canvas-relative, bounded by image natural size

```ts
const canvasRef = ref<HTMLElement | null>(null)

function startDrag(e: MouseEvent, comp: PBQComponent) {
  e.preventDefault()
  const startX = e.clientX
  const startY = e.clientY
  const origX = comp.position.x
  const origY = comp.position.y
  const w = comp.size?.width ?? 0
  const h = comp.size?.height ?? 0
  const maxX = imageNaturalSize.value.width - w
  const maxY = imageNaturalSize.value.height - h

  function onMove(e: MouseEvent) {
    comp.position.x = Math.round(Math.max(0, Math.min(maxX, origX + e.clientX - startX)))
    comp.position.y = Math.round(Math.max(0, Math.min(maxY, origY + e.clientY - startY)))
    isDirty.value = true
  }
  function onUp() {
    document.removeEventListener('mousemove', onMove)
    document.removeEventListener('mouseup', onUp)
  }
  document.addEventListener('mousemove', onMove)
  document.addEventListener('mouseup', onUp)
}
```

**Note:** The existing builder incorrectly uses `Math.min(100 - size, ...)` — this is wrong and gets fixed.

### 3e. Resize handle (bottom-right corner)

Each component overlay has a 10×10 `div.resize-handle` at bottom-right. On `mousedown`:

```ts
function startResize(e: MouseEvent, comp: PBQComponent) {
  e.preventDefault()
  e.stopPropagation()
  const startX = e.clientX
  const startY = e.clientY
  const origW = comp.size?.width ?? 80
  const origH = comp.size?.height ?? 30
  const minW = 40, minH = 20

  function onMove(e: MouseEvent) {
    comp.size = comp.size ?? { width: origW, height: origH }
    comp.size.width = Math.max(minW, origW + e.clientX - startX)
    comp.size.height = Math.max(minH, origH + e.clientY - startY)
    isDirty.value = true
  }
  // ...addEventListener
}
```

### 3f. Add component — type-specific defaults

```ts
const COMPONENT_DEFAULTS: Record<string, Partial<PBQComponent>> = {
  dropdown:      { type: 'dropdown',      size: { width: 150, height: 34 }, slots: 1, options: [], correct_answers: [], scorable: true },
  text_input:    { type: 'text_input',    size: { width: 130, height: 32 }, correct_answers: [], scorable: true },
  radio_group:   { type: 'radio_group',   size: { width: 140, height: 32 }, radio_buttons: [], correct_answers: [], scorable: true },
  checkbox_group:{ type: 'checkbox_group',size: { width: 150, height: 32 }, checkboxes: [], correct_answers: [], scorable: true },
  drag_target:   { type: 'drag_target',   size: { width: 130, height: 60 }, slots: 1, correct_answers: [], scorable: true },
}

function addComponent(type: string) {
  const cx = Math.round(imageNaturalSize.value.width / 2) || 100
  const cy = Math.round(imageNaturalSize.value.height / 2) || 100
  const defaults = COMPONENT_DEFAULTS[type] ?? {}
  const comp: PBQComponent = {
    ...structuredClone(defaults),
    id: `comp_${Date.now()}`,
    label: `New ${type}`,
    position: { x: cx - (defaults.size?.width ?? 80) / 2, y: cy - (defaults.size?.height ?? 30) / 2 },
  } as PBQComponent
  pbqData.components.push(comp)
  selectedComponent.value = comp.id
  isDirty.value = true
}
```

### 3g. Component canvas representation

Each component shows a color-coded chip on the canvas:

```html
<div v-for="comp in pbqData.components" :key="comp.id"
     class="component-overlay absolute cursor-move select-none"
     :class="[componentTypeColor(comp.type), { 'ring-2 ring-blue-400': selectedComponent === comp.id }]"
     :style="{ left: `${comp.position?.x ?? 0}px`, top: `${comp.position?.y ?? 0}px`,
               width: `${comp.size?.width ?? 80}px`, height: `${comp.size?.height ?? 30}px` }"
     @click.stop="selectComponent(comp.id)"
     @mousedown.prevent="startDrag($event, comp)">
  <div class="absolute inset-0 flex items-center px-2 overflow-hidden">
    <span class="text-xs font-medium truncate">{{ comp.label }}</span>
  </div>
  <!-- Type badge -->
  <div class="absolute top-0.5 right-0.5 text-[9px] opacity-60 leading-none">{{ comp.type }}</div>
  <!-- Resize handle -->
  <div class="resize-handle absolute bottom-0 right-0 w-3 h-3 cursor-se-resize"
       @mousedown.stop.prevent="startResize($event, comp)" />
  <!-- Delete on hover -->
  <button class="delete-btn absolute -top-2 -left-2 w-4 h-4 rounded-full bg-red-500 text-white text-[10px] hidden group-hover:flex items-center justify-center"
          @click.stop="deleteComponent(comp.id)">×</button>
</div>
```

Type colors:
- dropdown → `bg-blue-200/80 text-blue-900 border border-blue-400`
- text_input → `bg-green-200/80 text-green-900 border border-green-400`
- radio_group → `bg-purple-200/80 text-purple-900 border border-purple-400`
- checkbox_group → `bg-orange-200/80 text-orange-900 border border-orange-400`
- drag_target → `bg-teal-200/80 text-teal-900 border border-teal-400`

### 3h. Right panel — PBQ Metadata (nothing selected)

Shown when `selectedComponent === null`:
- Title (text input → `pbqData.title`)
- Type (select → `pbqData.metadata.type` from `PBQ_TYPES`)  
- Instructions (textarea → `pbqData.instructions`)
- Background image URL (text input → `pbqData.background_image`)
- Constraints: `unique_options` toggle, `options_per_component` number
- Scoring: `method` select, `per_component_correct`, `per_component_partial`

### 3i. Right panel — Component Properties (component selected)

Shown when `selectedComponent !== null`. Sections:

**Header:**
- Component type badge (read-only)
- Delete button (red, top-right)

**Position & Size:**
- X, Y (number inputs, live-bound → updates position reactively = moves on canvas)
- Width, Height (number inputs)

**Label:**
- Label text input
- `label_above` toggle (for dropdown, text_input)
- `scorable` toggle

**Type-specific:**

*Dropdown:*
- Slots (1–10)
- Options source: radio — "Inline options" | "Global pool" | "Option group"
  - Inline: add/remove `component.options[]` (value + label)
  - Option group: select `component.option_group` from existing `pbqData.metadata.option_groups` keys
  - Global: no sub-config (uses `pbqData.options`)
- Correct answers: N dropdowns (one per slot), populated with the resolved options

*Text Input:*
- Validation: select (none / ipv4 / ipv6 / cidr / mac)
- Placeholder (text input)
- Correct answer (text input)

*Radio Group:*
- Radio buttons list: add / remove sub-buttons
  - Each: label, value, position X, Y, size W (optional)
- Correct answer: select from values

*Checkbox Group:*
- Checkboxes list: add / remove
  - Each: label, value, position X, Y
- Correct answers: multi-select (checkboxes)

*Drag Target:*
- Slot count (1–5)
- Correct answers per slot (text inputs)

### 3j. Keyboard shortcuts

```ts
function onKeydown(e: KeyboardEvent) {
  if (!selectedComponent.value) return
  const comp = selectedComponentData.value
  if (!comp) return
  
  if (e.key === 'Escape') { selectedComponent.value = null; return }
  if (e.key === 'Delete' || e.key === 'Backspace') { deleteComponent(comp.id); return }
  
  const step = e.shiftKey ? 10 : 1
  if (e.key === 'ArrowLeft')  { comp.position.x = Math.max(0, comp.position.x - step); isDirty.value = true }
  if (e.key === 'ArrowRight') { comp.position.x = comp.position.x + step; isDirty.value = true }
  if (e.key === 'ArrowUp')    { comp.position.y = Math.max(0, comp.position.y - step); isDirty.value = true }
  if (e.key === 'ArrowDown')  { comp.position.y = comp.position.y + step; isDirty.value = true }
  
  if ((e.metaKey || e.ctrlKey) && e.key === 's') { e.preventDefault(); savePBQ() }
}
```

Register with `window.addEventListener('keydown', onKeydown)` on mount, remove on unmount.

### 3k. Save function

```ts
const isDirty = ref(false)
const isSaving = ref(false)
const saveError = ref('')

async function savePBQ() {
  if (!pbqData.id) return  // create-new not supported in this designer (use Edit.vue)
  isSaving.value = true
  saveError.value = ''
  try {
    const csrf = (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content ?? ''
    const res = await fetch(`/admin/catalog/pbqs/${pbqData.id}`, {
      method: 'PUT',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': csrf,
      },
      body: JSON.stringify(pbqData),
    })
    if (!res.ok) throw new Error(`HTTP ${res.status}`)
    isDirty.value = false
  } catch (e: unknown) {
    saveError.value = e instanceof Error ? e.message : 'Save failed'
  } finally {
    isSaving.value = false
  }
}
```

Watch `pbqData` deeply to set `isDirty = true` on any change (after initialization settles):

```ts
const initialized = ref(false)
watch(pbqData, () => { if (initialized.value) isDirty.value = true }, { deep: true })
onMounted(() => { nextTick(() => { initialized.value = true }) })
```

Show "Unsaved" badge in header when `isDirty`.

### 3l. Create-new path

If `props.pbq === null`, the designer works in creation mode:
- Save calls POST to `/admin/catalog/pbqs` and on 201, redirects to `/admin/pbq-builder/{newSlug}`
- "← Edit" button navigates to `/admin/catalog/pbqs` (index)

---

## 4. Type Definitions

PBQBuilder uses the existing `PBQ` and `PBQComponent` types from `@/types/pbq`. No new types needed beyond an interface for the form:

```ts
interface PBQBuilderData extends Omit<PBQ, 'id' | 'slug'> {
  id?: string
  slug?: string
}
```

---

## 5. CSS / Layout

```css
.designer-root {
  display: flex; flex-direction: column; height: 100vh; overflow: hidden;
}
.designer-header {
  display: flex; align-items: center; gap: 8px;
  height: 48px; padding: 0 16px; flex-shrink: 0;
  border-bottom: 1px solid; background: white;
}
.designer-body {
  display: flex; flex: 1; min-height: 0; overflow: hidden;
}
.left-panel {
  width: 208px; flex-shrink: 0; overflow-y: auto; border-right: 1px solid;
  padding: 12px;
}
.canvas-area {
  flex: 1; display: flex; flex-direction: column; overflow: hidden;
}
.image-url-bar {
  flex-shrink: 0; padding: 8px 12px; border-bottom: 1px solid;
}
.canvas-scroll {
  flex: 1; overflow: auto; background: #e5e7eb; padding: 24px;
}
.right-panel {
  width: 288px; flex-shrink: 0; overflow-y: auto; border-left: 1px solid;
  padding: 12px;
}
.resize-handle {
  background: rgba(59,130,246,0.5); cursor: se-resize;
}
```

---

## Verification

```bash
# 1. Start dev server
php artisan serve & npm run dev

# 2. Navigate to a PBQ in admin, click Edit
#    Click "↗ Designer" → new tab opens at /admin/pbq-builder/{slug}

# 3. Verify canvas:
#    - Background image loads at natural pixel size
#    - Existing components appear at correct positions

# 4. Add a new Dropdown component:
#    - Click "Dropdown" in left panel
#    - New chip appears center-canvas, right panel shows properties
#    - Drag it to a new position → pixel coords update in X/Y fields

# 5. Edit properties:
#    - Label, slots, add options, set correct answer
#    - Arrow keys nudge the component

# 6. Resize: drag bottom-right handle → width/height updates

# 7. Save: click Save → HTTP 200, "Unsaved" badge disappears

# 8. Return to Edit.vue tab → reload → JSON updated with new component

# 9. Run tests
./vendor/bin/pest tests/Feature/Admin/PBQCreationTest.php tests/Feature/Admin/PBQValidationTest.php
```

---

## Out of Scope (defer)

- Undo/redo (Ctrl+Z)
- Grid snapping
- Multi-select / bulk move
- Zoom in/out canvas
- Copy/paste components
- UUID primary key migration (separate plan, see git history)
