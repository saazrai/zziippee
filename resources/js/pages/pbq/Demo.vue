<template>
    <div>
        <Head>
            <title>Performance-Based Questions (PBQ) | SecureStart</title>
            <meta name="description" content="Interactive diagram-based assessments with positioning, dropdowns, and scoring" />
        </Head>

        <div class="min-h-screen bg-gradient-to-b from-gray-50 to-white dark:from-gray-900 dark:to-gray-800">
            <!-- Header -->
            <div class="border-b bg-white/80 backdrop-blur-md dark:bg-gray-900/80" :class="isThemeDark ? 'dark' : ''">
                <div class="mx-auto max-w-7xl px-4 py-4">
                    <div class="flex items-center justify-between">
                        <div>
                            <h1 class="bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-2xl font-bold text-transparent">
                                Performance-Based Questions
                            </h1>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Interactive diagram-based assessments</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <!-- Back to Home -->
                            <Link
                                :href="route('home')"
                                class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium transition-colors hover:bg-gray-200 dark:bg-gray-800 dark:hover:bg-gray-700"
                            >
                                Back to Home
                            </Link>

                            <!-- Timer Display (Exam Mode) -->
                            <div
                                v-if="pbqData?.metadata?.estimated_time_minutes"
                                class="hidden items-center gap-2 rounded-lg bg-blue-50 px-3 py-1.5 text-sm text-blue-700 sm:flex dark:bg-blue-900/20 dark:text-blue-300"
                            >
                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                                <span> Estimated: {{ pbqData.metadata.estimated_time_minutes }} min </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Loading State -->
            <div v-if="isLoading" class="mx-auto max-w-7xl px-4 py-12">
                <div class="text-center">
                    <svg class="mx-auto h-12 w-12 animate-spin text-blue-600" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4" />
                        <path
                            class="opacity-75"
                            fill="currentColor"
                            d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                        />
                    </svg>
                    <p class="mt-4 text-gray-600 dark:text-gray-400">Loading PBQ...</p>
                </div>
            </div>

            <!-- Error State -->
            <div v-if="error" class="mx-auto max-w-7xl px-4 py-12">
                <div class="text-center">
                    <div class="mb-4 inline-flex h-16 w-16 items-center justify-center rounded-full bg-red-100 dark:bg-red-900/30">
                        <svg class="h-8 w-8 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                    </div>
                    <h3 class="mb-2 text-lg font-semibold text-gray-900 dark:text-white">Failed to Load PBQ</h3>
                    <p class="mb-4 text-gray-600 dark:text-gray-400">{{ error }}</p>
                    <div class="flex items-center justify-center gap-3">
                        <button @click="loadPBQ" class="rounded-lg bg-blue-600 px-6 py-2 font-medium text-white transition-colors hover:bg-blue-700">
                            Retry
                        </button>
                        <Link
                            :href="route('home')"
                            class="rounded-lg bg-gray-200 px-6 py-2 font-medium text-gray-800 transition-colors hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                        >
                            Go Home
                        </Link>
                    </div>
                </div>
            </div>

            <!-- PBQ Renderer -->
            <div v-if="!isLoading && !error && pbqData" class="mx-auto max-w-7xl px-4 pb-6">
                <PBQRenderer
                    :pbq="pbqData"
                    :mode="mode"
                    :is-theme-dark="isThemeDark"
                    :time-limit="timeLimit"
                    @submit-success="handleSubmitSuccess"
                    @submit-error="handleSubmitError"
                />
            </div>
        </div>

        <!-- Results Modal -->
        <Transition name="fade">
            <div
                v-if="showSuccessModal"
                class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 p-4 backdrop-blur-sm"
                @click.self="showSuccessModal = false"
            >
                <div class="flex max-h-[90vh] w-full max-w-xl flex-col rounded-2xl bg-white shadow-2xl dark:bg-gray-800" @click.stop>
                    <!-- Header: score summary -->
                    <div class="shrink-0 border-b border-gray-100 p-6 text-center dark:border-gray-700">
                        <div
                            class="mb-3 inline-flex h-14 w-14 items-center justify-center rounded-full"
                            :class="resultScore >= 80 ? 'bg-green-100 dark:bg-green-900/30' : 'bg-blue-100 dark:bg-blue-900/20'"
                        >
                            <svg
                                class="h-7 w-7"
                                :class="resultScore >= 80 ? 'text-green-600 dark:text-green-400' : 'text-blue-500 dark:text-blue-400'"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                        </div>
                        <h3 class="text-xl font-bold text-gray-900 dark:text-white">Assessment Complete!</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ submitMessage }}</p>

                        <!-- Score bar -->
                        <div class="mt-4 rounded-xl bg-gradient-to-br from-blue-50 to-purple-50 p-4 dark:from-gray-700 dark:to-gray-600">
                            <div class="text-4xl font-bold text-blue-600 dark:text-blue-400">{{ resultScore }}%</div>
                            <div class="mt-2 flex items-center justify-center gap-4 text-sm text-gray-600 dark:text-gray-300">
                                <span class="flex items-center gap-1">
                                    <span class="inline-block h-2 w-2 rounded-full bg-green-500"></span>
                                    {{ resultCorrect }} correct
                                </span>
                                <span class="flex items-center gap-1">
                                    <span class="inline-block h-2 w-2 rounded-full bg-red-400"></span>
                                    {{ resultIncorrect }} incorrect
                                </span>
                            </div>
                        </div>

                        <!-- Toggle breakdown -->
                        <button
                            @click="showBreakdown = !showBreakdown"
                            class="mt-3 flex w-full items-center justify-center gap-2 rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                        >
                            <svg
                                class="h-4 w-4 transition-transform"
                                :class="showBreakdown ? 'rotate-180' : ''"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                            {{ showBreakdown ? 'Hide Answers' : 'Show Answers' }}
                        </button>
                    </div>

                    <!-- Scrollable breakdown list -->
                    <Transition name="slide-down">
                        <div v-if="showBreakdown" class="flex-1 space-y-3 overflow-y-auto px-4 py-3">
                            <div
                                v-for="detail in resultBreakdown"
                                :key="detail.component_id"
                                class="rounded-xl border p-4 text-left"
                                :class="
                                    detail.is_correct
                                        ? 'border-green-200 bg-green-50 dark:border-green-800 dark:bg-green-900/10'
                                        : 'border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-900/10'
                                "
                            >
                                <!-- Component label + badge -->
                                <div class="mb-2 flex items-start justify-between gap-2">
                                    <p class="text-sm leading-snug font-semibold text-gray-800 dark:text-gray-200">
                                        {{ detail.component_label || detail.component_id }}
                                    </p>
                                    <span
                                        class="shrink-0 rounded-full px-2 py-0.5 text-xs font-bold"
                                        :class="
                                            detail.is_correct
                                                ? 'bg-green-100 text-green-700 dark:bg-green-800 dark:text-green-200'
                                                : 'bg-red-100 text-red-700 dark:bg-red-800 dark:text-red-200'
                                        "
                                    >
                                        {{ detail.is_correct ? '✓ Correct' : '✗ Incorrect' }}
                                    </span>
                                </div>

                                <!-- Answers row -->
                                <div class="mb-2 grid grid-cols-2 gap-2 text-xs">
                                    <div>
                                        <span class="text-gray-500 dark:text-gray-400">Your answer</span>
                                        <p class="mt-0.5 font-medium text-gray-800 dark:text-gray-200">
                                            {{ optionLabel(detail.component_id, detail.user_answers[0]) || '—' }}
                                        </p>
                                    </div>
                                    <div>
                                        <span class="text-gray-500 dark:text-gray-400">Correct answer</span>
                                        <p class="mt-0.5 font-medium text-green-700 dark:text-green-300">
                                            {{ optionLabel(detail.component_id, detail.correct_answers[0]) }}
                                        </p>
                                    </div>
                                </div>

                                <!-- Justification -->
                                <p
                                    v-if="detail.justification"
                                    class="mt-2 border-t border-gray-200 pt-2 text-xs leading-relaxed text-gray-600 dark:border-gray-700 dark:text-gray-400"
                                >
                                    {{ detail.justification }}
                                </p>
                            </div>
                        </div>
                    </Transition>

                    <!-- Footer actions -->
                    <div class="flex shrink-0 gap-3 border-t border-gray-100 p-4 dark:border-gray-700">
                        <button
                            @click="showSuccessModal = false"
                            class="flex-1 rounded-lg bg-gradient-to-r from-blue-600 to-blue-500 px-4 py-2.5 text-sm font-semibold text-white transition-all hover:from-blue-700 hover:to-blue-600"
                        >
                            Close
                        </button>
                        <Link
                            href="/pbq"
                            class="flex-1 rounded-lg border border-blue-200 px-4 py-2.5 text-center text-sm font-semibold text-blue-600 transition-colors hover:bg-blue-50 dark:border-blue-700 dark:text-blue-400 dark:hover:bg-gray-700"
                        >
                            Try Again
                        </Link>
                    </div>
                </div>
            </div>
        </Transition>
    </div>
</template>

<script setup lang="ts">
import PBQRenderer from '@/components/pbq/PBQRenderer.vue';
import type { PBQ, PBQComponentDetail, PBQDetailedResult } from '@/types/pbq';
import { Head, Link } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';

const mode = 'practice' as const;
const timeLimit = 900;

// State
const pbqData = ref<PBQ | null>(null);
const isLoading = ref(true);
const error = ref<string | null>(null);
const showSuccessModal = ref(false);
const showBreakdown = ref(false);
const submitMessage = ref('');
const resultScore = ref(0);
const resultCorrect = ref(0);
const resultIncorrect = ref(0);
const resultBreakdown = ref<PBQComponentDetail[]>([]);

// Theme
const isThemeDark = computed(() => document.documentElement.classList.contains('dark'));

// Resolve the human-readable option label for a given component + value.
// Falls back to the raw value if not found.
const optionLabel = (componentId: string, value: string | undefined): string => {
    if (!value || !pbqData.value) return value ?? '—';
    const component = pbqData.value.components.find((c) => c.id === componentId);
    const options = component?.options ?? pbqData.value.options ?? [];
    const match = options.find((o: { value: string; label: string }) => o.value === value);
    return match ? match.label : value;
};

// Load PBQ from JSON file
const loadPBQ = async () => {
    isLoading.value = true;
    error.value = null;
    showBreakdown.value = false;

    try {
        const response = await fetch(`/data/CYSA1.json`);
        if (!response.ok) throw new Error(`Failed to load PBQ: ${response.status}`);
        pbqData.value = await response.json();
    } catch (err) {
        error.value = err instanceof Error ? err.message : 'Unknown error';
    } finally {
        isLoading.value = false;
    }
};

// Handle successful submission — store full result breakdown
const handleSubmitSuccess = (result: PBQDetailedResult) => {
    showSuccessModal.value = true;
    showBreakdown.value = false;
    submitMessage.value = result.message;
    resultScore.value = result.score;
    resultCorrect.value = result.correct;
    resultIncorrect.value = result.incorrect;
    resultBreakdown.value = result.breakdown ?? [];
};

const handleSubmitError = (errorMsg: string) => {
    error.value = errorMsg;
};

const retryLastAction = () => {
    loadPBQ();
};

onMounted(() => {
    loadPBQ();
});
</script>

<style scoped>
.fade-enter-active,
.fade-leave-active {
    transition: opacity 0.25s ease;
}
.fade-enter-from,
.fade-leave-to {
    opacity: 0;
}

.slide-down-enter-active,
.slide-down-leave-active {
    transition: all 0.25s ease;
    overflow: hidden;
}
.slide-down-enter-from,
.slide-down-leave-to {
    opacity: 0;
    max-height: 0;
}
.slide-down-enter-to,
.slide-down-leave-from {
    opacity: 1;
    max-height: 600px;
}
</style>
