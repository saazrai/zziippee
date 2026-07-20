<script setup lang="ts">
import MainLayout from '@/layouts/MainLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { ArrowRight, BookOpen, GraduationCap, LayoutList, Plus, Settings, Shield, Trophy } from 'lucide-vue-next';
import { computed } from 'vue';

interface Enrollment {
    id: number;
    course: { name: string | null; code: string | null };
    product: { name: string; slug: string } | null;
    enrolled_at: string | null;
}

interface RecentResult {
    id: string;
    type: 'exam' | 'objective';
    label: string;
    product: string | null;
    score: number;
    correct: number;
    total: number;
    completed_at: string | null;
    url: string | null;
}

const props = defineProps<{
    enrollments: Enrollment[];
    stats: {
        enrolledCourses: number;
        examsCompleted: number;
        bestScore: number | null;
        averageScore: number | null;
    };
    recentResults: RecentResult[];
}>();

const page = usePage();
const firstName = computed(() => {
    const name = (page.props.auth?.user as { name?: string } | undefined)?.name ?? '';
    return name.split(' ')[0] || name;
});

const statCards = computed(() => [
    { label: 'Enrolled courses', value: String(props.stats.enrolledCourses) },
    { label: 'Exams completed', value: String(props.stats.examsCompleted) },
    { label: 'Best exam score', value: props.stats.bestScore !== null ? `${props.stats.bestScore}%` : '—' },
    { label: 'Average exam score', value: props.stats.averageScore !== null ? `${props.stats.averageScore}%` : '—' },
]);

function formatDate(iso: string | null): string {
    if (!iso) return '—';
    return new Date(iso).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' });
}

function scoreBadgeClass(score: number): string {
    if (score >= 80) return 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-900/30 dark:text-emerald-300 dark:border-emerald-700';
    if (score >= 70) return 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-900/30 dark:text-amber-300 dark:border-amber-700';
    return 'bg-red-50 text-red-700 border-red-200 dark:bg-red-900/30 dark:text-red-300 dark:border-red-700';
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
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Pick up where you left off, or review your latest results.</p>
        </div>

        <!-- Stats -->
        <div class="mb-8 grid grid-cols-2 gap-4 lg:grid-cols-4">
            <div
                v-for="stat in statCards"
                :key="stat.label"
                class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800"
            >
                <p class="text-xs text-gray-500 dark:text-gray-400">{{ stat.label }}</p>
                <p class="mt-1.5 text-2xl font-bold text-gray-900 tabular-nums dark:text-white">{{ stat.value }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 items-start gap-6 xl:grid-cols-3">
            <!-- Continue learning -->
            <section class="rounded-2xl border border-gray-200 bg-white shadow-sm xl:col-span-2 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between gap-3 border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                    <div>
                        <h2 class="text-base font-semibold text-gray-900 dark:text-white">Continue learning</h2>
                        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Your active enrollments</p>
                    </div>
                    <Link
                        :href="route('certifications.index')"
                        class="inline-flex shrink-0 items-center gap-1.5 rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-semibold text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                    >
                        <Plus class="h-3.5 w-3.5" />
                        Add a course
                    </Link>
                </div>

                <!-- Empty state -->
                <div v-if="enrollments.length === 0" class="p-10 text-center">
                    <GraduationCap class="mx-auto mb-3 h-10 w-10 text-gray-300 dark:text-gray-600" />
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">You're not enrolled in any course yet</p>
                    <p class="mt-1 mb-4 text-xs text-gray-500 dark:text-gray-400">Browse certifications to start preparing for your exam.</p>
                    <Link
                        :href="route('certifications.index')"
                        class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-700"
                    >
                        Browse certifications
                        <ArrowRight class="h-4 w-4" />
                    </Link>
                </div>

                <ul v-else class="divide-y divide-gray-200 dark:divide-gray-700">
                    <li v-for="enrollment in enrollments" :key="enrollment.id" class="flex items-center gap-4 px-6 py-4">
                        <div
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 text-[11px] font-bold tracking-wide text-white"
                        >
                            {{ enrollment.course.code || '—' }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-gray-900 dark:text-white">
                                {{ enrollment.product?.name || enrollment.course.name }}
                            </p>
                            <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Enrolled {{ formatDate(enrollment.enrolled_at) }}</p>
                        </div>
                        <Link
                            v-if="enrollment.product"
                            :href="route('learn.product', enrollment.product.slug)"
                            class="inline-flex shrink-0 items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-xs font-semibold text-white transition-colors hover:bg-indigo-700"
                        >
                            Continue
                            <ArrowRight class="h-3.5 w-3.5" />
                        </Link>
                    </li>
                </ul>
            </section>

            <!-- Recent results -->
            <section class="rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Recent results</h2>
                    <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">Latest practice quizzes & exams</p>
                </div>

                <div v-if="recentResults.length === 0" class="p-8 text-center">
                    <Trophy class="mx-auto mb-3 h-8 w-8 text-gray-300 dark:text-gray-600" />
                    <p class="text-sm text-gray-600 dark:text-gray-400">No results yet</p>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-500">Take a practice quiz or exam to see your performance here.</p>
                </div>

                <ul v-else class="divide-y divide-gray-200 dark:divide-gray-700">
                    <li v-for="result in recentResults" :key="result.id" class="px-5 py-3.5">
                        <component :is="result.url ? Link : 'div'" :href="result.url ?? undefined" class="group flex items-center gap-3">
                            <span
                                :class="[
                                    'w-14 shrink-0 rounded-lg border px-2 py-1 text-center text-xs font-bold tabular-nums',
                                    scoreBadgeClass(result.score),
                                ]"
                            >
                                {{ result.score }}%
                            </span>
                            <div class="min-w-0 flex-1">
                                <p
                                    class="truncate text-sm font-medium text-gray-800 dark:text-gray-200"
                                    :class="result.url ? 'group-hover:text-indigo-600 dark:group-hover:text-indigo-400' : ''"
                                >
                                    {{ result.label }}
                                </p>
                                <p class="mt-0.5 truncate text-xs text-gray-500 dark:text-gray-400">
                                    {{ result.correct }}/{{ result.total }} correct
                                    <template v-if="result.product"> · {{ result.product }}</template>
                                    · {{ formatDate(result.completed_at) }}
                                </p>
                            </div>
                            <ArrowRight
                                v-if="result.url"
                                class="h-4 w-4 shrink-0 text-gray-300 transition-colors group-hover:text-indigo-500 dark:text-gray-600"
                            />
                        </component>
                    </li>
                </ul>
            </section>
        </div>

        <!-- Quick links -->
        <h2 class="mt-8 mb-4 text-base font-semibold text-gray-900 dark:text-white">Explore</h2>
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <Link
                :href="route('library.index')"
                class="group flex items-start gap-3.5 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-indigo-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:hover:border-indigo-600"
            >
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300"
                >
                    <BookOpen class="h-5 w-5" />
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900 group-hover:text-indigo-600 dark:text-white dark:group-hover:text-indigo-400">
                        My library
                    </p>
                    <p class="mt-0.5 text-xs text-gray-600 dark:text-gray-400">All your enrolled courses in one place.</p>
                </div>
            </Link>

            <Link
                :href="route('certifications.index')"
                class="group flex items-start gap-3.5 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-indigo-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:hover:border-indigo-600"
            >
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-emerald-100 text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-300"
                >
                    <GraduationCap class="h-5 w-5" />
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900 group-hover:text-indigo-600 dark:text-white dark:group-hover:text-indigo-400">
                        Certifications
                    </p>
                    <p class="mt-0.5 text-xs text-gray-600 dark:text-gray-400">Browse products and enroll in new certifications.</p>
                </div>
            </Link>

            <Link
                :href="route('assessments.pbqs.index')"
                class="group flex items-start gap-3.5 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-indigo-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:hover:border-indigo-600"
            >
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300"
                >
                    <LayoutList class="h-5 w-5" />
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900 group-hover:text-indigo-600 dark:text-white dark:group-hover:text-indigo-400">
                        PBQ assessments
                    </p>
                    <p class="mt-0.5 text-xs text-gray-600 dark:text-gray-400">Practice performance-based questions.</p>
                </div>
            </Link>

            <Link
                :href="route('settings.profile')"
                class="group flex items-start gap-3.5 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm transition hover:border-indigo-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:hover:border-indigo-600"
            >
                <div
                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-gray-700 dark:bg-gray-700 dark:text-gray-300"
                >
                    <Settings class="h-5 w-5" />
                </div>
                <div class="min-w-0">
                    <p class="text-sm font-semibold text-gray-900 group-hover:text-indigo-600 dark:text-white dark:group-hover:text-indigo-400">
                        Profile & settings
                    </p>
                    <p class="mt-0.5 text-xs text-gray-600 dark:text-gray-400">Update your account and preferences.</p>
                </div>
            </Link>
        </div>

        <!-- Admin shortcut -->
        <div
            v-if="$page.props.auth?.roles && ($page.props.auth.roles.includes('admin') || $page.props.auth.roles.includes('super-admin'))"
            class="mt-8 rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-700 dark:bg-gray-800"
        >
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div class="flex items-start gap-3">
                    <Shield class="mt-0.5 h-6 w-6 shrink-0 text-indigo-600 dark:text-indigo-400" />
                    <div>
                        <p class="font-semibold text-gray-900 dark:text-white">Admin</p>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Manage catalog, users, and orders from the admin panel.</p>
                    </div>
                </div>
                <Link
                    :href="route('admin.dashboard')"
                    class="inline-flex shrink-0 items-center justify-center rounded-lg bg-gray-900 px-4 py-2 text-sm font-medium text-white transition-opacity hover:opacity-90 dark:bg-gray-100 dark:text-gray-900"
                >
                    Open admin panel
                </Link>
            </div>
        </div>
    </MainLayout>
</template>
