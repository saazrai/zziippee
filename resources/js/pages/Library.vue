<script setup lang="ts">
import MainLayout from '@/layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

interface CourseEnrollment {
    id: number;
    course: {
        id: number;
        name: string;
        slug?: string;
        description?: string;
        logo_path?: string | null;
        vendor?: {
            id: number;
            name: string;
            code: string;
        };
        domains?: Array<{
            id: number;
            number: number;
            name: string;
            topics?: Array<{ id: number; name: string }>;
            lessons?: Array<{ id: number; topics?: Array<{ id: number; name: string }> }>;
        }>;
    };
    product?: {
        id: number;
        name: string;
        slug: string;
    } | null;
    enrolled_at: string;
    status: string;
}

const props = defineProps<{
    enrollments: CourseEnrollment[];
}>();

const enrolledCount = computed(() => props.enrollments.length);
const totalDomains = computed(() => props.enrollments.reduce((sum, item) => sum + (item.course.domains?.length || 0), 0));
const totalTopics = computed(() =>
    props.enrollments.reduce((sum, item) => {
        const domainTopics = (item.course.domains || []).reduce((domainSum, domain) => {
            if (domain.lessons?.length) {
                return domainSum + domain.lessons.reduce((ls, lesson) => ls + (lesson.topics?.length || 0), 0);
            }
            return domainSum + (domain.topics?.length || 0);
        }, 0);
        return sum + domainTopics;
    }, 0),
);

const formatDate = (dateString: string): string => {
    if (!dateString) {
        return '-';
    }

    return new Date(dateString).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
    });
};
</script>

<template>
    <Head title="My Library" />

    <MainLayout pageTitle="My Library">
        <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-3">
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <p class="text-sm text-gray-600 dark:text-gray-400">Enrolled Courses</p>
                <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-white">{{ enrolledCount }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <p class="text-sm text-gray-600 dark:text-gray-400">Domains Available</p>
                <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-white">{{ totalDomains }}</p>
            </div>
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <p class="text-sm text-gray-600 dark:text-gray-400">Topics Available</p>
                <p class="mt-2 text-3xl font-semibold text-gray-900 dark:text-white">{{ totalTopics }}</p>
            </div>
        </div>

        <section class="rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="flex items-center justify-between gap-4 border-b border-gray-200 p-6 dark:border-gray-700">
                <div>
                    <h2 class="text-xl font-semibold text-gray-900 dark:text-white">My Enrolled Courses</h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Start by picking a course to continue where you left off.</p>
                </div>
                <Link
                    :href="route('certifications.index')"
                    class="inline-flex shrink-0 items-center rounded-lg border border-gray-200 px-3.5 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Browse certifications
                </Link>
            </div>

            <div v-if="enrollments.length === 0" class="p-8 text-center">
                <p class="mb-4 text-sm text-gray-600 dark:text-gray-400">You have not enrolled in a course yet.</p>
                <Link
                    :href="route('certifications.index')"
                    class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                >
                    Browse certifications
                </Link>
            </div>

            <div v-else class="divide-y divide-gray-200 dark:divide-gray-700">
                <div
                    v-for="enrollment in enrollments"
                    :key="enrollment.id"
                    class="flex flex-col gap-5 p-6 md:flex-row md:items-center md:justify-between"
                >
                    <div class="flex min-w-0 items-start gap-4">
                        <div
                            v-if="enrollment.course.logo_path"
                            class="h-14 w-20 flex-shrink-0 overflow-hidden rounded-lg bg-gray-100 dark:bg-gray-700"
                        >
                            <img :src="enrollment.course.logo_path" :alt="enrollment.course.name" class="h-full w-full object-cover" />
                        </div>
                        <div v-else class="h-14 w-20 flex-shrink-0 rounded-lg bg-gradient-to-br from-blue-500 to-indigo-600" />

                        <div class="min-w-0">
                            <p class="mb-1 text-xs text-gray-500 dark:text-gray-400">Course</p>
                            <h3 class="truncate text-base font-semibold text-gray-900 dark:text-white">{{ enrollment.course.name }}</h3>
                            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                                {{ enrollment.course.vendor?.name || 'zziippee' }} - Enrolled {{ formatDate(enrollment.enrolled_at) }}
                            </p>
                        </div>
                    </div>

                    <div class="flex items-center gap-3">
                        <span
                            class="rounded-full bg-green-100 px-2.5 py-1 text-xs font-medium text-green-700 dark:bg-green-900/30 dark:text-green-400"
                        >
                            Active
                        </span>
                        <Link
                            :href="enrollment.product ? route('learn.product', enrollment.product.slug) : route('courses.progress', enrollment.id)"
                            class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                        >
                            Continue
                        </Link>
                    </div>
                </div>
            </div>
        </section>
    </MainLayout>
</template>
