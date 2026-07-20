<template>
    <!--
    When no individual checkbox items are configured, render the component box
    itself as a single clickable checkbox (same pattern as Dropdown/RadioGroup).
    When items ARE defined, render each at its own absolute position on the canvas.
  -->

    <!-- ── Single-checkbox fallback ── -->
    <div
        v-if="!component.checkboxes?.length"
        class="pbq-component absolute"
        :style="wrapperStyle"
        :class="disabled ? 'cursor-default' : 'cursor-pointer'"
        @click="!disabled && toggle(component.id)"
    >
        <div class="flex h-full w-full items-center justify-center rounded border-2 transition-colors" :class="itemClasses(component.id)">
            <svg v-if="isSelected(component.id)" class="pointer-events-none h-3/4 w-3/4" viewBox="0 0 20 20" fill="none">
                <path
                    fill-rule="evenodd"
                    clip-rule="evenodd"
                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                    fill="#1e3a5f"
                />
            </svg>
        </div>
    </div>

    <!-- ── Individual checkbox items (absolute-positioned on the canvas) ── -->
    <template v-else>
        <div
            v-for="cb in component.checkboxes"
            :key="`${component.id}__${cb.id}`"
            class="pbq-component absolute"
            :style="itemStyle(cb)"
            :class="disabled ? 'cursor-default' : 'cursor-pointer'"
            @click="!disabled && toggle(cb.id)"
        >
            <div class="flex h-full w-full items-center justify-center rounded border-2 transition-colors" :class="itemClasses(cb.id)">
                <svg v-if="isSelected(cb.id)" class="pointer-events-none h-full w-full" viewBox="0 0 20 20" fill="none">
                    <path
                        fill-rule="evenodd"
                        clip-rule="evenodd"
                        d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                        fill="#1e3a5f"
                    />
                </svg>
            </div>
        </div>
    </template>
</template>

<script setup lang="ts">
import type { PBQCheckboxItem, PBQComponent } from '@/types/pbq';
import { computed } from 'vue';
import { checkboxItemStyle, componentStyle } from '../utils/positioning';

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

const selectedIds = computed(() => new Set(props.userAnswer));

/** Wrapper style for the single-checkbox fallback — mirrors Dropdown's wrapperStyle. */
const wrapperStyle = computed(() => componentStyle(props.component, props.usingPixels));

// ── Helpers ───────────────────────────────────────────────────────────────────

function itemStyle(cb: PBQCheckboxItem) {
    return checkboxItemStyle(cb, props.component, props.usingPixels);
}

function isSelected(cbId: string): boolean {
    return selectedIds.value.has(cbId);
}

function toggle(cbId: string) {
    emit('update:answer', 0, cbId);
}

function itemClasses(cbId: string): string {
    const selected = isSelected(cbId);
    if (props.showResults) {
        const shouldBeTicked = props.correctAnswers.includes(cbId);
        if (selected && shouldBeTicked) return 'border-green-500 bg-green-100';
        if (selected && !shouldBeTicked) return 'border-red-500 bg-red-100';
        if (!selected && shouldBeTicked) return 'border-orange-400 bg-orange-50';
        return 'border-gray-300 bg-white';
    }
    return selected ? 'border-blue-600 bg-blue-50' : 'border-gray-400 bg-white hover:border-blue-400';
}
</script>
