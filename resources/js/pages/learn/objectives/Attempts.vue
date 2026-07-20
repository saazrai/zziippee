<script setup lang="ts">
import ProductTypeNav from '@/components/learn/ProductTypeNav.vue';
import { useTheme } from '@/composables/useTheme';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { ArrowPathIcon } from '@heroicons/vue/24/outline';
import { CheckCircleIcon as CheckCircleSolid } from '@heroicons/vue/24/solid';
import { Head, Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

const { isDark } = useTheme();

interface Attempt {
    id: number;
    status: 'in_progress' | 'completed' | 'paused';
    score: number | null;
    correct_answers: number;
    total_questions: number;
    answered_questions: number;
    duration_seconds: number;
    completed_at: string | null;
    created_at: string;
    can_resume: boolean;
}

interface Summary {
    count: number;
    bestScore: number;
    averageScore: number;
    latestScore: number;
    scoreImprovement: number;
    hasPrevious: boolean;
}

const props = defineProps<{
    product: { id: number; name: string; slug: string };
    course: { id: number; name: string; code?: string };
    domain: { id: number; number: number; name: string; slug: string };
    objective: { id: number; number: string; name: string; slug: string };
    attempts: Attempt[];
    summary: Summary;
}>();

function resumeAttempt(assessmentId: number) {
    router.get(route('learn.objectives.test.quiz', [props.product.slug, props.objective.slug, assessmentId]));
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
        <Head :title="`Attempts: ${objective.number} ${objective.name}`" />

        <div :class="['flex flex-col gap-6 lg:flex-row', isDark ? 'text-white' : 'text-gray-900']">
            <ProductTypeNav :product="product" />

            <div class="min-w-0 flex-1 space-y-5">
                <!-- Header -->
                <div :class="['rounded-2xl border p-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                    <div class="mb-3 flex flex-wrap items-center gap-1.5 text-xs">
                        <Link
                            :href="route('learn.objectives.index', product.slug)"
                            :class="['font-medium', isDark ? 'text-gray-400 hover:text-gray-200' : 'text-gray-500 hover:text-gray-700']"
                            >Practice Quizzes</Link
                        >
                        <span :class="isDark ? 'text-gray-600' : 'text-gray-300'">›</span>
                        <Link
                            :href="route('learn.objectives.test.show', [product.slug, objective.slug])"
                            :class="['font-medium', isDark ? 'text-gray-400 hover:text-gray-200' : 'text-gray-500 hover:text-gray-700']"
                            >{{ objective.number }}</Link
                        >
                        <span :class="isDark ? 'text-gray-600' : 'text-gray-300'">›</span>
                        <span :class="isDark ? 'text-gray-300' : 'text-gray-700'">Attempts</span>
                    </div>
                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ objective.number }}: {{ objective.name }}</h1>
                    <p :class="['mt-1 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">{{ domain.name }} · Attempt history</p>
                </div>

                <!-- Summary -->
                <div
                    v-if="summary.hasPrevious"
                    :class="['rounded-2xl border p-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']"
                >
                    <h3 :class="['mb-4 text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">Progress across attempts</h3>
                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                        <div>
                            <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Completed</p>
                            <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ summary.count }}</p>
                        </div>
                        <div>
                            <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Latest Score</p>
                            <p :class="['text-2xl font-bold', scoreColor(summary.latestScore)]">{{ summary.latestScore }}%</p>
                        </div>
                        <div>
                            <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Average Score</p>
                            <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ summary.averageScore }}%</p>
                        </div>
                        <div>
                            <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Best Score</p>
                            <p :class="['text-2xl font-bold', scoreColor(summary.bestScore)]">{{ summary.bestScore }}%</p>
                        </div>
                    </div>
                    <div class="mt-4 flex items-center gap-2">
                        <span
                            :class="[
                                'text-sm font-medium',
                                summary.scoreImprovement >= 0
                                    ? isDark
                                        ? 'text-emerald-400'
                                        : 'text-emerald-600'
                                    : isDark
                                      ? 'text-red-400'
                                      : 'text-red-500',
                            ]"
                        >
                            {{ summary.scoreImprovement >= 0 ? '+' : '' }}{{ summary.scoreImprovement }}%
                        </span>
                        <span :class="['text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">trend across recent attempts</span>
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
                            <span
                                v-if="attempt.status === 'completed'"
                                :class="['shrink-0 rounded-lg px-2.5 py-1 text-sm font-semibold', scoreBgClass(attempt.score ?? 0)]"
                            >
                                {{ attempt.score }}%
                            </span>
                            <span
                                v-else
                                :class="[
                                    'shrink-0 rounded-lg px-2.5 py-1 text-xs font-medium',
                                    isDark ? 'bg-gray-700 text-gray-400' : 'bg-gray-100 text-gray-500',
                                ]"
                            >
                                {{ attempt.status === 'in_progress' ? 'In Progress' : 'Paused' }}
                            </span>

                            <div class="min-w-0 flex-1">
                                <p :class="['text-sm font-medium', isDark ? 'text-gray-200' : 'text-gray-800']">
                                    {{ attempt.answered_questions }}/{{ attempt.total_questions }} answered
                                    <span v-if="attempt.status === 'completed'">· {{ attempt.correct_answers }} correct</span>
                                </p>
                                <p :class="['mt-0.5 text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">
                                    {{ formatDate(attempt.created_at) }}
                                </p>
                            </div>

                            <div class="shrink-0">
                                <Link
                                    v-if="attempt.status === 'completed'"
                                    :href="route('learn.objectives.test.review', [product.slug, objective.slug, attempt.id])"
                                    :class="[
                                        'flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-medium transition-all',
                                        isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-200 text-gray-700 hover:bg-gray-50',
                                    ]"
                                >
                                    <CheckCircleSolid class="h-3.5 w-3.5 text-emerald-500" />
                                    Review
                                </Link>
                                <button
                                    v-else-if="attempt.can_resume"
                                    type="button"
                                    @click="resumeAttempt(attempt.id)"
                                    class="flex items-center gap-1.5 rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-medium text-white transition-all hover:bg-amber-600"
                                >
                                    <ArrowPathIcon class="h-3.5 w-3.5" />
                                    Resume
                                </button>
                            </div>
                        </li>
                    </ul>
                </div>

                <div class="flex justify-center">
                    <Link
                        :href="route('learn.objectives.test.show', [product.slug, objective.slug])"
                        :class="[
                            'rounded-xl px-6 py-3 font-medium transition-colors',
                            isDark
                                ? 'border border-gray-700 bg-gray-800 text-gray-300 hover:bg-gray-700'
                                : 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50',
                        ]"
                    >
                        Back to Objective
                    </Link>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>
