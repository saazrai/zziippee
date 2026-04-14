<template>
  <div class="terminal-root flex min-h-0 min-w-0 flex-1 flex-col bg-[#0a0a0a] text-gray-200">
    <div
      v-if="bannerLines.length"
      class="shrink-0 border-b border-gray-800 bg-black/60 px-3 py-2 font-mono text-xs text-amber-100/90"
      @mousedown="keepCommandLineFocus"
    >
      <p v-for="(line, i) in bannerLines" :key="'b-' + i" class="leading-relaxed">{{ line }}</p>
    </div>

    <div
      class="terminal-body flex min-h-0 min-w-0 flex-1 flex-col bg-black font-mono text-[13px] leading-snug"
      style="min-height: 300px; max-height: min(56vh, 520px)"
    >
      <div
        ref="terminalHistoryRef"
        class="terminal-history min-h-0 min-w-0 flex-1 overflow-y-auto overflow-x-hidden bg-black px-3 py-2"
        @mousedown="keepCommandLineFocus"
        @wheel.passive="ensureCommandLineFocused"
        @scroll.passive="ensureCommandLineFocused"
        @touchstart.passive="ensureCommandLineFocused"
      >
        <div
          v-for="(entry, idx) in localHistory"
          :key="entry.id || `legacy-${idx}`"
          class="terminal-block mb-3 min-w-0 max-w-full border-b border-gray-900/80 pb-2 last:mb-1 last:border-0"
        >
          <div class="flex min-w-0 items-start gap-2 select-text">
            <span class="shrink-0 font-semibold text-green-500">{{ displayPrompt }}</span>
            <span class="min-w-0 flex-1 break-words text-gray-100 terminal-wrap">{{ entry.command }}</span>
          </div>
          <div
            v-if="entry.displayResponse !== undefined && entry.displayResponse !== ''"
            class="terminal-output-text mt-1 whitespace-pre-wrap border-l-2 border-transparent pl-0 select-text sm:border-l-gray-800 sm:pl-3"
            :class="entry.isError ? 'text-red-400' : 'text-gray-300'"
          >
            {{ entry.displayResponse }}<span v-if="entry.isTyping" class="text-green-500 animate-pulse">▋</span>
          </div>
        </div>
      </div>

      <!-- Input is a sibling of scrollback (not inside the scroll area) so full history stays visible. -->
      <div class="terminal-input-line shrink-0 bg-black px-3 py-2.5">
        <div class="flex min-w-0 items-baseline gap-x-2 gap-y-0 leading-snug">
          <span class="shrink-0 select-none font-semibold text-green-500">{{ displayPrompt }}</span>
          <div class="relative min-h-[1.35em] min-w-0 flex-1 cursor-text">
            <input
              ref="inputRef"
              v-model="currentCommand"
              type="text"
              :disabled="disabled"
              autocomplete="off"
              autocorrect="off"
              spellcheck="false"
              aria-label="Terminal command line"
              class="terminal-shell-input absolute inset-0 z-[1] h-full w-full min-h-[1.35em] min-w-0 cursor-text border-0 bg-transparent p-0 font-mono text-[13px] text-transparent opacity-0 caret-transparent selection:bg-green-500/30 disabled:cursor-not-allowed disabled:opacity-40"
              placeholder=""
              @focus="onInputFocus"
              @blur="inputFocused = false"
              @input="syncCaretFromInput"
              @click="syncCaretFromInput"
              @select="syncCaretFromInput"
              @keyup="syncCaretFromInput"
              @keydown.enter.prevent="executeCommand"
              @keydown.up.prevent="navigateHistory('up')"
              @keydown.down.prevent="navigateHistory('down')"
            />
            <div
              class="pointer-events-none flex min-h-[1.35em] flex-wrap items-baseline gap-0 break-words text-gray-100"
              aria-hidden="true"
            >
              <!-- Blurred / disabled: plain echo -->
              <template v-if="!inputFocused || disabled">
                <span class="whitespace-pre text-green-400">{{ currentCommand }}</span>
              </template>
              <!-- Range selection: segments (no overlay cursor between chars) -->
              <template v-else-if="!mirrorCollapsed">
                <span class="whitespace-pre text-green-400">{{ mirrorBefore }}</span>
                <span
                  v-if="mirrorSelected"
                  class="whitespace-pre bg-green-500/35 text-green-400"
                >{{ mirrorSelected }}</span>
                <span class="whitespace-pre text-green-400">{{ mirrorAfter }}</span>
              </template>
              <!-- Collapsed caret: block sits ON the glyph at selectionStart (real terminal), or on trailing cell -->
              <template v-else>
                <span
                  v-for="(ch, i) in commandChars"
                  :key="i"
                  class="terminal-char-cell relative inline-flex h-[1.35em] w-[1ch] min-w-[1ch] shrink-0 items-baseline justify-center font-mono text-[13px] leading-none"
                >
                  <span
                    class="relative z-[1] whitespace-pre"
                    :class="caretOverIndex(i) ? 'text-black' : 'text-green-400'"
                  >{{ ch }}</span>
                  <span v-if="caretOverIndex(i)" class="terminal-caret-block"></span>
                </span>
                <span
                  v-if="caretTrailingEmptyCell"
                  class="terminal-char-cell relative inline-flex h-[1.35em] w-[1ch] min-w-[1ch] shrink-0 items-baseline justify-center font-mono text-[13px] leading-none"
                >
                  <!-- In-flow strut so baseline matches glyph cells (avoids floating trailing caret). -->
                  <span
                    class="relative z-[1] whitespace-pre text-transparent select-none"
                    aria-hidden="true"
                  >0</span>
                  <span class="terminal-caret-block"></span>
                </span>
              </template>
            </div>
          </div>
        </div>
        <p
          class="mt-2 cursor-text font-mono text-[10px] leading-relaxed text-gray-600"
          @click="focusInput"
        >
          Enter · ↑↓ recall · ←→ Home/End edit · scrollback kept when you close the window
        </p>
      </div>
    </div>
  </div>
</template>

<script setup lang="ts">
/**
 * PBQ simulated terminal — UI only. Command resolution lives in `@/terminal/resolve`.
 */
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';

import { createExecutionContext, resolveTerminalLine } from '@/terminal';
import type { PBQTerminalContent, PBQTerminalLogEntry } from '@/types/pbq';

const props = withDefaults(
  defineProps<{
    config: PBQTerminalContent;
    disabled?: boolean;
    modelValue?: PBQTerminalLogEntry[];
  }>(),
  { disabled: false, modelValue: () => [] },
);

const emit = defineEmits<{
  'update:modelValue': [value: PBQTerminalLogEntry[]];
}>();

const terminalHistoryRef = ref<HTMLElement | null>(null);
const inputRef = ref<HTMLInputElement | null>(null);
const inputFocused = ref(false);
/** Mirror native selection/caret (input is transparent; we redraw cursor position). */
const selStart = ref(0);
const selEnd = ref(0);
const currentCommand = ref('');
const commandBuffer = ref<string[]>([]);
const historyNavIndex = ref(-1);
const typingBuffer = ref('');
const entrySeq = ref(0);
/** Drop stale line-reveal timers when a new command runs or the modal unmounts. */
let outputRevealGeneration = 0;

const executionContext = computed(() => createExecutionContext(props.config));

const displayPrompt = computed(() => {
  const p = props.config.prompt;
  if (p !== undefined && p !== '') {
    return p;
  }
  const host = props.config.hostname ?? 'server1';
  return `[root@${host} ~]#`;
});

const bannerLines = computed(() => props.config.banner ?? []);

/** When true, line-by-line reveal uses shorter delays; when false, Type7-style (50/80/20 ms) cadence. */
const instantOutput = computed(() => props.config.instant_output !== false);

const mirrorCollapsed = computed(() => selStart.value === selEnd.value);

const mirrorBefore = computed(() => {
  const s = currentCommand.value;
  const start = Math.min(Math.max(0, selStart.value), s.length);
  const end = Math.min(Math.max(0, selEnd.value), s.length);
  const lo = Math.min(start, end);
  return s.slice(0, lo);
});

const mirrorSelected = computed(() => {
  if (mirrorCollapsed.value) return '';
  const s = currentCommand.value;
  const start = Math.min(Math.max(0, selStart.value), s.length);
  const end = Math.min(Math.max(0, selEnd.value), s.length);
  const lo = Math.min(start, end);
  const hi = Math.max(start, end);
  return s.slice(lo, hi);
});

const mirrorAfter = computed(() => {
  const s = currentCommand.value;
  const start = Math.min(Math.max(0, selStart.value), s.length);
  const end = Math.min(Math.max(0, selEnd.value), s.length);
  const hi = Math.max(start, end);
  return s.slice(hi);
});

/** Code points for per-cell overlay cursor (monospace 1ch cells). */
const commandChars = computed(() => Array.from(currentCommand.value));

/** Block cursor covers the character at `index` (same convention as a hardware terminal cell). */
function caretOverIndex(index: number): boolean {
  if (!inputFocused.value || props.disabled) return false;
  if (selStart.value !== selEnd.value) return false;
  return selStart.value === index && index < currentCommand.value.length;
}

const caretTrailingEmptyCell = computed(() => {
  if (!inputFocused.value || props.disabled) return false;
  if (selStart.value !== selEnd.value) return false;
  return selStart.value === currentCommand.value.length;
});

const localHistory = computed({
  get: () => props.modelValue ?? [],
  set: (v) => emit('update:modelValue', v),
});

function rehydrateCommandBufferFromModel() {
  const entries = props.modelValue ?? [];
  commandBuffer.value = entries.map((e) => e.command).filter((c) => c.trim().length > 0);
  historyNavIndex.value = commandBuffer.value.length;
  typingBuffer.value = '';
}

function focusInput() {
  if (props.disabled) return;
  inputRef.value?.focus();
}

/**
 * Scrollback/banner mousedown would otherwise move focus off the hidden input; cancel
 * that default so the command line stays active (typing + visible caret).
 */
function keepCommandLineFocus(e: MouseEvent) {
  if (props.disabled) return;
  if (e.button !== 0) return;
  e.preventDefault();
  focusInput();
}

/** Wheel / scroll / touch on history: restore focus if the platform blurred the input. */
function ensureCommandLineFocused() {
  if (props.disabled) return;
  if (document.activeElement !== inputRef.value) {
    focusInput();
  }
}

function syncCaretFromInput() {
  const el = inputRef.value;
  if (!el) return;
  const a = el.selectionStart;
  const b = el.selectionEnd;
  if (a === null || b === null) return;
  selStart.value = a;
  selEnd.value = b;
}

function onInputFocus() {
  inputFocused.value = true;
  nextTick(() => syncCaretFromInput());
}

/** Move caret to end of the line (e.g. after loading a history entry). */
function placeCaretAtEnd() {
  nextTick(() => {
    const el = inputRef.value;
    if (!el || props.disabled) return;
    const len = currentCommand.value.length;
    el.setSelectionRange(len, len);
    selStart.value = len;
    selEnd.value = len;
  });
}

function focusInputWhenReady() {
  nextTick(() => {
    requestAnimationFrame(() => {
      requestAnimationFrame(() => {
        focusInput();
      });
    });
  });
}

onMounted(() => {
  rehydrateCommandBufferFromModel();
  focusInputWhenReady();
});

onUnmounted(() => {
  outputRevealGeneration += 1;
});

function nextEntryId(): string {
  entrySeq.value += 1;
  return `t-${entrySeq.value}-${Date.now()}`;
}

function normalizeSpaces(s: string): string {
  return s.trim().replace(/\s+/g, ' ');
}

function scrollToBottom() {
  nextTick(() => {
    const el = terminalHistoryRef.value;
    if (!el) return;
    el.scrollTop = el.scrollHeight;
  });
}

/** Per-line delay after revealing a line (aligned with Type7.vue `typeResponse`). */
function lineRevealDelayMs(line: string): number {
  const fast = instantOutput.value;
  if (fast) {
    if (line.trim() === '') return 12;
    if (line.length > 50) return 40;
    return 22;
  }
  if (line.trim() === '') return 20;
  if (line.length > 50) return 80;
  return 50;
}

/**
 * Reveal command output one line at a time (same pattern as quiz-types/Type7.vue `typeResponse`).
 */
function applyResponse(index: number, response: string) {
  const gen = ++outputRevealGeneration;
  const lines = String(response).split('\n');
  let lineIdx = 0;
  let displayed = '';

  const typeNextLine = () => {
    if (gen !== outputRevealGeneration) return;
    const hist = [...localHistory.value];
    const entry = hist[index];
    if (!entry) return;

    if (lineIdx < lines.length) {
      if (lineIdx > 0) displayed += '\n';
      const currentLine = lines[lineIdx] ?? '';
      displayed += currentLine;
      lineIdx++;
      hist[index] = { ...entry, displayResponse: displayed, isTyping: lineIdx < lines.length };
      localHistory.value = hist;
      nextTick(() => scrollToBottom());
      window.setTimeout(typeNextLine, lineRevealDelayMs(currentLine));
    } else {
      hist[index] = { ...hist[index], isTyping: false };
      localHistory.value = hist;
      scrollToBottom();
      nextTick(() => focusInput());
    }
  };

  nextTick(() => {
    if (gen !== outputRevealGeneration) return;
    const hist = [...localHistory.value];
    if (!hist[index]) return;
    hist[index] = { ...hist[index], displayResponse: '', isTyping: lines.length > 0 };
    localHistory.value = hist;
    const startDelay = instantOutput.value ? 40 : 100;
    window.setTimeout(typeNextLine, startDelay);
  });
}

function executeCommand() {
  if (props.disabled) return;
  const cmd = normalizeSpaces(currentCommand.value);
  if (!cmd) return;

  const outcome = resolveTerminalLine(cmd, executionContext.value);

  if (outcome.kind === 'clear') {
    localHistory.value = [];
    entrySeq.value = 0;
    currentCommand.value = '';
    commandBuffer.value.push(cmd);
    historyNavIndex.value = commandBuffer.value.length;
    nextTick(() => focusInput());
    return;
  }

  const { lines, isError } = outcome.result;
  const response = lines.join('\n');

  commandBuffer.value.push(currentCommand.value);
  historyNavIndex.value = commandBuffer.value.length;

  const entry: PBQTerminalLogEntry = {
    id: nextEntryId(),
    command: currentCommand.value,
    displayResponse: '',
    isError,
    isTyping: response !== '',
  };

  // Props do not update synchronously after emit; derive index from the array we are
  // about to emit so we never write output into the wrong row or skip applyResponse.
  const prevHist = localHistory.value;
  const newIndex = prevHist.length;
  localHistory.value = [...prevHist, entry];
  currentCommand.value = '';

  nextTick(() => {
    scrollToBottom();
    if (response !== '') {
      applyResponse(newIndex, response);
    } else {
      focusInput();
    }
  });
}

function navigateHistory(dir: 'up' | 'down') {
  if (commandBuffer.value.length === 0) return;
  if (dir === 'up') {
    if (historyNavIndex.value === commandBuffer.value.length) {
      typingBuffer.value = currentCommand.value;
    }
    historyNavIndex.value = Math.max(0, historyNavIndex.value - 1);
    currentCommand.value = commandBuffer.value[historyNavIndex.value] ?? '';
  } else {
    historyNavIndex.value = Math.min(commandBuffer.value.length, historyNavIndex.value + 1);
    if (historyNavIndex.value === commandBuffer.value.length) {
      currentCommand.value = typingBuffer.value;
      typingBuffer.value = '';
    } else {
      currentCommand.value = commandBuffer.value[historyNavIndex.value] ?? '';
    }
  }
  placeCaretAtEnd();
}

watch(
  () => props.disabled,
  (d) => {
    if (!d) focusInputWhenReady();
  },
);

watch(currentCommand, (s) => {
  const len = s.length;
  if (selStart.value > len) selStart.value = len;
  if (selEnd.value > len) selEnd.value = len;
});

defineExpose({ focus: focusInputWhenReady });
</script>

<style scoped>
.terminal-root {
  box-shadow: inset 0 1px 0 rgba(255, 255, 255, 0.04);
}

.terminal-output-text,
.terminal-wrap {
  overflow-wrap: anywhere;
  word-break: break-word;
}

.terminal-history {
  scrollbar-width: thin;
  scrollbar-color: #3f3f3f #050505;
}

.terminal-history::-webkit-scrollbar {
  width: 7px;
}

.terminal-history::-webkit-scrollbar-track {
  background: #050505;
}

.terminal-history::-webkit-scrollbar-thumb {
  background: #3a3a3a;
  border-radius: 3px;
}

/* Full cell behind the glyph — does not insert extra width between letters */
.terminal-char-cell {
  vertical-align: baseline;
}

/* Inset vertically so the block matches glyph body more than full descender depth */
.terminal-caret-block {
  position: absolute;
  z-index: 0;
  left: 0;
  width: 100%;
  top: 0.08em;
  bottom: 0.14em;
  border-radius: 1px;
  background-color: #4ade80;
  box-shadow: 0 0 6px rgba(74, 222, 128, 0.35);
  animation: terminal-caret-blink 1.06s step-end infinite;
}

@keyframes terminal-caret-blink {
  0%,
  49% {
    opacity: 1;
  }
  50%,
  100% {
    opacity: 0;
  }
}

.terminal-shell-input:focus {
  outline: none;
  box-shadow: none;
}
</style>
