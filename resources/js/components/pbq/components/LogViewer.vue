<template>
  <div
    class="pbq-component absolute overflow-hidden rounded"
    :style="wrapperStyle"
  >
    <div class="w-full h-full flex flex-col font-mono text-xs" style="background:#1e1e1e">
      <!-- Column headers -->
      <div
        class="flex flex-shrink-0 border-b border-gray-700 select-none"
        style="background:#2a2a2a"
      >
        <div
          v-for="col in columns"
          :key="col"
          class="px-2 py-1.5 text-gray-300 font-semibold whitespace-nowrap overflow-hidden"
          :style="headerCellStyle(col)"
        >{{ col }}</div>
      </div>

      <!-- Rows -->
      <div class="flex-1 overflow-y-auto overflow-x-hidden">
        <div
          v-for="(row, i) in rows"
          :key="i"
          class="flex border-b border-gray-800/40 hover:bg-white/5"
        >
          <div
            v-for="col in columns"
            :key="col"
            class="px-2 py-0.5 leading-5 overflow-hidden"
            :class="cellClass(row, col)"
            :style="headerCellStyle(col)"
          >{{ row[col] ?? '' }}</div>
        </div>
        <div
          v-if="!rows.length"
          class="px-3 py-4 text-center text-gray-600 italic"
        >No entries</div>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
import { computed } from 'vue';
import type { PBQComponent } from '@/types/pbq';
import { componentStyle } from '../utils/positioning';

const props = defineProps<{
  component: PBQComponent;
  usingPixels: boolean;
}>();

const wrapperStyle = computed(() => componentStyle(props.component, props.usingPixels));

const columns = computed(() => props.component.columns ?? []);
const rows    = computed(() => props.component.rows ?? []);

// Fixed widths for well-known columns; all others get flex-1.
const KNOWN_WIDTHS: Record<string, string> = {
  Timestamp: '11rem',
  timestamp: '11rem',
  Time:      '8rem',
  time:      '8rem',
  Level:     '4.5rem',
  level:     '4.5rem',
  Severity:  '5rem',
  severity:  '5rem',
};

function headerCellStyle(col: string): Record<string, string> {
  const w = KNOWN_WIDTHS[col];
  return w
    ? { width: w, flexShrink: '0' }
    : { flex: '1', minWidth: '0' };
}

const LEVEL_COL = new Set(['level', 'Level', 'severity', 'Severity', 'type', 'Type']);

function cellClass(row: Record<string, string>, col: string): string {
  if (!LEVEL_COL.has(col)) {
    const levelVal = row['Level'] ?? row['level'] ?? row['Severity'] ?? row['severity'] ?? '';
    if (levelVal === 'Warn')  return 'text-yellow-200';
    if (levelVal === 'Error') return 'text-red-300';
    return 'text-gray-200';
  }
  const val = row[col] ?? '';
  if (val === 'Warn')  return 'text-yellow-400 font-bold';
  if (val === 'Error') return 'text-red-400 font-bold';
  return 'text-gray-400';
}
</script>
