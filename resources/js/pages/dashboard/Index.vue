<script setup lang="ts">
import { computed } from 'vue'
import { Head, Link, usePage } from '@inertiajs/vue3'
import MainLayout from '@/layouts/MainLayout.vue'
import {
    ArrowRight,
    BookOpen,
    GraduationCap,
    LayoutList,
    Plus,
    Settings,
    Shield,
    Trophy,
} from 'lucide-vue-next'

interface Enrollment {
    id: number
    course: { name: string | null; code: string | null }
    product: { name: string; slug: string } | null
    enrolled_at: string | null
}

interface RecentResult {
    id: string
    type: 'exam' | 'objective'
    label: string
    product: string | null
    score: number
    correct: number
    total: number
    completed_at: string | null
    url: string | null
}

const props = defineProps<{
    enrollments: Enrollment[]
    stats: {
        enrolledCourses: number
        examsCompleted: number
        bestScore: number | null
        averageScore: number | null
    }
    recentResults: RecentResult[]
}>()

const page = usePage()
const firstName = computed(() => {
    const name = (page.props.auth?.user as { name?: string } | undefined)?.name ?? ''
    return name.split(' ')[0] || name
})

const statCards = computed(() => [
    { label: 'Enrolled courses', value: String(props.stats.enrolledCourses) },
    { label: 'Exams completed', value: String(props.stats.examsCompleted) },
    { label: 'Best exam score', value: props.stats.bestScore !== null ? `${props.stats.bestScore}%` : '—' },
    { label: 'Average exam score', value: props.stats.averageScore !== null ? `${props.stats.averageScore}%` : '—' },
])

function formatDate(iso: string | null): string {
    if (!iso) return '—'
    return new Date(iso).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })
}

function scoreBadgeClass(score: number): string {
    if (score >= 80) return 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-700'
    if (score >= 70) return 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-700'
    return 'bg-red-50 text-red-700 border-red-200 dark:bg-red-900/30 dark:text-red-300 dark:border-red-700'
}
</script>

<template>
    <Head title="Dashboard" />

    <MainLayout pageTitle="Dashboard">
        <!-- Greeting -->
        <div class="mb-6">
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white">
                Welcome back<template v-if="firstName">, {{ firstName }}</template>
            </h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                Pick up where you left off, or review your latest results.
            </p>
        </div>

        <!-- Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
            <div
                v-for="stat in statCards"
                :key="stat.label"
                class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700 p-5"
            >
                <p class="text-xs text-gray-500 dark:text-gray-400">{{ stat.label }}</p>
                <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1.5 tabular-nums">{{ stat.value }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 items-start">
            <!-- Continue learning -->
            <section class="xl:col-span-2 bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-base font-semibold text-gray-900 dark:text-white">Continue learning</h2>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Your active enrollments</p>
                    </div>
                    <Link
                        :href="route('certifications.index')"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors shrink-0"
                    >
                        <Plus class="h-3.5 w-3.5" />
                        Add a course
                    </Link>
                </div>

                <!-- Empty state -->
                <div v-if="enrollments.length === 0" class="p-10 text-center">
                    <GraduationCap class="mx-auto h-10 w-10 text-gray-300 dark:text-gray-600 mb-3" />
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">You're not enrolled in any course yet</p>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-1 mb-4">Browse certifications to start preparing for your exam.</p>
                    <Link
                        :href="route('certifications.index')"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition-colors"
                    >
                        Browse certifications
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>

                <ul v-else class="divide-y divide-gray-200 dark:divide-gray-700">
                    <li
                        v-for="enrollment in enrollments"
                        :key="enrollment.id"
                        class="flex items-center gap-4 px-6 py-4"
                    >
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-white text-[11px] font-bold tracking-wide">
                            {{ enrollment.course.code || '—' }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-semibold text-gray-900 dark:text-white truncate">
                                {{ enrollment.product?.name || enrollment.course.name }}
                            </p>
                            <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                Enrolled {{ formatDate(enrollment.enrolled_at) }}
                            </p>
                        </div>
                        <Link
                            v-if="enrollment.product"
                            :href="route('learn.product', enrollment.product.slug)"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg transition-colors shrink-0"
                        >
                            Continue
                            <ArrowRight class="h-3.5 w-3.5" />
                        </Link>
                    </li>
                </ul>
            </section>

            <!-- Recent results -->
            <section class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm border border-gray-200 dark:border-gray-700">
                <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Recent results</h2>
                    <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">Latest practice quizzes & exams</p>
                </div>

                <div v-if="recentResults.length === 0" class="p-8 text-center">
                    <Trophy class="mx-auto h-8 w-8 text-gray-300 dark:text-gray-600 mb-3" />
                    <p class="text-sm text-gray-600 dark:text-gray-400">No results yet</p>
                    <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Take a practice quiz or exam to see your performance here.</p>
                </div>

                <ul v-else class="divide-y divide-gray-200 dark:divide-gray-700">
                    <li v-for="result in recentResults" :key="result.id" class="px-5 py-3.5">
                        <component
                            :is="result.url ? Link : 'div'"
                            :href="result.url ?? undefined"
                            class="flex items-center gap-3 group"
                        >
                            <span
                                :class="[
                                    'shrink-0 w-14 text-center text-xs font-bold px-2 py-1 rounded-lg border tabular-nums',
                                    scoreBadgeClass(result.score),
                                ]"
                            >
                                {{ result.score }}%
                            </span>
                            <div class="min-w-0 flex-1">
                                <p
                                    class="text-sm font-medium text-gray-800 dark:text-gray-200 truncate"
                                    :class="result.url ? 'group-hover:text-indigo-600 dark:group-hover:text-indigo-400' : ''"
                                >
                                    {{ result.label }}
                                </p>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5 truncate">
                                    {{ result.correct }}/{{ result.total }} correct
                                    <template v-if="result.product"> · {{ result.product }}</template>
                                    · {{ formatDate(result.completed_at) }}
                                </p>
                            </div>
                            <ArrowRight
                                v-if="result.url"
                                class="h-4 w-4 shrink-0 text-gray-300 dark:text-gray-600 group-hover:text-indigo-500 transition-colors"
                            />
                        </component>
                    </li>
                </ul>
            </section>
        </div>

        <!-- Quick links -->
        <h2 class="text-base font-semibold text-gray-900 dark:text-white mt-8 mb-4">Explore</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <Link
                :href="route('library.index')"
                class="group flex items-start gap-3.5 rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 shadow-sm transition hover:border-indigo-300 dark:hover:border-indigo-600 hover:shadow-md"
            >
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300">
                    <BookOpen class="h-5 w-5" />
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">
                        My library
                    </p>
                    <p class="mt-0.5 text-xs text-gray-600 dark:text-gray-400">
                        All your enrolled courses in one place.
                    </p>
                </div>
            </Link>

            <Link
                :href="route('certifications.index')"
                class="group flex items-start gap-3.5 rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 shadow-sm transition hover:border-indigo-300 dark:hover:border-indigo-600 hover:shadow-md"
            >
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300">
                    <GraduationCap class="h-5 w-5" />
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">
                        Certifications
                    </p>
                    <p class="mt-0.5 text-xs text-gray-600 dark:text-gray-400">
                        Browse products and enroll in new certifications.
                    </p>
                </div>
            </Link>

            <Link
                :href="route('assessments.pbqs.index')"
                class="group flex items-start gap-3.5 rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 shadow-sm transition hover:border-indigo-300 dark:hover:border-indigo-600 hover:shadow-md"
            >
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300">
                    <LayoutList class="h-5 w-5" />
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">
                        PBQ assessments
                    </p>
                    <p class="mt-0.5 text-xs text-gray-600 dark:text-gray-400">
                        Practice performance-based questions.
                    </p>
                </div>
            </Link>

            <Link
                :href="route('settings.profile')"
                class="group flex items-start gap-3.5 rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 shadow-sm transition hover:border-indigo-300 dark:hover:border-indigo-600 hover:shadow-md"
            >
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                    <Settings class="h-5 w-5" />
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">
                        Profile & settings
                    </p>
                    <p class="mt-0.5 text-xs text-gray-600 dark:text-gray-400">
                        Update your account and preferences.
                    </p>
                </div>
            </Link>
        </div>

        <!-- Admin shortcut -->
        <div
            v-if="$page.props.auth?.roles && ($page.props.auth.roles.includes('admin') || $page.props.auth.roles.includes('super-admin'))"
            class="mt-8 rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6"
        >
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div class="flex items-start gap-3">
                    <Shield class="h-6 w-6 text-indigo-600 dark:text-indigo-400 shrink-0 mt-0.5" />
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">Admin</p>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">
                            Manage catalog, users, and orders from the admin panel.
                        </p>
                    </div>
                </div>
                <Link
                    :href="route('admin.dashboard')"
                    class="inline-flex justify-center items-center px-4 py-2 bg-gray-900 dark:bg-gray-100 text-white dark:text-gray-900 text-sm font-medium rounded-lg hover:opacity-90 transition-opacity shrink-0"
                >
                    Open admin panel
                </Link>
            </div>
        </div>
    </MainLayout>
</template>
