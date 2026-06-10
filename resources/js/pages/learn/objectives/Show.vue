<script setup lang="ts">
import { computed } from 'vue'
import { Head, Link, router, usePage } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import LearnLayout from '@/layouts/LearnLayout.vue'
import { useTheme } from '@/composables/useTheme'
import {
    BookOpenIcon,
    DocumentTextIcon,
    PlayCircleIcon,
    AcademicCapIcon,
    ClipboardDocumentListIcon,
    BeakerIcon,
    RectangleGroupIcon,
    SparklesIcon,
    ChevronRightIcon,
    PlayIcon,
    ArrowPathIcon,
} from '@heroicons/vue/24/outline'
import { CheckCircleIcon as CheckCircleSolid } from '@heroicons/vue/24/solid'

const { isDark } = useTheme()
const page = usePage()

interface ProductType {
    id: number
    name: string
    slug: string
    route: string | null
}

interface Assessment {
    id: number
    status: 'in_progress' | 'completed' | 'paused'
    score?: number
    responses?: Array<{ is_correct: boolean }>
    total_questions?: number
}

const props = defineProps<{
    product: { id: number; name: string; slug: string; types: ProductType[] }
    course: { id: number; name: string; code?: string }
    domain: { id: number; number: number; name: string; slug: string }
    objective: { id: number; number: string; name: string; slug: string }
    assessment: Assessment | null
    totalQuestions: number
    completedAssessments: number
    bestScore: number
}>()

// Sidebar
const typeIconMap: Record<string, any> = {
    'study-notes':    DocumentTextIcon,
    'lesson':         BookOpenIcon,
    'practice-quiz':  ClipboardDocumentListIcon,
    'exam':           BeakerIcon,
    'flashcards':     AcademicCapIcon,
    'videos':         PlayCircleIcon,
    'resources':      RectangleGroupIcon,
    'activities':     SparklesIcon,
}

function iconForType(slug: string) {
    return typeIconMap[slug] ?? RectangleGroupIcon
}

function isActiveType(productType: ProductType): boolean {
    if (!productType.route) return false
    const currentPath = ((page.url as string) || '').split('?')[0]
    try {
        const generated = route(productType.route, props.product.slug)
        const url = new URL(generated)
        return currentPath === url.pathname || currentPath.startsWith(url.pathname + '/')
    } catch {
        return false
    }
}

// Quiz actions
function startQuiz() {
    router.post(route('learn.objectives.test.start', [props.product.slug, props.objective.slug]))
}

const progressPct = computed(() => {
    if (!props.assessment?.responses || props.totalQuestions === 0) return 0
    return Math.round((props.assessment.responses.length / props.totalQuestions) * 100)
})

const correctCount = computed(() =>
    props.assessment?.responses?.filter(r => r.is_correct).length ?? 0
)

function scoreColor(score: number) {
    if (score >= 80) return isDark.value ? 'text-emerald-400' : 'text-emerald-600'
    if (score >= 70) return isDark.value ? 'text-amber-400' : 'text-amber-600'
    return isDark.value ? 'text-red-400' : 'text-red-500'
}
</script>

<template>
    <LearnLayout>
        <Head :title="`${objective.number}: ${objective.name}`" />

        <div :class="['flex gap-6', isDark ? 'text-white' : 'text-gray-900']">

            <!-- Left: Product Type Navigation -->
            <aside
                :class="[
                    'hidden lg:flex flex-col w-56 shrink-0 rounded-2xl border p-3 self-start sticky top-6',
                    isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
                ]"
            >
                <p :class="['px-2 mb-2 text-[11px] font-semibold uppercase tracking-wide', isDark ? 'text-gray-500' : 'text-gray-400']">
                    Study modes
                </p>
                <nav class="space-y-0.5">
                    <template v-for="t in product.types" :key="t.id">
                        <Link
                            v-if="t.route"
                            :href="route(t.route, product.slug)"
                            :class="[
                                'flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-sm font-medium transition-all',
                                isActiveType(t)
                                    ? (isDark
                                        ? 'bg-indigo-600/20 text-indigo-300 border border-indigo-500/40'
                                        : 'bg-indigo-50 text-indigo-700 border border-indigo-200')
                                    : (isDark
                                        ? 'text-gray-300 hover:bg-gray-700/60 border border-transparent'
                                        : 'text-gray-700 hover:bg-gray-100 border border-transparent'),
                            ]"
                        >
                            <component
                                :is="iconForType(t.slug)"
                                class="w-4 h-4 shrink-0"
                                :class="isActiveType(t) ? (isDark ? 'text-indigo-400' : 'text-indigo-500') : (isDark ? 'text-gray-400' : 'text-gray-500')"
                            />
                            {{ t.name }}
                        </Link>
                        <div
                            v-else
                            :class="[
                                'flex items-center gap-2.5 px-2.5 py-2 rounded-lg text-sm border border-transparent opacity-50 cursor-not-allowed select-none',
                                isDark ? 'text-gray-500' : 'text-gray-400',
                            ]"
                        >
                            <component :is="iconForType(t.slug)" class="w-4 h-4 shrink-0" />
                            <span class="flex-1">{{ t.name }}</span>
                            <span :class="['text-[10px] font-medium px-1.5 py-0.5 rounded', isDark ? 'bg-gray-700 text-gray-500' : 'bg-gray-100 text-gray-400']">
                                Soon
                            </span>
                        </div>
                    </template>
                </nav>
            </aside>

            <!-- Mobile: Horizontal type strip -->
            <div
                :class="[
                    'lg:hidden w-full rounded-xl border p-2',
                    isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
                ]"
            >
                <div class="flex gap-2 overflow-x-auto pb-1 scrollbar-none">
                    <template v-for="t in product.types" :key="t.id">
                        <Link
                            v-if="t.route"
                            :href="route(t.route, product.slug)"
                            :class="[
                                'flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap shrink-0 transition-all',
                                isActiveType(t)
                                    ? 'bg-indigo-600 text-white'
                                    : (isDark ? 'bg-gray-700 text-gray-300' : 'bg-gray-100 text-gray-700'),
                            ]"
                        >
                            <component :is="iconForType(t.slug)" class="w-3.5 h-3.5 shrink-0" />
                            {{ t.name }}
                        </Link>
                        <span
                            v-else
                            :class="['flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium whitespace-nowrap shrink-0 opacity-40 cursor-not-allowed', isDark ? 'bg-gray-700 text-gray-400' : 'bg-gray-100 text-gray-500']"
                        >
                            <component :is="iconForType(t.slug)" class="w-3.5 h-3.5 shrink-0" />
                            {{ t.name }}
                        </span>
                    </template>
                </div>
            </div>

            <!-- Right: Main content -->
            <div class="flex-1 min-w-0 space-y-5">

                <!-- Header card -->
                <div
                    :class="[
                        'rounded-2xl border p-6',
                        isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
                    ]"
                >
                    <!-- Breadcrumb -->
                    <div class="flex items-center gap-1.5 text-xs mb-3 flex-wrap">
                        <Link
                            :href="route('learn.objectives.index', product.slug)"
                            :class="['font-medium transition-colors', isDark ? 'text-gray-400 hover:text-gray-200' : 'text-gray-500 hover:text-gray-700']"
                        >
                            Practice Quizzes
                        </Link>
                        <ChevronRightIcon :class="['w-3 h-3 shrink-0', isDark ? 'text-gray-600' : 'text-gray-300']" />
                        <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">{{ domain.name }}</span>
                        <ChevronRightIcon :class="['w-3 h-3 shrink-0', isDark ? 'text-gray-600' : 'text-gray-300']" />
                        <span :class="['font-mono font-semibold', isDark ? 'text-indigo-400' : 'text-indigo-500']">{{ objective.number }}</span>
                    </div>

                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
                        {{ objective.name }}
                    </h1>
                    <p :class="['mt-1 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                        {{ domain.name }} · {{ totalQuestions }} {{ totalQuestions === 1 ? 'question' : 'questions' }}
                    </p>
                </div>

                <!-- Content grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">

                    <!-- Left: Overview + status -->
                    <div class="lg:col-span-2 space-y-5">

                        <!-- Stats row -->
                        <div
                            :class="[
                                'rounded-2xl border p-6',
                                isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
                            ]"
                        >
                            <h2 :class="['text-base font-semibold mb-5', isDark ? 'text-white' : 'text-gray-900']">
                                Quiz Overview
                            </h2>
                            <div class="grid grid-cols-3 gap-4 mb-6">
                                <div
                                    :class="[
                                        'text-center p-4 rounded-xl',
                                        isDark ? 'bg-indigo-900/30' : 'bg-indigo-50',
                                    ]"
                                >
                                    <div :class="['text-3xl font-bold tabular-nums', isDark ? 'text-indigo-400' : 'text-indigo-600']">{{ totalQuestions }}</div>
                                    <div :class="['text-xs font-medium mt-1', isDark ? 'text-indigo-400' : 'text-indigo-600']">Questions</div>
                                </div>
                                <div
                                    :class="[
                                        'text-center p-4 rounded-xl',
                                        isDark ? 'bg-gray-700/50' : 'bg-gray-50',
                                    ]"
                                >
                                    <div :class="['text-3xl font-bold tabular-nums', isDark ? 'text-gray-200' : 'text-gray-700']">{{ completedAssessments }}</div>
                                    <div :class="['text-xs font-medium mt-1', isDark ? 'text-gray-400' : 'text-gray-500']">Attempts</div>
                                </div>
                                <div
                                    :class="[
                                        'text-center p-4 rounded-xl',
                                        bestScore >= 80
                                            ? (isDark ? 'bg-emerald-900/30' : 'bg-emerald-50')
                                            : bestScore >= 70
                                                ? (isDark ? 'bg-amber-900/30' : 'bg-amber-50')
                                                : completedAssessments > 0
                                                    ? (isDark ? 'bg-red-900/30' : 'bg-red-50')
                                                    : (isDark ? 'bg-gray-700/50' : 'bg-gray-50'),
                                    ]"
                                >
                                    <div
                                        :class="[
                                            'text-3xl font-bold tabular-nums',
                                            completedAssessments > 0 ? scoreColor(bestScore) : (isDark ? 'text-gray-500' : 'text-gray-400'),
                                        ]"
                                    >
                                        {{ completedAssessments > 0 ? bestScore + '%' : '—' }}
                                    </div>
                                    <div :class="['text-xs font-medium mt-1', isDark ? 'text-gray-400' : 'text-gray-500']">Best Score</div>
                                </div>
                            </div>

                            <ul :class="['space-y-2 text-sm', isDark ? 'text-gray-400' : 'text-gray-600']">
                                <li class="flex items-center gap-2">
                                    <span :class="['w-1.5 h-1.5 rounded-full shrink-0', isDark ? 'bg-indigo-400' : 'bg-indigo-500']" />
                                    All {{ totalQuestions }} questions for this objective
                                </li>
                                <li class="flex items-center gap-2">
                                    <span :class="['w-1.5 h-1.5 rounded-full shrink-0', isDark ? 'bg-indigo-400' : 'bg-indigo-500']" />
                                    Questions are presented in random order
                                </li>
                                <li class="flex items-center gap-2">
                                    <span :class="['w-1.5 h-1.5 rounded-full shrink-0', isDark ? 'bg-indigo-400' : 'bg-indigo-500']" />
                                    Review explanations after completion
                                </li>
                            </ul>
                        </div>

                        <!-- Current status card (only when assessment exists) -->
                        <div
                            v-if="assessment"
                            :class="[
                                'rounded-2xl border p-6',
                                isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
                            ]"
                        >
                            <div class="flex items-center justify-between mb-5">
                                <h2 :class="['text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">
                                    Current Status
                                </h2>
                                <span
                                    :class="[
                                        'text-xs font-semibold px-2.5 py-1 rounded-full',
                                        assessment.status === 'completed'
                                            ? (isDark ? 'bg-emerald-900/40 text-emerald-400' : 'bg-emerald-50 text-emerald-700')
                                            : assessment.status === 'in_progress'
                                                ? (isDark ? 'bg-amber-900/40 text-amber-400' : 'bg-amber-50 text-amber-700')
                                                : (isDark ? 'bg-gray-700 text-gray-400' : 'bg-gray-100 text-gray-600'),
                                    ]"
                                >
                                    {{ assessment.status === 'completed' ? 'Completed' : assessment.status === 'in_progress' ? 'In Progress' : 'Paused' }}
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
                                            {{ assessment.responses?.length ?? 0 }} / {{ totalQuestions }}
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
                                            {{ assessment.responses?.length ?? 0 }} / {{ totalQuestions }} questions
                                        </span>
                                    </div>
                                    <div :class="['h-2 rounded-full overflow-hidden', isDark ? 'bg-gray-700' : 'bg-gray-200']">
                                        <div
                                            class="h-full bg-indigo-500 rounded-full transition-all duration-500"
                                            :style="{ width: progressPct + '%' }"
                                        />
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>

                    <!-- Right: Action panel -->
                    <div class="space-y-5">
                        <div
                            :class="[
                                'rounded-2xl border p-6',
                                isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
                            ]"
                        >
                            <h3 :class="['text-base font-semibold mb-4', isDark ? 'text-white' : 'text-gray-900']">
                                Take Quiz
                            </h3>

                            <!-- No assessment yet -->
                            <template v-if="!assessment">
                                <p :class="['text-sm mb-4', isDark ? 'text-gray-400' : 'text-gray-500']">
                                    Ready to test your knowledge?
                                </p>
                                <form @submit.prevent="startQuiz">
                                    <button
                                        type="submit"
                                        :disabled="totalQuestions === 0"
                                        :class="[
                                            'w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors',
                                            totalQuestions === 0
                                                ? (isDark ? 'bg-gray-700 text-gray-500 cursor-not-allowed' : 'bg-gray-100 text-gray-400 cursor-not-allowed')
                                                : (isDark ? 'bg-indigo-600 hover:bg-indigo-500 text-white' : 'bg-indigo-600 hover:bg-indigo-700 text-white'),
                                        ]"
                                    >
                                        <PlayIcon class="w-4 h-4" />
                                        {{ totalQuestions === 0 ? 'No Questions Available' : 'Start Quiz' }}
                                    </button>
                                </form>
                            </template>

                            <!-- In progress -->
                            <template v-else-if="assessment.status === 'in_progress'">
                                <p :class="['text-sm mb-4', isDark ? 'text-gray-400' : 'text-gray-500']">
                                    You have a quiz in progress.
                                </p>
                                <Link
                                    :href="route('learn.objectives.test.quiz', [product.slug, objective.slug, assessment.id])"
                                    :class="[
                                        'w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors',
                                        isDark ? 'bg-amber-600 hover:bg-amber-500 text-white' : 'bg-amber-500 hover:bg-amber-600 text-white',
                                    ]"
                                >
                                    Continue Quiz
                                </Link>
                            </template>

                            <!-- Completed -->
                            <template v-else>
                                <p :class="['text-sm mb-4', isDark ? 'text-gray-400' : 'text-gray-500']">
                                    Quiz completed. Review or try again.
                                </p>
                                <div class="space-y-2.5">
                                    <Link
                                        :href="route('learn.objectives.test.review', [product.slug, objective.slug, assessment.id])"
                                        :class="[
                                            'w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors',
                                            isDark
                                                ? 'bg-indigo-600 hover:bg-indigo-500 text-white'
                                                : 'bg-indigo-600 hover:bg-indigo-700 text-white',
                                        ]"
                                    >
                                        <CheckCircleSolid class="w-4 h-4" />
                                        Review Results
                                    </Link>
                                    <form @submit.prevent="startQuiz">
                                        <button
                                            type="submit"
                                            :class="[
                                                'w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg text-sm font-semibold border transition-colors',
                                                isDark
                                                    ? 'border-gray-600 text-gray-300 hover:bg-gray-700'
                                                    : 'border-gray-200 text-gray-700 hover:bg-gray-50',
                                            ]"
                                        >
                                            <ArrowPathIcon class="w-4 h-4" />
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
