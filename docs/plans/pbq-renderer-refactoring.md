# PBQRenderer.vue Refactoring Plan

## Executive Summary
The primary engine file, `PBQRenderer.vue`, has grown to over 2,500 lines due to the inline implementation of multiple complex component types (radio groups, drag-and-drop zones, text inputs, etc.). This plan outlines the strategy to decompose the monolithic renderer into a suite of scalable, encapsulated Vue components.

## Goals
1. **Reduce File Size**: Shrink `PBQRenderer.vue` to act purely as an orchestrator and layout manager.
2. **Improve Scalability**: Allow new PBQ component types to be added via standard Vue components without modifying the core renderer logic.
3. **Encapsulate Logic**: Move type-specific logic (e.g., drag-and-drop state, input validation) into their respective components.
4. **Enable Reusability**: Allow the Admin `PBQBuilder.vue` to eventually consume these same components for visual parity.

## Proposed Architecture

Instead of `v-if`/`v-else-if` chains, we will utilize Vue's dynamic component rendering (`<component :is="getComponentForType(component.type)" />`).

### Core Orchestrator
- **`PBQRenderer.vue`**: Maintains the master state (`answers`, `isInputsDisabled`, `timer`, submission logic), renders the background image, and loops over the `components` array to mount the appropriate sub-component.

### Component Suite (to be created in `resources/js/components/pbq/types/`)
1. **`PBQTypeRadioGroup.vue`**: Handles both `circle` and `square` visual variants, positioned absolutely based on `radio_buttons` child arrays.
2. **`PBQTypeCheckboxGroup.vue`**: Handles multi-select checkbox groups.
3. **`PBQTypeTextInput.vue`**: Handles free-form input, validation rules (like IP format checking), and error messaging.
4. **`PBQTypeDragTarget.vue`**: Wraps the `vuedraggable` library logic. Handles single-slot limits, multi-slot sequencing, and drop validations.
5. **`PBQTypeDropdown.vue`**: Replaces the existing `PBQComponentBox.vue`, standardized under this namespace. Handles both "bare" (label_above / no-label) and "card" rendering modes.
6. **`PBQTypeCheckbox.vue`**: Single tick-box (boolean). Currently handled inside `PBQComponentBox.vue`, extracted into its own file.

### Supplementary Abstractions
1. **`PBQZoomableOverlay.vue`**: The hotspot/magnifier overlay layer rendered on the diagram canvas.
2. **`PBQZoomModal.vue`**: The modal itself, including sub-variants for log, firewall_rules, terminal, and image content types.
3. **`PBQScenarioPanel.vue`**: The slide-up scenario panel.
4. **`PBQDragBank.vue`**: The drag item chip bank (both footer and on-canvas variants).
5. **`PBQResultsPanel.vue`**: The post-submission results and per-component breakdown.

## Shared State Strategy

> **Critical Design Decision**: How the orchestrator shares state with extracted children.

The renderer currently manages several deeply interconnected pieces of state that child components need access to. Rather than deep prop-drilling, we will use a **provide/inject pattern** via a composable.

### `usePBQEngine` Composable

Create `resources/js/composables/usePBQEngine.ts` to encapsulate the core engine state:

```typescript
// Provided by PBQRenderer.vue at the diagram root
interface PBQEngineContext {
  // ── Read-only state ──
  readonly usingPixels: Ref<boolean>;
  readonly isSubmitted: Ref<boolean>;
  readonly isReviewMode: Ref<boolean>;
  readonly isInputsDisabled: Ref<boolean>;
  readonly isThemeDark: Ref<boolean>;

  // ── Answers (read/write) ──
  readonly answers: Ref<Map<string, string[]>>;

  // ── Methods ──
  handleAnswerChange: (componentId: string, slotIndex: number, value: string) => void;
  componentAnswers: (componentId: string) => string[];

  // ── Positioning helper ──
  pos: (v: number) => string;  // returns `${v}px` or `${v}%`
}
```

`PBQRenderer.vue` will `provide(PBQ_ENGINE_KEY, context)` and each child component will `inject(PBQ_ENGINE_KEY)`. This avoids passing 8+ props to every child.

**However**, each child component MUST also accept equivalent props as overrides (for standalone usage in the Builder or in unit tests where no provider exists). The inject falls back to prop values.

## Component Contract (Props & Emits)

To ensure consistency, every extracted component will adhere to a strict interface.

### Standard Props
```typescript
interface PBQTypeComponentProps {
  component: PBQComponent;           // The JSON configuration for this component
  userAnswer: string[];              // ALWAYS string[] (normalized by orchestrator)
  disabled: boolean;                 // Whether inputs should be locked
  showResults: boolean;              // True in "Review" mode
  correctAnswers: string[];          // Passed down for result highlighting
  isThemeDark: boolean;              // Theme override
}
```

> **Change from original plan**: `userAnswer` is always `string[]`, never `string | string[]`.
> The orchestrator normalizes before passing. This removes union-type checks from every child.

### Standard Emits
```typescript
interface PBQTypeComponentEmits {
  (e: 'update:answer', slotIndex: number, value: string): void;
}
```

> **Change from original plan**: Emits include `slotIndex` because the orchestrator's
> `handleAnswerChange` requires it. The original plan's `(value: string | string[])` signature
> would force the orchestrator to guess which slot changed.

## Drag-and-Drop Extraction Strategy

The `drag_target` type is the most complex extraction because the orchestrator currently owns
significant shared drag state (`draggingItem`, `draggingFrom`, `dragPartitions`, bank depletion
tracking, etc.) that is used across **multiple** drag_target components simultaneously.

### Approach: Split into Orchestrator-Level + Component-Level Concerns

**Stays in PBQRenderer.vue (orchestrator)**:
- `dragPartitions` (the avail/seq split — shared across all drag_targets)
- `bankDepletedDragItemIds` / `placedDragItemIds` (global placement counts)
- `handleDragStart`, `handleDragEnd`, `handleDrop`, `handleDropOnBank` (coordinate cross-component drops)

**Moves into PBQTypeDragTarget.vue (per-component)**:
- Single-slot drop zone rendering (the `@dragover`/`@dragleave`/`@drop` template)
- Multi-slot vuedraggable `<Draggable>` rendering
- Visual classes (`dragTargetSingleSlotDragOverClasses`, `dragItemChipClasses`, `type3SequenceChipVisual`)

**Moves into PBQDragBank.vue (shared)**:
- Footer chip bank rendering
- On-canvas overlay bank rendering
- Drag chip visual rendering (both available and depleted states)

The orchestrator will pass drag handlers and state via provide/inject (the `usePBQEngine` context
will include a `drag` sub-object).

## Positioning Helper Extraction

Many helpers (`componentStyle`, `radioButtonStyle`, `checkboxItemStyle`, `zoomableStyle`, `diagramDragItemStyle`) share the same `pos()` pattern. Extract into a shared utility:

```typescript
// resources/js/components/pbq/utils/positioning.ts
export function createPositioner(usingPixels: boolean) {
  const pos = (v: number) => usingPixels ? `${v}px` : `${v}%`;

  return {
    pos,
    componentStyle: (component: PBQComponent) => { /* ... */ },
    radioButtonStyle: (btn: PBQRadioButton, parent: PBQComponent) => { /* ... */ },
    // etc.
  };
}
```

## Step-by-Step Implementation Strategy

### Phase 0: Preparation (Non-Breaking)
1. Create `resources/js/components/pbq/types/` directory.
2. Create `resources/js/components/pbq/utils/positioning.ts` — extract the `pos()` helper and all `*Style` computed functions.
3. Create `resources/js/composables/usePBQEngine.ts` — define the provide/inject key and context type. Wire it into `PBQRenderer.vue` with `provide()`. No children consume it yet.
4. **Verify**: Run existing tests, no regressions.

### Phase 1: Extract the Simplest Component
1. Extract `text_input` into `PBQTypeTextInput.vue` (template lines ~464–527, helpers: `textInputResultClasses`, `textInputControlStyle`, `textInputFormatErrors`, `syncTextInputFormatError`, `clearSingleTextInputFormatError`).
2. Update `PBQRenderer.vue` to import and render `PBQTypeTextInput.vue` in place of the inline template.
3. **Verify**: Test text_input PBQs (e.g., firewall IP entry fields).

### Phase 2: Extract Form Controls
1. Extract `radio_group` into `PBQTypeRadioGroup.vue` (template lines ~300–348, helpers: `radioButtonStyle`, `radioCircleClasses`, `radioInnerClasses`, `radioCheckmarkColor`).
2. Extract `checkbox_group` into `PBQTypeCheckboxGroup.vue` (template lines ~433–461, helpers: `checkboxItemStyle`, `isCheckboxGroupItemSelected`, `checkboxGroupItemClasses`, `handleCheckboxGroupChange`).
3. Extract `checkbox` and `dropdown` from `PBQComponentBox.vue` into `PBQTypeCheckbox.vue` and `PBQTypeDropdown.vue`.
4. **Verify**: Test radio and checkbox PBQs.

### Phase 3: Extract Drag-and-Drop
1. Extract single-slot `drag_target` rendering into `PBQTypeDragTarget.vue`.
2. Extract the drag bank into `PBQDragBank.vue` (both footer and on-canvas variants).
3. The `vuedraggable` multi-slot rendering (Type3-style) moves into `PBQTypeDragTarget.vue` as a conditional internal template.
4. **Verify**: Test all drag-and-drop PBQs (native HTML5 single-slot AND vuedraggable multi-slot).

### Phase 4: Extract Supplementary UI
1. Extract the zoomable overlay + modal into `PBQZoomableOverlay.vue` and `PBQZoomModal.vue`.
2. Extract the scenario panel into `PBQScenarioPanel.vue`.
3. Extract the results panel into `PBQResultsPanel.vue`.
4. **Verify**: Test scenario toggle, zoomable hotspots, terminal modals, and result display.

### Phase 5: Dynamic Rendering Switch
1. Remove the legacy `v-if/v-else-if` tree in `PBQRenderer.vue`.
2. Implement a `componentMap` registry:
```typescript
import PBQTypeRadioGroup from './types/PBQTypeRadioGroup.vue';
import PBQTypeCheckboxGroup from './types/PBQTypeCheckboxGroup.vue';
import PBQTypeTextInput from './types/PBQTypeTextInput.vue';
import PBQTypeDragTarget from './types/PBQTypeDragTarget.vue';
import PBQTypeDropdown from './types/PBQTypeDropdown.vue';
import PBQTypeCheckbox from './types/PBQTypeCheckbox.vue';

const componentMap: Record<string, Component> = {
  radio_group: PBQTypeRadioGroup,
  checkbox_group: PBQTypeCheckboxGroup,
  text_input: PBQTypeTextInput,
  drag_target: PBQTypeDragTarget,
  dropdown: PBQTypeDropdown,
  checkbox: PBQTypeCheckbox,
};

const resolveComponent = (type?: string) =>
  componentMap[type ?? 'dropdown'] ?? componentMap.dropdown;
```
3. Use `<component :is="resolveComponent(component.type)" v-bind="standardProps(component)" />` in the template loop.

### Phase 6: Cleanup & Deprecation
1. Remove all dead helper functions and CSS from `PBQRenderer.vue`.
2. Delete `PBQComponentBox.vue` (fully replaced by `PBQTypeDropdown.vue` + `PBQTypeCheckbox.vue`).
3. Update imports across the codebase (any page that directly imported `PBQComponentBox`).
4. Verify all PBQ modes (Practice, Exam, Review, Preview) behave correctly.
5. Run full Vitest and Pest test suites.

## Migration Checklist

- [ ] `resources/js/components/pbq/types/` directory created
- [ ] `resources/js/components/pbq/utils/positioning.ts` extracted
- [ ] `resources/js/composables/usePBQEngine.ts` created and wired
- [ ] `PBQTypeTextInput.vue` extracted and tested
- [ ] `PBQTypeRadioGroup.vue` extracted and tested
- [ ] `PBQTypeCheckboxGroup.vue` extracted and tested
- [ ] `PBQTypeCheckbox.vue` extracted and tested
- [ ] `PBQTypeDropdown.vue` extracted and tested
- [ ] `PBQTypeDragTarget.vue` extracted and tested
- [ ] `PBQDragBank.vue` extracted and tested
- [ ] `PBQZoomableOverlay.vue` + `PBQZoomModal.vue` extracted
- [ ] `PBQScenarioPanel.vue` extracted
- [ ] `PBQResultsPanel.vue` extracted
- [ ] Dynamic `<component :is>` switch replaces v-if/v-else-if tree
- [ ] `PBQComponentBox.vue` deleted
- [ ] `PBQRenderer.vue` < 800 lines
- [ ] All PBQ modes work: Practice, Exam, Review, Preview
- [ ] All existing tests pass
