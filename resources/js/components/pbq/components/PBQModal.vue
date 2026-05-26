<template>
  <Transition name="zoom-modal">
    <div
      v-if="image"
      class="absolute inset-0 z-50 flex items-center justify-center bg-black/50"
      @click.self="$emit('close')"
    >
      <div
        class="rounded-lg shadow-2xl overflow-hidden flex flex-col min-w-0"
        :class="usesDarkChrome || activeContentType === 'terminal' ? 'bg-[#1e1e1e]' : 'bg-white'"
        :style="shellStyle"
      >
        <!-- Modal header -->
        <div
          class="flex items-center justify-between px-4 py-2 border-b flex-shrink-0"
          :class="headerBarClass"
        >
          <span class="text-sm font-semibold" :class="titleClass">
            {{ image.label }}
          </span>
          <button
            @click="$emit('close')"
            class="flex items-center gap-1.5 px-2.5 py-1 text-xs font-medium border rounded transition-colors"
            :class="closeButtonClass"
          >
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
            </svg>
            Close
          </button>
        </div>

        <!-- Tab bar (only when image.tabs is set) -->
        <div
          v-if="showTabBar"
          class="flex flex-shrink-0 border-b overflow-x-auto"
          :class="usesDarkChrome || activeContentType === 'terminal' ? 'border-gray-700 bg-[#2a2a2a]' : 'border-gray-200 bg-gray-50'"
        >
          <button
            v-for="tab in image.tabs"
            :key="tab.id"
            class="px-4 py-2 text-xs font-medium whitespace-nowrap transition-colors flex-shrink-0 border-b-2"
            :class="tab.id === activeTabId
              ? 'border-blue-500 text-blue-400'
              : usesDarkChrome || activeContentType === 'terminal'
                ? 'border-transparent text-gray-400 hover:text-gray-200'
                : 'border-transparent text-gray-600 hover:text-gray-900'"
            @click="activeTabId = tab.id"
          >
            {{ tab.label }}
          </button>
        </div>

        <!-- ── Log content (antivirus / system log) ── -->
        <div
          v-if="activeContentType === 'log'"
          class="overflow-y-auto flex-1 px-4 py-3 font-mono text-xs leading-5"
          style="background: #1e1e1e; min-height: 320px; max-height: 520px"
        >
          <div
            v-for="(row, i) in logRows"
            :key="i"
            class="flex gap-3 py-0.5 hover:bg-white/5 rounded px-1"
          >
            <span class="text-gray-400 shrink-0 tabular-nums w-36">{{ row.timestamp }}</span>
            <span
              class="shrink-0 w-10 font-bold"
              :class="{
                'text-gray-300': row.level === 'Info',
                'text-yellow-400': row.level === 'Warn',
                'text-red-400':    row.level === 'Error',
              }"
            >{{ row.level }}</span>
            <span
              :class="{
                'text-gray-200': row.level === 'Info',
                'text-yellow-200': row.level === 'Warn',
                'text-red-300':    row.level === 'Error',
              }"
            >{{ row.message }}</span>
          </div>
        </div>

        <!-- ── Table content (firewall log) ── -->
        <div
          v-else-if="activeContentType === 'table'"
          class="overflow-auto flex-1"
          style="background: #1e1e1e; min-height: 320px; max-height: 520px"
        >
          <table class="w-full text-xs font-mono border-collapse">
            <thead class="sticky top-0">
              <tr class="bg-[#2a2a2a]">
                <th
                  v-for="col in tableColumns"
                  :key="col"
                  class="px-3 py-2 text-left text-gray-300 font-semibold border-b border-gray-700 whitespace-nowrap"
                >
                  {{ col }}
                </th>
              </tr>
            </thead>
            <tbody>
              <tr
                v-for="(row, i) in tableRows"
                :key="i"
                class="border-b border-gray-800 hover:bg-white/5"
              >
                <td
                  v-for="(cell, j) in row"
                  :key="j"
                  class="px-3 py-1.5 whitespace-nowrap"
                  :class="j === 5
                    ? (cell === 'Permit' ? 'text-green-400' : 'text-red-400')
                    : j === 0 ? 'text-gray-400' : 'text-gray-200'"
                >
                  {{ cell }}
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- ── Firewall rules editor (dropdown matrix) ── -->
        <div
          v-else-if="activeContentType === 'firewall_rules'"
          class="flex flex-col flex-1 min-h-0 bg-slate-100 text-gray-900"
        >
          <div class="flex flex-1 min-h-0 overflow-hidden">
            <div
              class="w-24 shrink-0 border-r border-slate-300 bg-white flex flex-col items-center justify-start pt-6 px-2"
            >
              <svg
                class="w-11 h-11 text-sky-500 mb-2"
                fill="currentColor"
                viewBox="0 0 24 24"
                aria-hidden="true"
              >
                <path
                  d="M18.42 9.06a6.5 6.5 0 00-12.44 1.8A4.5 4.5 0 006.5 19h11a4.5 4.5 0 00.92-8.94z"
                  opacity=".35"
                />
              </svg>
              <span class="text-[11px] font-bold text-center text-gray-700 leading-tight">Internet</span>
            </div>
            <div class="flex-1 overflow-auto p-3 min-w-0">
              <table class="w-full text-xs border border-slate-300 border-collapse bg-white rounded-sm shadow-sm">
                <thead>
                  <tr class="bg-slate-200 text-gray-800">
                    <th class="text-left p-2 border-b border-slate-300 font-semibold">Rule Name</th>
                    <th
                      v-for="col in firewallColumns"
                      :key="col.key"
                      class="text-left p-2 border-b border-slate-300 font-semibold whitespace-nowrap"
                    >
                      {{ col.label }}
                    </th>
                  </tr>
                </thead>
                <tbody>
                  <tr
                    v-for="rule in firewallRules"
                    :key="rule.id"
                    class="border-b border-slate-200 hover:bg-slate-50/80"
                  >
                    <td class="p-2 font-medium text-gray-800 whitespace-nowrap">{{ rule.name }}</td>
                    <td
                      v-for="col in firewallColumns"
                      :key="col.key"
                      class="p-1 align-middle"
                    >
                      <template v-if="disabled">
                        <span
                          class="block w-full text-xs px-2 py-1.5 rounded border font-medium"
                          :class="isFirewallCellCorrect(rule.id, col.key)
                            ? 'border-green-500 bg-green-50 text-green-900'
                            : 'border-red-400 bg-red-50 text-red-900'"
                        >
                          {{ firewallSelectedLabel(rule.id, col.key) }}
                        </span>
                      </template>
                      <select
                        v-else
                        :value="getFirewallCellAnswer(rule.id, col.key)"
                        class="w-full max-w-[140px] text-xs border border-gray-400 rounded px-1.5 py-1 bg-white text-gray-900"
                        style="color-scheme: light"
                        @change="onFirewallCellChange(rule.id, col.key, ($event.target as HTMLSelectElement).value)"
                      >
                        <option value="">Select</option>
                        <option
                          v-for="opt in getFirewallColumnOptions(col.key)"
                          :key="opt.value"
                          :value="opt.value"
                        >
                          {{ opt.label }}
                        </option>
                      </select>
                    </td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>
          <div
            class="flex flex-wrap items-center justify-between gap-2 px-3 py-2 border-t border-slate-300 bg-slate-50 flex-shrink-0"
          >
            <button
              type="button"
              class="px-3 py-1.5 text-xs font-medium rounded-md border border-slate-400 bg-white text-gray-700 hover:bg-slate-100 disabled:opacity-40"
              :disabled="disabled"
              @click="$emit('reset-firewall')"
            >
              Reset Answer
            </button>
            <div class="flex gap-2">
              <button
                type="button"
                class="px-4 py-1.5 text-xs font-semibold rounded-md bg-green-600 hover:bg-green-700 text-white"
                @click="$emit('close')"
              >
                Save
              </button>
              <button
                type="button"
                class="px-4 py-1.5 text-xs font-medium rounded-md border border-slate-400 bg-white text-gray-700 hover:bg-slate-100"
                @click="$emit('close')"
              >
                Close
              </button>
            </div>
          </div>
        </div>

        <!-- ── Interactive terminal (content-driven) ── -->
        <Terminal
          v-else-if="activeContentType === 'terminal'"
          :config="(activeContent as PBQTerminalContent)"
          :disabled="disabled"
          :model-value="activeTerminalLog"
          @update:model-value="(v) => $emit('update:terminal-log', activeTabKey, v)"
        />

        <!-- ── Component-driven tab or single-screen modal with placed components ── -->
        <template v-else-if="activeTabComponents.length > 0">
          <template v-for="comp in activeTabComponents" :key="'t-' + comp.id">
            <Terminal
              v-if="comp.type === 'terminal'"
              :config="comp.terminal_content"
              :disabled="disabled"
              :model-value="terminalLogs[activeTabKey] ?? []"
              @update:model-value="(v) => $emit('update:terminal-log', activeTabKey, v)"
            />
          </template>

          <!-- Canvas layer: absolutely-positioned display components (log_viewer, image_viewer, etc.) -->
          <div
            v-if="activeTabCanvasComponents.length > 0"
            class="relative overflow-hidden flex-shrink-0"
            :style="{ width: `${image?.dialog_size?.width ?? 700}px`, height: `${image?.dialog_size?.height ?? 500}px` }"
          >
            <template v-for="comp in activeTabCanvasComponents" :key="'cv-' + comp.id">
              <LogViewer
                v-if="comp.type === 'log_viewer'"
                :component="comp"
                :using-pixels="true"
              />
              <ImageViewer
                v-else-if="comp.type === 'image_viewer'"
                :component="comp"
                :using-pixels="true"
              />
            </template>
          </div>

          <!-- Form controls (dropdown, text_input, etc.) rendered as a vertical form -->
          <div
            v-if="activeTabFormComponents.length > 0"
            class="flex-1 overflow-y-auto p-5 bg-white space-y-5"
          >
            <div v-for="comp in activeTabFormComponents" :key="'f-' + comp.id">
              <label class="block text-xs font-semibold text-gray-700 mb-1.5">{{ comp.label }}</label>
              <select
                v-if="!comp.type || comp.type === 'dropdown'"
                :value="componentAnswers(comp.id)[0] ?? ''"
                :disabled="disabled"
                class="w-full text-sm border border-gray-300 rounded px-2.5 py-1.5 bg-white text-gray-900 disabled:opacity-60"
                style="background-color:#ffffff!important;color:#111827!important;color-scheme:light!important;"
                @change="$emit('answer-change', comp.id, 0, ($event.target as HTMLSelectElement).value)"
              >
                <option value="">— select —</option>
                <option v-for="opt in tabDropdownOptions(comp)" :key="opt.value" :value="opt.value">{{ opt.label }}</option>
              </select>
              <input
                v-else-if="comp.type === 'text_input'"
                type="text"
                :value="componentAnswers(comp.id)[0] ?? ''"
                :disabled="disabled"
                :placeholder="comp.description || ''"
                class="w-full text-sm border border-gray-300 rounded px-2.5 py-1.5 bg-white text-gray-900 disabled:opacity-60 focus:border-blue-500 focus:outline-none"
                @input="$emit('answer-change', comp.id, 0, ($event.target as HTMLInputElement).value)"
              />
            </div>
          </div>
        </template>

        <!-- ── Fallback: image ── -->
        <div v-else class="overflow-auto p-3 flex-1">
          <img :src="image.src" :alt="image.label" class="max-w-full h-auto block" draggable="false" />
        </div>
      </div>
    </div>
  </Transition>
</template>

<script setup lang="ts">
import { computed, ref, watch, inject } from 'vue';
import Terminal from './Terminal.vue';
import LogViewer from './LogViewer.vue';
import ImageViewer from './ImageViewer.vue';
import { PBQ_ENGINE_KEY } from '@/composables/usePBQEngine';
import type { PBQEngineContext } from '@/composables/usePBQEngine';
import type {
  PBQZoomableImage,
  PBQZoomableContent,
  PBQOption,
  PBQLogRow,
  PBQFirewallRuleRowDef,
  PBQFirewallRulesContent,
  PBQTerminalContent,
  PBQTerminalLogEntry,
  PBQComponent,
} from '@/types/pbq';

// ── Props & Emits ─────────────────────────────────────────────────────────────

interface Props {
  image: PBQZoomableImage | null;
  disabled: boolean;

  // Firewall matrix support
  componentAnswers: (componentId: string) => string[];
  firewallColumnOptions: (colKey: string) => PBQOption[];
  isFirewallCellCorrect: (ruleId: string, colKey: string) => boolean;
  firewallSelectedLabel: (ruleId: string, colKey: string) => string;
  getFirewallCellAnswer: (ruleId: string, colKey: string) => string;

  /**
   * Terminal log persistence. Keyed by tab ID (or '' for single-content images).
   * For component-driven tabs, keyed by tab ID too.
   */
  terminalLogs: Record<string, PBQTerminalLogEntry[]>;

  /**
   * Components placed in each tab via placement: { type: 'modal', modal_id, tab_id }.
   * Keyed by tab ID. Only consulted when the tab has no `content`.
   */
  tabComponents?: Record<string, PBQComponent[]>;
}

interface Emits {
  (e: 'close'): void;
  (e: 'answer-change', componentId: string, slotIndex: number, value: string): void;
  (e: 'reset-firewall'): void;
  /** tabKey is tab.id for tabbed images, '' for single-content images. */
  (e: 'update:terminal-log', tabKey: string, entries: PBQTerminalLogEntry[]): void;
}

const props = withDefaults(defineProps<Props>(), {
  terminalLogs: () => ({}),
  tabComponents: () => ({}),
});
const emit = defineEmits<Emits>();

// ── PBQ engine (optional inject for component-driven tab option lookup) ───────

const engine = inject<PBQEngineContext>(PBQ_ENGINE_KEY);

// ── Tab state ─────────────────────────────────────────────────────────────────

const activeTabId = ref('');

const hasTabs = computed(() => (props.image?.tabs?.length ?? 0) > 0);
const showTabBar = computed(() => (props.image?.tabs?.length ?? 0) > 1);

watch(
  () => props.image?.id,
  () => {
    activeTabId.value = props.image?.tabs?.[0]?.id ?? '';
  },
  { immediate: true },
);

/** The log key used for the active state (tab id, or '' for no-tab images). */
const activeTabKey = computed(() => (hasTabs.value ? activeTabId.value : ''));

/** The content definition for the active view (tab content or image.content). */
const activeContent = computed((): PBQZoomableContent | null | undefined => {
  if (!hasTabs.value) return props.image?.content;
  return props.image?.tabs?.find((t) => t.id === activeTabId.value)?.content;
});

const activeContentType = computed(() => activeContent.value?.type ?? null);

/** Components placed in the active tab or single-screen modal (no content). */
const activeTabComponents = computed((): PBQComponent[] => {
  if (activeContent.value) return [];
  if (hasTabs.value) return props.tabComponents?.[activeTabId.value] ?? [];
  // Tabless single-screen: components have tab_id '' in getTabComponents
  return props.tabComponents?.[''] ?? [];
});

const CANVAS_COMPONENT_TYPES = new Set(['log_viewer', 'image_viewer']);

/** Absolutely-positioned display components rendered on the modal canvas. */
const activeTabCanvasComponents = computed((): PBQComponent[] =>
  activeTabComponents.value.filter((c) => CANVAS_COMPONENT_TYPES.has(c.type ?? '')),
);

/** Interactive form components (dropdown, text_input, etc.) rendered as a stacked list. */
const activeTabFormComponents = computed((): PBQComponent[] =>
  activeTabComponents.value.filter(
    (c) => c.type !== 'terminal' && !CANVAS_COMPONENT_TYPES.has(c.type ?? ''),
  ),
);

function tabDropdownOptions(comp: PBQComponent): PBQOption[] {
  return engine?.getAvailableOptions(comp, 0) ?? comp.options ?? [];
}

const activeTerminalLog = computed(() => props.terminalLogs[activeTabKey.value] ?? []);

// ── Shell styling ─────────────────────────────────────────────────────────────

const usesDarkChrome = computed(() =>
  activeContentType.value === 'log' || activeContentType.value === 'table',
);

const shellStyle = computed((): Record<string, string> => {
  const maxH = '85%';
  if (activeContentType.value === 'terminal') {
    const w = 'min(720px, 92vw)';
    return { width: w, maxWidth: w, minWidth: w, maxHeight: maxH, overflow: 'hidden' };
  }
  if (activeContentType.value === 'firewall_rules') {
    return { minWidth: '760px', maxWidth: '92%', maxHeight: maxH };
  }
  // For component-driven tabs with a terminal: use terminal sizing
  const hasTerminalComp = activeTabComponents.value.some((c) => c.type === 'terminal');
  if (hasTerminalComp) {
    const w = 'min(720px, 92vw)';
    return { width: w, maxWidth: w, minWidth: w, maxHeight: maxH, overflow: 'hidden' };
  }
  return { minWidth: '520px', maxWidth: '92%', maxHeight: maxH };
});

const headerBarClass = computed(() => {
  if (usesDarkChrome.value) return 'border-gray-700 bg-[#2a2a2a]';
  if (activeContentType.value === 'firewall_rules' || activeContentType.value === 'terminal') return 'border-blue-800 bg-blue-600';
  const hasTerminalComp = activeTabComponents.value.some((c) => c.type === 'terminal');
  if (hasTerminalComp) return 'border-blue-800 bg-blue-600';
  return 'border-gray-200 bg-white';
});

const titleClass = computed(() => {
  if (usesDarkChrome.value || activeContentType.value === 'firewall_rules' || activeContentType.value === 'terminal') return 'text-white';
  if (activeTabComponents.value.some((c) => c.type === 'terminal')) return 'text-white';
  return 'text-gray-800';
});

const closeButtonClass = computed(() => {
  if (usesDarkChrome.value) return 'border-gray-600 text-gray-300 hover:bg-gray-700';
  if (activeContentType.value === 'firewall_rules' || activeContentType.value === 'terminal') return 'border-white/40 text-white hover:bg-blue-700';
  if (activeTabComponents.value.some((c) => c.type === 'terminal')) return 'border-white/40 text-white hover:bg-blue-700';
  return 'border-gray-300 text-gray-700 hover:bg-gray-50';
});

// ── Log content ───────────────────────────────────────────────────────────────

const logRows = computed((): PBQLogRow[] =>
  activeContentType.value === 'log' ? (activeContent.value as any).rows ?? [] : [],
);

// ── Table content ─────────────────────────────────────────────────────────────

const tableColumns = computed((): string[] =>
  activeContentType.value === 'table' ? (activeContent.value as any).columns ?? [] : [],
);

const tableRows = computed((): string[][] =>
  activeContentType.value === 'table' ? (activeContent.value as any).rows ?? [] : [],
);

// ── Firewall rules ────────────────────────────────────────────────────────────

const firewallContent = computed((): PBQFirewallRulesContent | null =>
  activeContentType.value === 'firewall_rules' ? (activeContent.value as PBQFirewallRulesContent) : null,
);

const firewallRules = computed((): PBQFirewallRuleRowDef[] =>
  firewallContent.value?.rules ?? [],
);

const firewallColumns = computed(() =>
  firewallContent.value?.columns ?? [],
);

const firewallPrefix = computed(() =>
  firewallContent.value?.component_id_prefix ?? '',
);

function getFirewallColumnOptions(colKey: string): PBQOption[] {
  return props.firewallColumnOptions(colKey);
}

function onFirewallCellChange(ruleId: string, colKey: string, value: string) {
  const cid = `${firewallPrefix.value}${ruleId}_${colKey}`;
  emit('answer-change', cid, 0, value);
}
</script>
