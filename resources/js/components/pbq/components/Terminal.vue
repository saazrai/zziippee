<template>
    <div :class="wrapperClass" :style="wrapperStyle ?? undefined">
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
                class="terminal-history min-h-0 min-w-0 flex-1 overflow-x-hidden overflow-y-auto bg-black px-3 py-2"
                @mousedown="keepCommandLineFocus"
                @wheel.passive="ensureCommandLineFocused"
                @scroll.passive="ensureCommandLineFocused"
                @touchstart.passive="ensureCommandLineFocused"
            >
                <div
                    v-for="(entry, idx) in localHistory"
                    :key="entry.id || `legacy-${idx}`"
                    class="terminal-block mb-3 max-w-full min-w-0 border-b border-gray-900/80 pb-2 last:mb-1 last:border-0"
                >
                    <div class="flex min-w-0 items-start gap-2 select-text">
                        <span class="shrink-0 font-semibold text-green-500">{{ displayPrompt }}</span>
                        <span class="terminal-wrap min-w-0 flex-1 break-words text-gray-100">{{ entry.command }}</span>
                    </div>
                    <div
                        v-if="entry.displayResponse !== undefined && entry.displayResponse !== ''"
                        class="terminal-output-text mt-1 border-l-2 border-transparent pl-0 whitespace-pre-wrap select-text sm:border-l-gray-800 sm:pl-3"
                        :class="entry.isError ? 'text-red-400' : 'text-gray-300'"
                    >
                        {{ entry.displayResponse }}<span v-if="entry.isTyping" class="animate-pulse text-green-500">▋</span>
                    </div>
                </div>
            </div>

            <!-- Input is a sibling of scrollback (not inside the scroll area) so full history stays visible. -->
            <div class="terminal-input-line shrink-0 bg-black px-3 py-2.5">
                <div class="flex min-w-0 items-baseline gap-x-2 gap-y-0 leading-snug">
                    <span class="shrink-0 font-semibold text-green-500 select-none">{{ displayPrompt }}</span>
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
                            class="terminal-shell-input absolute inset-0 z-[1] h-full min-h-[1.35em] w-full min-w-0 cursor-text border-0 bg-transparent p-0 font-mono text-[13px] text-transparent caret-transparent opacity-0 selection:bg-green-500/30 disabled:cursor-not-allowed disabled:opacity-40"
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
                            <template v-if="!inputFocused || disabled">
                                <span class="whitespace-pre text-green-400">{{ currentCommand }}</span>
                            </template>
                            <template v-else-if="!mirrorCollapsed">
                                <span class="whitespace-pre text-green-400">{{ mirrorBefore }}</span>
                                <span v-if="mirrorSelected" class="bg-green-500/35 whitespace-pre text-green-400">{{ mirrorSelected }}</span>
                                <span class="whitespace-pre text-green-400">{{ mirrorAfter }}</span>
                            </template>
                            <template v-else>
                                <span
                                    v-for="(ch, i) in commandChars"
                                    :key="i"
                                    class="terminal-char-cell relative inline-flex h-[1.35em] w-[1ch] min-w-[1ch] shrink-0 items-baseline justify-center font-mono text-[13px] leading-none"
                                >
                                    <span class="relative z-[1] whitespace-pre" :class="caretOverIndex(i) ? 'text-black' : 'text-green-400'">{{
                                        ch
                                    }}</span>
                                    <span v-if="caretOverIndex(i)" class="terminal-caret-block"></span>
                                </span>
                                <span
                                    v-if="caretTrailingEmptyCell"
                                    class="terminal-char-cell relative inline-flex h-[1.35em] w-[1ch] min-w-[1ch] shrink-0 items-baseline justify-center font-mono text-[13px] leading-none"
                                >
                                    <span class="relative z-[1] whitespace-pre text-transparent select-none" aria-hidden="true">0</span>
                                    <span class="terminal-caret-block"></span>
                                </span>
                            </template>
                        </div>
                    </div>
                </div>
                <p class="mt-2 cursor-text font-mono text-[10px] leading-relaxed text-gray-600" @click="focusInput">
                    Enter · ↑↓ recall · ←→ Home/End edit · scrollback kept when you close the window
                </p>
            </div>
        </div>
    </div>
</template>

<script setup lang="ts">
/**
 * PBQ simulated terminal. Command resolution lives in `@/terminal/resolve`.
 *
 * Three rendering contexts:
 *   diagram  — absolutely positioned on the canvas (via COMPONENT_MAP with component.placement === 'diagram').
 *   inline   — full-width block below the diagram (component.placement === 'inline').
 *   bare     — no wrapper; used directly by PBQModal for modal-hosted terminals.
 */
import { createExecutionContext, resolveTerminalLine } from '@/terminal';
import type { PBQComponent, PBQTerminalContent, PBQTerminalLogEntry } from '@/types/pbq';
import { computed, nextTick, onMounted, onUnmounted, ref, watch } from 'vue';

// ── Props & Emits ─────────────────────────────────────────────────────────────

const props = withDefaults(
    defineProps<{
        /** COMPONENT_MAP path — reads config + placement from the component. */
        component?: PBQComponent;
        /** Direct config path — used by PBQModal or standalone embedding. */
        config?: PBQTerminalContent;
        disabled?: boolean;
        modelValue?: PBQTerminalLogEntry[];
        usingPixels?: boolean;
        /** Unused contract props required by COMPONENT_MAP. */
        userAnswer?: string[];
        showResults?: boolean;
        correctAnswers?: string[];
    }>(),
    {
        disabled: false,
        usingPixels: true,
        modelValue: () => [],
    },
);

const emit = defineEmits<{ 'update:modelValue': [value: PBQTerminalLogEntry[]] }>();

// ── Wrapper (canvas / inline / bare) ─────────────────────────────────────────

const isCanvas = computed(() => !!props.component && (!props.component.placement || props.component.placement.type === 'diagram'));

const isInline = computed(() => !!props.component && props.component.placement?.type === 'inline');

const wrapperClass = computed(() => {
    if (isCanvas.value) {
        return 'pbq-component absolute z-20 overflow-hidden rounded-md border border-gray-700 flex flex-col bg-[#0a0a0a] text-gray-200';
    }
    if (isInline.value) {
        return 'flex flex-col overflow-hidden border-t border-gray-700 bg-[#0a0a0a] text-gray-200';
    }
    // bare — fills the parent (PBQModal flex container)
    return 'terminal-root flex min-h-0 min-w-0 flex-1 flex-col bg-[#0a0a0a] text-gray-200';
});

const wrapperStyle = computed((): Record<string, string> | null => {
    if (isCanvas.value) {
        const u = props.usingPixels;
        const pos = (v: number) => (u ? `${v}px` : `${v}%`);
        const c = props.component!;
        return {
            left: pos(c.position?.x ?? 0),
            top: pos(c.position?.y ?? 0),
            width: pos(c.size?.width ?? 720),
            height: pos(c.size?.height ?? 400),
        };
    }
    if (isInline.value) {
        return { height: `${props.component!.size?.height ?? 400}px` };
    }
    return null;
});

// ── Effective config ──────────────────────────────────────────────────────────

const effectiveConfig = computed((): PBQTerminalContent => props.component?.terminal_content ?? props.config ?? { type: 'terminal' });

// ── Terminal state ────────────────────────────────────────────────────────────

const terminalHistoryRef = ref<HTMLElement | null>(null);
const inputRef = ref<HTMLInputElement | null>(null);
const inputFocused = ref(false);
const selStart = ref(0);
const selEnd = ref(0);
const currentCommand = ref('');
const commandBuffer = ref<string[]>([]);
const historyNavIndex = ref(-1);
const typingBuffer = ref('');
const entrySeq = ref(0);
let outputRevealGeneration = 0;

const executionContext = computed(() => createExecutionContext(effectiveConfig.value));

const displayPrompt = computed(() => {
    const p = effectiveConfig.value.prompt;
    if (p !== undefined && p !== '') return p;
    const host = effectiveConfig.value.hostname ?? 'server1';
    return `[root@${host} ~]#`;
});

const bannerLines = computed(() => effectiveConfig.value.banner ?? []);

const instantOutput = computed(() => effectiveConfig.value.instant_output !== false);

const mirrorCollapsed = computed(() => selStart.value === selEnd.value);

const mirrorBefore = computed(() => {
    const s = currentCommand.value;
    const lo = Math.min(Math.min(Math.max(0, selStart.value), s.length), Math.min(Math.max(0, selEnd.value), s.length));
    return s.slice(0, lo);
});

const mirrorSelected = computed(() => {
    if (mirrorCollapsed.value) return '';
    const s = currentCommand.value;
    const start = Math.min(Math.max(0, selStart.value), s.length);
    const end = Math.min(Math.max(0, selEnd.value), s.length);
    return s.slice(Math.min(start, end), Math.max(start, end));
});

const mirrorAfter = computed(() => {
    const s = currentCommand.value;
    const hi = Math.max(Math.min(Math.max(0, selStart.value), s.length), Math.min(Math.max(0, selEnd.value), s.length));
    return s.slice(hi);
});

const commandChars = computed(() => Array.from(currentCommand.value));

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

function keepCommandLineFocus(e: MouseEvent) {
    if (props.disabled) return;
    if (e.button !== 0) return;
    e.preventDefault();
    focusInput();
}

function ensureCommandLineFocused() {
    if (props.disabled) return;
    if (document.activeElement !== inputRef.value) focusInput();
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

.terminal-char-cell {
    vertical-align: baseline;
}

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
