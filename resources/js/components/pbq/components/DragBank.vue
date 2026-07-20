<template>
    <!-- ── Type3 on-canvas overlay bank (Draggable, absolute-positioned on diagram) ── -->
    <div v-if="variant === 'type3-overlay'" class="pointer-events-auto absolute z-24 overflow-y-auto rounded-md" :style="outerStyle ?? undefined">
        <Draggable
            :model-value="items"
            item-key="id"
            class="min-h-[80px] space-y-2 p-2"
            :group="{ name: dragGroupName, pull: true, put: true }"
            :disabled="disabled"
            :move="onMove"
            @update:model-value="$emit('update', $event as PBQDragItem[])"
        >
            <template #item="{ element }">
                <div
                    class="pbq-type3-avail-chip flex min-h-[52px] w-full cursor-move items-center rounded-lg border px-3 py-3 font-mono text-xs leading-snug font-semibold shadow-sm"
                    :class="isThemeDark ? 'border-gray-500 bg-gray-700 text-gray-100' : 'border-gray-400 bg-gray-100 text-gray-900'"
                >
                    {{ chipText(element) }}
                </div>
            </template>
            <template #footer>
                <p v-if="items.length === 0" class="pointer-events-none py-2 text-center text-[11px] text-gray-500 dark:text-gray-400">
                    All commands placed — drag back to reorder.
                </p>
            </template>
        </Draggable>
    </div>

    <!-- ── Type3 footer bank (Draggable, below diagram) ── -->
    <div
        v-else-if="variant === 'type3-footer'"
        class="flex-shrink-0 border-t border-gray-200 bg-white px-4 py-3 dark:border-gray-700 dark:bg-gray-900"
    >
        <p class="mb-2 text-xs font-semibold tracking-wide text-gray-600 uppercase dark:text-gray-400">Commands</p>
        <Draggable
            :model-value="items"
            item-key="id"
            class="flex min-h-[56px] flex-wrap content-start gap-2"
            :group="{ name: dragGroupName, pull: true, put: true }"
            :disabled="disabled"
            :move="onMove"
            @update:model-value="$emit('update', $event as PBQDragItem[])"
        >
            <template #item="{ element }">
                <div
                    class="pbq-type3-avail-chip flex min-h-[52px] w-full max-w-full cursor-move items-center rounded-lg border px-3 py-3 font-mono text-xs leading-snug font-semibold shadow-sm sm:w-[calc(50%-0.25rem)] lg:w-[calc(33.333%-0.34rem)]"
                    :class="isThemeDark ? 'border-gray-500 bg-gray-700 text-gray-100' : 'border-gray-400 bg-gray-100 text-gray-900'"
                >
                    {{ chipText(element) }}
                </div>
            </template>
            <template #footer>
                <p v-if="items.length === 0" class="pointer-events-none w-full py-2 text-center text-[11px] text-gray-500 dark:text-gray-400">
                    All commands placed — drag back to reorder.
                </p>
            </template>
        </Draggable>
    </div>

    <!-- ── Native HTML5 footer bank ── -->
    <div
        v-else-if="variant === 'native-footer'"
        class="flex flex-shrink-0 flex-wrap items-center justify-center gap-2 border-t border-gray-200 bg-white px-4 py-3"
        @dragover.prevent
        @drop.prevent="$emit('drop-on-bank')"
    >
        <template v-for="item in items" :key="item.id">
            <!-- Available chip: draggable -->
            <div
                v-if="!isItemDepleted(item.id)"
                draggable="true"
                :title="item.label"
                class="pbq-native-drag-chip cursor-grab font-bold select-none active:cursor-grabbing"
                :class="[
                    usesChipDisplay(item)
                        ? 'inline-flex h-9 w-9 min-w-[2.25rem] items-center justify-center rounded-md border border-black/10 text-sm shadow-sm'
                        : 'inline-flex items-center justify-center rounded px-5 py-2 text-center text-sm',
                    item.color ? 'transition-opacity hover:opacity-85' : 'bg-teal-600 text-white transition-colors hover:bg-teal-700',
                ]"
                :style="item.color ? chipColorStyle(item) : {}"
                @dragstart="$emit('drag-start', item.id, $event as DragEvent)"
                @dragend="$emit('drag-end')"
            >
                {{ chipText(item) }}
            </div>

            <!-- Depleted chip: grayed-out placeholder -->
            <div
                v-else-if="!bankInfinite"
                :title="item.label"
                class="pbq-native-drag-chip cursor-default bg-gray-100 font-bold text-gray-400 select-none"
                :class="
                    usesChipDisplay(item)
                        ? 'inline-flex h-9 w-9 min-w-[2.25rem] items-center justify-center rounded-md border border-gray-200 text-sm'
                        : 'rounded px-5 py-2 text-sm'
                "
            >
                {{ chipText(item) }}
            </div>
        </template>
    </div>
</template>

<script setup lang="ts">
import type { PBQDragItem } from '@/types/pbq';
import Draggable from 'vuedraggable';

// ── Props & Emits ─────────────────────────────────────────────────────────────

interface Props {
    /** Rendering variant — controls layout and drag mechanism. */
    variant: 'type3-overlay' | 'type3-footer' | 'native-footer';
    /** Items to display. For type3, pass the partition-avail array. */
    items: PBQDragItem[];
    disabled: boolean;
    isThemeDark?: boolean;

    // ── Type3 (vuedraggable) props ──
    dragGroupName?: string;
    /** Absolute positioning style for the overlay variant; null/undefined for footer. */
    outerStyle?: Record<string, string> | null;
    /** Move-validation function passed to vuedraggable's :move callback. */
    onMove?: (evt: { draggedContext: { list: unknown }; relatedContext: { list: unknown } }) => boolean;

    // ── Native footer props ──
    /** Ids of items that have been placed (and should appear grayed-out). */
    depletedIds?: Set<string>;
    /** When true, chips remain available after placement (never deplete). */
    bankInfinite?: boolean;
}

interface Emits {
    /** Type3: emitted when the available-items list changes via drag. */
    (e: 'update', items: PBQDragItem[]): void;
    /** Native footer: chip drag started. */
    (e: 'drag-start', itemId: string, event: DragEvent): void;
    /** Native footer: drag ended (chip released, not necessarily dropped). */
    (e: 'drag-end'): void;
    /** Native footer: a chip was dropped back onto the bank area. */
    (e: 'drop-on-bank'): void;
}

const props = withDefaults(defineProps<Props>(), {
    isThemeDark: false,
    dragGroupName: 'pbq-seq-none',
    depletedIds: () => new Set(),
    bankInfinite: false,
});

defineEmits<Emits>();

// ── Chip display helpers ──────────────────────────────────────────────────────

function chipText(item: PBQDragItem): string {
    const d = item.chip_display?.trim();
    return d && d.length > 0 ? d : item.label;
}

function usesChipDisplay(item: PBQDragItem): boolean {
    return (item.chip_display?.trim() ?? '').length > 0;
}

function isItemDepleted(itemId: string): boolean {
    return props.depletedIds.has(itemId);
}

function chipColorStyle(item: PBQDragItem): Record<string, string> {
    if (!item.color) return {};
    return {
        backgroundColor: item.color + 'cc',
        borderColor: item.color,
        color: dragItemTextColor(item.color),
    };
}

function dragItemTextColor(hex: string): string {
    const r = parseInt(hex.slice(1, 3), 16);
    const g = parseInt(hex.slice(3, 5), 16);
    const b = parseInt(hex.slice(5, 7), 16);
    return (0.299 * r + 0.587 * g + 0.114 * b) / 255 > 0.55 ? '#0f172a' : '#f8fafc';
}
</script>
