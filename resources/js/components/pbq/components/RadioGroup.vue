<template>
    <!--
    Single-button fallback: when no radio_buttons are configured, render the
    component box itself as one clickable radio (same pattern as Dropdown).
    When buttons ARE defined, render each at its own absolute canvas position.
  -->

    <!-- ── Single-button fallback ── -->
    <div
        v-if="!component.radio_buttons?.length"
        class="pbq-component absolute"
        :style="wrapperStyle"
        :class="disabled ? 'cursor-default' : 'cursor-pointer'"
        @click="!disabled && select(component.id)"
    >
        <div
            class="flex h-full w-full items-center justify-center rounded-full border-2 bg-white transition-colors"
            :class="circleClasses(component.id)"
        >
            <div v-if="selectedValue === component.id" class="rounded-full" :class="innerClasses(component.id)" style="width: 45%; height: 45%" />
        </div>
    </div>

    <!-- ── Individual radio buttons (absolute-positioned on the canvas) ── -->
    <template v-else>
        <div
            v-for="btn in component.radio_buttons"
            :key="`${component.id}__${btn.value}`"
            class="pbq-component absolute"
            :style="buttonStyle(btn)"
            :class="disabled ? 'cursor-default' : 'cursor-pointer'"
            @click="!disabled && select(btn.value)"
        >
            <!-- Square checkbox style -->
            <template v-if="component.radio_style === 'square'">
                <div class="flex h-full w-full items-center justify-center border-2 bg-white transition-colors" :class="circleClasses(btn.value)">
                    <svg v-if="selectedValue === btn.value" class="pointer-events-none h-full w-full" viewBox="0 0 20 20" fill="none">
                        <path
                            fill-rule="evenodd"
                            clip-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            :fill="checkmarkColor(btn.value)"
                        />
                    </svg>
                </div>
            </template>

            <!-- Circle radio style (default) -->
            <template v-else>
                <div
                    class="flex h-full w-full items-center justify-center rounded-full border-2 bg-white transition-colors"
                    :class="circleClasses(btn.value)"
                >
                    <div v-if="selectedValue === btn.value" class="rounded-full" :class="innerClasses(btn.value)" style="width: 45%; height: 45%" />
                </div>
            </template>
        </div>
    </template>
</template>

<script setup lang="ts">
import type { PBQComponent, PBQRadioButton } from '@/types/pbq';
import { computed } from 'vue';
import { componentStyle, radioButtonStyle } from '../utils/positioning';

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

const selectedValue = computed(() => props.userAnswer[0] ?? '');

/** Wrapper style for the single-button fallback — mirrors Dropdown's wrapperStyle. */
const wrapperStyle = computed(() => componentStyle(props.component, props.usingPixels));

// ── Helpers ───────────────────────────────────────────────────────────────────

function buttonStyle(btn: PBQRadioButton) {
    return radioButtonStyle(btn, props.component, props.usingPixels);
}

function select(value: string) {
    emit('update:answer', 0, value);
}

function circleClasses(value: string): string {
    const selected = selectedValue.value === value;
    if (props.showResults) {
        if (selected) {
            return props.correctAnswers.includes(value) ? 'border-green-500' : 'border-red-500';
        }
        return 'border-gray-400';
    }
    return selected ? 'border-blue-600' : 'border-gray-400 hover:border-blue-400';
}

function innerClasses(value: string): string {
    if (props.showResults) {
        return props.correctAnswers.includes(value) ? 'bg-green-500' : 'bg-red-500';
    }
    return 'bg-blue-600';
}

function checkmarkColor(value: string): string {
    if (props.showResults) {
        return props.correctAnswers.includes(value) ? '#16a34a' : '#dc2626';
    }
    return '#1e3a5f';
}
</script>
