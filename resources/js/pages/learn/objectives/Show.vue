<script setup lang="ts">
import ProductTypeNav from '@/components/learn/ProductTypeNav.vue';
import { useTheme } from '@/composables/useTheme';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { ArrowPathIcon, ChevronRightIcon, PlayIcon } from '@heroicons/vue/24/outline';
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

interface Assessment {
    id: number;
    status: 'in_progress' | 'completed' | 'paused';
    score?: number;
    responses?: Array<{ is_correct: boolean }>;
    total_questions?: number;
}

const props = defineProps<{
    product: { id: number; name: string; slug: string; types: ProductType[] };
    course: { id: number; name: string; code?: string };
    domain: { id: number; number: number; name: string; slug: string };
    objective: { id: number; number: string; name: string; slug: string };
    assessment: Assessment | null;
    totalQuestions: number;
    adaptiveBounds: { min: number; max: number };
    completedAssessments: number;
    bestScore: number;
    topics: Array<{ id: number; name: string; concepts_count: number }>;
}>();

// Quiz actions
function startQuiz() {
    router.post(route('learn.objectives.test.start', [props.product.slug, props.objective.slug]));
}

const progressPct = computed(() => {
    const total = props.assessment?.total_questions ?? props.adaptiveBounds.max;
    if (!props.assessment?.responses || total === 0) return 0;
    return Math.round((props.assessment.responses.length / total) * 100);
});

const correctCount = computed(() => props.assessment?.responses?.filter((r) => r.is_correct).length ?? 0);

function scoreColor(score: number) {
    if (score >= 80) return isDark.value ? 'text-emerald-400' : 'text-emerald-600';
    if (score >= 70) return isDark.value ? 'text-amber-400' : 'text-amber-600';
    return isDark.value ? 'text-red-400' : 'text-red-500';
}
</script>

<template>
    <LearnLayout>
        <Head :title="`${objective.number}: ${objective.name}`" />

        <div :class="['flex flex-col gap-6 lg:flex-row', isDark ? 'text-white' : 'text-gray-900']">
            <!-- Left: Product Type Navigation -->
            <ProductTypeNav :product="product" />

            <!-- Right: Main content -->
            <div class="min-w-0 flex-1 space-y-5">
                <!-- Header card -->
                <div :class="['rounded-2xl border p-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                    <!-- Breadcrumb -->
                    <div class="mb-3 flex flex-wrap items-center gap-1.5 text-xs">
                        <Link
                            :href="route('learn.objectives.index', product.slug)"
                            :class="[
                                'font-medium transition-colors',
                                isDark ? 'text-gray-400 hover:text-gray-200' : 'text-gray-500 hover:text-gray-700',
                            ]"
                        >
                            Practice Quizzes
                        </Link>
                        <ChevronRightIcon :class="['h-3 w-3 shrink-0', isDark ? 'text-gray-600' : 'text-gray-300']" />
                        <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">{{ domain.name }}</span>
                        <ChevronRightIcon :class="['h-3 w-3 shrink-0', isDark ? 'text-gray-600' : 'text-gray-300']" />
                        <span :class="['font-mono font-semibold', isDark ? 'text-indigo-400' : 'text-indigo-500']">{{ objective.number }}</span>
                    </div>

                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
                        {{ objective.name }}
                    </h1>
                    <p :class="['mt-1 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                        {{ domain.name }} · Adaptive · {{ adaptiveBounds.min }}–{{ adaptiveBounds.max }} questions
                    </p>
                </div>

                <!-- Content grid -->
                <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
                    <!-- Left: Overview + status -->
                    <div class="space-y-5 lg:col-span-2">
                        <!-- Stats row -->
                        <div :class="['rounded-2xl border p-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                            <h2 :class="['mb-5 text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">Quiz Overview</h2>
                            <div class="mb-6 grid grid-cols-3 gap-4">
                                <div :class="['rounded-xl p-4 text-center', isDark ? 'bg-indigo-900/30' : 'bg-indigo-50']">
                                    <div :class="['text-2xl font-bold tabular-nums', isDark ? 'text-indigo-400' : 'text-indigo-600']">
                                        {{ adaptiveBounds.min }}–{{ adaptiveBounds.max }}
                                    </div>
                                    <div :class="['mt-1 text-xs font-medium', isDark ? 'text-indigo-400' : 'text-indigo-600']">Questions</div>
                                </div>
                                <component
                                    :is="completedAssessments > 0 ? Link : 'div'"
                                    :href="
                                        completedAssessments > 0 ? route('learn.objectives.test.attempts', [product.slug, objective.slug]) : undefined
                                    "
                                    :class="[
                                        'rounded-xl p-4 text-center',
                                        isDark ? 'bg-gray-700/50' : 'bg-gray-50',
                                        completedAssessments > 0 ? 'transition hover:ring-1' : '',
                                        completedAssessments > 0 ? (isDark ? 'hover:ring-gray-500' : 'hover:ring-gray-300') : '',
                                    ]"
                                    :title="completedAssessments > 0 ? 'View attempt history' : undefined"
                                >
                                    <div :class="['text-3xl font-bold tabular-nums', isDark ? 'text-gray-200' : 'text-gray-700']">
                                        {{ completedAssessments }}
                                    </div>
                                    <div :class="['mt-1 text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Attempts</div>
                                </component>
                                <div
                                    :class="[
                                        'rounded-xl p-4 text-center',
                                        bestScore >= 80
                                            ? isDark
                                                ? 'bg-emerald-900/30'
                                                : 'bg-emerald-50'
                                            : bestScore >= 70
                                              ? isDark
                                                  ? 'bg-amber-900/30'
                                                  : 'bg-amber-50'
                                              : completedAssessments > 0
                                                ? isDark
                                                    ? 'bg-red-900/30'
                                                    : 'bg-red-50'
                                                : isDark
                                                  ? 'bg-gray-700/50'
                                                  : 'bg-gray-50',
                                    ]"
                                >
                                    <div
                                        :class="[
                                            'text-3xl font-bold tabular-nums',
                                            completedAssessments > 0 ? scoreColor(bestScore) : isDark ? 'text-gray-500' : 'text-gray-400',
                                        ]"
                                    >
                                        {{ completedAssessments > 0 ? bestScore + '%' : '—' }}
                                    </div>
                                    <div :class="['mt-1 text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Best Score</div>
                                </div>
                            </div>

                            <ul :class="['space-y-2 text-sm', isDark ? 'text-gray-400' : 'text-gray-600']">
                                <li class="flex items-center gap-2">
                                    <span :class="['h-1.5 w-1.5 shrink-0 rounded-full', isDark ? 'bg-indigo-400' : 'bg-indigo-500']" />
                                    Adaptive — difficulty adjusts to your answers
                                </li>
                                <li class="flex items-center gap-2">
                                    <span :class="['h-1.5 w-1.5 shrink-0 rounded-full', isDark ? 'bg-indigo-400' : 'bg-indigo-500']" />
                                    Stops automatically when proficiency is confirmed ({{ adaptiveBounds.min }}–{{ adaptiveBounds.max }} questions)
                                </li>
                                <li class="flex items-center gap-2">
                                    <span :class="['h-1.5 w-1.5 shrink-0 rounded-full', isDark ? 'bg-indigo-400' : 'bg-indigo-500']" />
                                    Review explanations after each answer
                                </li>
                            </ul>
                        </div>

                        <!-- Topics covered -->
                        <div
                            v-if="topics.length > 0"
                            :class="['rounded-2xl border p-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']"
                        >
                            <h2 :class="['mb-4 text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">What this quiz covers</h2>
                            <ul class="space-y-2.5">
                                <li v-for="topic in topics" :key="topic.id" class="flex items-center justify-between">
                                    <span :class="['text-sm', isDark ? 'text-gray-300' : 'text-gray-700']">{{ topic.name }}</span>
                                    <span :class="['ml-4 shrink-0 text-xs tabular-nums', isDark ? 'text-gray-500' : 'text-gray-400']">
                                        {{ topic.concepts_count }} {{ topic.concepts_count === 1 ? 'concept' : 'concepts' }}
                                    </span>
                                </li>
                            </ul>
                        </div>

                        <!-- Current status card (only when assessment exists) -->
                        <div
                            v-if="assessment"
                            :class="['rounded-2xl border p-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']"
                        >
                            <div class="mb-5 flex items-center justify-between">
                                <h2 :class="['text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">Current Status</h2>
                                <span
                                    :class="[
                                        'rounded-full px-2.5 py-1 text-xs font-semibold',
                                        assessment.status === 'completed'
                                            ? isDark
                                                ? 'bg-emerald-900/40 text-emerald-400'
                                                : 'bg-emerald-50 text-emerald-700'
                                            : assessment.status === 'in_progress'
                                              ? isDark
                                                  ? 'bg-amber-900/40 text-amber-400'
                                                  : 'bg-amber-50 text-amber-700'
                                              : isDark
                                                ? 'bg-gray-700 text-gray-400'
                                                : 'bg-gray-100 text-gray-600',
                                    ]"
                                >
                                    {{
                                        assessment.status === 'completed'
                                            ? 'Completed'
                                            : assessment.status === 'in_progress'
                                              ? 'In Progress'
                                              : 'Paused'
                                    }}
                                </span>
                            </div>

                            <!-- Completed state -->
                            <template v-if="assessment.status === 'completed'">
                                <div :class="['space-y-3 text-sm', isDark ? 'divide-gray-700' : '']">
                                    <div class="flex items-center justify-between">
                                        <span :class="isDark ? 'text-gray-400' : 'text-gray-600'">Score</span>
                                        <span :class="['text-lg font-bold tabular-nums', scoreColor(bestScore)]">{{ bestScore }}%</span>
                                    </div>
                                    <div :class="['h-px', isDark ? 'bg-gray-700' : 'bg-gray-100']" />
                                    <div class="flex items-center justify-between">
                                        <span :class="isDark ? 'text-gray-400' : 'text-gray-600'">Answered</span>
                                        <span :class="['font-medium', isDark ? 'text-gray-200' : 'text-gray-800']">
                                            {{ assessment.responses?.length ?? 0 }} / {{ assessment.total_questions ?? adaptiveBounds.max }}
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between">
                                        <span :class="isDark ? 'text-gray-400' : 'text-gray-600'">Correct</span>
                                        <span :class="['font-medium', isDark ? 'text-emerald-400' : 'text-emerald-600']">{{ correctCount }}</span>
                                    </div>
                                </div>
                            </template>

                            <!-- In-progress state -->
                            <template v-else-if="assessment.status === 'in_progress'">
                                <div class="space-y-3">
                                    <div class="flex items-center justify-between text-sm">
                                        <span :class="isDark ? 'text-gray-400' : 'text-gray-600'">Progress</span>
                                        <span :class="['font-medium', isDark ? 'text-gray-200' : 'text-gray-800']">
                                            {{ assessment.responses?.length ?? 0 }} / {{ assessment.total_questions ?? adaptiveBounds.max }} questions
                                        </span>
                                    </div>
                                    <div :class="['h-2 overflow-hidden rounded-full', isDark ? 'bg-gray-700' : 'bg-gray-200']">
                                        <div
                                            class="h-full rounded-full bg-indigo-500 transition-all duration-500"
                                            :style="{ width: progressPct + '%' }"
                                        />
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Right: Action panel -->
                    <div class="space-y-5">
                        <div :class="['rounded-2xl border p-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                            <h3 :class="['mb-4 text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">Take Quiz</h3>

                            <!-- No assessment yet -->
                            <template v-if="!assessment">
                                <p :class="['mb-4 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">Ready to test your knowledge?</p>
                                <form @submit.prevent="startQuiz">
                                    <button
                                        type="submit"
                                        :disabled="totalQuestions === 0"
                                        :class="[
                                            'inline-flex w-full items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors',
                                            totalQuestions === 0
                                                ? isDark
                                                    ? 'cursor-not-allowed bg-gray-700 text-gray-500'
                                                    : 'cursor-not-allowed bg-gray-100 text-gray-400'
                                                : isDark
                                                  ? 'bg-indigo-600 text-white hover:bg-indigo-500'
                                                  : 'bg-indigo-600 text-white hover:bg-indigo-700',
                                        ]"
                                    >
                                        <PlayIcon class="h-4 w-4" />
                                        {{ totalQuestions === 0 ? 'No Questions Available' : 'Start Quiz' }}
                                    </button>
                                </form>
                            </template>

                            <!-- In progress -->
                            <template v-else-if="assessment.status === 'in_progress'">
                                <p :class="['mb-4 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">You have a quiz in progress.</p>
                                <Link
                                    :href="route('learn.objectives.test.quiz', [product.slug, objective.slug, assessment.id])"
                                    :class="[
                                        'inline-flex w-full items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors',
                                        isDark ? 'bg-amber-600 text-white hover:bg-amber-500' : 'bg-amber-500 text-white hover:bg-amber-600',
                                    ]"
                                >
                                    Continue Quiz
                                </Link>
                            </template>

                            <!-- Completed -->
                            <template v-else>
                                <p :class="['mb-4 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">Quiz completed. Review or try again.</p>
                                <div class="space-y-2.5">
                                    <Link
                                        :href="route('learn.objectives.test.review', [product.slug, objective.slug, assessment.id])"
                                        :class="[
                                            'inline-flex w-full items-center justify-center gap-2 rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors',
                                            isDark ? 'bg-indigo-600 text-white hover:bg-indigo-500' : 'bg-indigo-600 text-white hover:bg-indigo-700',
                                        ]"
                                    >
                                        <CheckCircleSolid class="h-4 w-4" />
                                        Review Results
                                    </Link>
                                    <form @submit.prevent="startQuiz">
                                        <button
                                            type="submit"
                                            :class="[
                                                'inline-flex w-full items-center justify-center gap-2 rounded-lg border px-4 py-2.5 text-sm font-semibold transition-colors',
                                                isDark
                                                    ? 'border-gray-600 text-gray-300 hover:bg-gray-700'
                                                    : 'border-gray-200 text-gray-700 hover:bg-gray-50',
                                            ]"
                                        >
                                            <ArrowPathIcon class="h-4 w-4" />
                                            Retake Quiz
                                        </button>
                                    </form>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>
