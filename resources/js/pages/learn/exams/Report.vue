<template>
    <LearnLayout
        :product="product"
        page-title="Exam Report"
        :back-url="route('learn.exams.index', product.slug)"
        back-text="Back to exams"
        :show-blocks-sidebar="false"
        content-class="max-w-5xl mx-auto w-full px-4 sm:px-6 py-6"
    >
        <Head title="Exam Report" />

        <div class="space-y-6" :data-theme="isDarkMode ? 'dark' : 'light'">
            <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Assessment Summary</h2>
                <div class="mb-4">
                    <Link
                        :href="route('learn.exams.review', [product.slug, assessment.id])"
                        class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium"
                    >
                        Review Questions & Answers
                    </Link>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Assessment UUID</p>
                        <p class="font-mono text-sm text-gray-800 dark:text-gray-100 break-all">{{ assessment.uuid }}</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Score</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ assessment.score }}%</p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Correct</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ assessment.correct_answers }}/{{ assessment.total_questions }}
                        </p>
                    </div>
                    <div>
                        <p class="text-xs text-gray-500 dark:text-gray-400">Duration</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-white">{{ formatDuration(assessment.duration_seconds) }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6 lg:col-span-2">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Domain-wise Performance</h3>
                    <div v-if="summary.domains.performance.length === 0" class="text-sm text-gray-500 dark:text-gray-400">
                        No domain performance data available.
                    </div>
                    <div v-else class="space-y-3">
                        <div v-for="item in summary.domains.performance" :key="`dp-${item.id}`" class="text-sm">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-gray-700 dark:text-gray-200">{{ item.name }}</span>
                                <span class="font-semibold text-indigo-600 dark:text-indigo-300">{{ item.accuracy }}%</span>
                            </div>
                            <div class="h-2 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                <div class="h-2 rounded-full bg-indigo-500" :style="{ width: `${item.accuracy}%` }"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Topic Strengths</h3>
                    <div v-if="summary.topics.strengths.length === 0" class="text-sm text-gray-500 dark:text-gray-400">
                        Not enough topic data yet.
                    </div>
                    <div v-else class="space-y-3">
                        <div v-for="item in summary.topics.strengths" :key="`ts-${item.id}`" class="text-sm">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-gray-700 dark:text-gray-200">{{ item.name }}</span>
                                <span class="font-semibold text-green-600 dark:text-green-300">{{ item.accuracy }}%</span>
                            </div>
                            <div class="h-2 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                <div class="h-2 rounded-full bg-green-500" :style="{ width: `${item.accuracy}%` }"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Topic Weaknesses</h3>
                    <div v-if="summary.topics.weaknesses.length === 0" class="text-sm text-gray-500 dark:text-gray-400">
                        Not enough topic data yet.
                    </div>
                    <div v-else class="space-y-3">
                        <div v-for="item in summary.topics.weaknesses" :key="`tw-${item.id}`" class="text-sm">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-gray-700 dark:text-gray-200">{{ item.name }}</span>
                                <span class="font-semibold text-red-600 dark:text-red-300">{{ item.accuracy }}%</span>
                            </div>
                            <div class="h-2 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                <div class="h-2 rounded-full bg-red-500" :style="{ width: `${item.accuracy}%` }"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Objective Strengths</h3>
                    <div v-if="summary.objectives.strengths.length === 0" class="text-sm text-gray-500 dark:text-gray-400">
                        No objective mapping found.
                    </div>
                    <div v-else class="space-y-3">
                        <div v-for="item in summary.objectives.strengths" :key="`os-${item.id}`" class="text-sm">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-gray-700 dark:text-gray-200">{{ item.name }}</span>
                                <span class="font-semibold text-green-600 dark:text-green-300">{{ item.accuracy }}%</span>
                            </div>
                            <div class="h-2 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                <div class="h-2 rounded-full bg-green-500" :style="{ width: `${item.accuracy}%` }"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Objective Weaknesses</h3>
                    <div v-if="summary.objectives.weaknesses.length === 0" class="text-sm text-gray-500 dark:text-gray-400">
                        No objective mapping found.
                    </div>
                    <div v-else class="space-y-3">
                        <div v-for="item in summary.objectives.weaknesses" :key="`ow-${item.id}`" class="text-sm">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-gray-700 dark:text-gray-200">{{ item.name }}</span>
                                <span class="font-semibold text-red-600 dark:text-red-300">{{ item.accuracy }}%</span>
                            </div>
                            <div class="h-2 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                <div class="h-2 rounded-full bg-red-500" :style="{ width: `${item.accuracy}%` }"></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end">
                <Link
                    :href="route('learn.exams.review', [product.slug, assessment.id])"
                    class="inline-flex items-center px-4 py-2 rounded-lg bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium"
                >
                    Review Questions & Answers
                </Link>
            </div>
        </div>
    </LearnLayout>
</template>

<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { useTheme } from '@/composables/useTheme';

interface AssessmentReport {
    id: number;
    uuid: string;
    score: number;
    correct_answers: number;
    total_questions: number;
    duration_seconds: number;
    responses: unknown[];
}

interface PerfItem {
    id: number;
    name: string;
    total: number;
    correct: number;
    accuracy: number;
}

defineProps<{
    product: { id: number; name: string; slug: string };
    assessment: AssessmentReport;
    summary: {
        domains: { performance: PerfItem[] };
        topics: { strengths: PerfItem[]; weaknesses: PerfItem[] };
        objectives: { strengths: PerfItem[]; weaknesses: PerfItem[] };
    };
}>();

const { isDark: isDarkMode } = useTheme();

const formatDuration = (seconds: number) => {
    const s = Math.max(0, Number(seconds || 0));
    const h = Math.floor(s / 3600);
    const m = Math.floor((s % 3600) / 60);
    const sec = s % 60;
    if (h > 0) return `${h}h ${m}m`;
    return `${m}m ${sec}s`;
};

</script>

