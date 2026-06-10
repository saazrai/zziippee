<script setup lang="ts">
import { ref, computed } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import { route } from 'ziggy-js'
import LearnLayout from '@/layouts/LearnLayout.vue'
import { useTheme } from '@/composables/useTheme'
import {
    ChevronDownIcon,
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

interface Objective {
    id: number
    number: string
    name: string
    slug: string
    questions_count: number
}

interface Domain {
    id: number
    number: number
    name: string
    objectives: Objective[]
}

interface Assessment {
    id: number
    status: 'in_progress' | 'completed' | 'paused'
    score?: number
    responses: Array<{ is_correct: boolean }>
    total_questions?: number
}

const props = defineProps<{
    product: { id: number; name: string; slug: string; types: ProductType[] }
    course: { id: number; name: string; code?: string }
    domains: Domain[]
    latestAssessments: Record<number, Assessment>
}>()

// Sidebar icon map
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

// Domain accordion
const expandedDomains = ref<number[]>(props.domains.map(d => d.id))

function toggleDomain(id: number) {
    const idx = expandedDomains.value.indexOf(id)
    if (idx === -1) expandedDomains.value.push(id)
    else expandedDomains.value.splice(idx, 1)
}

// Assessment helpers
function getLatestAssessment(objectiveId: number): Assessment | null {
    return props.latestAssessments[objectiveId] ?? null
}

function getScoreColor(score: number) {
    if (score >= 80) return isDark.value ? 'text-emerald-400' : 'text-emerald-600'
    if (score >= 70) return isDark.value ? 'text-amber-400' : 'text-amber-600'
    return isDark.value ? 'text-red-400' : 'text-red-500'
}

// Progress stats
const allObjectives = computed(() => props.domains.flatMap(d => d.objectives))
const completedCount = computed(() =>
    allObjectives.value.filter(obj => getLatestAssessment(obj.id)?.status === 'completed').length
)
const inProgressCount = computed(() =>
    allObjectives.value.filter(obj => getLatestAssessment(obj.id)?.status === 'in_progress').length
)
const totalCount = computed(() => allObjectives.value.length)
const completionPct = computed(() =>
    totalCount.value ? Math.round((completedCount.value / totalCount.value) * 100) : 0
)

function domainCompletedCount(domain: Domain) {
    return domain.objectives.filter(obj => getLatestAssessment(obj.id)?.status === 'completed').length
}
</script>

<template>
    <LearnLayout>
        <Head title="Practice Quizzes" />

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
            <div class="flex-1 min-w-0 space-y-5">

                <!-- Header card -->
                <div
                    :class="[
                        'rounded-2xl border p-6',
                        isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
                    ]"
                >
                    <div class="flex items-start justify-between gap-6">
                        <div class="min-w-0">
                            <p :class="['text-xs font-semibold uppercase tracking-wide mb-1', isDark ? 'text-indigo-400' : 'text-indigo-500']">
                                {{ course.code }}
                            </p>
                            <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">
                                Practice Quizzes
                            </h1>
                            <p :class="['mt-1 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                                Practice individual objectives within each domain of {{ course.name }}
                            </p>
                        </div>

                        <!-- Summary counts -->
                        <div class="shrink-0 hidden sm:flex items-center gap-5">
                            <div class="text-center">
                                <p :class="['text-2xl font-bold tabular-nums', isDark ? 'text-white' : 'text-gray-900']">
                                    {{ completedCount }}
                                </p>
                                <p :class="['text-xs font-medium mt-0.5', isDark ? 'text-gray-500' : 'text-gray-400']">
                                    Completed
                                </p>
                            </div>
                            <div :class="['w-px h-8', isDark ? 'bg-gray-700' : 'bg-gray-200']" />
                            <div class="text-center">
                                <p :class="['text-2xl font-bold tabular-nums', isDark ? 'text-white' : 'text-gray-900']">
                                    {{ totalCount }}
                                </p>
                                <p :class="['text-xs font-medium mt-0.5', isDark ? 'text-gray-500' : 'text-gray-400']">
                                    Total
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Progress bar -->
                    <div class="mt-5">
                        <div class="flex items-center justify-between mb-1.5">
                            <span :class="['text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-600']">
                                Overall progress
                            </span>
                            <span :class="['text-xs font-semibold', isDark ? 'text-gray-300' : 'text-gray-700']">
                                {{ completedCount }} / {{ totalCount }} quizzes
                            </span>
                        </div>
                        <div :class="['h-2 rounded-full overflow-hidden', isDark ? 'bg-gray-700' : 'bg-gray-200']">
                            <div
                                class="h-full bg-indigo-500 rounded-full transition-all duration-500"
                                :style="{ width: completionPct + '%' }"
                            />
                        </div>
                        <div v-if="inProgressCount > 0" :class="['mt-1.5 text-xs', isDark ? 'text-amber-400' : 'text-amber-600']">
                            {{ inProgressCount }} in progress
                        </div>
                    </div>
                </div>

                <!-- Domain sections -->
                <div
                    v-for="domain in domains"
                    :key="domain.id"
                    :class="[
                        'rounded-2xl border overflow-hidden',
                        isDark ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200',
                    ]"
                >
                    <!-- Domain header row -->
                    <button
                        type="button"
                        class="w-full text-left"
                        @click="toggleDomain(domain.id)"
                    >
                        <div
                            :class="[
                                'flex items-center gap-4 px-5 py-4 border-b transition-colors',
                                expandedDomains.includes(domain.id)
                                    ? (isDark ? 'border-gray-700' : 'border-gray-100')
                                    : 'border-transparent',
                                isDark ? 'hover:bg-gray-700/30' : 'hover:bg-gray-50',
                            ]"
                        >
                            <span
                                :class="[
                                    'flex-shrink-0 w-9 h-9 rounded-xl flex items-center justify-center text-sm font-bold',
                                    isDark ? 'bg-indigo-900/40 text-indigo-400' : 'bg-indigo-50 text-indigo-600',
                                ]"
                            >
                                {{ domain.number }}
                            </span>

                            <div class="flex-1 min-w-0">
                                <p :class="['text-sm font-semibold truncate', isDark ? 'text-gray-100' : 'text-gray-900']">
                                    {{ domain.name }}
                                </p>
                                <p :class="['text-xs mt-0.5', isDark ? 'text-gray-500' : 'text-gray-400']">
                                    {{ domain.objectives.length }} {{ domain.objectives.length === 1 ? 'quiz' : 'quizzes' }}
                                    <template v-if="domainCompletedCount(domain) > 0">
                                        · <span :class="isDark ? 'text-emerald-400' : 'text-emerald-600'">{{ domainCompletedCount(domain) }} completed</span>
                                    </template>
                                </p>
                            </div>

                            <!-- Mini pip track -->
                            <div class="hidden sm:flex items-center gap-1 shrink-0">
                                <template v-for="obj in domain.objectives" :key="obj.id">
                                    <div
                                        :class="[
                                            'w-1.5 h-1.5 rounded-full',
                                            getLatestAssessment(obj.id)?.status === 'completed'
                                                ? (isDark ? 'bg-emerald-400' : 'bg-emerald-500')
                                                : getLatestAssessment(obj.id)?.status === 'in_progress'
                                                    ? (isDark ? 'bg-amber-400' : 'bg-amber-500')
                                                    : (isDark ? 'bg-gray-600' : 'bg-gray-300'),
                                        ]"
                                    />
                                </template>
                            </div>

                            <ChevronDownIcon
                                :class="[
                                    'w-4 h-4 shrink-0 transition-transform duration-200',
                                    expandedDomains.includes(domain.id) ? 'rotate-180' : '',
                                    isDark ? 'text-gray-500' : 'text-gray-400',
                                ]"
                            />
                        </div>
                    </button>

                    <!-- Quiz rows -->
                    <div
                        v-if="expandedDomains.includes(domain.id)"
                        :class="['divide-y', isDark ? 'divide-gray-700/60' : 'divide-gray-100']"
                    >
                        <div
                            v-for="obj in domain.objectives"
                            :key="obj.id"
                            :class="[
                                'flex items-center gap-4 px-5 py-3.5 transition-colors',
                                isDark ? 'hover:bg-gray-700/30' : 'hover:bg-gray-50/60',
                            ]"
                        >
                            <!-- Status icon -->
                            <div class="shrink-0 w-5 h-5">
                                <CheckCircleSolid
                                    v-if="getLatestAssessment(obj.id)?.status === 'completed'"
                                    :class="isDark ? 'text-emerald-400' : 'text-emerald-500'"
                                    class="w-5 h-5"
                                />
                                <ClockIcon
                                    v-else-if="getLatestAssessment(obj.id)?.status === 'in_progress'"
                                    :class="isDark ? 'text-amber-400' : 'text-amber-500'"
                                    class="w-5 h-5"
                                />
                                <div
                                    v-else
                                    :class="['w-5 h-5 rounded-full border-2', isDark ? 'border-gray-600' : 'border-gray-300']"
                                />
                            </div>

                            <!-- Objective info -->
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 mb-0.5">
                                    <span :class="['text-xs font-mono font-semibold', isDark ? 'text-indigo-400' : 'text-indigo-500']">
                                        {{ obj.number }}
                                    </span>
                                    <span
                                        v-if="getLatestAssessment(obj.id)?.status === 'completed' && getLatestAssessment(obj.id)?.score != null"
                                        :class="['text-xs font-semibold tabular-nums', getScoreColor(getLatestAssessment(obj.id)!.score!)]"
                                    >
                                        {{ getLatestAssessment(obj.id)!.score }}%
                                    </span>
                                    <span
                                        v-else-if="getLatestAssessment(obj.id)?.status === 'in_progress'"
                                        :class="['text-xs font-medium', isDark ? 'text-amber-400' : 'text-amber-600']"
                                    >
                                        {{ getLatestAssessment(obj.id)!.responses?.length ?? 0 }}/{{ getLatestAssessment(obj.id)!.total_questions ?? obj.questions_count }} answered
                                    </span>
                                </div>
                                <p :class="['text-sm leading-snug', isDark ? 'text-gray-200' : 'text-gray-800']">
                                    {{ obj.name }}
                                </p>
                                <p :class="['text-xs mt-0.5', isDark ? 'text-gray-500' : 'text-gray-400']">
                                    {{ obj.questions_count }} {{ obj.questions_count === 1 ? 'question' : 'questions' }}
                                </p>
                            </div>

                            <!-- Action buttons -->
                            <div class="shrink-0 flex items-center gap-2">
                                <template v-if="!getLatestAssessment(obj.id)">
                                    <Link
                                        v-if="obj.questions_count > 0"
                                        :href="route('learn.objectives.test.show', [product.slug, obj.slug])"
                                        :class="[
                                            'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors',
                                            isDark
                                                ? 'bg-indigo-600 hover:bg-indigo-500 text-white'
                                                : 'bg-indigo-600 hover:bg-indigo-700 text-white',
                                        ]"
                                    >
                                        <PlayIcon class="w-3 h-3" />
                                        Start
                                    </Link>
                                    <span
                                        v-else
                                        :class="[
                                            'inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-medium cursor-not-allowed',
                                            isDark ? 'bg-gray-700 text-gray-500' : 'bg-gray-100 text-gray-400',
                                        ]"
                                    >
                                        No questions
                                    </span>
                                </template>

                                <template v-else-if="getLatestAssessment(obj.id)!.status === 'in_progress'">
                                    <Link
                                        :href="route('learn.objectives.test.quiz', [product.slug, obj.slug, getLatestAssessment(obj.id)!.id])"
                                        :class="[
                                            'inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors',
                                            isDark
                                                ? 'bg-amber-600 hover:bg-amber-500 text-white'
                                                : 'bg-amber-500 hover:bg-amber-600 text-white',
                                        ]"
                                    >
                                        Continue
                                    </Link>
                                </template>

                                <template v-else>
                                    <Link
                                        :href="route('learn.objectives.test.review', [product.slug, obj.slug, getLatestAssessment(obj.id)!.id])"
                                        :class="[
                                            'inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold transition-colors',
                                            isDark
                                                ? 'bg-gray-700 hover:bg-gray-600 text-gray-200'
                                                : 'bg-gray-100 hover:bg-gray-200 text-gray-700',
                                        ]"
                                    >
                                        Review
                                    </Link>
                                    <Link
                                        :href="route('learn.objectives.test.show', [product.slug, obj.slug])"
                                        :class="[
                                            'inline-flex items-center px-3 py-1.5 rounded-lg text-xs font-semibold border transition-colors',
                                            isDark
                                                ? 'border-gray-600 text-gray-400 hover:bg-gray-700 hover:text-gray-200'
                                                : 'border-gray-200 text-gray-600 hover:bg-gray-50',
                                        ]"
                                    >
                                        Retake
                                    </Link>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </LearnLayout>
</template>
