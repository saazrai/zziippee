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
    PlayIcon,
    ClockIcon,
    ArrowPathIcon,
    CheckCircleIcon,
    ExclamationTriangleIcon,
    InformationCircleIcon,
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

interface ExamSettings {
    id: number
    examType: { name: string } | null
    description: string | null
    questionCount: number
    duration: number
    durationForHumans: string
    passingScore: number
    maxAttempts: number
    attemptCount: number
    hasUnlimitedAttempts: boolean
    cooldownEndsAt: string | null
    canTakeExam: boolean
    hasInProgressAttempt: boolean
    inProgressAssessmentId: number | null
    randomizeQuestions: boolean
    randomizeAnswers: boolean
    showResults: boolean
    showCorrectAnswers: boolean
    allowReview: boolean
    cooldownMinutes: number
    policy: { allow_skip?: boolean; allow_backtrack?: boolean }
}

interface UserExam {
    id: number
    status: string
    score: number
    correct_answers: number
    total_questions: number
    duration: number
    created_at: string
    can_resume: boolean
}

interface HistoricalSummary {
    hasPrevious: boolean
    attempts: number
    latestScore: number
    averageScore: number
    bestScore: number
    scoreImprovement: number
    recommendations: string[]
}

const props = defineProps<{
    product: { id: number; name: string; slug: string; types: ProductType[] }
    course: { id: number; name: string; code?: string }
    examSettings: ExamSettings | null
    historicalSummary: HistoricalSummary | null
    userExams: UserExam[]
}>()

// ── Sidebar ──────────────────────────────────────────────────────────────────
const typeIconMap: Record<string, any> = {
    'study-notes':   DocumentTextIcon,
    'lesson':        BookOpenIcon,
    'practice-quiz': ClipboardDocumentListIcon,
    'exam':          BeakerIcon,
    'flashcards':    AcademicCapIcon,
    'videos':        PlayCircleIcon,
    'resources':     RectangleGroupIcon,
    'activities':    SparklesIcon,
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

// ── Exam actions ──────────────────────────────────────────────────────────────
function startExam() {
    if (!props.examSettings?.canTakeExam) return
    router.post(route('learn.exams.start', [props.product.slug, props.examSettings.id]))
}

function resumeExam(assessmentId: number) {
    router.post(route('learn.exams.resume', [props.product.slug, assessmentId]))
}

// ── Cooldown timer ────────────────────────────────────────────────────────────
const timeUntilCooldownEnds = computed(() => {
    if (!props.examSettings?.cooldownEndsAt) return ''
    const diff = new Date(props.examSettings.cooldownEndsAt).getTime() - Date.now()
    if (diff <= 0) return ''
    const hours = Math.floor(diff / 3_600_000)
    const minutes = Math.floor((diff % 3_600_000) / 60_000)
    return hours > 0
        ? `${hours}h ${minutes}m`
        : `${minutes} minute${minutes !== 1 ? 's' : ''}`
})

const examPolicy = computed(() => ({
    allow_skip: false,
    allow_backtrack: false,
    ...(props.examSettings?.policy ?? {}),
}))

// ── Formatting helpers ────────────────────────────────────────────────────────
function formatDate(iso: string) {
    return new Date(iso).toLocaleDateString('en-US', {
        year: 'numeric', month: 'short', day: 'numeric',
        hour: '2-digit', minute: '2-digit',
    })
}

function formatDuration(seconds: number) {
    const h = Math.floor(seconds / 3600)
    const m = Math.floor((seconds % 3600) / 60)
    const s = seconds % 60
    return h > 0 ? `${h}h ${m}m` : `${m}m ${s}s`
}

function scoreColor(score: number) {
    if (score >= 80) return isDark.value ? 'text-emerald-400' : 'text-emerald-600'
    if (score >= 70) return isDark.value ? 'text-amber-400' : 'text-amber-600'
    return isDark.value ? 'text-red-400' : 'text-red-500'
}

function scoreBgClass(score: number) {
    if (score >= 80) return isDark.value
        ? 'bg-emerald-900/30 text-emerald-300 border border-emerald-700'
        : 'bg-emerald-50 text-emerald-700 border border-emerald-200'
    if (score >= 70) return isDark.value
        ? 'bg-amber-900/30 text-amber-300 border border-amber-700'
        : 'bg-amber-50 text-amber-700 border border-amber-200'
    return isDark.value
        ? 'bg-red-900/30 text-red-300 border border-red-700'
        : 'bg-red-50 text-red-700 border border-red-200'
}
</script>

<template>
    <LearnLayout>
        <Head title="Practice Exams" />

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
                    'lg:hidden w-full rounded-xl border p-2 mb-0',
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
            <div class="flex-1 min-w-0 space-y-4">

                <!-- Header -->
                <div :class="['rounded-2xl border p-6', isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200']">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p :class="['text-xs font-semibold uppercase tracking-wide mb-1', isDark ? 'text-indigo-400' : 'text-indigo-500']">
                                {{ course.code }}
                            </p>
                            <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Practice Exams</h1>
                            <p :class="['mt-1 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                                Test your knowledge with full-length timed practice exams
                            </p>
                        </div>
                        <BeakerIcon :class="['w-8 h-8 shrink-0 mt-1', isDark ? 'text-indigo-400' : 'text-indigo-500']" />
                    </div>
                </div>

                <!-- No exam available -->
                <div v-if="!examSettings" :class="['rounded-2xl border p-12 text-center', isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200']">
                    <BeakerIcon :class="['mx-auto w-12 h-12 mb-3', isDark ? 'text-gray-600' : 'text-gray-300']" />
                    <p :class="['text-sm font-medium', isDark ? 'text-gray-300' : 'text-gray-600']">No exams available yet</p>
                    <p :class="['text-xs mt-1', isDark ? 'text-gray-500' : 'text-gray-400']">Practice exams will be available soon for this product.</p>
                </div>

                <!-- Exam info + action -->
                <div v-else :class="['rounded-2xl border', isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200']">
                    <div :class="['px-6 py-4 border-b', isDark ? 'border-gray-700' : 'border-gray-100']">
                        <h2 :class="['text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">
                            {{ examSettings.examType?.name || 'Practice Exam' }}
                        </h2>
                        <p v-if="examSettings.description" :class="['text-sm mt-0.5', isDark ? 'text-gray-400' : 'text-gray-500']">
                            {{ examSettings.description }}
                        </p>
                    </div>

                    <div class="p-6 grid grid-cols-1 lg:grid-cols-2 gap-8">
                        <!-- Left: stats + action -->
                        <div class="space-y-6">
                            <!-- Stat tiles -->
                            <div class="grid grid-cols-2 gap-3">
                                <div :class="['rounded-xl p-4 border', isDark ? 'bg-gray-900/50 border-gray-700' : 'bg-gray-50 border-gray-100']">
                                    <p :class="['text-xs mb-1', isDark ? 'text-gray-400' : 'text-gray-500']">Questions</p>
                                    <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ examSettings.questionCount }}</p>
                                </div>
                                <div :class="['rounded-xl p-4 border', isDark ? 'bg-gray-900/50 border-gray-700' : 'bg-gray-50 border-gray-100']">
                                    <p :class="['text-xs mb-1', isDark ? 'text-gray-400' : 'text-gray-500']">Duration</p>
                                    <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ examSettings.durationForHumans || examSettings.duration + 'm' }}</p>
                                </div>
                                <div :class="['rounded-xl p-4 border', isDark ? 'bg-gray-900/50 border-gray-700' : 'bg-gray-50 border-gray-100']">
                                    <p :class="['text-xs mb-1', isDark ? 'text-gray-400' : 'text-gray-500']">Passing score</p>
                                    <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ examSettings.passingScore }}%</p>
                                </div>
                                <div :class="['rounded-xl p-4 border', isDark ? 'bg-gray-900/50 border-gray-700' : 'bg-gray-50 border-gray-100']">
                                    <p :class="['text-xs mb-1', isDark ? 'text-gray-400' : 'text-gray-500']">Attempts</p>
                                    <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
                                        {{ examSettings.hasUnlimitedAttempts ? '∞' : `${examSettings.attemptCount} / ${examSettings.maxAttempts}` }}
                                    </p>
                                </div>
                            </div>

                            <!-- Warnings -->
                            <div v-if="examSettings.cooldownEndsAt && !examSettings.canTakeExam"
                                 :class="['flex gap-2.5 p-4 rounded-xl border', isDark ? 'bg-amber-900/20 border-amber-700/50' : 'bg-amber-50 border-amber-200']">
                                <ClockIcon :class="['w-5 h-5 shrink-0 mt-0.5', isDark ? 'text-amber-400' : 'text-amber-500']" />
                                <p :class="['text-sm', isDark ? 'text-amber-300' : 'text-amber-800']">
                                    Wait {{ timeUntilCooldownEnds }} before taking another exam.
                                </p>
                            </div>
                            <div v-else-if="!examSettings.hasUnlimitedAttempts && examSettings.attemptCount >= examSettings.maxAttempts"
                                 :class="['flex gap-2.5 p-4 rounded-xl border', isDark ? 'bg-red-900/20 border-red-700/50' : 'bg-red-50 border-red-200']">
                                <ExclamationTriangleIcon :class="['w-5 h-5 shrink-0 mt-0.5', isDark ? 'text-red-400' : 'text-red-500']" />
                                <p :class="['text-sm', isDark ? 'text-red-300' : 'text-red-700']">
                                    You have used all {{ examSettings.maxAttempts }} attempts for this exam.
                                </p>
                            </div>

                            <!-- Action button -->
                            <button
                                @click="startExam"
                                :disabled="!examSettings.canTakeExam"
                                :class="[
                                    'w-full flex items-center justify-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold transition-all',
                                    examSettings.canTakeExam
                                        ? (examSettings.hasInProgressAttempt
                                            ? 'bg-amber-500 hover:bg-amber-600 text-white'
                                            : 'bg-indigo-600 hover:bg-indigo-700 text-white')
                                        : (isDark ? 'bg-gray-700 text-gray-500 cursor-not-allowed' : 'bg-gray-100 text-gray-400 cursor-not-allowed'),
                                ]"
                            >
                                <component
                                    :is="examSettings.hasInProgressAttempt ? ArrowPathIcon : PlayIcon"
                                    class="w-4 h-4"
                                />
                                {{ examSettings.canTakeExam
                                    ? (examSettings.hasInProgressAttempt ? 'Resume Exam' : 'Start Exam')
                                    : 'Exam Unavailable' }}
                            </button>
                        </div>

                        <!-- Right: guidelines -->
                        <div>
                            <h3 :class="['text-sm font-semibold mb-3', isDark ? 'text-gray-300' : 'text-gray-700']">Exam guidelines</h3>
                            <ul class="space-y-2.5">
                                <li
                                    v-for="(item, i) in [
                                        examPolicy.allow_skip ? 'Skipping unanswered questions is allowed' : 'All questions must be answered',
                                        examPolicy.allow_backtrack ? 'You can navigate back between questions' : 'Questions are answered sequentially',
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
                                    <CheckCircleIcon :class="['w-4 h-4 shrink-0 mt-0.5', isDark ? 'text-emerald-500' : 'text-emerald-500']" />
                                    <span :class="['text-sm', isDark ? 'text-gray-300' : 'text-gray-600']">{{ item }}</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Historical summary -->
                <div
                    v-if="historicalSummary?.hasPrevious"
                    :class="['rounded-2xl border', isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200']"
                >
                    <div :class="['px-6 py-4 border-b flex items-center justify-between', isDark ? 'border-gray-700' : 'border-gray-100']">
                        <h3 :class="['text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">Progress across attempts</h3>
                        <span :class="['text-xs px-2 py-1 rounded-full font-medium', isDark ? 'bg-indigo-900/40 text-indigo-300' : 'bg-indigo-50 text-indigo-700']">
                            {{ historicalSummary.attempts }} completed
                        </span>
                    </div>
                    <div class="p-6 space-y-4">
                        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                            <div :class="['rounded-xl p-4 border', isDark ? 'bg-gray-900/50 border-gray-700' : 'bg-gray-50 border-gray-100']">
                                <p :class="['text-xs mb-1', isDark ? 'text-gray-400' : 'text-gray-500']">Latest score</p>
                                <p :class="['text-2xl font-bold', scoreColor(historicalSummary.latestScore)]">{{ historicalSummary.latestScore }}%</p>
                            </div>
                            <div :class="['rounded-xl p-4 border', isDark ? 'bg-gray-900/50 border-gray-700' : 'bg-gray-50 border-gray-100']">
                                <p :class="['text-xs mb-1', isDark ? 'text-gray-400' : 'text-gray-500']">Average score</p>
                                <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ historicalSummary.averageScore }}%</p>
                            </div>
                            <div :class="['rounded-xl p-4 border', isDark ? 'bg-gray-900/50 border-gray-700' : 'bg-gray-50 border-gray-100']">
                                <p :class="['text-xs mb-1', isDark ? 'text-gray-400' : 'text-gray-500']">Best score</p>
                                <p :class="['text-2xl font-bold', scoreColor(historicalSummary.bestScore)]">{{ historicalSummary.bestScore }}%</p>
                            </div>
                            <div :class="['rounded-xl p-4 border', isDark ? 'bg-gray-900/50 border-gray-700' : 'bg-gray-50 border-gray-100']">
                                <p :class="['text-xs mb-1', isDark ? 'text-gray-400' : 'text-gray-500']">Trend</p>
                                <p
                                    class="text-2xl font-bold"
                                    :class="historicalSummary.scoreImprovement >= 0
                                        ? (isDark ? 'text-emerald-400' : 'text-emerald-600')
                                        : (isDark ? 'text-red-400' : 'text-red-500')"
                                >
                                    {{ historicalSummary.scoreImprovement >= 0 ? '+' : '' }}{{ historicalSummary.scoreImprovement }}%
                                </p>
                            </div>
                        </div>

                        <div
                            v-if="historicalSummary.recommendations?.length"
                            :class="['rounded-xl border p-4', isDark ? 'bg-amber-900/20 border-amber-800/50' : 'bg-amber-50 border-amber-200']"
                        >
                            <div class="flex items-center gap-2 mb-2">
                                <InformationCircleIcon :class="['w-4 h-4', isDark ? 'text-amber-400' : 'text-amber-600']" />
                                <h4 :class="['text-sm font-semibold', isDark ? 'text-amber-300' : 'text-amber-800']">Actionable next steps</h4>
                            </div>
                            <ul :class="['space-y-1', isDark ? 'text-amber-200' : 'text-amber-900']">
                                <li v-for="(tip, idx) in historicalSummary.recommendations" :key="idx" class="flex items-start gap-2 text-sm">
                                    <span class="mt-1.5 w-1 h-1 rounded-full bg-current shrink-0" />
                                    {{ tip }}
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Previous attempts -->
                <div
                    v-if="userExams?.length"
                    :class="['rounded-2xl border', isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200']"
                >
                    <div :class="['px-6 py-4 border-b', isDark ? 'border-gray-700' : 'border-gray-100']">
                        <h3 :class="['text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">Previous attempts</h3>
                    </div>
                    <ul class="divide-y" :class="isDark ? 'divide-gray-700' : 'divide-gray-100'">
                        <li
                            v-for="exam in userExams"
                            :key="exam.id"
                            :class="['flex items-center gap-4 px-6 py-4', isDark ? 'hover:bg-gray-750' : 'hover:bg-gray-50']"
                        >
                            <!-- Score badge -->
                            <span :class="['text-sm font-semibold px-2.5 py-1 rounded-lg shrink-0', scoreBgClass(exam.score)]">
                                {{ exam.score }}%
                            </span>

                            <!-- Details -->
                            <div class="flex-1 min-w-0">
                                <p :class="['text-sm font-medium', isDark ? 'text-gray-200' : 'text-gray-800']">
                                    {{ exam.correct_answers }}/{{ exam.total_questions }} correct
                                </p>
                                <p :class="['text-xs mt-0.5', isDark ? 'text-gray-500' : 'text-gray-400']">
                                    {{ formatDate(exam.created_at) }} · {{ formatDuration(exam.duration) }}
                                </p>
                            </div>

                            <!-- Status / action -->
                            <div class="shrink-0">
                                <Link
                                    v-if="exam.status === 'completed'"
                                    :href="route('learn.exams.results', [product.slug, exam.id])"
                                    :class="[
                                        'flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium border transition-all',
                                        isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-200 text-gray-700 hover:bg-gray-50',
                                    ]"
                                >
                                    <CheckCircleSolid class="w-3.5 h-3.5 text-emerald-500" />
                                    View Results
                                </Link>
                                <button
                                    v-else-if="exam.can_resume"
                                    @click="resumeExam(exam.id)"
                                    class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-medium bg-amber-500 hover:bg-amber-600 text-white transition-all"
                                >
                                    <ArrowPathIcon class="w-3.5 h-3.5" />
                                    Resume
                                </button>
                                <span
                                    v-else
                                    :class="['text-xs px-2.5 py-1 rounded-lg', isDark ? 'bg-gray-700 text-gray-500' : 'bg-gray-100 text-gray-400']"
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
