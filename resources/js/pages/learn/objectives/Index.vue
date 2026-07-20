<script setup lang="ts">
import ProductTypeNav from '@/components/learn/ProductTypeNav.vue';
import { useTheme } from '@/composables/useTheme';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { ChartBarIcon, ChevronDownIcon, ClockIcon, ExclamationTriangleIcon, PlayIcon } from '@heroicons/vue/24/outline';
import { CheckCircleIcon as CheckCircleSolid } from '@heroicons/vue/24/solid';
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { route } from 'ziggy-js';

const { isDark } = useTheme();

interface ProductType {
    id: number;
    name: string;
    slug: string;
    route: string | null;
}

interface Objective {
    id: number;
    number: string;
    name: string;
    slug: string;
    questions_count: number;
}

interface Domain {
    id: number;
    number: number;
    name: string;
    weight_percentage: number;
    objectives: Objective[];
}

interface Assessment {
    id: number;
    status: 'in_progress' | 'completed' | 'paused';
    score?: number;
    responses: Array<{ is_correct: boolean }>;
    total_questions?: number;
}

interface ProficiencyRecord {
    proficiency_score: number | null;
    proficiency_level: number | null;
    proficiency_label: string | null;
    best_level: number | null;
    attempts_count: number;
    coverage: number | null;
    last_assessed_at: string | null;
}

const props = defineProps<{
    product: { id: number; name: string; slug: string; types: ProductType[] };
    course: { id: number; name: string; code?: string };
    domains: Domain[];
    latestAssessments: Record<number, Assessment>;
    proficiency: Record<string, ProficiencyRecord>;
}>();

// Domain accordion
const expandedDomains = ref<number[]>(props.domains.map((d) => d.id));

function toggleDomain(id: number) {
    const idx = expandedDomains.value.indexOf(id);
    if (idx === -1) expandedDomains.value.push(id);
    else expandedDomains.value.splice(idx, 1);
}

// Assessment helpers
function getLatestAssessment(objectiveId: number): Assessment | null {
    return props.latestAssessments[objectiveId] ?? null;
}

function getScoreColor(score: number) {
    if (score >= 80) return isDark.value ? 'text-emerald-400' : 'text-emerald-600';
    if (score >= 70) return isDark.value ? 'text-amber-400' : 'text-amber-600';
    return isDark.value ? 'text-red-400' : 'text-red-500';
}

// Progress stats
const allObjectives = computed(() => props.domains.flatMap((d) => d.objectives));
const completedCount = computed(() => allObjectives.value.filter((obj) => getLatestAssessment(obj.id)?.status === 'completed').length);
const inProgressCount = computed(() => allObjectives.value.filter((obj) => getLatestAssessment(obj.id)?.status === 'in_progress').length);
const totalCount = computed(() => allObjectives.value.length);
const completionPct = computed(() => (totalCount.value ? Math.round((completedCount.value / totalCount.value) * 100) : 0));

function domainCompletedCount(domain: Domain) {
    return domain.objectives.filter((obj) => getLatestAssessment(obj.id)?.status === 'completed').length;
}

// Proficiency helpers
function getProficiency(scopeType: string, scopeId: number): ProficiencyRecord | null {
    return props.proficiency[`${scopeType}:${scopeId}`] ?? null;
}

const courseProficiency = computed(() => getProficiency('course', props.course.id));

// Six-band proficiency scale (1=Foundational .. 6=Expert). See
// LearnerProficiencyService::bandForScore() — the canonical, score-derived source.
function proficiencyLevelColor(level: number | null): string {
    if (!level) return isDark.value ? 'text-gray-500' : 'text-gray-400';
    if (level >= 5) return isDark.value ? 'text-emerald-400' : 'text-emerald-600';
    if (level >= 3) return isDark.value ? 'text-amber-400' : 'text-amber-600';
    return isDark.value ? 'text-red-400' : 'text-red-500';
}

function proficiencyBorderColor(level: number | null, coverage: number | null): string {
    if (coverage !== null && coverage < 50) return isDark.value ? 'border-amber-700/50' : 'border-amber-300';
    if (!level) return isDark.value ? 'border-gray-700' : 'border-gray-200';
    if (level >= 5) return isDark.value ? 'border-emerald-700/50' : 'border-emerald-200';
    if (level >= 3) return isDark.value ? 'border-amber-700/50' : 'border-amber-200';
    return isDark.value ? 'border-red-700/50' : 'border-red-200';
}

function proficiencyBgColor(level: number | null, coverage: number | null): string {
    if (coverage !== null && coverage < 50) return isDark.value ? 'bg-amber-900/20' : 'bg-amber-50';
    if (!level) return isDark.value ? 'bg-gray-800' : 'bg-gray-50';
    if (level >= 5) return isDark.value ? 'bg-emerald-900/20' : 'bg-emerald-50';
    if (level >= 3) return isDark.value ? 'bg-amber-900/20' : 'bg-amber-50';
    return isDark.value ? 'bg-red-900/20' : 'bg-red-50';
}

function coveredCount(total: number, coverage: number | null): number {
    if (coverage === null) return 0;
    return Math.round((coverage / 100) * total);
}
</script>

<template>
    <LearnLayout>
        <Head title="Practice Quizzes" />

        <div :class="['flex flex-col gap-6 lg:flex-row', isDark ? 'text-white' : 'text-gray-900']">
            <!-- Left: Product Type Navigation -->
            <ProductTypeNav :product="product" />

            <!-- Right: Main content -->
            <div class="min-w-0 flex-1 space-y-5">
                <!-- Header card -->
                <div :class="['rounded-2xl border p-6', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                    <div class="flex items-start justify-between gap-6">
                        <div class="min-w-0">
                            <p :class="['mb-1 text-xs font-semibold tracking-wide uppercase', isDark ? 'text-indigo-400' : 'text-indigo-500']">
                                {{ course.code }}
                            </p>
                            <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Practice Quizzes</h1>
                            <p :class="['mt-1 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                                Practice individual objectives within each domain of {{ course.name }}
                            </p>
                        </div>

                        <!-- Summary counts -->
                        <div class="hidden shrink-0 items-center gap-5 sm:flex">
                            <div class="text-center">
                                <p :class="['text-2xl font-bold tabular-nums', isDark ? 'text-white' : 'text-gray-900']">
                                    {{ completedCount }}
                                </p>
                                <p :class="['mt-0.5 text-xs font-medium', isDark ? 'text-gray-500' : 'text-gray-400']">Completed</p>
                            </div>
                            <div :class="['h-8 w-px', isDark ? 'bg-gray-700' : 'bg-gray-200']" />
                            <div class="text-center">
                                <p :class="['text-2xl font-bold tabular-nums', isDark ? 'text-white' : 'text-gray-900']">
                                    {{ totalCount }}
                                </p>
                                <p :class="['mt-0.5 text-xs font-medium', isDark ? 'text-gray-500' : 'text-gray-400']">Total</p>
                            </div>
                        </div>
                    </div>

                    <!-- Progress bar -->
                    <div class="mt-5">
                        <div class="mb-1.5 flex items-center justify-between">
                            <span :class="['text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-600']"> Overall progress </span>
                            <span :class="['text-xs font-semibold', isDark ? 'text-gray-300' : 'text-gray-700']">
                                {{ completedCount }} / {{ totalCount }} quizzes
                            </span>
                        </div>
                        <div :class="['h-2 overflow-hidden rounded-full', isDark ? 'bg-gray-700' : 'bg-gray-200']">
                            <div class="h-full rounded-full bg-indigo-500 transition-all duration-500" :style="{ width: completionPct + '%' }" />
                        </div>
                        <div v-if="inProgressCount > 0" :class="['mt-1.5 text-xs', isDark ? 'text-amber-400' : 'text-amber-600']">
                            {{ inProgressCount }} in progress
                        </div>
                    </div>
                </div>

                <!-- Course proficiency banner -->
                <div
                    v-if="courseProficiency"
                    :class="[
                        'rounded-2xl border p-5',
                        proficiencyBgColor(courseProficiency.proficiency_level, courseProficiency.coverage),
                        proficiencyBorderColor(courseProficiency.proficiency_level, courseProficiency.coverage),
                    ]"
                >
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p :class="['mb-1 text-xs font-semibold tracking-wide uppercase', isDark ? 'text-gray-400' : 'text-gray-500']">
                                Course Proficiency
                            </p>
                            <div class="flex items-center gap-2.5">
                                <span :class="['text-lg font-bold', proficiencyLevelColor(courseProficiency.proficiency_level)]">
                                    {{ courseProficiency.proficiency_label }}
                                </span>
                                <!-- 6-dot level indicator -->
                                <div class="flex items-center gap-1">
                                    <span
                                        v-for="i in 6"
                                        :key="i"
                                        :class="[
                                            'h-2.5 w-2.5 rounded-full',
                                            i <= (courseProficiency.proficiency_level ?? 0)
                                                ? proficiencyLevelColor(courseProficiency.proficiency_level).replace('text-', 'bg-')
                                                : isDark
                                                  ? 'bg-gray-600'
                                                  : 'bg-gray-200',
                                        ]"
                                    />
                                </div>
                                <span :class="['text-sm font-semibold tabular-nums', proficiencyLevelColor(courseProficiency.proficiency_level)]">
                                    {{ courseProficiency.proficiency_score?.toFixed(1) }}%
                                </span>
                            </div>
                        </div>

                        <!-- Coverage — prominent, with warning when partial -->
                        <div
                            :class="[
                                'flex items-center gap-1.5 rounded-lg px-3 py-2 text-sm font-medium',
                                (courseProficiency.coverage ?? 0) < 50
                                    ? isDark
                                        ? 'bg-amber-900/40 text-amber-300'
                                        : 'bg-amber-100 text-amber-700'
                                    : isDark
                                      ? 'bg-gray-700/60 text-gray-300'
                                      : 'bg-white/70 text-gray-600',
                            ]"
                        >
                            <ExclamationTriangleIcon v-if="(courseProficiency.coverage ?? 0) < 50" class="h-4 w-4 shrink-0" />
                            {{ coveredCount(totalCount, courseProficiency.coverage) }} of {{ totalCount }} objectives assessed
                        </div>
                    </div>
                </div>

                <!-- Domain sections -->
                <div
                    v-for="domain in domains"
                    :key="domain.id"
                    :class="['overflow-hidden rounded-2xl border', isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']"
                >
                    <!-- Domain header row -->
                    <button type="button" class="w-full text-left" @click="toggleDomain(domain.id)">
                        <div
                            :class="[
                                'flex items-center gap-4 border-b px-5 py-4 transition-colors',
                                expandedDomains.includes(domain.id) ? (isDark ? 'border-gray-700' : 'border-gray-100') : 'border-transparent',
                                isDark ? 'hover:bg-gray-700/30' : 'hover:bg-gray-50',
                            ]"
                        >
                            <span
                                :class="[
                                    'flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-xl text-sm font-bold',
                                    isDark ? 'bg-indigo-900/40 text-indigo-400' : 'bg-indigo-50 text-indigo-600',
                                ]"
                            >
                                {{ domain.number }}
                            </span>

                            <div class="min-w-0 flex-1">
                                <p :class="['truncate text-sm font-semibold', isDark ? 'text-gray-100' : 'text-gray-900']">
                                    {{ domain.name }}
                                </p>
                                <div class="mt-0.5 flex flex-wrap items-center gap-2">
                                    <p :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">
                                        {{ domain.objectives.length }} {{ domain.objectives.length === 1 ? 'quiz' : 'quizzes' }}
                                        <template v-if="domainCompletedCount(domain) > 0">
                                            ·
                                            <span :class="isDark ? 'text-emerald-400' : 'text-emerald-600'"
                                                >{{ domainCompletedCount(domain) }} completed</span
                                            >
                                        </template>
                                    </p>
                                    <!-- Domain proficiency badge -->
                                    <template v-if="getProficiency('domain', domain.id)">
                                        <span :class="['text-gray-300', isDark ? 'text-gray-600' : 'text-gray-300']">·</span>
                                        <div class="flex items-center gap-1.5">
                                            <div class="flex items-center gap-0.5">
                                                <span
                                                    v-for="i in 6"
                                                    :key="i"
                                                    :class="[
                                                        'h-1.5 w-1.5 rounded-full',
                                                        i <= (getProficiency('domain', domain.id)!.proficiency_level ?? 0)
                                                            ? proficiencyLevelColor(getProficiency('domain', domain.id)!.proficiency_level).replace(
                                                                  'text-',
                                                                  'bg-',
                                                              )
                                                            : isDark
                                                              ? 'bg-gray-600'
                                                              : 'bg-gray-300',
                                                    ]"
                                                />
                                            </div>
                                            <span
                                                :class="[
                                                    'text-xs font-semibold',
                                                    proficiencyLevelColor(getProficiency('domain', domain.id)!.proficiency_level),
                                                ]"
                                            >
                                                {{ getProficiency('domain', domain.id)!.proficiency_label }}
                                            </span>
                                            <span
                                                :class="[
                                                    'text-xs',
                                                    (getProficiency('domain', domain.id)!.coverage ?? 0) < 50
                                                        ? isDark
                                                            ? 'text-amber-400'
                                                            : 'text-amber-600'
                                                        : isDark
                                                          ? 'text-gray-500'
                                                          : 'text-gray-400',
                                                ]"
                                            >
                                                · {{ coveredCount(domain.objectives.length, getProficiency('domain', domain.id)!.coverage) }}/{{
                                                    domain.objectives.length
                                                }}
                                                assessed
                                            </span>
                                        </div>
                                    </template>
                                </div>
                            </div>

                            <!-- Mini pip track -->
                            <div class="hidden shrink-0 items-center gap-1 sm:flex">
                                <template v-for="obj in domain.objectives" :key="obj.id">
                                    <div
                                        :class="[
                                            'h-1.5 w-1.5 rounded-full',
                                            getLatestAssessment(obj.id)?.status === 'completed'
                                                ? isDark
                                                    ? 'bg-emerald-400'
                                                    : 'bg-emerald-500'
                                                : getLatestAssessment(obj.id)?.status === 'in_progress'
                                                  ? isDark
                                                      ? 'bg-amber-400'
                                                      : 'bg-amber-500'
                                                  : isDark
                                                    ? 'bg-gray-600'
                                                    : 'bg-gray-300',
                                        ]"
                                    />
                                </template>
                            </div>

                            <ChevronDownIcon
                                :class="[
                                    'h-4 w-4 shrink-0 transition-transform duration-200',
                                    expandedDomains.includes(domain.id) ? 'rotate-180' : '',
                                    isDark ? 'text-gray-500' : 'text-gray-400',
                                ]"
                            />
                        </div>
                    </button>

                    <!-- Quiz rows -->
                    <div v-if="expandedDomains.includes(domain.id)" :class="['divide-y', isDark ? 'divide-gray-700/60' : 'divide-gray-100']">
                        <div
                            v-for="obj in domain.objectives"
                            :key="obj.id"
                            :class="[
                                'flex items-center gap-4 px-5 py-3.5 transition-colors',
                                isDark ? 'hover:bg-gray-700/30' : 'hover:bg-gray-50/60',
                            ]"
                        >
                            <!-- Status icon -->
                            <div class="h-5 w-5 shrink-0">
                                <CheckCircleSolid
                                    v-if="getLatestAssessment(obj.id)?.status === 'completed'"
                                    :class="isDark ? 'text-emerald-400' : 'text-emerald-500'"
                                    class="h-5 w-5"
                                />
                                <ClockIcon
                                    v-else-if="getLatestAssessment(obj.id)?.status === 'in_progress'"
                                    :class="isDark ? 'text-amber-400' : 'text-amber-500'"
                                    class="h-5 w-5"
                                />
                                <div v-else :class="['h-5 w-5 rounded-full border-2', isDark ? 'border-gray-600' : 'border-gray-300']" />
                            </div>

                            <!-- Objective info -->
                            <div class="min-w-0 flex-1">
                                <div class="mb-0.5 flex flex-wrap items-center gap-2">
                                    <span :class="['font-mono text-xs font-semibold', isDark ? 'text-indigo-400' : 'text-indigo-500']">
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
                                        {{ getLatestAssessment(obj.id)!.responses?.length ?? 0 }}/{{
                                            getLatestAssessment(obj.id)!.total_questions ?? obj.questions_count
                                        }}
                                        answered
                                    </span>
                                    <!-- Objective mastery badge -->
                                    <span
                                        v-if="getProficiency('objective', obj.id)"
                                        :class="[
                                            'inline-flex items-center gap-1 rounded px-1.5 py-0.5 text-xs font-semibold',
                                            getProficiency('objective', obj.id)!.proficiency_level! >= 5
                                                ? isDark
                                                    ? 'bg-emerald-900/40 text-emerald-400'
                                                    : 'bg-emerald-100 text-emerald-700'
                                                : getProficiency('objective', obj.id)!.proficiency_level! >= 3
                                                  ? isDark
                                                      ? 'bg-amber-900/40 text-amber-400'
                                                      : 'bg-amber-100 text-amber-700'
                                                  : isDark
                                                    ? 'bg-red-900/40 text-red-400'
                                                    : 'bg-red-100 text-red-700',
                                        ]"
                                    >
                                        {{ getProficiency('objective', obj.id)!.proficiency_label }}
                                    </span>
                                </div>
                                <p :class="['text-sm leading-snug', isDark ? 'text-gray-200' : 'text-gray-800']">
                                    {{ obj.name }}
                                </p>
                            </div>

                            <!-- Action buttons -->
                            <div class="flex shrink-0 items-center gap-2">
                                <template v-if="!getLatestAssessment(obj.id)">
                                    <Link
                                        v-if="obj.questions_count > 0"
                                        :href="route('learn.objectives.test.show', [product.slug, obj.slug])"
                                        :class="[
                                            'inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors',
                                            isDark ? 'bg-indigo-600 text-white hover:bg-indigo-500' : 'bg-indigo-600 text-white hover:bg-indigo-700',
                                        ]"
                                    >
                                        <PlayIcon class="h-3 w-3" />
                                        Start
                                    </Link>
                                    <span
                                        v-else
                                        :class="[
                                            'inline-flex cursor-not-allowed items-center rounded-lg px-3 py-1.5 text-xs font-medium',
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
                                            'inline-flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors',
                                            isDark ? 'bg-amber-600 text-white hover:bg-amber-500' : 'bg-amber-500 text-white hover:bg-amber-600',
                                        ]"
                                    >
                                        Continue
                                    </Link>
                                </template>

                                <template v-else>
                                    <Link
                                        :href="route('learn.objectives.test.review', [product.slug, obj.slug, getLatestAssessment(obj.id)!.id])"
                                        :class="[
                                            'inline-flex items-center rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors',
                                            isDark ? 'bg-gray-700 text-gray-200 hover:bg-gray-600' : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                                        ]"
                                    >
                                        Review
                                    </Link>
                                    <Link
                                        :href="route('learn.objectives.test.show', [product.slug, obj.slug])"
                                        :class="[
                                            'inline-flex items-center rounded-lg border px-3 py-1.5 text-xs font-semibold transition-colors',
                                            isDark
                                                ? 'border-gray-600 text-gray-400 hover:bg-gray-700 hover:text-gray-200'
                                                : 'border-gray-200 text-gray-600 hover:bg-gray-50',
                                        ]"
                                    >
                                        Retake
                                    </Link>
                                </template>

                                <Link
                                    v-if="getLatestAssessment(obj.id)"
                                    :href="route('learn.objectives.test.attempts', [product.slug, obj.slug])"
                                    :class="[
                                        'inline-flex h-8 w-8 items-center justify-center rounded-lg transition-colors',
                                        isDark
                                            ? 'text-gray-400 hover:bg-gray-700 hover:text-gray-200'
                                            : 'text-gray-500 hover:bg-gray-100 hover:text-gray-700',
                                    ]"
                                    title="View attempt history"
                                >
                                    <ChartBarIcon class="h-4 w-4" />
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>
