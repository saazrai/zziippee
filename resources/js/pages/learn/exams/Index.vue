<script setup lang="ts">
import ProductTypeNav from '@/components/learn/ProductTypeNav.vue';
import { useTheme } from '@/composables/useTheme';
import LearnLayout from '@/layouts/LearnLayout.vue';
import {
    ArrowPathIcon,
    BeakerIcon,
    CheckCircleIcon,
    ClockIcon,
    ExclamationTriangleIcon,
    InformationCircleIcon,
    PlayIcon,
} from '@heroicons/vue/24/outline';
import { CheckCircleIcon as CheckCircleSolid } from '@heroicons/vue/24/solid';
import { Head, Link, router } from '@inertiajs/vue3';
import { computed } from 'vue';
import { route } from 'ziggy-js';

const { isDark } = useTheme();

interface ProductType {
    id: number;
    name: string;
    slug: string;
    route: string | null;
}

interface ExamSettings {
    id: number;
    examType: { name: string } | null;
    description: string | null;
    questionCount: number;
    duration: number;
    durationForHumans: string;
    passingScore: number;
    maxAttempts: number;
    attemptCount: number;
    hasUnlimitedAttempts: boolean;
    cooldownEndsAt: string | null;
    canTakeExam: boolean;
    hasInProgressAttempt: boolean;
    inProgressAssessmentId: number | null;
    randomizeQuestions: boolean;
    randomizeAnswers: boolean;
    showResults: boolean;
    showCorrectAnswers: boolean;
    allowReview: boolean;
    cooldownMinutes: number;
    policy: { allow_skip?: boolean; allow_backtrack?: boolean };
}

interface UserExam {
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
    product: { id: number; name: string; slug: string; types: ProductType[] };
    course: { id: number; name: string; code?: string };
    examSettings: ExamSettings | null;
    historicalSummary: HistoricalSummary | null;
    userExams: UserExam[];
}>();

// ── Exam actions ──────────────────────────────────────────────────────────────
function startExam() {
    if (!props.examSettings?.canTakeExam) return;
    router.post(route('learn.exams.start', [props.product.slug, props.examSettings.id]));
}

function resumeExam(assessmentId: number) {
    router.post(route('learn.exams.resume', [props.product.slug, assessmentId]));
}

// ── Cooldown timer ────────────────────────────────────────────────────────────
const timeUntilCooldownEnds = computed(() => {
    if (!props.examSettings?.cooldownEndsAt) return '';
    const diff = new Date(props.examSettings.cooldownEndsAt).getTime() - Date.now();
    if (diff <= 0) return '';
    const hours = Math.floor(diff / 3_600_000);
    const minutes = Math.floor((diff % 3_600_000) / 60_000);
    return hours > 0 ? `${hours}h ${minutes}m` : `${minutes} minute${minutes !== 1 ? 's' : ''}`;
});

const examPolicy = computed(() => ({
    allow_skip: false,
    allow_backtrack: false,
    ...(props.examSettings?.policy ?? {}),
}));

// ── Formatting helpers ────────────────────────────────────────────────────────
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
        <Head title="Practice Exams" />

        <div :class="['flex flex-col gap-6 lg:flex-row', isDark ? 'text-white' : 'text-gray-900']">
            <!-- Left: Product Type Navigation -->
            <ProductTypeNav :product="product" />

            <!-- Right: Main content -->
            <div class="min-w-0 flex-1 space-y-4">
                <!-- Header -->
                <div :class="['rounded-2xl border p-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p :class="['mb-1 text-xs font-semibold tracking-wide uppercase', isDark ? 'text-indigo-400' : 'text-indigo-500']">
                                {{ course.code }}
                            </p>
                            <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Practice Exams</h1>
                            <p :class="['mt-1 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                                Test your knowledge with full-length timed practice exams
                            </p>
                        </div>
                        <BeakerIcon :class="['mt-1 h-8 w-8 shrink-0', isDark ? 'text-indigo-400' : 'text-indigo-500']" />
                    </div>
                </div>

                <!-- No exam available -->
                <div
                    v-if="!examSettings"
                    :class="['rounded-2xl border p-12 text-center', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']"
                >
                    <BeakerIcon :class="['mx-auto mb-3 h-12 w-12', isDark ? 'text-gray-600' : 'text-gray-300']" />
                    <p :class="['text-sm font-medium', isDark ? 'text-gray-300' : 'text-gray-600']">No exams available yet</p>
                    <p :class="['mt-1 text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">
                        Practice exams will be available soon for this product.
                    </p>
                </div>

                <!-- Exam info + action -->
                <div v-else :class="['rounded-2xl border', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                    <div :class="['border-b px-6 py-4', isDark ? 'border-gray-700' : 'border-gray-100']">
                        <h2 :class="['text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">
                            {{ examSettings.examType?.name || 'Practice Exam' }}
                        </h2>
                        <p v-if="examSettings.description" :class="['mt-0.5 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                            {{ examSettings.description }}
                        </p>
                    </div>

                    <div class="grid grid-cols-1 gap-8 p-6 lg:grid-cols-2">
                        <!-- Left: stats + action -->
                        <div class="space-y-6">
                            <!-- Stat tiles -->
                            <div class="grid grid-cols-2 gap-3">
                                <div :class="['rounded-xl border p-4', isDark ? 'border-gray-700 bg-gray-900/50' : 'border-gray-100 bg-gray-50']">
                                    <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Questions</p>
                                    <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ examSettings.questionCount }}</p>
                                </div>
                                <div :class="['rounded-xl border p-4', isDark ? 'border-gray-700 bg-gray-900/50' : 'border-gray-100 bg-gray-50']">
                                    <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Duration</p>
                                    <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
                                        {{ examSettings.durationForHumans || examSettings.duration + 'm' }}
                                    </p>
                                </div>
                                <div :class="['rounded-xl border p-4', isDark ? 'border-gray-700 bg-gray-900/50' : 'border-gray-100 bg-gray-50']">
                                    <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Passing score</p>
                                    <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ examSettings.passingScore }}%</p>
                                </div>
                                <div :class="['rounded-xl border p-4', isDark ? 'border-gray-700 bg-gray-900/50' : 'border-gray-100 bg-gray-50']">
                                    <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Attempts</p>
                                    <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
                                        {{ examSettings.hasUnlimitedAttempts ? '∞' : `${examSettings.attemptCount} / ${examSettings.maxAttempts}` }}
                                    </p>
                                </div>
                            </div>

                            <!-- Warnings -->
                            <div
                                v-if="examSettings.cooldownEndsAt && !examSettings.canTakeExam"
                                :class="[
                                    'flex gap-2.5 rounded-xl border p-4',
                                    isDark ? 'border-amber-700/50 bg-amber-900/20' : 'border-amber-200 bg-amber-50',
                                ]"
                            >
                                <ClockIcon :class="['mt-0.5 h-5 w-5 shrink-0', isDark ? 'text-amber-400' : 'text-amber-500']" />
                                <p :class="['text-sm', isDark ? 'text-amber-300' : 'text-amber-800']">
                                    Wait {{ timeUntilCooldownEnds }} before taking another exam.
                                </p>
                            </div>
                            <div
                                v-else-if="!examSettings.hasUnlimitedAttempts && examSettings.attemptCount >= examSettings.maxAttempts"
                                :class="[
                                    'flex gap-2.5 rounded-xl border p-4',
                                    isDark ? 'border-red-700/50 bg-red-900/20' : 'border-red-200 bg-red-50',
                                ]"
                            >
                                <ExclamationTriangleIcon :class="['mt-0.5 h-5 w-5 shrink-0', isDark ? 'text-red-400' : 'text-red-500']" />
                                <p :class="['text-sm', isDark ? 'text-red-300' : 'text-red-700']">
                                    You have used all {{ examSettings.maxAttempts }} attempts for this exam.
                                </p>
                            </div>

                            <!-- Action button -->
                            <button
                                @click="startExam"
                                :disabled="!examSettings.canTakeExam"
                                :class="[
                                    'flex w-full items-center justify-center gap-2 rounded-xl px-6 py-3 text-sm font-semibold transition-all',
                                    examSettings.canTakeExam
                                        ? examSettings.hasInProgressAttempt
                                            ? 'bg-amber-500 text-white hover:bg-amber-600'
                                            : 'bg-indigo-600 text-white hover:bg-indigo-700'
                                        : isDark
                                          ? 'cursor-not-allowed bg-gray-700 text-gray-500'
                                          : 'cursor-not-allowed bg-gray-100 text-gray-400',
                                ]"
                            >
                                <component :is="examSettings.hasInProgressAttempt ? ArrowPathIcon : PlayIcon" class="h-4 w-4" />
                                {{
                                    examSettings.canTakeExam ? (examSettings.hasInProgressAttempt ? 'Resume Exam' : 'Start Exam') : 'Exam Unavailable'
                                }}
                            </button>
                        </div>

                        <!-- Right: guidelines -->
                        <div>
                            <h3 :class="['mb-3 text-sm font-semibold', isDark ? 'text-gray-300' : 'text-gray-700']">Exam guidelines</h3>
                            <ul class="space-y-2.5">
                                <li
                                    v-for="(item, i) in [
                                        examPolicy.allow_skip ? 'Skipping unanswered questions is allowed' : 'All questions must be answered',
                                        examPolicy.allow_backtrack
                                            ? 'You can navigate back between questions'
                                            : 'Questions are answered sequentially',
                                        'All questions are multiple choice with one correct answer',
                                        examSettings.randomizeQuestions ? 'Questions are presented in random order' : null,
                                        examSettings.randomizeAnswers ? 'Answer choices are shuffled for each question' : null,
                                        'You can flag questions for review and return to them later',
                                        'The exam timer continues even if you close the browser',
                                        examSettings.showResults ? 'Results are shown immediately after completion' : null,
                                        examSettings.showCorrectAnswers ? 'Correct answers and explanations provided after exam' : null,
                                        examSettings.allowReview ? 'You can review your answers after submission' : null,
                                        examSettings.cooldownMinutes > 0 ? `${examSettings.cooldownMinutes} minute wait between attempts` : null,
                                    ].filter(Boolean)"
                                    :key="i"
                                    class="flex items-start gap-2.5"
                                >
                                    <CheckCircleIcon :class="['mt-0.5 h-4 w-4 shrink-0', isDark ? 'text-emerald-500' : 'text-emerald-500']" />
                                    <span :class="['text-sm', isDark ? 'text-gray-300' : 'text-gray-600']">{{ item }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Historical summary -->
                <div
                    v-if="historicalSummary?.hasPrevious"
                    :class="['rounded-2xl border', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']"
                >
                    <div :class="['flex items-center justify-between border-b px-6 py-4', isDark ? 'border-gray-700' : 'border-gray-100']">
                        <h3 :class="['text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">Progress across attempts</h3>
                        <span
                            :class="[
                                'rounded-full px-2 py-1 text-xs font-medium',
                                isDark ? 'bg-indigo-900/40 text-indigo-300' : 'bg-indigo-50 text-indigo-700',
                            ]"
                        >
                            {{ historicalSummary.attempts }} completed
                        </span>
                    </div>
                    <div class="space-y-4 p-6">
                        <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                            <div :class="['rounded-xl border p-4', isDark ? 'border-gray-700 bg-gray-900/50' : 'border-gray-100 bg-gray-50']">
                                <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Latest score</p>
                                <p :class="['text-2xl font-bold', scoreColor(historicalSummary.latestScore)]">{{ historicalSummary.latestScore }}%</p>
                            </div>
                            <div :class="['rounded-xl border p-4', isDark ? 'border-gray-700 bg-gray-900/50' : 'border-gray-100 bg-gray-50']">
                                <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Average score</p>
                                <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ historicalSummary.averageScore }}%</p>
                            </div>
                            <div :class="['rounded-xl border p-4', isDark ? 'border-gray-700 bg-gray-900/50' : 'border-gray-100 bg-gray-50']">
                                <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Best score</p>
                                <p :class="['text-2xl font-bold', scoreColor(historicalSummary.bestScore)]">{{ historicalSummary.bestScore }}%</p>
                            </div>
                            <div :class="['rounded-xl border p-4', isDark ? 'border-gray-700 bg-gray-900/50' : 'border-gray-100 bg-gray-50']">
                                <p :class="['mb-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Trend</p>
                                <p
                                    class="text-2xl font-bold"
                                    :class="
                                        historicalSummary.scoreImprovement >= 0
                                            ? isDark
                                                ? 'text-emerald-400'
                                                : 'text-emerald-600'
                                            : isDark
                                              ? 'text-red-400'
                                              : 'text-red-500'
                                    "
                                >
                                    {{ historicalSummary.scoreImprovement >= 0 ? '+' : '' }}{{ historicalSummary.scoreImprovement }}%
                                </p>
                            </div>
                        </div>

                        <div
                            v-if="historicalSummary.recommendations?.length"
                            :class="['rounded-xl border p-4', isDark ? 'border-amber-800/50 bg-amber-900/20' : 'border-amber-200 bg-amber-50']"
                        >
                            <div class="mb-2 flex items-center gap-2">
                                <InformationCircleIcon :class="['h-4 w-4', isDark ? 'text-amber-400' : 'text-amber-600']" />
                                <h4 :class="['text-sm font-semibold', isDark ? 'text-amber-300' : 'text-amber-800']">Actionable next steps</h4>
                            </div>
                            <ul :class="['space-y-1', isDark ? 'text-amber-200' : 'text-amber-900']">
                                <li v-for="(tip, idx) in historicalSummary.recommendations" :key="idx" class="flex items-start gap-2 text-sm">
                                    <span class="mt-1.5 h-1 w-1 shrink-0 rounded-full bg-current" />
                                    {{ tip }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Previous attempts -->
                <div v-if="userExams?.length" :class="['rounded-2xl border', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                    <div :class="['flex items-center justify-between border-b px-6 py-4', isDark ? 'border-gray-700' : 'border-gray-100']">
                        <h3 :class="['text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">Previous attempts</h3>
                        <Link
                            :href="route('learn.exams.attempts', product.slug)"
                            :class="['text-xs font-medium hover:underline', isDark ? 'text-indigo-400' : 'text-indigo-600']"
                        >
                            View all attempts
                        </Link>
                    </div>
                    <ul class="divide-y" :class="isDark ? 'divide-gray-700' : 'divide-gray-100'">
                        <li
                            v-for="exam in userExams"
                            :key="exam.id"
                            :class="['flex items-center gap-4 px-6 py-4', isDark ? 'hover:bg-gray-750' : 'hover:bg-gray-50']"
                        >
                            <!-- Score badge -->
                            <span :class="['shrink-0 rounded-lg px-2.5 py-1 text-sm font-semibold', scoreBgClass(exam.score)]">
                                {{ exam.score }}%
                            </span>

                            <!-- Details -->
                            <div class="min-w-0 flex-1">
                                <p :class="['text-sm font-medium', isDark ? 'text-gray-200' : 'text-gray-800']">
                                    {{ exam.correct_answers }}/{{ exam.total_questions }} correct
                                </p>
                                <p :class="['mt-0.5 text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">
                                    {{ formatDate(exam.created_at) }} · {{ formatDuration(exam.duration) }}
                                </p>
                            </div>

                            <!-- Status / action -->
                            <div class="shrink-0">
                                <Link
                                    v-if="exam.status === 'completed'"
                                    :href="route('learn.exams.results', [product.slug, exam.id])"
                                    :class="[
                                        'flex items-center gap-1.5 rounded-lg border px-3 py-1.5 text-xs font-medium transition-all',
                                        isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-200 text-gray-700 hover:bg-gray-50',
                                    ]"
                                >
                                    <CheckCircleSolid class="h-3.5 w-3.5 text-emerald-500" />
                                    View Results
                                </Link>
                                <button
                                    v-else-if="exam.can_resume"
                                    @click="resumeExam(exam.id)"
                                    class="flex items-center gap-1.5 rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-medium text-white transition-all hover:bg-amber-600"
                                >
                                    <ArrowPathIcon class="h-3.5 w-3.5" />
                                    Resume
                                </button>
                                <span
                                    v-else
                                    :class="['rounded-lg px-2.5 py-1 text-xs', isDark ? 'bg-gray-700 text-gray-500' : 'bg-gray-100 text-gray-400']"
                                >
                                    {{ exam.status }}
                                </span>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>
