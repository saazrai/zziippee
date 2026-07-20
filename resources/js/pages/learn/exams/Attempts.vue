<script setup lang="ts">
import ProductTypeNav from '@/components/learn/ProductTypeNav.vue';
import { useTheme } from '@/composables/useTheme';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { ArrowPathIcon, InformationCircleIcon } from '@heroicons/vue/24/outline';
import { CheckCircleIcon as CheckCircleSolid } from '@heroicons/vue/24/solid';
import { Head, Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const { isDark } = useTheme();

interface Attempt {
    id: number;
    status: string;
    score: number;
    correct_answers: number;
    total_questions: number;
    duration: number;
    created_at: string;
    can_resume: boolean;
}

interface HistoricalSummary {
    hasPrevious: boolean;
    attempts: number;
    latestScore: number;
    averageScore: number;
    bestScore: number;
    scoreImprovement: number;
    recommendations: string[];
}

const props = defineProps<{
    product: { id: number; name: string; slug: string };
    course: { id: number; name: string; code?: string };
    historicalSummary: HistoricalSummary | null;
    attempts: Attempt[];
}>();

function resumeExam(assessmentId: number) {
    router.post(route('learn.exams.resume', [props.product.slug, assessmentId]));
}

function formatDate(iso: string) {
    return new Date(iso).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
}

function formatDuration(seconds: number) {
    const h = Math.floor(seconds / 3600);
    const m = Math.floor((seconds % 3600) / 60);
    const s = seconds % 60;
    return h > 0 ? `${h}h ${m}m` : `${m}m ${s}s`;
}

function scoreColor(score: number) {
    if (score >= 80) return isDark.value ? 'text-emerald-400' : 'text-emerald-600';
    if (score >= 70) return isDark.value ? 'text-amber-400' : 'text-amber-600';
    return isDark.value ? 'text-red-400' : 'text-red-500';
}

function scoreBgClass(score: number) {
    if (score >= 80)
        return isDark.value
            ? 'bg-emerald-900/30 text-emerald-300 border border-emerald-700'
            : 'bg-emerald-50 text-emerald-700 border border-emerald-200';
    if (score >= 70)
        return isDark.value ? 'bg-amber-900/30 text-amber-300 border border-amber-700' : 'bg-amber-50 text-amber-700 border border-amber-200';
    return isDark.value ? 'bg-red-900/30 text-red-300 border border-red-700' : 'bg-red-50 text-red-700 border border-red-200';
}
</script>

<template>
    <LearnLayout>
        <Head title="Exam Attempts" />

        <div :class="['flex flex-col gap-6 lg:flex-row', isDark ? 'text-white' : 'text-gray-900']">
            <ProductTypeNav :product="product" />

            <div class="min-w-0 flex-1 space-y-5">
                <!-- Header -->
                <div :class="['rounded-2xl border p-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                    <div class="mb-3 flex flex-wrap items-center gap-1.5 text-xs">
                        <Link
                            :href="route('learn.exams.index', product.slug)"
                            :class="['font-medium', isDark ? 'text-gray-400 hover:text-gray-200' : 'text-gray-500 hover:text-gray-700']"
                            >Exams</Link
                        >
                        <span :class="isDark ? 'text-gray-600' : 'text-gray-300'">›</span>
                        <span :class="isDark ? 'text-gray-300' : 'text-gray-700'">Attempts</span>
                    </div>
                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ course.name }}</h1>
                    <p :class="['mt-1 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">Full exam attempt history</p>
                </div>

                <!-- Summary -->
                <div
                    v-if="historicalSummary?.hasPrevious"
                    :class="['rounded-2xl border p-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']"
                >
                    <div class="mb-4 flex items-center justify-between">
                        <h3 :class="['text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">Progress across attempts</h3>
                        <span :class="['text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">{{ historicalSummary.attempts }} completed</span>
                    </div>
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                        <div>
                            <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Latest Score</p>
                            <p :class="['text-2xl font-bold', scoreColor(historicalSummary.latestScore)]">{{ historicalSummary.latestScore }}%</p>
                        </div>
                        <div>
                            <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Average Score</p>
                            <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ historicalSummary.averageScore }}%</p>
                        </div>
                        <div>
                            <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Best Score</p>
                            <p :class="['text-2xl font-bold', scoreColor(historicalSummary.bestScore)]">{{ historicalSummary.bestScore }}%</p>
                        </div>
                        <div>
                            <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Trend</p>
                            <p
                                :class="[
                                    'text-2xl font-bold',
                                    historicalSummary.scoreImprovement >= 0
                                        ? isDark
                                            ? 'text-emerald-400'
                                            : 'text-emerald-600'
                                        : isDark
                                          ? 'text-red-400'
                                          : 'text-red-500',
                                ]"
                            >
                                {{ historicalSummary.scoreImprovement >= 0 ? '+' : '' }}{{ historicalSummary.scoreImprovement }}%
                            </p>
                        </div>
                    </div>

                    <div
                        v-if="historicalSummary.recommendations?.length"
                        class="mt-5 space-y-2 border-t pt-5"
                        :class="isDark ? 'border-gray-700' : 'border-gray-100'"
                    >
                        <p :class="['text-xs font-semibold tracking-wide uppercase', isDark ? 'text-gray-400' : 'text-gray-500']">Recommendations</p>
                        <ul class="space-y-1.5">
                            <li v-for="(tip, idx) in historicalSummary.recommendations" :key="idx" class="flex items-start gap-2 text-sm">
                                <InformationCircleIcon :class="['mt-0.5 h-4 w-4 shrink-0', isDark ? 'text-indigo-400' : 'text-indigo-500']" />
                                <span :class="isDark ? 'text-gray-300' : 'text-gray-700'">{{ tip }}</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Attempt list -->
                <div :class="['rounded-2xl border', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                    <div :class="['border-b px-6 py-4', isDark ? 'border-gray-700' : 'border-gray-100']">
                        <h3 :class="['text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">All attempts</h3>
                    </div>

                    <p v-if="attempts.length === 0" :class="['px-6 py-8 text-center text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                        No attempts yet.
                    </p>

                    <ul v-else class="divide-y" :class="isDark ? 'divide-gray-700' : 'divide-gray-100'">
                        <li
                            v-for="attempt in attempts"
                            :key="attempt.id"
                            :class="['flex items-center gap-4 px-6 py-4', isDark ? 'hover:bg-gray-750' : 'hover:bg-gray-50']"
                        >
                            <span :class="['shrink-0 rounded-lg px-2.5 py-1 text-sm font-semibold', scoreBgClass(attempt.score)]">
                                {{ attempt.score }}%
                            </span>

                            <div class="min-w-0 flex-1">
                                <p :class="['text-sm font-medium', isDark ? 'text-gray-200' : 'text-gray-800']">
                                    {{ attempt.correct_answers }}/{{ attempt.total_questions }} correct
                                </p>
                                <p :class="['mt-0.5 text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">
                                    {{ formatDate(attempt.created_at) }} · {{ formatDuration(attempt.duration) }}
                                </p>
                            </div>

                            <div class="shrink-0">
                                <Link
                                    v-if="attempt.status === 'completed'"
                                    :href="route('learn.exams.results', [product.slug, attempt.id])"
                                    :class="[
                                        'flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-medium transition-all',
                                        isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-200 text-gray-700 hover:bg-gray-50',
                                    ]"
                                >
                                    <CheckCircleSolid class="h-3.5 w-3.5 text-emerald-500" />
                                    View Results
                                </Link>
                                <button
                                    v-else-if="attempt.can_resume"
                                    type="button"
                                    @click="resumeExam(attempt.id)"
                                    class="flex items-center gap-1.5 rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-medium text-white transition-all hover:bg-amber-600"
                                >
                                    <ArrowPathIcon class="h-3.5 w-3.5" />
                                    Resume
                                </button>
                                <span
                                    v-else
                                    :class="['rounded-lg px-2.5 py-1 text-xs', isDark ? 'bg-gray-700 text-gray-500' : 'bg-gray-100 text-gray-400']"
                                >
                                    {{ attempt.status }}
                                </span>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="flex justify-center">
                    <Link
                        :href="route('learn.exams.index', product.slug)"
                        :class="[
                            'rounded-xl px-6 py-3 font-medium transition-colors',
                            isDark
                                ? 'border border-gray-700 bg-gray-800 text-gray-300 hover:bg-gray-700'
                                : 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50',
                        ]"
                    >
                        Back to Exams
                    </Link>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>
