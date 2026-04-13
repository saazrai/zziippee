<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3'
import MainLayout from '@/layouts/MainLayout.vue'
import { BookOpen, GraduationCap, LayoutList, Settings, Shield } from 'lucide-vue-next'

defineProps<{
    enrolledCoursesCount: number
}>()
</script>

<template>
    <Head title="Dashboard" />

    <MainLayout>
        <div class="mb-10">
            <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Dashboard</h1>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                Your home on zziippee. Open the learn hub to continue courses, or explore certifications.
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-10">
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <p class="text-sm text-gray-600 dark:text-gray-400">Enrolled courses</p>
                <p class="text-3xl font-semibold text-gray-900 dark:text-white mt-2">{{ enrolledCoursesCount }}</p>
            </div>
        </div>

        <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Quick links</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <Link
                :href="route('library.index')"
                class="group flex items-start gap-4 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-sm transition hover:border-indigo-300 dark:hover:border-indigo-600 hover:shadow-md"
            >
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-indigo-100 dark:bg-indigo-900/40 text-indigo-700 dark:text-indigo-300">
                    <BookOpen class="h-6 w-6" />
                </div>
                <div class="min-w-0">
                    <p class="font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">
                        Learn hub
                    </p>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        View enrolled courses and continue where you left off.
                    </p>
                </div>
            </Link>

            <Link
                :href="route('library.index')"
                class="group flex items-start gap-4 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-sm transition hover:border-indigo-300 dark:hover:border-indigo-600 hover:shadow-md"
            >
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-300">
                    <GraduationCap class="h-6 w-6" />
                </div>
                <div class="min-w-0">
                    <p class="font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">
                        Certifications
                    </p>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Browse products and enroll in new certifications.
                    </p>
                </div>
            </Link>

            <Link
                :href="route('assessments.pbqs.index')"
                class="group flex items-start gap-4 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-sm transition hover:border-indigo-300 dark:hover:border-indigo-600 hover:shadow-md"
            >
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-amber-100 dark:bg-amber-900/40 text-amber-800 dark:text-amber-300">
                    <LayoutList class="h-6 w-6" />
                </div>
                <div class="min-w-0">
                    <p class="font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">
                        PBQ assessments
                    </p>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Practice performance-based questions.
                    </p>
                </div>
            </Link>

            <Link
                :href="route('settings.profile')"
                class="group flex items-start gap-4 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6 shadow-sm transition hover:border-indigo-300 dark:hover:border-indigo-600 hover:shadow-md"
            >
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-lg bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                    <Settings class="h-6 w-6" />
                </div>
                <div class="min-w-0">
                    <p class="font-semibold text-gray-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-400">
                        Profile & settings
                    </p>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Update your account and preferences.
                    </p>
                </div>
            </Link>
        </div>

        <div
            v-if="$page.props.auth?.roles && ($page.props.auth.roles.includes('admin') || $page.props.auth.roles.includes('super-admin'))"
            class="mt-10 rounded-lg border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-6"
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
