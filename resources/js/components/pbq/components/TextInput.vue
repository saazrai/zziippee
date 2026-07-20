<template>
    <div class="pbq-component absolute flex flex-col" :class="{ 'min-h-0': !showsLabelAbove }" :style="wrapperStyle">
        <div v-if="showsLabelAbove" class="mb-1 flex-shrink-0 text-xs font-semibold text-gray-700 select-none">
            {{ component.label }}
        </div>

        <div class="flex w-full flex-col" :class="showsLabelAbove ? '' : 'min-h-0 flex-1'">
            <!-- Review / submitted: read-only with correct/incorrect colouring -->
            <div
                v-if="showResults"
                class="flex w-full items-center justify-start rounded-none border border-gray-400 pr-2 pl-2 text-left font-mono text-sm transition-colors"
                :class="[resultClasses, showsLabelAbove ? 'min-h-0' : 'min-h-0 flex-1']"
                :style="showsLabelAbove ? controlStyle : undefined"
            >
                {{ userAnswer[0] || '—' }}
            </div>

            <!-- Interactive: fixed height only on the field row -->
            <template v-else>
                <div
                    class="pbq-text-input-wrap flex w-full flex-col rounded-none"
                    :class="showsLabelAbove ? 'min-h-0 shrink-0' : 'min-h-0 flex-1'"
                    :style="showsLabelAbove ? controlStyle : undefined"
                >
                    <input
                        type="text"
                        :value="userAnswer[0] ?? ''"
                        :disabled="disabled"
                        class="pbq-diagram-text-input min-h-0 w-full rounded-none border bg-white pr-2 pl-2 text-left text-sm text-gray-900 transition-[border-color,box-shadow] focus:outline-none"
                        :class="[
                            formatError ? 'border-red-500 ring-1 ring-red-500/40' : 'border-gray-400',
                            showsLabelAbove ? 'h-full' : 'min-h-0 flex-1',
                        ]"
                        autocomplete="off"
                        @focus="formatError = ''"
                        @input="onInput"
                        @blur="validateFormat"
                    />
                </div>
                <p
                    v-if="formatError"
                    class="pointer-events-none mt-1 max-w-full text-[11px] leading-snug tracking-tight text-red-600 select-none"
                    role="alert"
                >
                    {{ formatError }}
                </p>
            </template>
        </div>
    </div>
</template>

<script setup lang="ts">
import type { PBQComponent } from '@/types/pbq';
import { validatePbqTextInput, type PbqInputValidationRule } from '@/utils/pbqInputValidation';
import { computed, ref } from 'vue';
import { componentShowsLabelAbove, diagramBareWrapperStyle, textInputControlStyle } from '../utils/positioning';

// ── Props & Emits ─────────────────────────────────────────────────────────────

interface Props {
    component: PBQComponent;
    userAnswer: string[];
    disabled: boolean;
    showResults: boolean;
    correctAnswers: string[];
    usingPixels: boolean;
}

interface Emits {
    (e: 'update:answer', slotIndex: number, value: string): void;
}

const props = withDefaults(defineProps<Props>(), {
    correctAnswers: () => [],
});
const emit = defineEmits<Emits>();

// ── Computed ──────────────────────────────────────────────────────────────────

const showsLabelAbove = computed(() => componentShowsLabelAbove(props.component));

const wrapperStyle = computed(() => diagramBareWrapperStyle(props.component, props.usingPixels));

const controlStyle = computed(() => textInputControlStyle(props.component, props.usingPixels));

/** Border + bg for review mode. */
const resultClasses = computed((): string => {
    const userVal = (props.userAnswer[0] ?? '').trim().toLowerCase();
    const expected = (props.correctAnswers[0] ?? '').trim().toLowerCase();
    if (!expected) return 'border-gray-300 bg-white text-gray-700';
    return userVal === expected ? 'border-green-500 bg-green-50 text-green-800' : 'border-red-400 bg-red-50 text-red-700';
});

// ── Validation ────────────────────────────────────────────────────────────────

const formatError = ref('');

function validationRule(): PbqInputValidationRule | undefined {
    const r = props.component.input_validation;
    if (r === 'ipv4' || r === 'ipv6' || r === 'ipv4_or_ipv6') return r;
    return undefined;
}

function validateFormat() {
    const rule = validationRule();
    if (!rule) {
        formatError.value = '';
        return;
    }
    const raw = props.userAnswer[0] ?? '';
    const msg = validatePbqTextInput(raw, rule);
    formatError.value = msg ?? '';
}

/** Exposed so the orchestrator can trigger validation before submit. */
defineExpose({ validateFormat, formatError });

// ── Handlers ──────────────────────────────────────────────────────────────────

function onInput(e: Event) {
    emit('update:answer', 0, (e.target as HTMLInputElement).value);
}
</script>
