<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import type { Course, Enrollment } from '@/types';
import { Head, Link } from '@inertiajs/vue3';

interface Domain {
    id: number;
    course_id: number;
    name: string;
    description?: string;
    number: number;
    topics?: Array<{
        id: number;
        domain_id: number;
        name: string;
        description?: string;
        is_active: boolean;
    }>;
}

interface Props {
    course: Course & {
        logo_path?: string | null;
        domains?: Domain[];
    };
    enrollment: Enrollment & {
        pivot?: {
            enrolled_at?: string;
            status?: string;
        };
    };
}

const props = defineProps<Props>();

const formatDuration = (minutes: number | null): string => {
    if (!minutes) return 'Not specified';
    const hours = Math.floor(minutes / 60);
    const mins = minutes % 60;
    return hours > 0 ? `${hours}h ${mins}m` : `${mins}m`;
};

const formatDate = (dateString: string): string => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
    });
};
</script>

<template>
    <Head :title="`${course.name} - Course Progress`" />

    <AppLayout>
        <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
            <!-- Hero Section -->
            <div class="relative overflow-hidden bg-white dark:bg-gray-800">
                <!-- Course Image Banner -->
                <div v-if="course.logo_path" class="h-48 w-full overflow-hidden md:h-64">
                    <img :src="course.logo_path" :alt="course.name" class="h-full w-full object-cover" />
                    <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent" />
                </div>

                <!-- Course Content Overlay -->
                <div class="absolute right-0 -bottom-12 left-0 px-6 lg:px-8">
                    <div class="mx-auto max-w-7xl">
                        <div class="rounded-xl bg-white p-6 shadow-lg lg:p-8 dark:bg-gray-800">
                            <!-- Header Row -->
                            <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                                <div class="flex-1">
                                    <div class="mb-3 flex items-center gap-3">
                                        <span
                                            v-if="course.code"
                                            class="rounded-lg bg-blue-100 px-3 py-1 text-sm font-semibold text-blue-700 dark:bg-blue-900 dark:text-blue-300"
                                        >
                                            {{ course.code }}
                                        </span>
                                        <span
                                            v-if="course.vendor"
                                            class="rounded-lg bg-gray-100 px-3 py-1 text-sm font-semibold text-gray-700 dark:bg-gray-700 dark:text-gray-300"
                                        >
                                            {{ course.vendor.name }}
                                        </span>
                                    </div>
                                    <h1 class="mb-3 text-3xl font-bold text-gray-900 lg:text-4xl dark:text-white">
                                        {{ course.name }}
                                    </h1>
                                    <p v-if="course.description" class="max-w-3xl text-lg leading-relaxed text-gray-600 dark:text-gray-400">
                                        {{ course.description }}
                                    </p>
                                </div>

                                <!-- Action Buttons -->
                                <div class="flex flex-shrink-0 flex-col gap-3 sm:flex-row">
                                    <Link
                                        :href="route('library.index')"
                                        class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-6 py-3 font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                                    >
                                        <svg class="mr-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                                        </svg>
                                        All Certifications
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="mx-auto mt-20 max-w-7xl px-6 lg:px-8">
                <!-- Course Info Bar -->
                <div class="mb-8 rounded-xl bg-white p-6 shadow-md dark:bg-gray-800">
                    <div class="flex flex-wrap items-center gap-6">
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-100 dark:bg-blue-900">
                                <svg class="h-5 w-5 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Enrolled</p>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">
                                    {{ formatDate(enrollment.enrolled_at || enrollment.pivot?.enrolled_at) }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-100 dark:bg-purple-900">
                                <svg class="h-5 w-5 text-purple-600 dark:text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 7h3m-3 7h3"
                                    />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Domains</p>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ course.domains?.length || 0 }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-100 dark:bg-green-900">
                                <svg class="h-5 w-5 text-green-600 dark:text-green-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Exam Duration</p>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ formatDuration(course.exam_duration_minutes) }}</p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-orange-100 dark:bg-orange-900">
                                <svg class="h-5 w-5 text-orange-600 dark:text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"
                                    />
                                </svg>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">Total Questions</p>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ course.total_questions || '--' }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Content Section -->
                <div class="overflow-hidden rounded-xl bg-white shadow-lg dark:bg-gray-800">
                    <div class="border-b border-gray-100 px-6 py-5 dark:border-gray-700">
                        <h2 class="flex items-center gap-2 text-xl font-bold text-gray-900 dark:text-white">
                            <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 19V9a2 2 0 00-2-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
                                />
                            </svg>
                            Course Content
                        </h2>
                        <p class="mt-1 text-gray-500 dark:text-gray-400">Review domains and topics to prepare for your exam</p>
                    </div>

                    <div v-if="!course.domains || course.domains.length === 0" class="px-6 py-12 text-center">
                        <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 dark:bg-gray-700">
                            <svg class="h-8 w-8 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"
                                />
                            </svg>
                        </div>
                        <p class="text-lg text-gray-500 dark:text-gray-400">No course content available yet</p>
                    </div>

                    <div v-else class="divide-y divide-gray-100 dark:divide-gray-700">
                        <div v-for="domain in course.domains" :key="domain.id">
                            <!-- Domain Header -->
                            <div
                                class="cursor-pointer bg-gradient-to-r from-gray-50 to-white px-6 py-4 transition-colors hover:from-blue-50 hover:to-white dark:from-gray-700 dark:to-gray-800 dark:hover:from-blue-900/20 dark:hover:to-gray-800"
                            >
                                <div class="flex items-center justify-between">
                                    <div class="flex flex-1 items-center gap-4">
                                        <div class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg bg-blue-600">
                                            <span class="text-sm font-bold text-white">{{ domain.number }}</span>
                                        </div>
                                        <div>
                                            <h3 class="text-lg font-semibold text-gray-900 dark:text-white">{{ domain.name }}</h3>
                                            <p v-if="domain.description" class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                                                {{ domain.description }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <span class="text-sm text-gray-500 dark:text-gray-400">{{ domain.topics?.length || 0 }} topics</span>
                                        <svg
                                            class="h-5 w-5 text-gray-400 transition-colors group-hover:text-blue-600"
                                            fill="none"
                                            viewBox="0 0 24 24"
                                            stroke="currentColor"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Topics List -->
                            <div v-if="domain.topics && domain.topics.length > 0" class="bg-white dark:bg-gray-800">
                                <div class="border-b border-gray-100 bg-gray-50 px-6 py-3 dark:border-gray-700 dark:bg-gray-700/50">
                                    <p class="text-sm font-medium text-gray-600 dark:text-gray-300">Topics</p>
                                </div>
                                <div class="divide-y divide-gray-50 dark:divide-gray-700">
                                    <div
                                        v-for="topic in domain.topics"
                                        :key="topic.id"
                                        class="group/item flex items-center justify-between px-6 py-4 transition-colors hover:bg-blue-50 dark:hover:bg-blue-900/20"
                                    >
                                        <div class="flex items-center gap-3">
                                            <div
                                                class="flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full border-2"
                                                :class="topic.is_active ? 'border-blue-600' : 'border-gray-300 dark:border-gray-600'"
                                            >
                                                <div
                                                    class="h-3 w-3 rounded-full"
                                                    :class="topic.is_active ? 'bg-blue-600' : 'bg-gray-300 dark:bg-gray-600'"
                                                />
                                            </div>
                                            <div>
                                                <p class="font-medium text-gray-900 dark:text-white">{{ topic.name }}</p>
                                                <p v-if="topic.description" class="text-sm text-gray-500 dark:text-gray-400">
                                                    {{ topic.description }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <Link
                                                v-if="topic.is_active"
                                                :href="route('courses.progress', { course: course.id, module: domain.id, topic: topic.id })"
                                                class="flex items-center gap-1 text-sm font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                                            >
                                                Review
                                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                                </svg>
                                            </Link>
                                            <span v-else-if="!topic.is_active" class="text-sm text-gray-400 dark:text-gray-500"> Inactive </span>
                                            <span v-else class="text-sm text-gray-400 dark:text-gray-500"> Enroll to access </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Action Footer -->
                <div class="mt-8 flex flex-col justify-between gap-4 sm:flex-row">
                    <Link
                        :href="route('library.index')"
                        class="inline-flex items-center justify-center rounded-xl border border-gray-300 bg-white px-6 py-3 font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                    >
                        <svg class="mr-2 h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        Back to Certifications
                    </Link>
                    <Link
                        :href="route('library.index')"
                        class="inline-flex items-center justify-center rounded-xl border border-transparent bg-gradient-to-r from-blue-600 to-indigo-600 px-6 py-3 font-medium text-white shadow-md transition-all hover:from-blue-700 hover:to-indigo-700 hover:shadow-lg"
                    >
                        View learn hub
                        <svg class="ml-2 h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </Link>
                </div>
            </div>
        </div>
    </AppLayout>
</template>
