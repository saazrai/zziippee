<template>
    <div class="pbq-component absolute" :style="wrapperStyle">
        <!-- ── Bare/label-above dropdown mode ────────────────────────────────────── -->
        <template v-if="isBare">
            <!-- Plain text label above the dropdown (label_above: true) -->
            <div v-if="isLabelAbove" class="mb-1 text-xs font-semibold text-gray-700 select-none">
                {{ component.label }}
            </div>

            <div v-for="(slotPos, index) in slotPositions" :key="index" class="pbq-bare-slot">
                <!-- Review: read-only pill -->
                <template v-if="showResults && isReviewMode">
                    <span class="block w-full border bg-white px-2 py-1 text-sm text-gray-900" :class="slotResultClasses(index)">
                        {{ getOptionLabel(answers[index]) || '—' }}
                    </span>
                </template>

                <!-- Interactive dropdown -->
                <template v-else>
                    <div class="relative">
                        <select
                            :value="answers[index] ?? ''"
                            :disabled="isDisabled"
                            class="pbq-select w-full border border-gray-400 bg-white pr-7 pl-2 text-sm text-gray-900"
                            :class="bareSelectClasses(index)"
                            :style="bareSelectStyle"
                            @change="(e) => emit('update:answer', index, (e.target as HTMLSelectElement).value)"
                        >
                            <option value="">Select</option>
                            <option v-for="opt in getAvailableOptions(component, index)" :key="opt.value" :value="opt.value">
                                {{ opt.label }}
                            </option>
                        </select>
                        <div class="pointer-events-none absolute top-1/2 right-2 -translate-y-1/2">
                            <svg class="h-3 w-3 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>
                    </div>
                </template>
            </div>
        </template>

        <!-- ── Card mode: labelled component with header ───────────────────────── -->
        <div
            v-else
            class="pbq-component-box overflow-hidden rounded-lg shadow-lg transition-all duration-200"
            :class="componentBoxClasses"
            :style="{ backdropFilter: 'blur(10px)' }"
        >
            <!-- Header -->
            <div class="pbq-component-header border-b border-white/20 px-3 py-2">
                <div class="flex items-center justify-between gap-1">
                    <span class="truncate text-xs leading-tight font-semibold" :title="component.label">
                        {{ component.label }}
                    </span>

                    <!-- Result icon -->
                    <span v-if="showResults" class="flex-shrink-0">
                        <svg v-if="isFullyCorrect" class="h-3.5 w-3.5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                clip-rule="evenodd"
                            />
                        </svg>
                        <svg v-else-if="isPartiallyCorrect" class="h-3.5 w-3.5 text-yellow-500" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                fill-rule="evenodd"
                                d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z"
                                clip-rule="evenodd"
                            />
                        </svg>
                        <svg v-else class="h-3.5 w-3.5 text-red-500" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                                clip-rule="evenodd"
                            />
                        </svg>
                    </span>
                </div>
            </div>

            <!-- Slot Dropdowns -->
            <div class="pbq-component-slots space-y-1.5 px-2 py-2">
                <div v-for="(slotPos, index) in slotPositions" :key="index">
                    <template v-if="showResults && isReviewMode">
                        <div class="flex items-center gap-1.5">
                            <span class="flex-1 border px-2 py-1 text-xs" :class="slotResultClasses(index)">
                                {{ getOptionLabel(answers[index]) || '—' }}
                            </span>
                            <span
                                v-if="!isSlotCorrect(index) && correctAnswers[index]"
                                class="text-xs font-medium whitespace-nowrap text-green-600 dark:text-green-400"
                                :title="`Correct: ${getOptionLabel(correctAnswers[index])}`"
                            >
                                {{ getOptionLabel(correctAnswers[index]) }}
                            </span>
                        </div>
                    </template>

                    <template v-else>
                        <div class="relative">
                            <select
                                :value="answers[index] ?? ''"
                                :disabled="isDisabled"
                                class="pbq-select w-full border py-1 pr-6 pl-2 text-xs"
                                :class="selectClasses(index)"
                                style="background-color: #ffffff !important; color: #111827 !important; color-scheme: light !important"
                                @change="(e) => emit('update:answer', index, (e.target as HTMLSelectElement).value)"
                            >
                                <option value="">Select…</option>
                                <option v-for="opt in getAvailableOptions(component, index)" :key="opt.value" :value="opt.value">
                                    {{ opt.label }}
                                </option>
                            </select>
                            <div class="pointer-events-none absolute top-1/2 right-1.5 -translate-y-1/2">
                                <svg class="h-3 w-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </div>
                        </div>
                        <p
                            v-if="showHints && !answers[index] && hintForSlot(index)"
                            class="mt-0.5 text-xs leading-tight text-blue-500 dark:text-blue-400"
                        >
                            {{ hintForSlot(index) }}
                        </p>
                    </template>
                </div>
            </div>

            <!-- Justification (review mode only) -->
            <div
                v-if="showResults && isReviewMode && component.justification"
                class="border-t border-white/20 bg-black/5 px-2 py-1.5 dark:bg-white/5"
            >
                <p class="text-xs leading-snug text-gray-600 italic dark:text-gray-300">
                    {{ component.justification }}
                </p>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { PBQComponent, PBQMode, PBQOption } from '@/types/pbq';
import { computed } from 'vue';
import { diagramBareWrapperStyle } from '../utils/positioning';

// ── Props & Emits ─────────────────────────────────────────────────────────────

interface Props {
    component: PBQComponent;
    /** Current slot values for this component */
    userAnswer: string[];
    disabled: boolean;
    showResults: boolean;
    correctAnswers: string[];
    usingPixels: boolean;
    isThemeDark: boolean;
    mode: PBQMode;
    /** Parent provides available options for a given slot (handles global uniqueness). */
    getAvailableOptions: (component: PBQComponent, slotIndex: number) => PBQOption[];
}

interface Emits {
    (e: 'update:answer', slotIndex: number, value: string): void;
}

const props = withDefaults(defineProps<Props>(), {
    correctAnswers: () => [],
    mode: 'practice',
    isThemeDark: false,
});
const emit = defineEmits<Emits>();

// ── Computed ──────────────────────────────────────────────────────────────────

const answers = computed(() => props.userAnswer);
const isDisabled = computed(() => props.disabled);
const isReviewMode = computed(() => props.mode === 'review');

/** label_above: true → show plain text label above a bare dropdown */
const isLabelAbove = computed(() => !!props.component.label_above && !!props.component.label);

/** card: true → labelled card box; everything else is a bare select rectangle */
const isBare = computed(() => !props.component.card);

/** Apply explicit height to the bare select when size.height > 0. */
const bareSelectStyle = computed((): string => {
    const h = props.component.size?.height ?? 0;
    const forced = 'background-color:#ffffff!important;color:#111827!important;color-scheme:light!important;';
    return h > 0 ? `${forced}height:${h}px;padding-top:2px;padding-bottom:2px;` : `${forced}padding-top:0.25rem;padding-bottom:0.25rem;`;
});

// Support new slot format: slots array with {x_percent, y_percent}
const slotPositions = computed(() => {
    if (props.component.slots && Array.isArray(props.component.slots)) {
        const first = (props.component.slots as any)[0];
        if (first && typeof first === 'object' && 'x_percent' in first) {
            return props.component.slots as any[];
        }
    }
    return Array.from({ length: (props.component.slots as number) || 1 });
});

const showHints = computed(() => props.component.options?.some((o) => o.hint) || false);

const isFullyCorrect = computed(() => {
    if (!props.showResults || !props.correctAnswers.length) return false;
    return props.correctAnswers.every((correct, i) => answers.value[i] === correct);
});

const isPartiallyCorrect = computed(() => {
    if (!props.showResults || !props.correctAnswers.length) return false;
    const matches = props.correctAnswers.filter((c, i) => answers.value[i] === c).length;
    return matches > 0 && matches < props.correctAnswers.length;
});

const componentBoxClasses = computed(() => {
    const base = props.isThemeDark ? 'bg-gray-800/90 text-gray-100' : 'bg-white/90 text-gray-900';

    if (!props.showResults) return base;
    if (isFullyCorrect.value) return `${base} ring-2 ring-green-500/50`;
    if (isPartiallyCorrect.value) return `${base} ring-2 ring-yellow-500/50`;
    return `${base} ring-2 ring-red-500/40`;
});

// ── Per-slot helpers ──────────────────────────────────────────────────────────

const isSlotCorrect = (index: number) => props.correctAnswers[index] !== undefined && answers.value[index] === props.correctAnswers[index];

const slotResultClasses = (index: number) => {
    if (!props.correctAnswers.length) return 'border-gray-300 bg-gray-50 text-gray-800';
    return isSlotCorrect(index) ? 'border-green-400 bg-green-50 text-green-800' : 'border-red-400 bg-red-50 text-red-800 line-through';
};

const selectClasses = (index: number) => {
    const base = 'bg-white border-gray-400 text-gray-900';
    if (!props.showResults) return base;
    if (isSlotCorrect(index)) return 'bg-white border-green-500 text-gray-900';
    return 'bg-white border-red-500 text-gray-900';
};

const bareSelectClasses = (index: number) => {
    if (!props.showResults) return '';
    if (isSlotCorrect(index)) return 'border-green-500';
    return 'border-red-500';
};

const getOptionLabel = (value: string): string => {
    if (!value) return '';
    const opt =
        props.component.options?.find((o) => o.value === value) ??
        (props.getAvailableOptions(props.component, 0) ?? []).find((o) => o.value === value);
    return opt?.label ?? value;
};

const hintForSlot = (index: number): string | undefined => {
    const selected = answers.value[index];
    if (selected) {
        return props.component.options?.find((o) => o.value === selected)?.hint;
    }
    return undefined;
};

const wrapperStyle = computed(() => diagramBareWrapperStyle(props.component, props.usingPixels));

function onAnswerChange(slotIndex: number, value: string) {
    emit('update:answer', slotIndex, value);
}
</script>

<style scoped>
.pbq-select {
    appearance: none;
    cursor: pointer;
    transition:
        border-color 0.15s ease,
        box-shadow 0.15s ease;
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
