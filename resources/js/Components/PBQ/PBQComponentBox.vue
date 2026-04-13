<template>
  <!-- ── Checkbox type ──────────────────────────────────────────────────────── -->
  <template v-if="componentType === 'checkbox'">
    <template v-if="showResults && isReviewMode">
      <span
        class="inline-flex items-center gap-1 text-xs px-1.5 py-0.5 rounded border"
        :class="isCheckedCorrect ? 'border-green-400 bg-green-50 text-green-800' : 'border-red-400 bg-red-50 text-red-800'"
      >
        <svg v-if="isChecked" class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
          <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
        </svg>
        {{ isChecked ? 'Checked' : 'Unchecked' }}
      </span>
    </template>
    <template v-else>
      <input
        type="checkbox"
        :checked="isChecked"
        :disabled="isDisabled"
        class="w-4 h-4 cursor-pointer rounded accent-blue-600"
        @change="(e) => emit('answer-change', 0, (e.target as HTMLInputElement).checked ? 'checked' : '')"
      />
    </template>
  </template>


  <!-- ── Bare/label-above dropdown mode ────────────────────────────────────── -->
  <template v-else-if="isBare">
    <!-- Plain text label above the dropdown (label_above: true) -->
    <div v-if="isLabelAbove" class="text-xs font-semibold text-gray-700 mb-1 select-none">
      {{ props.component.label }}
    </div>

    <div
      v-for="(slotPos, index) in slotPositions"
      :key="index"
      class="pbq-bare-slot"
    >
      <!-- Review: read-only pill -->
      <template v-if="showResults && isReviewMode">
        <span
          class="block w-full text-sm px-2 py-1 border bg-white text-gray-900"
          :class="slotResultClasses(index)"
        >
          {{ getOptionLabel(answers[index]) || '—' }}
        </span>
      </template>

      <!-- Interactive dropdown -->
      <template v-else>
        <div class="relative">
          <select
            :value="answers[index] ?? ''"
            :disabled="isDisabled"
            class="pbq-select w-full text-sm border border-gray-400 bg-white text-gray-900 pr-7 pl-2"
            :class="bareSelectClasses(index)"
            :style="bareSelectStyle"
            @change="(e) => emit('answer-change', index, (e.target as HTMLSelectElement).value)"
          >
            <option value="">Select</option>
            <option
              v-for="opt in getAvailableOptions(index)"
              :key="opt.value"
              :value="opt.value"
            >
              {{ opt.label }}
            </option>
          </select>
          <div class="absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none">
            <svg class="w-3 h-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
            </svg>
          </div>
        </div>
      </template>
    </div>
  </template>

  <!-- ── Card mode: labelled component with header ───────────────────────── -->
  <div
    v-else
    class="pbq-component-box rounded-lg shadow-lg transition-all duration-200 overflow-hidden"
    :class="componentBoxClasses"
    :style="{ backdropFilter: 'blur(10px)' }"
  >
    <!-- Header -->
    <div class="pbq-component-header px-3 py-2 border-b border-white/20">
      <div class="flex items-center justify-between gap-1">
        <span class="font-semibold text-xs leading-tight truncate" :title="component.label">
          {{ component.label }}
        </span>

        <!-- Result icon -->
        <span v-if="showResults" class="flex-shrink-0">
          <svg v-if="isFullyCorrect" class="w-3.5 h-3.5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
          </svg>
          <svg v-else-if="isPartiallyCorrect" class="w-3.5 h-3.5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
          </svg>
          <svg v-else class="w-3.5 h-3.5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
          </svg>
        </span>
      </div>
    </div>

    <!-- Slot Dropdowns -->
    <div class="pbq-component-slots px-2 py-2 space-y-1.5">
      <div v-for="(slotPos, index) in slotPositions" :key="index">
        <template v-if="showResults && isReviewMode">
          <div class="flex items-center gap-1.5">
            <span
              class="flex-1 text-xs px-2 py-1 border"
              :class="slotResultClasses(index)"
            >
              {{ getOptionLabel(answers[index]) || '—' }}
            </span>
            <span
              v-if="!isSlotCorrect(index) && correctAnswers[index]"
              class="text-xs text-green-600 dark:text-green-400 font-medium whitespace-nowrap"
              :title="`Correct: ${getOptionLabel(correctAnswers[index])}`"
            >
              ✓ {{ getOptionLabel(correctAnswers[index]) }}
            </span>
          </div>
        </template>

        <template v-else>
          <div class="relative">
            <select
              :value="answers[index] ?? ''"
              :disabled="isDisabled"
              class="pbq-select w-full text-xs border pr-6 pl-2 py-1"
              :class="selectClasses(index)"
              style="background-color:#ffffff!important;color:#111827!important;color-scheme:light!important;"
              @change="(e) => emit('answer-change', index, (e.target as HTMLSelectElement).value)"
            >
              <option value="">Select…</option>
              <option
                v-for="opt in getAvailableOptions(index)"
                :key="opt.value"
                :value="opt.value"
              >
                {{ opt.label }}
              </option>
            </select>
            <div class="absolute right-1.5 top-1/2 -translate-y-1/2 pointer-events-none">
              <svg class="w-3 h-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
              </svg>
            </div>
          </div>
          <p
            v-if="showHints && !answers[index] && hintForSlot(index)"
            class="text-xs text-blue-500 dark:text-blue-400 mt-0.5 leading-tight"
          >
            {{ hintForSlot(index) }}
          </p>
        </template>
      </div>
    </div>

    <!-- Justification (review mode only) -->
    <div
      v-if="showResults && isReviewMode && component.justification"
      class="px-2 py-1.5 border-t border-white/20 bg-black/5 dark:bg-white/5"
    >
      <p class="text-xs text-gray-600 dark:text-gray-300 leading-snug italic">
        {{ component.justification }}
      </p>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { PBQComponent, PBQOption, PBQMode } from '@/types/pbq';

interface Props {
  component: PBQComponent;
  /** Current slot values for this component */
  answers: string[];
  /**
   * Called by parent to get available options for a given slot index.
   * Parent handles global uniqueness filtering.
   */
  getAvailableOptions: (slotIndex: number) => PBQOption[];
  mode?: PBQMode;
  isDisabled?: boolean;
  showResults?: boolean;
  /** Correct answer keys for each slot (review mode) */
  correctAnswers?: string[];
  isThemeDark?: boolean;
}

interface Emits {
  (e: 'answer-change', slotIndex: number, value: string): void;
}

const props = withDefaults(defineProps<Props>(), {
  mode: 'practice',
  isDisabled: false,
  showResults: false,
  correctAnswers: () => [],
  isThemeDark: false,
});

const emit = defineEmits<Emits>();

// ── Component type ────────────────────────────────────────────────────────────

/** 'dropdown' (default) | 'checkbox' | 'radio' */
const componentType = computed(() => props.component.type ?? 'dropdown');

// ── Checkbox helpers ──────────────────────────────────────────────────────────

const isChecked = computed(() => (props.answers[0] ?? '') === 'checked');
const isCheckedCorrect = computed(() =>
  (props.correctAnswers[0] ?? '') === (props.answers[0] ?? ''),
);


// ── Dropdown computed ─────────────────────────────────────────────────────────

/** label_above: true → show plain text label above a bare dropdown */
const isLabelAbove = computed(() => !!props.component.label_above && !!props.component.label);

/** No label (or label_above) → bare dropdown mode: no card wrapper, no header */
const isBare = computed(() => !props.component.label || isLabelAbove.value);

/** Apply explicit height to the bare select when size.height > 0.
 *  Returned as a CSS string so we can include !important and beat
 *  any dark-theme rules that override background/color on form elements. */
const bareSelectStyle = computed((): string => {
  const h = props.component.size?.height ?? 0;
  const forced = 'background-color:#ffffff!important;color:#111827!important;color-scheme:light!important;';
  return h > 0
    ? `${forced}height:${h}px;padding-top:2px;padding-bottom:2px;`
    : `${forced}padding-top:0.25rem;padding-bottom:0.25rem;`;
});

// Support new slot format: slots array with {x_percent, y_percent}
const slotPositions = computed(() => {
  if (props.component.slots && Array.isArray(props.component.slots)) {
    const first = (props.component.slots as any)[0];
    if (first && typeof first === 'object' && 'x_percent' in first) {
      return props.component.slots as any[];
    }
  }
  return Array.from({ length: props.component.slots });
});

const isReviewMode = computed(() => props.mode === 'review');
const showHints = computed(
  () => props.component.options?.some((o) => o.hint) || false,
);

const isFullyCorrect = computed(() => {
  if (!props.showResults || !props.correctAnswers.length) return false;
  return props.correctAnswers.every((correct, i) => props.answers[i] === correct);
});

const isPartiallyCorrect = computed(() => {
  if (!props.showResults || !props.correctAnswers.length) return false;
  const matches = props.correctAnswers.filter((c, i) => props.answers[i] === c).length;
  return matches > 0 && matches < props.correctAnswers.length;
});

const componentBoxClasses = computed(() => {
  const base = props.isThemeDark
    ? 'bg-gray-800/90 text-gray-100'
    : 'bg-white/90 text-gray-900';

  if (!props.showResults) return base;
  if (isFullyCorrect.value) return `${base} ring-2 ring-green-500/50`;
  if (isPartiallyCorrect.value) return `${base} ring-2 ring-yellow-500/50`;
  return `${base} ring-2 ring-red-500/40`;
});

// ── Per-slot helpers ──────────────────────────────────────────────────────────

const isSlotCorrect = (index: number) =>
  props.correctAnswers[index] !== undefined &&
  props.answers[index] === props.correctAnswers[index];

const slotResultClasses = (index: number) => {
  if (!props.correctAnswers.length) return 'border-gray-300 bg-gray-50 text-gray-800';
  return isSlotCorrect(index)
    ? 'border-green-400 bg-green-50 text-green-800'
    : 'border-red-400 bg-red-50 text-red-800 line-through';
};

const selectClasses = (index: number) => {
  const base = 'bg-white border-gray-400 text-gray-900';
  if (!props.showResults) return base;
  if (isSlotCorrect(index)) return 'bg-white border-green-500 text-gray-900';
  return 'bg-white border-red-500 text-gray-900';
};

const bareSelectClasses = (index: number) => {
  if (!props.showResults) return '';          // border-gray-400 already in static class
  if (isSlotCorrect(index)) return 'border-green-500';
  return 'border-red-500';
};

const getOptionLabel = (value: string): string => {
  if (!value) return '';
  const opt =
    props.component.options?.find((o) => o.value === value) ??
    (props.getAvailableOptions(0) ?? []).find((o) => o.value === value);
  return opt?.label ?? value;
};

const hintForSlot = (index: number): string | undefined => {
  const selected = props.answers[index];
  if (selected) {
    return props.component.options?.find((o) => o.value === selected)?.hint;
  }
  return undefined;
};
</script>

<style scoped>
.pbq-select {
  appearance: none;
  cursor: pointer;
  transition: border-color 0.15s ease, box-shadow 0.15s ease;
}

.pbq-select:hover:not(:disabled) {
  border-color: #3b82f6;
}

.pbq-select:focus {
  outline: none;
  border-color: #3b82f6;
  box-shadow: 0 0 0 1px rgba(59, 130, 246, 0.25);
  border-radius: 0;
}

.pbq-select:disabled {
  cursor: default;
  opacity: 0.75;
}
</style>
