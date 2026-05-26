<template>
  <!-- ── Type3 on-canvas overlay bank (Draggable, absolute-positioned on diagram) ── -->
  <div
    v-if="variant === 'type3-overlay'"
    class="absolute z-24 overflow-y-auto pointer-events-auto rounded-md"
    :style="outerStyle ?? undefined"
  >
    <Draggable
      :model-value="items"
      item-key="id"
      class="space-y-2 min-h-[80px] p-2"
      :group="{ name: dragGroupName, pull: true, put: true }"
      :disabled="disabled"
      :move="onMove"
      @update:model-value="$emit('update', ($event as PBQDragItem[]))"
    >
      <template #item="{ element }">
        <div
          class="pbq-type3-avail-chip w-full min-h-[52px] flex items-center text-xs font-semibold rounded-lg px-3 py-3 cursor-move border shadow-sm font-mono leading-snug"
          :class="isThemeDark
            ? 'bg-gray-700 border-gray-500 text-gray-100'
            : 'bg-gray-100 border-gray-400 text-gray-900'"
        >
          {{ chipText(element) }}
        </div>
      </template>
      <template #footer>
        <p
          v-if="items.length === 0"
          class="text-[11px] text-center text-gray-500 dark:text-gray-400 py-2 pointer-events-none"
        >
          All commands placed — drag back to reorder.
        </p>
      </template>
    </Draggable>
  </div>

  <!-- ── Type3 footer bank (Draggable, below diagram) ── -->
  <div
    v-else-if="variant === 'type3-footer'"
    class="flex-shrink-0 px-4 py-3 border-t border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-900"
  >
    <p class="text-xs font-semibold uppercase tracking-wide mb-2 text-gray-600 dark:text-gray-400">
      Commands
    </p>
    <Draggable
      :model-value="items"
      item-key="id"
      class="flex flex-wrap gap-2 min-h-[56px] content-start"
      :group="{ name: dragGroupName, pull: true, put: true }"
      :disabled="disabled"
      :move="onMove"
      @update:model-value="$emit('update', ($event as PBQDragItem[]))"
    >
      <template #item="{ element }">
        <div
          class="pbq-type3-avail-chip w-full sm:w-[calc(50%-0.25rem)] lg:w-[calc(33.333%-0.34rem)] max-w-full min-h-[52px] flex items-center text-xs font-semibold rounded-lg px-3 py-3 cursor-move border shadow-sm font-mono leading-snug"
          :class="isThemeDark
            ? 'bg-gray-700 border-gray-500 text-gray-100'
            : 'bg-gray-100 border-gray-400 text-gray-900'"
        >
          {{ chipText(element) }}
        </div>
      </template>
      <template #footer>
        <p
          v-if="items.length === 0"
          class="w-full text-[11px] text-center text-gray-500 dark:text-gray-400 py-2 pointer-events-none"
        >
          All commands placed — drag back to reorder.
        </p>
      </template>
    </Draggable>
  </div>

  <!-- ── Native HTML5 footer bank ── -->
  <div
    v-else-if="variant === 'native-footer'"
    class="flex-shrink-0 flex flex-wrap items-center justify-center gap-2 px-4 py-3 border-t border-gray-200 bg-white"
    @dragover.prevent
    @drop.prevent="$emit('drop-on-bank')"
  >
    <template v-for="item in items" :key="item.id">
      <!-- Available chip: draggable -->
      <div
        v-if="!isItemDepleted(item.id)"
        draggable="true"
        :title="item.label"
        class="pbq-native-drag-chip select-none font-bold cursor-grab active:cursor-grabbing"
        :class="[
          usesChipDisplay(item)
            ? 'inline-flex items-center justify-center w-9 h-9 min-w-[2.25rem] rounded-md text-sm shadow-sm border border-black/10'
            : 'inline-flex items-center justify-center px-5 py-2 rounded text-sm text-center',
          item.color ? 'transition-opacity hover:opacity-85' : 'text-white bg-teal-600 hover:bg-teal-700 transition-colors'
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
        class="pbq-native-drag-chip select-none cursor-default font-bold text-gray-400 bg-gray-100"
        :class="usesChipDisplay(item)
          ? 'inline-flex items-center justify-center w-9 h-9 min-w-[2.25rem] rounded-md text-sm border border-gray-200'
          : 'px-5 py-2 rounded text-sm'"
      >
        {{ chipText(item) }}
      </div>
    </template>
  </div>
</template>

<script setup lang="ts">
import Draggable from 'vuedraggable';
import type { PBQDragItem } from '@/types/pbq';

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
