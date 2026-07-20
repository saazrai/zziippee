<template>
    <div
        ref="rootEl"
        class="pbq-component absolute z-20 flex flex-col rounded-md ring-2 ring-amber-400/70 transition-all duration-150"
        :class="outerClass"
        :style="style"
        @dragenter="onDragEnter"
        @dragleave="onDragLeave"
        @drop="onDragEnd"
    >
        <Draggable
            :model-value="sequenceItems"
            item-key="id"
            :class="isSingleSlot ? 'relative min-h-[60px] flex-1' : 'relative min-h-[60px] flex-1 space-y-1 overflow-y-auto p-1.5'"
            :group="groupConfig"
            :disabled="disabled"
            @update:model-value="$emit('sequence-update', $event as PBQDragItem[])"
        >
            <template #item="{ element, index }">
                <div
                    :data-chip-id="element.id"
                    class="relative flex shrink-0 items-center justify-center rounded border leading-none font-bold select-none"
                    :class="[chipColorClass(element, index), disabled ? 'cursor-default' : 'cursor-grab active:cursor-grabbing']"
                    :style="chipStyle(element)"
                >
                    <span class="px-1 text-center break-words" :class="usesChipDisplay(element) ? 'text-sm font-bold' : 'text-xs leading-tight'">
                        {{ chipText(element) }}
                    </span>
                    <button
                        v-if="!disabled && !showResults && !isSingleSlot"
                        class="absolute top-0.5 right-0.5 z-10 flex h-4 w-4 items-center justify-center rounded-full bg-red-500 text-[10px] leading-none text-white hover:bg-red-600"
                        @click.stop="removeChip(index)"
                    >
                        ×
                    </button>
                </div>
            </template>
            <template #footer>
                <div
                    v-if="sequenceItems.length === 0"
                    class="pointer-events-none absolute inset-0 flex items-center justify-center text-[11px] font-medium select-none"
                    :class="isThemeDark ? 'text-amber-200/50' : 'text-amber-800/50'"
                >
                    Drop here
                </div>
            </template>
        </Draggable>
    </div>
</template>

<script setup lang="ts">
import type { PBQComponent, PBQDragItem } from '@/types/pbq';
import { computed, ref } from 'vue';
import Draggable from 'vuedraggable';
import { componentStyle } from '../utils/positioning';

interface Props {
    component: PBQComponent;
    sequenceItems: PBQDragItem[];
    disabled: boolean;
    showResults: boolean;
    correctAnswers: string[];
    usingPixels: boolean;
    isThemeDark: boolean;
    dragGroupName: string;
    /** When true, position of each chip is checked against correct_answers[index]. */
    ordered: boolean;
    /** Set by PBQRenderer while any chip is being dragged — triggers the passive "ready" ring. */
    isDraggingChip: boolean;
}

interface Emits {
    (e: 'sequence-update', items: PBQDragItem[]): void;
}

const props = withDefaults(defineProps<Props>(), {
    correctAnswers: () => [],
    isThemeDark: false,
    dragGroupName: 'pbq-drag-none',
    ordered: false,
    sequenceItems: () => [],
    isDraggingChip: false,
});

const emit = defineEmits<Emits>();

const style = computed(() => componentStyle(props.component, props.usingPixels));

const isSingleSlot = computed(() => (props.component.slots ?? 1) <= 1);

const groupConfig = computed(() => {
    const capacity = props.correctAnswers.filter(Boolean).length;
    return {
        name: props.dragGroupName,
        pull: true,
        // Single-slot: always accept (replacement handled by parent on update)
        // Multi-slot: reject when full
        put: capacity <= 1 || props.sequenceItems.length < capacity,
    };
});

// ── Drag-over highlight ───────────────────────────────────────────────────────

const rootEl = ref<HTMLElement | null>(null);
const isDragOver = ref(false);

function onDragEnter() {
    isDragOver.value = true;
}

function onDragLeave(event: DragEvent) {
    if (rootEl.value && event.relatedTarget && rootEl.value.contains(event.relatedTarget as Node)) {
        return;
    }
    isDragOver.value = false;
}

function onDragEnd() {
    isDragOver.value = false;
}

const outerClass = computed(() => {
    if (isDragOver.value) {
        return props.isThemeDark
            ? 'ring-amber-400 shadow-lg shadow-amber-400/40 bg-amber-500/15'
            : 'ring-amber-400 shadow-lg shadow-amber-400/40 bg-amber-50/70';
    }
    if (props.isDraggingChip) return 'ring-amber-400';
    return '';
});

// ── Item helpers ──────────────────────────────────────────────────────────────

function removeChip(index: number) {
    emit(
        'sequence-update',
        props.sequenceItems.filter((_, i) => i !== index),
    );
}

function chipText(item: PBQDragItem): string {
    const d = item.chip_display?.trim();
    return d && d.length > 0 ? d : item.label;
}

function usesChipDisplay(item: PBQDragItem): boolean {
    return (item.chip_display?.trim() ?? '').length > 0;
}

function chipStyle(item: PBQDragItem): Record<string, string> {
    const style: Record<string, string> = isSingleSlot.value
        ? { width: '100%', height: '100%' }
        : { width: `${item.size?.width ?? 120}px`, height: `${item.size?.height ?? 36}px` };
    if (!props.showResults && (item as any).color) {
        const hex = (item as any).color as string;
        style.backgroundColor = hex + 'cc';
        style.borderColor = hex;
        style.color = luminance(hex) > 0.55 ? '#0f172a' : '#f8fafc';
    }
    return style;
}

function chipColorClass(element: PBQDragItem, index: number): string {
    if (props.showResults) {
        const correct = props.ordered ? element.id === (props.correctAnswers[index] ?? '') : props.correctAnswers.includes(element.id);
        return correct ? 'bg-green-600 border-green-700 text-white' : 'bg-red-500 border-red-700 text-white';
    }
    if ((element as any).color) return 'border-black/20 text-inherit';
    return props.isThemeDark ? 'bg-blue-900/50 text-white border-blue-500' : 'bg-blue-50 text-gray-900 border-blue-500';
}

function luminance(hex: string): number {
    const r = parseInt(hex.slice(1, 3), 16);
    const g = parseInt(hex.slice(3, 5), 16);
    const b = parseInt(hex.slice(5, 7), 16);
    return (0.299 * r + 0.587 * g + 0.114 * b) / 255;
}
</script>
