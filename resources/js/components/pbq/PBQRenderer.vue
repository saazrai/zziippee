<template>
    <div v-if="pbq" class="pbq-engine flex h-full flex-col" :class="isThemeDark ? 'dark' : ''" :data-pbq-id="pbq.id">
        <!-- ── Error Banner ──────────────────────────────────────────────────── -->
        <Transition name="slide-down">
            <div
                v-if="error"
                class="flex items-center justify-between gap-3 border-b border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700 dark:border-red-800 dark:bg-red-900/40 dark:text-red-300"
            >
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            fill-rule="evenodd"
                            d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <span>{{ error }}</span>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        v-if="lastAction"
                        @click="retryLastAction"
                        class="rounded-md bg-red-100 px-3 py-1 text-xs font-semibold transition-colors hover:bg-red-200 dark:bg-red-800 dark:hover:bg-red-700"
                    >
                        Retry
                    </button>
                    <button @click="error = null" class="p-0.5 hover:opacity-70">
                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"
                            />
                        </svg>
                    </button>
                </div>
            </div>
        </Transition>

        <!-- ── Header ────────────────────────────────────────────────────────── -->
        <div
            class="pbq-header flex-shrink-0 border-b border-gray-200 bg-white/80 px-4 py-3 backdrop-blur-md dark:border-gray-700 dark:bg-gray-900/80"
        >
            <div class="flex items-start justify-between gap-4">
                <div class="min-w-0">
                    <h2 class="truncate text-base font-bold text-gray-900 dark:text-white">
                        {{ pbq.title }}
                    </h2>
                    <div
                        class="prose prose-sm prose-gray dark:prose-invert mt-0.5 max-w-none text-xs leading-snug [&_li]:text-xs [&_ol]:my-0.5 [&_p]:my-0.5 [&_p]:text-xs [&_ul]:my-0.5"
                        v-html="currentInstructions"
                    />
                </div>

                <div class="flex flex-shrink-0 items-center gap-2">
                    <!-- Auto-save indicator -->
                    <div class="hidden items-center gap-1.5 text-xs text-gray-400 sm:flex dark:text-gray-500">
                        <template v-if="session.isSaving.value">
                            <svg class="h-3 w-3 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                />
                            </svg>
                            <span>Saving…</span>
                        </template>
                        <template v-else-if="session.lastSaved.value">
                            <svg class="h-3 w-3 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    fill-rule="evenodd"
                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                    clip-rule="evenodd"
                                />
                            </svg>
                            <span>Saved</span>
                        </template>
                    </div>

                    <!-- Timer (exam mode) -->
                    <div
                        v-if="props.timeLimit && !isSubmitted"
                        class="flex items-center gap-1.5 rounded-lg px-2.5 py-1 font-mono text-sm font-semibold transition-colors"
                        :class="timerClasses"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        {{ timer.formattedTime.value }}
                    </div>

                    <!-- Reset (practice only) -->
                    <button
                        v-if="canReset"
                        @click="handleReset"
                        class="rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-200 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                    >
                        Reset
                    </button>

                    <!-- Submit (hidden in review/preview) -->
                    <button
                        v-if="!isReviewMode && !isPreviewMode && !isSubmitted"
                        :disabled="isSubmitting || !canSubmit"
                        @click="handleSubmit"
                        class="rounded-lg px-4 py-1.5 text-xs font-semibold shadow-sm transition-all disabled:cursor-not-allowed disabled:opacity-50"
                        :class="
                            canSubmit ? 'bg-blue-600 text-white hover:bg-blue-700' : 'bg-gray-200 text-gray-500 dark:bg-gray-700 dark:text-gray-400'
                        "
                    >
                        <span v-if="isSubmitting" class="flex items-center gap-1.5">
                            <svg class="h-3 w-3 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                />
                            </svg>
                            Submitting…
                        </span>
                        <span v-else>Submit Answers</span>
                    </button>
                </div>
            </div>

            <!-- Slot progress bar -->
            <div v-if="!isSubmitted && !isReviewMode" class="mt-2">
                <div class="mb-1 flex items-center justify-between text-xs text-gray-400 dark:text-gray-500">
                    <span>{{ completedSlots }} / {{ requiredSlots }} answered</span>
                    <span>{{ Math.round(progressPercentage) }}%</span>
                </div>
                <div class="h-1 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                    <div
                        class="h-full bg-gradient-to-r from-blue-500 to-blue-600 transition-all duration-300"
                        :style="{ width: `${progressPercentage}%` }"
                    />
                </div>
            </div>
        </div>

        <!-- ── Step Navigator ─────────────────────────────────────────────────── -->
        <div
            v-if="hasSteps && !isSubmitted"
            class="flex flex-shrink-0 items-center gap-1 overflow-x-auto border-b border-gray-200 bg-gray-50 px-4 py-2 dark:border-gray-700 dark:bg-gray-800/50"
        >
            <button
                v-for="(step, i) in pbq.steps"
                :key="step.id"
                @click="!isExamMode && navigateToStep(i)"
                class="flex flex-shrink-0 items-center gap-1.5 rounded-full px-3 py-1 text-xs font-medium transition-colors"
                :class="stepButtonClasses(i)"
                :disabled="isExamMode && i > currentStep"
            >
                <span class="flex h-4 w-4 items-center justify-center rounded-full text-xs font-bold" :class="stepNumberClasses(i)">
                    <svg v-if="isStepComplete(i) && i !== currentStep" class="h-2.5 w-2.5" fill="currentColor" viewBox="0 0 20 20">
                        <path
                            fill-rule="evenodd"
                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                            clip-rule="evenodd"
                        />
                    </svg>
                    <span v-else>{{ i + 1 }}</span>
                </span>
                <span class="hidden sm:inline">{{ step.title }}</span>
            </button>
        </div>

        <!-- ── Diagram Canvas ─────────────────────────────────────────────────── -->
        <div class="pbq-content relative flex-1 overflow-auto bg-white" style="min-height: 600px; padding-top: 50px; color-scheme: light">
            <component v-if="pbqCustomCss" :is="'style'" type="text/css">{{ pbqCustomCss }}</component>

            <!-- ── Scenario panel ── -->
            <ScenarioPanel :visible="showScenario" :scenario="pbq.scenario" @close="showScenario = false" />

            <div class="pbq-diagram-canvas relative mx-auto" :data-pbq-id="pbq.id" :style="containerStyle">
                <img
                    :src="pbq.background_image"
                    alt="Diagram"
                    class="pointer-events-none h-auto w-full object-contain select-none"
                    @load="handleImageLoad"
                    @error="handleImageError"
                    draggable="false"
                />

                <!-- Submitting overlay -->
                <Transition name="fade">
                    <div v-if="isSubmitting" class="absolute inset-0 z-50 flex items-center justify-center rounded-lg bg-black/40 backdrop-blur-sm">
                        <div class="flex items-center gap-3 rounded-xl bg-white/90 px-6 py-3 shadow-2xl dark:bg-gray-800/90">
                            <svg class="h-5 w-5 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                />
                            </svg>
                            <span class="text-sm font-medium text-gray-800 dark:text-gray-100">Grading…</span>
                        </div>
                    </div>
                </Transition>

                <!-- Per-chip canvas Draggables — each chip sits at its authored x,y position -->
                <template v-for="chip in onCanvasDragItems" :key="'canvas-chip-' + chip.id">
                    <Draggable
                        :model-value="chipCanvasLists[chip.id] ?? []"
                        item-key="id"
                        class="absolute z-20"
                        :style="chipCanvasPositionStyle(chip)"
                        :group="
                            chip.reusable
                                ? { name: dragGroupName, pull: true, put: false }
                                : {
                                      name: dragGroupName,
                                      pull: true,
                                      put: (_to: any, _from: any, dragEl: HTMLElement) => (dragEl as HTMLElement)?.dataset?.chipId === chip.id,
                                  }
                        "
                        :disabled="isInputsDisabled"
                        @start="isDraggingChip = true"
                        @end="isDraggingChip = false"
                        @update:model-value="(v) => onChipCanvasListUpdate(chip.id, v as PBQDragItem[])"
                    >
                        <template #item="{ element }">
                            <div
                                :title="element.label"
                                class="pbq-diagram-drag-chip flex cursor-grab items-center justify-center rounded border shadow-sm select-none active:cursor-grabbing"
                                :class="element.color ? 'border-black/20' : 'border-teal-500 bg-teal-300/80 text-teal-950'"
                                :style="chipSizeStyle(element)"
                            >
                                <span
                                    class="w-full px-1 text-center font-mono leading-tight"
                                    :class="dragItemUsesChipDisplay(element) ? 'text-sm font-bold' : 'text-xs'"
                                    >{{ dragItemChipText(element) }}</span
                                >
                            </div>
                        </template>
                        <template #footer>
                            <!-- Ghost placeholder when chip is placed in a target -->
                            <div
                                v-if="!chipCanvasLists[chip.id]?.length"
                                class="pointer-events-none rounded border-2 border-dashed opacity-30"
                                :class="isThemeDark ? 'border-gray-500' : 'border-gray-400'"
                                :style="chipSizeStyle(chip)"
                            />
                        </template>
                    </Draggable>
                </template>

                <!-- Component boxes — resolved dynamically via COMPONENT_MAP -->
                <template v-for="component in visibleComponents" :key="component.id">
                    <component
                        :is="resolveComponentType(component.type)"
                        v-bind="componentProps(component)"
                        :ref="component.type === 'text_input' ? (el) => registerTextInputRef(component.id, el) : undefined"
                    />
                </template>

                <!-- Zoomable image hotspots -->
                <ZoomableOverlay :images="modals" :active-id="activeZoomId" :using-pixels="usingPixels" @toggle="toggleZoom" />
            </div>

            <!-- ── PBQ modal (log / table / firewall / terminal / image / tabbed) ── -->
            <PBQModal
                :image="activeZoomImage"
                :disabled="isInputsDisabled"
                :component-answers="componentAnswers"
                :firewall-column-options="firewallColumnOptions"
                :is-firewall-cell-correct="zoomModalIsFirewallCellCorrect"
                :firewall-selected-label="firewallSelectedLabel"
                :get-firewall-cell-answer="zoomModalGetFirewallCellAnswer"
                :terminal-logs="activeZoomImage ? getTerminalLogsForZoom(activeZoomImage.id) : {}"
                :tab-components="activeZoomImage ? getTabComponents(activeZoomImage.id) : {}"
                @close="activeZoomId = null"
                @answer-change="(compId, slotIdx, val) => handleAnswerChange(compId, slotIdx, val)"
                @reset-firewall="resetActiveFirewallModalAnswers"
                @update:terminal-log="(tabKey, v) => activeZoomImage && setZoomTerminalLog(activeZoomImage.id, tabKey, v)"
            />
        </div>

        <!-- ── Inline components (placement: inline) ── -->
        <template v-if="inlineComponents.length > 0">
            <component v-for="comp in inlineComponents" :key="comp.id" :is="resolveComponentType(comp.type)" v-bind="componentProps(comp)" />
        </template>

        <!-- ── Step Navigation Footer ─────────────────────────────────────────── -->
        <div
            v-if="hasSteps && !isSubmitted && !isReviewMode"
            class="flex flex-shrink-0 items-center justify-between border-t border-gray-200 bg-white/80 px-4 py-3 dark:border-gray-700 dark:bg-gray-900/80"
        >
            <button
                :disabled="!canGoPrev"
                @click="handlePrev"
                class="flex items-center gap-1.5 rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-200 disabled:cursor-not-allowed disabled:opacity-30 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                </svg>
                Previous
            </button>

            <span class="text-xs text-gray-400 dark:text-gray-500"> Step {{ currentStep + 1 }} of {{ pbq.steps?.length ?? 1 }} </span>

            <button
                v-if="!isLastStep"
                :disabled="!canGoNext"
                @click="handleNext"
                class="flex items-center gap-1.5 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-30"
            >
                Next
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </button>

            <button
                v-else
                :disabled="isSubmitting || !canSubmit"
                @click="handleSubmit"
                class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition-colors hover:bg-green-700 disabled:opacity-30"
            >
                Submit All
            </button>
        </div>

        <!-- ── Scenario Footer ───────────────────────────────────────────────── -->
        <div v-if="pbq.scenario && !isSubmitted" class="flex flex-shrink-0 items-center justify-between border-t border-gray-200 bg-white px-4 py-2">
            <button
                @click="showScenario = !showScenario"
                class="flex items-center gap-2 rounded border px-3 py-1.5 text-xs font-medium transition-colors"
                :class="showScenario ? 'border-blue-300 bg-blue-50 text-blue-700' : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50'"
            >
                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                    />
                </svg>
                Scenario
            </button>

            <div class="flex items-center gap-2">
                <button
                    v-if="canReset"
                    @click="handleReset"
                    class="flex items-center gap-1.5 rounded border border-gray-300 bg-white px-3 py-1.5 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-50"
                >
                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                        />
                    </svg>
                    Reset
                </button>

                <button
                    v-if="!isReviewMode && !isPreviewMode"
                    :disabled="isSubmitting || !canSubmit"
                    @click="handleSubmit"
                    class="flex items-center gap-1.5 rounded border px-4 py-1.5 text-xs font-semibold transition-all disabled:cursor-not-allowed disabled:opacity-40"
                    :class="canSubmit ? 'border-gray-400 bg-white text-gray-700 hover:bg-gray-50' : 'border-gray-200 bg-white text-gray-400'"
                >
                    <span v-if="isSubmitting" class="flex items-center gap-1.5">
                        <svg class="h-3 w-3 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                            <path
                                class="opacity-75"
                                fill="currentColor"
                                d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                            />
                        </svg>
                        Grading…
                    </span>
                    <template v-else>
                        <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                        </svg>
                        Finish
                    </template>
                </button>
            </div>
        </div>

        <!-- ── Results Panel ── -->
        <ResultsPanel
            :visible="isSubmitted || isReviewMode"
            :results="results"
            :show-try-again="isPracticeMode && isSubmitted"
            :components="pbq.components"
            @reset="handleReset"
        />
    </div>
</template>

<script setup lang="ts">
import axios, { isAxiosError } from 'axios';
import DOMPurify from 'dompurify';
import { marked } from 'marked';
import { computed, onMounted, provide, reactive, ref, watch } from 'vue';
import Draggable from 'vuedraggable';
import {
    CheckboxGroup,
    DragTarget,
    Dropdown,
    ImageViewer,
    LogViewer,
    PBQModal,
    RadioGroup,
    ResultsPanel,
    ScenarioPanel,
    Terminal,
    TextInput,
    ZoomableOverlay,
} from './components/index';

// ── Dynamic component registry ──────────────────────────────────────────────

import { createPBQEngine, PBQ_ENGINE_KEY } from '@/composables/usePBQEngine';
import { usePBQSession } from '@/composables/usePBQSession';
import { usePBQTimer } from '@/composables/usePBQTimer';
import type {
    PBQ,
    PBQComponent,
    PBQDetailedResult,
    PBQDragItem,
    PBQFirewallRulesContent,
    PBQMode,
    PBQOption,
    PBQTerminalLogEntry,
    PBQZoomableImage,
} from '@/types/pbq';
import type { Component } from 'vue';

type ComponentType = PBQComponent['type'];

const COMPONENT_MAP: Partial<Record<NonNullable<ComponentType>, Component>> = {
    radio_group: RadioGroup,
    drag_target: DragTarget,
    checkbox_group: CheckboxGroup,
    text_input: TextInput,
    dropdown: Dropdown,
    terminal: Terminal,
    log_viewer: LogViewer,
    image_viewer: ImageViewer,
} as const;

/** Resolve a component type string to its Vue component. */
function resolveComponentType(type: ComponentType): Component {
    return (type ? COMPONENT_MAP[type] : undefined) ?? Dropdown;
}

/** Build the per-type props + event handler object for dynamic :is binding. */
function componentProps(comp: PBQComponent): Record<string, unknown> {
    const base: Record<string, unknown> = {
        component: comp,
        userAnswer: componentAnswers(comp.id),
        disabled: isInputsDisabled.value,
        showResults: isSubmitted.value || isReviewMode.value,
        correctAnswers: comp.correct_answers,
        usingPixels: usingPixels.value,
    };

    switch (comp.type) {
        case 'drag_target':
            return {
                ...base,
                isThemeDark: isThemeDark.value,
                dragGroupName: dragGroupName.value,
                sequenceItems: targetSeqMap.value[comp.id] ?? [],
                ordered: !!(comp as any).ordered,
                isDraggingChip: isDraggingChip.value,
                onSequenceUpdate: (items: PBQDragItem[]) => onTargetSeqUpdate(comp.id, items),
            };

        case 'checkbox_group':
            return {
                ...base,
                'onUpdate:answer': (_: number, cbId: string) => handleCheckboxGroupChange(comp.id, cbId),
            };

        case 'dropdown':
            return {
                ...base,
                isThemeDark: isThemeDark.value,
                mode: props.mode,
                getAvailableOptions: (c: PBQComponent, i: number) => getAvailableOptions(c, i),
                'onUpdate:answer': (slotIdx: number, val: string) => handleAnswerChange(comp.id, slotIdx, val),
            };

        case 'terminal':
            return {
                component: comp,
                disabled: isInputsDisabled.value,
                usingPixels: usingPixels.value,
                modelValue: terminalLogsByComponentId[comp.id] ?? [],
                'onUpdate:modelValue': (v: PBQTerminalLogEntry[]) => {
                    terminalLogsByComponentId[comp.id] = v;
                },
            };

        case 'log_viewer':
            return { component: comp, usingPixels: usingPixels.value };

        default: // radio_group, text_input
            return {
                ...base,
                'onUpdate:answer': (slotIdx: number, val: string) => handleAnswerChange(comp.id, slotIdx, val),
            };
    }
}

// ── Props & Emits ─────────────────────────────────────────────────────────────

interface Props {
    /** Full PBQ JSON — parent is responsible for fetching */
    pbq: PBQ;
    mode?: PBQMode;
    /** Existing session ID to resume; null starts a fresh session */
    sessionId?: string | null;
    /** Exam countdown in seconds; null disables the timer */
    timeLimit?: number | null;
    /** Pre-filled answers displayed in review mode */
    savedAnswers?: Record<string, string[]>;
    isThemeDark?: boolean;
}

interface Emits {
    (e: 'submit-success', result: PBQDetailedResult, sessionId: string): void;
    (e: 'submit-error', error: string): void;
    (e: 'session-started', sessionId: string): void;
    (e: 'step-changed', step: number): void;
}

const props = withDefaults(defineProps<Props>(), {
    mode: 'practice',
    sessionId: null,
    timeLimit: null,
    savedAnswers: () => ({}),
    isThemeDark: false,
});

const emit = defineEmits<Emits>();

// ── Composables ───────────────────────────────────────────────────────────────

const session = usePBQSession();
const timer = usePBQTimer(props.timeLimit ?? 0, () => handleAutoSubmit());

// ── Scenario panel ────────────────────────────────────────────────────────────

/** Scenario panel starts open whenever the PBQ defines `scenario` (see watch on pbq.id). */
const showScenario = ref(true);

// ── Zoomable images ───────────────────────────────────────────────────────────

const activeZoomId = ref<string | null>(null);
const modals = computed<PBQZoomableImage[]>(() => props.pbq.modals ?? []);
const activeZoomImage = computed(() => modals.value.find((z) => z.id === activeZoomId.value) ?? null);

/**
 * Terminal log persistence for zoom-modal terminals.
 * Key format: `${zoomId}:${tabKey}` where tabKey is the tab id or '' for single-content images.
 */
const terminalLogsByKey = reactive<Record<string, PBQTerminalLogEntry[]>>({});

/** Terminal log persistence for canvas/inline Terminal components keyed by component id. */
const terminalLogsByComponentId = reactive<Record<string, PBQTerminalLogEntry[]>>({});

function setZoomTerminalLog(zoomId: string, tabKey: string, entries: PBQTerminalLogEntry[]) {
    terminalLogsByKey[`${zoomId}:${tabKey}`] = entries;
}

function getTerminalLogsForZoom(zoomId: string): Record<string, PBQTerminalLogEntry[]> {
    const result: Record<string, PBQTerminalLogEntry[]> = {};
    const prefix = `${zoomId}:`;
    for (const [k, v] of Object.entries(terminalLogsByKey)) {
        if (k.startsWith(prefix)) result[k.slice(prefix.length)] = v;
    }
    return result;
}

function clearTerminalLogs() {
    for (const k of Object.keys(terminalLogsByKey)) delete terminalLogsByKey[k];
    for (const k of Object.keys(terminalLogsByComponentId)) delete terminalLogsByComponentId[k];
}

const firewallModalContent = computed((): PBQFirewallRulesContent | null => {
    const c = activeZoomImage.value?.content;
    return c?.type === 'firewall_rules' ? c : null;
});

const firewallModalRules = computed(() => firewallModalContent.value?.rules ?? []);
const firewallModalColumns = computed(() => firewallModalContent.value?.columns ?? []);
const activeFirewallPrefix = computed(() => firewallModalContent.value?.component_id_prefix ?? '');

const firewallCellId = (prefix: string, ruleId: string, colKey: string) => `${prefix}${ruleId}_${colKey}`;

const firewallColumnOptions = (colKey: string): PBQOption[] => {
    const fr = firewallModalContent.value;
    if (!fr) return [];
    const poolName = fr.column_option_groups[colKey];
    const pools = props.pbq.metadata?.option_groups ?? {};
    return poolName ? (pools[poolName] ?? []) : [];
};

const resetActiveFirewallModalAnswers = () => {
    const fr = firewallModalContent.value;
    if (!fr) return;
    const prefix = fr.component_id_prefix;
    const m = new Map(answers.value);
    for (const c of props.pbq.components) {
        if (c.id.startsWith(prefix)) {
            m.set(c.id, ['']);
        }
    }
    answers.value = new Map(m);
};

const toggleZoom = (id: string) => {
    activeZoomId.value = activeZoomId.value === id ? null : id;
};

// ── Core state ────────────────────────────────────────────────────────────────

const answers = ref<Map<string, string[]>>(new Map());
const currentStep = ref(0);
const isSubmitted = ref(false);
const isSubmitting = ref(false);
const results = ref<PBQDetailedResult | null>(null);
const error = ref<string | null>(null);
/** Template refs to extracted TextInput components for submit-time validation. */
const textInputRefs = ref<Record<string, { validateFormat: () => void; formatError: { value: string } } | null>>({});
const lastAction = ref<(() => Promise<void>) | null>(null);
const activeSessionId = ref<string | null>(props.sessionId ?? null);
const startedAt = ref<Date>(new Date());

// ── Mode flags ────────────────────────────────────────────────────────────────

const isPracticeMode = computed(() => props.mode === 'practice');
const isExamMode = computed(() => props.mode === 'exam');
const isReviewMode = computed(() => props.mode === 'review');
const isPreviewMode = computed(() => props.mode === 'preview');
const isThemeDark = computed(() => props.isThemeDark);

const isInputsDisabled = computed(() => isSubmitted.value || isSubmitting.value || isReviewMode.value);

// ── Steps ─────────────────────────────────────────────────────────────────────

const hasSteps = computed(() => (props.pbq.steps?.length ?? 0) > 1);

const isLastStep = computed(() => !hasSteps.value || currentStep.value === props.pbq.steps!.length - 1);

const canGoPrev = computed(() => currentStep.value > 0);

const canGoNext = computed(() => {
    if (!hasSteps.value) return false;
    return isCurrentStepComplete.value;
});

const isCurrentStepComplete = computed(() => isStepComplete(currentStep.value));

/** True when the component belongs on the diagram canvas. */
function isOnDiagram(c: PBQComponent): boolean {
    if (c.placement) return c.placement.type === 'diagram';
    return !c.hide_on_diagram;
}

const visibleComponents = computed((): PBQComponent[] => {
    const base = !hasSteps.value
        ? props.pbq.components
        : props.pbq.components.filter((c) => props.pbq.steps![currentStep.value].component_ids.includes(c.id));
    return base.filter((c) => c.type !== 'drag_item' && isOnDiagram(c));
});

/** Components rendered inline below the diagram (placement: { type: 'inline' }). */
const inlineComponents = computed((): PBQComponent[] => {
    const base = !hasSteps.value
        ? props.pbq.components
        : props.pbq.components.filter((c) => props.pbq.steps![currentStep.value].component_ids.includes(c.id));
    return base.filter((c) => c.type !== 'drag_item' && c.placement?.type === 'inline');
});

/**
 * Returns components placed inside a given zoom modal, grouped by tab id.
 * Used to populate `tabComponents` on PBQModal.
 */
function getTabComponents(zoomId: string): Record<string, PBQComponent[]> {
    const result: Record<string, PBQComponent[]> = {};
    for (const c of props.pbq.components) {
        if (c.placement?.type === 'modal' && c.placement.modal_id === zoomId) {
            const tabId = c.placement.tab_id ?? '';
            (result[tabId] ??= []).push(c);
        }
    }
    return result;
}

const currentInstructions = computed(() => {
    const raw = hasSteps.value ? props.pbq.steps![currentStep.value].instructions || props.pbq.instructions : props.pbq.instructions;
    return DOMPurify.sanitize(marked.parse(raw ?? '') as string);
});

const isComponentScorable = (c: PBQComponent): boolean => c.scorable !== false;

const isStepComplete = (stepIndex: number): boolean => {
    if (!hasSteps.value) {
        return totalSlots.value > 0 && completedSlots.value === totalSlots.value;
    }
    const step = props.pbq.steps![stepIndex];
    return step.component_ids.every((compId) => {
        const component = props.pbq.components.find((c) => c.id === compId);
        if (!component) return true;
        if (!isComponentScorable(component)) return true;
        const ans = answers.value.get(compId) ?? [];
        return ans.filter(Boolean).length >= (typeof component.slots === 'number' ? component.slots : 1);
    });
};

// ── Progress ──────────────────────────────────────────────────────────────────
// radio_group is a single component with slots: 1, so these stay simple.
// Submit / progress count ALL interactive components so min_answers can mean
// "any N components" (e.g. PBQ1). PBQComponent.scorable only affects grading.

const totalSlots = computed(() =>
    props.pbq.components.filter((c) => c.type !== 'drag_item').reduce((sum, c) => sum + (typeof c.slots === 'number' ? c.slots : 1), 0),
);

const completedSlots = computed(() =>
    visibleComponents.value.reduce((sum, c) => {
        if (c.type === 'checkbox_group') {
            // Complete when ≥1 box is ticked (it counts as one logical slot)
            return sum + ((answers.value.get(c.id)?.length ?? 0) > 0 ? 1 : 0);
        }
        return sum + (answers.value.get(c.id)?.filter(Boolean).length ?? 0);
    }, 0),
);

/** Effective slot target shown in the progress bar and used for canSubmit. */
const requiredSlots = computed(() => {
    const cap = totalSlots.value;
    const min = props.pbq.constraints?.min_answers;
    if (min === undefined) return cap;
    return cap > 0 ? Math.min(min, cap) : min;
});

const progressPercentage = computed(() => (requiredSlots.value > 0 ? Math.min((completedSlots.value / requiredSlots.value) * 100, 100) : 0));

const canSubmit = computed(() => {
    if (props.pbq.constraints?.allow_partial_submission) return completedSlots.value > 0;
    return completedSlots.value >= requiredSlots.value;
});

const canReset = computed(() => isPracticeMode.value && !isSubmitting.value);

// ── Layout ────────────────────────────────────────────────────────────────────

/**
 * Coordinate mode:
 *
 *   Values are raw pixels relative to the image's natural dimensions.
 *   The container is locked to the image's naturalWidth × naturalHeight
 *   (read from the DOM after load) so no hardcoded dimensions are
 *   needed in the JSON — the image itself is the source of truth.
 */
const usingPixels = ref(true);

// Populated once the background image fires its load event.
const imageNaturalSize = ref({ width: 0, height: 0 });

const handleImageLoad = (e: Event) => {
    const img = e.target as HTMLImageElement;
    imageNaturalSize.value = { width: img.naturalWidth, height: img.naturalHeight };
};

const containerStyle = computed(() => {
    if (usingPixels.value) {
        const { width, height } = imageNaturalSize.value;
        if (width > 0 && height > 0) {
            return { width: `${width}px`, height: `${height}px` };
        }
        // No image loaded — derive minimum bounds from component positions so
        // absolutely-positioned components (e.g. log_viewer) are visible.
        const comps = props.pbq.components ?? [];
        let maxX = 0,
            maxY = 0;
        for (const c of comps) {
            if (c.position && c.size) {
                maxX = Math.max(maxX, (c.position.x ?? 0) + (c.size.width ?? 0));
                maxY = Math.max(maxY, (c.position.y ?? 0) + (c.size.height ?? 0));
            }
        }
        const w = Math.max(maxX + 20, 600);
        const h = Math.max(maxY + 20, 300);
        return { width: `${w}px`, height: `${h}px` };
    }
    return { width: 'auto', height: 'auto' };
});

const componentStyle = (component: PBQComponent) => {
    // Slot-array format: each slot carries its own x_percent/y_percent
    if (component.slots && Array.isArray(component.slots) && component.slots.length > 0) {
        const firstSlot = component.slots[0];
        return {
            left: `${firstSlot.x_percent}%`,
            top: `${firstSlot.y_percent}%`,
            width: 'auto',
            height: 'auto',
        };
    }

    // Legacy position + size format.
    // Pixel mode  → emit "Npx"  (direct, no conversion).
    // Percent mode → emit "N%".
    // size.height === 0 means let the component box auto-size vertically.
    const u = usingPixels.value;
    const pos = (v: number) => (u ? `${v}px` : `${v}%`);
    return {
        left: pos(component.position?.x ?? 0),
        top: pos(component.position?.y ?? 0),
        width: pos(component.size?.width ?? 0),
        ...((component.size?.height ?? 0) > 0 ? { height: pos(component.size!.height) } : {}),
    };
};

const componentShowsLabelAbove = (component: PBQComponent): boolean => !!component.label_above && !!component.label?.trim();

const diagramBareWrapperStyle = (component: PBQComponent): Record<string, string> => {
    const style = componentStyle(component);
    if (!componentShowsLabelAbove(component)) {
        return style;
    }
    const rest = { ...(style as Record<string, string>) };
    delete rest.height;
    return rest;
};

// ── Drag-and-drop state ───────────────────────────────────────────────────────

const dragItems = computed<PBQDragItem[]>(() => props.pbq.components.filter((c) => c.type === 'drag_item') as unknown as PBQDragItem[]);

function dragItemChipText(item: PBQDragItem): string {
    const d = item.chip_display?.trim();
    return d && d.length > 0 ? d : item.label;
}

function dragItemUsesChipDisplay(item: PBQDragItem): boolean {
    return (item.chip_display?.trim() ?? '').length > 0;
}

const pbqCustomCss = computed(() => props.pbq.metadata?.custom_css?.trim() ?? '');

const dragGroupName = computed(() => `pbq-drag-${props.pbq.id}`);
const isDraggingChip = ref(false);

const onCanvasDragItems = computed<PBQDragItem[]>(() => dragItems.value.filter((i) => i.position != null));

const targetSeqMap = computed<Record<string, PBQDragItem[]>>(() => {
    const result: Record<string, PBQDragItem[]> = {};
    for (const c of props.pbq.components) {
        if (c.type !== 'drag_target') continue;
        const ids = (answers.value.get(c.id) ?? []).filter((x): x is string => typeof x === 'string' && x !== '');
        result[c.id] = ids.map((id) => dragItems.value.find((d) => d.id === id)).filter((x): x is PBQDragItem => !!x);
    }
    return result;
});

const placedChipIds = computed<Set<string>>(() => {
    const ids = new Set<string>();
    for (const chip of dragItems.value) {
        if (chip.reusable) continue; // reusable chips always stay on canvas
        for (const seq of Object.values(targetSeqMap.value)) {
            if (seq.some((c) => c.id === chip.id)) ids.add(chip.id);
        }
    }
    return ids;
});

const chipCanvasLists = computed<Record<string, PBQDragItem[]>>(() => {
    const placed = placedChipIds.value;
    const result: Record<string, PBQDragItem[]> = {};
    for (const chip of dragItems.value) {
        // Reusable chips always appear on canvas; non-reusable disappear when placed
        result[chip.id] = chip.reusable || !placed.has(chip.id) ? [chip] : [];
    }
    return result;
});

function chipCanvasPositionStyle(chip: PBQDragItem): Record<string, string> {
    if (!chip.position) return {};
    const u = usingPixels.value;
    const p = (v: number) => (u ? `${v}px` : `${v}%`);
    const w = chip.size?.width ?? 120;
    const h = chip.size?.height ?? 36;
    return { left: p(chip.position.x), top: p(chip.position.y), width: p(w), height: p(h) };
}

function chipSizeStyle(chip: PBQDragItem): Record<string, string> {
    const w = chip.size?.width ?? 120;
    const h = chip.size?.height ?? 36;
    const style: Record<string, string> = { width: `${w}px`, height: `${h}px` };
    if (chip.color) {
        style.backgroundColor = chip.color + 'cc';
        style.borderColor = chip.color;
        style.color = chipTextColor(chip.color);
    }
    return style;
}

function chipTextColor(hex: string): string {
    const r = parseInt(hex.slice(1, 3), 16);
    const g = parseInt(hex.slice(3, 5), 16);
    const b = parseInt(hex.slice(5, 7), 16);
    return (0.299 * r + 0.587 * g + 0.114 * b) / 255 > 0.55 ? '#0f172a' : '#f8fafc';
}

function onTargetSeqUpdate(targetId: string, newSeq: PBQDragItem[]) {
    const targetComp = props.pbq.components.find((c) => c.id === targetId);
    const capacity = (targetComp?.correct_answers ?? []).filter(Boolean).length;

    let seq = newSeq;
    if (capacity === 1 && newSeq.length > 1) {
        // Single-slot replacement: keep the newly dropped item (not the one already stored)
        const currentId = answers.value.get(targetId)?.[0];
        const incoming = newSeq.find((i) => i.id !== currentId) ?? newSeq[newSeq.length - 1];
        seq = [incoming];
    }

    answers.value.set(
        targetId,
        seq.map((i) => i.id),
    );
    answers.value = new Map(answers.value);
    if (activeSessionId.value) {
        session.scheduleAutoSave(
            activeSessionId.value,
            answers.value,
            currentStep.value,
            timer.remaining.value > 0 ? timer.remaining.value : undefined,
        );
    }
}

function onChipCanvasListUpdate(chipId: string, newList: PBQDragItem[]) {
    if (newList.length > 0) {
        let changed = false;
        for (const c of props.pbq.components) {
            if (c.type !== 'drag_target') continue;
            const curr = answers.value.get(c.id) ?? [];
            if (curr.includes(chipId)) {
                answers.value.set(
                    c.id,
                    curr.filter((id) => id !== chipId),
                );
                changed = true;
            }
        }
        if (changed) answers.value = new Map(answers.value);
    }
}

/** Toggle a single checkbox within a checkbox_group */
const handleCheckboxGroupChange = (componentId: string, cbId: string) => {
    const current = answers.value.get(componentId) ?? [];
    const updated = current.includes(cbId) ? current.filter((id) => id !== cbId) : [...current, cbId];
    answers.value.set(componentId, updated);
    answers.value = new Map(answers.value);
};

// ── Styling ───────────────────────────────────────────────────────────────────

const timerClasses = computed(() => {
    if (timer.isDanger.value) return 'bg-red-100 dark:bg-red-900/40 text-red-700 dark:text-red-300 animate-pulse';
    if (timer.isWarning.value) return 'bg-yellow-100 dark:bg-yellow-900/40 text-yellow-700 dark:text-yellow-300';
    return 'bg-gray-100 dark:bg-gray-800 text-gray-700 dark:text-gray-300';
});

const stepButtonClasses = (i: number) => {
    if (i === currentStep.value) return 'bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300';
    if (isStepComplete(i)) return 'bg-green-50 dark:bg-green-900/20 text-green-700 dark:text-green-400';
    return 'bg-transparent text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700';
};

const stepNumberClasses = (i: number) => {
    if (i === currentStep.value) return 'bg-blue-600 text-white';
    if (isStepComplete(i)) return 'bg-green-500 text-white';
    return 'bg-gray-200 dark:bg-gray-700 text-gray-600 dark:text-gray-400';
};

// ── Options ───────────────────────────────────────────────────────────────────

const componentAnswers = (componentId: string): string[] => answers.value.get(componentId) ?? [];

const isFirewallDropdownCorrect = (componentId: string): boolean => {
    const comp = props.pbq.components.find((x) => x.id === componentId);
    if (!comp?.correct_answers?.length) return false;
    const u = (componentAnswers(componentId)[0] ?? '').trim();
    return u === (comp.correct_answers[0] ?? '').trim();
};

const firewallSelectedLabel = (ruleId: string, colKey: string): string => {
    const prefix = activeFirewallPrefix.value;
    if (!prefix) return '';
    const cid = firewallCellId(prefix, ruleId, colKey);
    const v = componentAnswers(cid)[0] ?? '';
    const opts = firewallColumnOptions(colKey);
    return (opts.find((o) => o.value === v)?.label ?? v) || '—';
};

function zoomModalIsFirewallCellCorrect(ruleId: string, colKey: string): boolean {
    const cid = `${activeFirewallPrefix.value}${ruleId}_${colKey}`;
    return isFirewallDropdownCorrect(cid);
}

function zoomModalGetFirewallCellAnswer(ruleId: string, colKey: string): string {
    const cid = `${activeFirewallPrefix.value}${ruleId}_${colKey}`;
    return componentAnswers(cid)[0] ?? '';
}

/**
 * Returns the option pool for a given slot, filtering out values already used
 * by other slots/components (when unique_options is enabled).
 * The current slot's own value is NOT filtered so the user can change it.
 */
const getAvailableOptions = (component: PBQComponent, slotIndex: number): PBQOption[] => {
    const groups = props.pbq.metadata?.option_groups;
    const pool: PBQOption[] =
        component.option_group && groups?.[component.option_group]
            ? groups[component.option_group]!
            : component.options?.length
              ? component.options
              : (groups?.['default'] ?? []);

    if (!props.pbq.constraints?.unique_options) return pool;

    const used = new Set<string>();
    answers.value.forEach((vals, compId) => {
        vals.forEach((val, idx) => {
            if (val && !(compId === component.id && idx === slotIndex)) {
                used.add(val);
            }
        });
    });

    return pool.filter((o) => !used.has(o.value));
};

// ── Answer management ─────────────────────────────────────────────────────────

/** Apply `default_answer` on components (e.g. firewall matrix initial state). */
const applyDefaultAnswersFromPbq = () => {
    const m = new Map(answers.value);
    for (const c of props.pbq.components) {
        if (c.default_answer !== undefined && c.default_answer !== null && c.default_answer !== '') {
            m.set(c.id, [c.default_answer]);
        }
    }
    answers.value = new Map(m);
};

function registerTextInputRef(id: string, el: unknown) {
    if (el) textInputRefs.value[id] = el as { validateFormat: () => void; formatError: { value: string } };
    else delete textInputRefs.value[id];
}

function validateAllTextInputsForSubmit(): boolean {
    let ok = true;
    for (const el of Object.values(textInputRefs.value)) {
        if (!el) continue;
        el.validateFormat();
        if (el.formatError.value) ok = false;
    }
    return ok;
}

const handleAnswerChange = (componentId: string, slotIndex: number, value: string) => {
    const component = props.pbq.components.find((c) => c.id === componentId);
    if (!component) return;

    if (!answers.value.has(componentId)) {
        answers.value.set(componentId, new Array(component.slots).fill(''));
    }
    const vals = [...answers.value.get(componentId)!];
    vals[slotIndex] = value;
    answers.value.set(componentId, vals);

    // Force reactivity
    answers.value = new Map(answers.value);

    if (activeSessionId.value) {
        session.scheduleAutoSave(
            activeSessionId.value,
            answers.value,
            currentStep.value,
            timer.remaining.value > 0 ? timer.remaining.value : undefined,
        );
    }
};

// ── Step navigation ───────────────────────────────────────────────────────────

const navigateToStep = (index: number) => {
    if (isExamMode.value && index > currentStep.value) return;
    currentStep.value = index;
    emit('step-changed', index);
};

const handleNext = () => {
    if (!canGoNext.value) {
        error.value = 'Complete all slots in this step before continuing.';
        return;
    }
    error.value = null;
    currentStep.value++;
    emit('step-changed', currentStep.value);
};

const handlePrev = () => {
    if (currentStep.value > 0) {
        currentStep.value--;
        emit('step-changed', currentStep.value);
    }
};

// ── Submission ────────────────────────────────────────────────────────────────

const handleSubmit = async () => {
    error.value = null;

    if (!validateAllTextInputsForSubmit()) {
        error.value = 'Fix invalid IP or text field(s) before submitting.';
        return;
    }

    if (!props.pbq.constraints?.allow_partial_submission && completedSlots.value < requiredSlots.value) {
        error.value = `Please answer at least ${requiredSlots.value} component(s) before submitting.`;
        return;
    }

    lastAction.value = handleSubmit;
    isSubmitting.value = true;
    timer.pause();

    const timeTaken = Math.round((Date.now() - startedAt.value.getTime()) / 1000);

    try {
        let responseData: { result: PBQDetailedResult };

        if (activeSessionId.value) {
            responseData = await session.submit(activeSessionId.value, answers.value, timeTaken);
        } else {
            const { data } = await axios.post(`/api/pbqs/${props.pbq.id}/submit`, {
                answers: Object.fromEntries(answers.value),
                time_taken: timeTaken,
            });
            responseData = data;
        }

        results.value = responseData.result;
        isSubmitted.value = true;
        emit('submit-success', responseData.result, activeSessionId.value ?? '');
    } catch (err: unknown) {
        let msg = 'Submission failed. Please try again.';
        if (isAxiosError(err) && err.response?.status === 422) {
            const data = err.response.data as { details?: string[]; error?: string };
            if (Array.isArray(data.details) && data.details.length > 0) {
                msg = data.details.join(' ');
            } else if (typeof data.error === 'string' && data.error.length > 0) {
                msg = data.error;
            }
        } else if (err instanceof Error) {
            msg = err.message;
        }
        error.value = msg;
        emit('submit-error', msg);
        timer.resume();
    } finally {
        isSubmitting.value = false;
    }
};

const handleAutoSubmit = () => {
    if (!isSubmitted.value) handleSubmit();
};

const handleReset = () => {
    answers.value = new Map();
    isSubmitted.value = false;
    isSubmitting.value = false;
    results.value = null;
    error.value = null;
    currentStep.value = 0;
    startedAt.value = new Date();
    if (props.timeLimit) timer.reset();
    clearTerminalLogs();
    Object.values(textInputRefs.value).forEach((el) => {
        if (el) el.formatError.value = '';
    });
    activeZoomId.value = null;
    applyDefaultAnswersFromPbq();
    if (props.pbq.scenario) {
        showScenario.value = true;
    }
};

const retryLastAction = async () => {
    if (lastAction.value) {
        error.value = null;
        await lastAction.value();
    }
};

// ── Utilities ─────────────────────────────────────────────────────────────────

const handleImageError = () => {
    error.value = 'Background diagram image failed to load.';
};

// ── Initialisation ────────────────────────────────────────────────────────────

/**
 * Builds a local scoring result for review mode (mirrors backend logic).
 * When the backend result is available it should be passed via a prop instead.
 */
const buildReviewResults = (): PBQDetailedResult => {
    let correct = 0;
    let incorrect = 0;
    let skipped = 0;

    const minAnswers = props.pbq.constraints?.min_answers;

    // Only scorable components appear in the breakdown and affect the score (see PBQComponent.scorable)
    const breakdown = props.pbq.components
        .filter((c) => c.correct_answers?.length > 0 && isComponentScorable(c))
        .map((component) => {
            const userAnswers = answers.value.get(component.id) ?? [];
            const correctAnswers = component.correct_answers ?? [];

            // When min_answers is set and this scorable component was left unanswered, mark as skipped
            // (not scored as incorrect — only answered scorable items count toward the total)
            if (minAnswers !== undefined && userAnswers.length === 0) {
                skipped++;
                return {
                    component_id: component.id,
                    component_label: component.label,
                    correct_answers: correctAnswers,
                    user_answers: userAnswers,
                    is_correct: false,
                    is_skipped: true,
                    is_not_scored: false,
                    score: 0,
                    justification: component.justification,
                };
            }

            // Scoring logic varies by component type
            const allCorrect =
                component.type === 'text_input'
                    ? // trimmed, case-insensitive match for free-text fields
                      correctAnswers.length > 0 && (userAnswers[0] ?? '').trim().toLowerCase() === correctAnswers[0].trim().toLowerCase()
                    : component.type === 'checkbox_group'
                      ? // set-equality (order-independent, exact set match)
                        correctAnswers.length > 0 &&
                        correctAnswers.length === userAnswers.length &&
                        correctAnswers.every((c) => userAnswers.includes(c))
                      : // default: positional slot match
                        correctAnswers.length > 0 && correctAnswers.every((c, i) => userAnswers[i] === c);

            const score =
                correctAnswers.length > 0
                    ? component.type === 'text_input'
                        ? allCorrect
                            ? 1
                            : 0
                        : component.type === 'checkbox_group'
                          ? correctAnswers.filter((c) => userAnswers.includes(c)).length / correctAnswers.length
                          : correctAnswers.filter((c, i) => userAnswers[i] === c).length / correctAnswers.length
                    : 0;

            if (allCorrect) correct++;
            else incorrect++;

            return {
                component_id: component.id,
                component_label: component.label,
                correct_answers: correctAnswers,
                user_answers: userAnswers,
                is_correct: allCorrect,
                is_skipped: false,
                is_not_scored: false,
                score,
                justification: component.justification,
            };
        });

    // Only count answered components toward the total (skipped are excluded from scoring)
    const total = correct + incorrect;
    const pct = total > 0 ? Math.round((correct / total) * 100) : 0;

    return {
        score: pct,
        total,
        correct,
        incorrect,
        skipped,
        breakdown,
        message: pct >= 80 ? 'Excellent understanding!' : pct >= 60 ? 'Good effort!' : 'Keep practicing!',
    };
};

// ── PBQ Engine (provide/inject) ───────────────────────────────────────────────

const engineContext = createPBQEngine(
    computed(() => props.pbq),
    usingPixels,
    isSubmitted,
    isReviewMode,
    isPreviewMode,
    isThemeDark,
    answers,
    isInputsDisabled,
    activeZoomId,
    modals,
    computed(() => terminalLogsByKey),
    firewallModalContent,
    firewallModalRules,
    firewallModalColumns,
    activeFirewallPrefix,
    handleAnswerChange,
    toggleZoom,
    setZoomTerminalLog,
    resetActiveFirewallModalAnswers,
    handleCheckboxGroupChange,
    getAvailableOptions,
);

provide(PBQ_ENGINE_KEY, engineContext);

onMounted(async () => {
    // Review mode: hydrate answers and display results immediately
    if (isReviewMode.value && Object.keys(props.savedAnswers).length) {
        Object.entries(props.savedAnswers).forEach(([id, vals]) => {
            answers.value.set(id, vals);
        });
        results.value = buildReviewResults();
        return;
    }

    // Resume an existing session
    if (activeSessionId.value) {
        const saved = await session.load(activeSessionId.value);
        if (saved && saved.status === 'active') {
            Object.entries(saved.answers ?? {}).forEach(([id, vals]) => {
                answers.value.set(id, vals);
            });
            currentStep.value = saved.current_step ?? 0;

            if (props.timeLimit) {
                saved.time_remaining != null ? timer.restore(saved.time_remaining) : timer.start();
            }
            return;
        }
    }

    applyDefaultAnswersFromPbq();

    // Start a fresh session (non-blocking)
    if (!isReviewMode.value && !isPreviewMode.value) {
        try {
            const newId = await session.start(props.pbq.id, props.mode);
            activeSessionId.value = newId;
            emit('session-started', newId);
        } catch {
            // Session creation failed — submission falls back to direct API
        }
        if (props.timeLimit) timer.start();
    }
});

watch(
    () => props.pbq.id,
    () => {
        activeZoomId.value = null;
        clearTerminalLogs();
        Object.values(textInputRefs.value).forEach((el) => {
            if (el) el.formatError.value = '';
        });
        answers.value = new Map();
        results.value = null;
        isSubmitted.value = false;
        isSubmitting.value = false;
        error.value = null;
        currentStep.value = 0;
        startedAt.value = new Date();
        applyDefaultAnswersFromPbq();
        showScenario.value = Boolean(props.pbq.scenario);
    },
);

// Sync when parent switches to review mode after an exam submission
watch(
    () => props.mode,
    (mode) => {
        if (mode === 'review' && Object.keys(props.savedAnswers).length) {
            Object.entries(props.savedAnswers).forEach(([id, vals]) => {
                answers.value.set(id, vals);
            });
            results.value = buildReviewResults();
        }
    },
);
</script>

<style scoped>
.slide-down-enter-active,
.slide-down-leave-active {
    transition: all 0.2s ease;
}
.slide-down-enter-from,
.slide-down-leave-to {
    opacity: 0;
    transform: translateY(-8px);
}

.slide-up-enter-active,
.slide-up-leave-active {
    transition: all 0.25s ease;
}
.slide-up-enter-from,
.slide-up-leave-to {
    opacity: 0;
    transform: translateY(8px);
}

.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.2s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

.slide-scenario-enter-active,
.slide-scenario-leave-active {
    transition: all 0.25s ease;
}
.slide-scenario-enter-from,
.slide-scenario-leave-to {
    opacity: 0;
    transform: translateX(-16px);
}

.zoom-modal-enter-active,
.zoom-modal-leave-active {
    transition: all 0.2s ease;
}
.zoom-modal-enter-from,
.zoom-modal-leave-to {
    opacity: 0;
}
.zoom-modal-enter-active .bg-white,
.zoom-modal-leave-active .bg-white {
    transition: transform 0.2s ease;
}
.zoom-modal-enter-from .bg-white,
.zoom-modal-leave-to .bg-white {
    transform: scale(0.95);
}

/* Plain CSS: @apply in scoped SFCs needs @reference in Tailwind v4; use tokens instead */
.pbq-content::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}
.pbq-content::-webkit-scrollbar-track {
    background-color: #f3f4f6;
}
.dark .pbq-content::-webkit-scrollbar-track {
    background-color: #1f2937;
}
.pbq-content::-webkit-scrollbar-thumb {
    background-color: #d1d5db;
    border-radius: 9999px;
}
.dark .pbq-content::-webkit-scrollbar-thumb {
    background-color: #4b5563;
}

/* Force all selects inside the PBQ canvas to always render light,
   regardless of the page dark-theme class hierarchy. */
.pbq-content :deep(select),
.pbq-content :deep(select:focus),
.pbq-content :deep(select:hover),
.pbq-content :deep(select option) {
    background-color: #ffffff !important;
    color: #111827 !important;
    color-scheme: light !important;
    border-color: #9ca3af !important; /* gray-400 */
}

/* Diagram text_input: beat global `.dark input[type="text"]` from app.css */
.pbq-content :deep(.pbq-text-input-wrap) {
    background-color: #ffffff !important;
    color-scheme: light !important;
}

.pbq-content :deep(.pbq-text-input-wrap .pbq-diagram-text-input),
.pbq-content :deep(.pbq-text-input-wrap .pbq-diagram-text-input:disabled) {
    background-color: #ffffff !important;
    color: #111827 !important;
    -webkit-text-fill-color: #111827 !important;
    color-scheme: light !important;
    border-color: #9ca3af !important; /* gray-400 — diagram selects */
}

.pbq-content :deep(.pbq-text-input-wrap .pbq-diagram-text-input:hover:not(:disabled)) {
    border-color: #3b82f6 !important;
}

.pbq-content :deep(.pbq-text-input-wrap .pbq-diagram-text-input:focus) {
    outline: none !important;
    border-color: #3b82f6 !important;
    box-shadow: 0 0 0 1px rgb(59 130 246 / 0.25) !important;
}

.pbq-content :deep(.pbq-text-input-wrap .pbq-diagram-text-input:-webkit-autofill),
.pbq-content :deep(.pbq-text-input-wrap .pbq-diagram-text-input:-webkit-autofill:hover),
.pbq-content :deep(.pbq-text-input-wrap .pbq-diagram-text-input:-webkit-autofill:focus) {
    -webkit-text-fill-color: #111827 !important;
    -webkit-box-shadow: 0 0 0 1000px #ffffff inset !important;
    transition: background-color 5000s ease-in-out 0s !important;
}
</style>
