<template>
    <Transition name="slide-up">
        <div v-if="visible && results" class="flex-shrink-0 border-t border-gray-200 bg-white/95 dark:border-gray-700 dark:bg-gray-900/95">
            <div class="px-4 py-3">
                <div class="mb-3 flex items-center justify-between">
                    <div>
                        <h3 class="text-sm font-bold text-gray-900 dark:text-white">Results</h3>
                        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">{{ resultMessage }}</p>
                    </div>
                    <div class="text-right">
                        <div class="text-2xl font-bold" :class="scoreClasses">{{ summary.score }}%</div>
                        <div class="text-xs text-gray-400 dark:text-gray-500">
                            {{ summary.correct }} correct · {{ summary.incorrect }} incorrect
                            <template v-if="results.time_taken"> · {{ formatTimeTaken(results.time_taken) }}</template>
                        </div>
                    </div>
                </div>

                <!-- Breakdown table -->
                <div
                    class="max-h-44 divide-y divide-gray-100 overflow-y-auto rounded-lg border border-gray-100 dark:divide-gray-700 dark:border-gray-700"
                >
                    <div
                        v-for="detail in breakdown"
                        :key="detail.component_id"
                        class="flex items-start justify-between gap-3 px-3 py-2 hover:bg-gray-50 dark:hover:bg-gray-800/50"
                    >
                        <div class="min-w-0">
                            <p class="truncate text-xs font-medium text-gray-800 dark:text-gray-200">
                                {{ detail.component_label }}
                            </p>
                            <p
                                v-if="!detail.is_correct && !detail.is_skipped && !detail.is_not_scored && detail.correct_answers.length"
                                class="mt-0.5 text-xs text-gray-400 dark:text-gray-500"
                            >
                                Expected: {{ detail.correct_answers.join(', ') }}
                            </p>
                            <p v-if="detail.justification" class="mt-0.5 text-xs text-blue-500 italic dark:text-blue-400">
                                {{ detail.justification }}
                            </p>
                        </div>
                        <span class="flex-shrink-0 rounded px-1.5 py-0.5 text-xs font-semibold" :class="badgeClasses(detail)">
                            {{
                                detail.is_not_scored
                                    ? 'Not scored'
                                    : detail.is_skipped
                                      ? 'Skipped'
                                      : detail.is_correct
                                        ? 'Correct'
                                        : detail.score > 0
                                          ? 'Partial'
                                          : 'Incorrect'
                            }}
                        </span>
                    </div>
                </div>

                <!-- Try again (practice only) -->
                <button
                    v-if="showTryAgain"
                    @click="$emit('reset')"
                    class="mt-3 w-full rounded-lg bg-blue-50 px-4 py-2 text-sm font-medium text-blue-700 transition-colors hover:bg-blue-100 dark:bg-blue-900/30 dark:text-blue-300 dark:hover:bg-blue-900/50"
                >
                    Try Again
                </button>
            </div>
        </div>
    </Transition>
</template>

<script setup lang="ts">
import type { PBQComponent, PBQComponentDetail, PBQDetailedResult } from '@/types/pbq';
import { computed } from 'vue';

// ── Props & Emits ─────────────────────────────────────────────────────────────

interface Props {
    visible: boolean;
    results: PBQDetailedResult | null;
    showTryAgain: boolean;
    /** All components — used to filter breakdown to scorable only. */
    components: PBQComponent[];
}

interface Emits {
    (e: 'reset'): void;
}

const props = defineProps<Props>();
defineEmits<Emits>();

// ── Computed ──────────────────────────────────────────────────────────────────

const isComponentScorable = (c: PBQComponent): boolean => c.scorable !== false;

const breakdown = computed((): PBQComponentDetail[] => {
    if (!props.results?.breakdown?.length) return [];
    return props.results.breakdown.filter((d) => {
        const c = props.components.find((x) => x.id === d.component_id);
        if (!c) return true;
        return isComponentScorable(c);
    });
});

const summary = computed(() => {
    const rows = breakdown.value;
    let correct = 0;
    let incorrect = 0;
    for (const d of rows) {
        if (d.is_skipped) continue;
        if (d.is_correct) correct++;
        else incorrect++;
    }
    const denom = correct + incorrect;
    const score = denom > 0 ? Math.round((correct / denom) * 100) : 0;
    return { correct, incorrect, score };
});

const resultMessage = computed(() => {
    const pct = summary.value.score;
    return pct >= 80 ? 'Excellent understanding!' : pct >= 60 ? 'Good effort!' : 'Keep practicing!';
});

const scoreClasses = computed(() => {
    const s = summary.value.score;
    if (s >= 80) return 'text-green-600 dark:text-green-400';
    if (s >= 60) return 'text-yellow-600 dark:text-yellow-400';
    return 'text-red-600 dark:text-red-400';
});

function badgeClasses(detail: { is_correct: boolean; is_skipped?: boolean; is_not_scored?: boolean; score: number }): string {
    if (detail.is_not_scored) return 'bg-slate-100 dark:bg-slate-800/60 text-slate-500 dark:text-slate-400';
    if (detail.is_skipped) return 'bg-gray-100 dark:bg-gray-700/50 text-gray-500 dark:text-gray-400';
    if (detail.is_correct) return 'bg-green-100 dark:bg-green-900/30 text-green-700 dark:text-green-300';
    if (detail.score > 0) return 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-700 dark:text-yellow-300';
    return 'bg-red-100 dark:bg-red-900/30 text-red-700 dark:text-red-300';
}

function formatTimeTaken(seconds: number): string {
    const m = Math.floor(seconds / 60);
    const s = seconds % 60;
    return m > 0 ? `${m}m ${s}s` : `${s}s`;
}
</script>
