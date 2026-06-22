<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import MainLayout from '@/layouts/MainLayout.vue';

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
const totalDomains = computed(() =>
    props.enrollments.reduce((sum, item) => sum + (item.course.domains?.length || 0), 0)
);
const totalTopics = computed(() =>
    props.enrollments.reduce((sum, item) => {
        const domainTopics = (item.course.domains || []).reduce((domainSum, domain) => {
            if (domain.lessons?.length) {
                return (
                    domainSum +
                    domain.lessons.reduce((ls, lesson) => ls + (lesson.topics?.length || 0), 0)
                );
            }
            return domainSum + (domain.topics?.length || 0);
        }, 0);
        return sum + domainTopics;
    }, 0)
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

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Enrolled Courses</p>
                    <p class="text-3xl font-semibold text-gray-900 dark:text-white mt-2">{{ enrolledCount }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Domains Available</p>
                    <p class="text-3xl font-semibold text-gray-900 dark:text-white mt-2">{{ totalDomains }}</p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <p class="text-sm text-gray-600 dark:text-gray-400">Topics Available</p>
                    <p class="text-3xl font-semibold text-gray-900 dark:text-white mt-2">{{ totalTopics }}</p>
                </div>
            </div>

            <section class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700">
                <div class="p-6 border-b border-gray-200 dark:border-gray-700 flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-semibold text-gray-900 dark:text-white">My Enrolled Courses</h2>
                        <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Start by picking a course to continue where you left off.</p>
                    </div>
                    <Link
                        :href="route('certifications.index')"
                        class="shrink-0 inline-flex items-center px-3.5 py-2 rounded-lg text-sm font-medium border border-gray-200 dark:border-gray-600 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition-colors"
                    >
                        Browse certifications
                    </Link>
                </div>

                <div v-if="enrollments.length === 0" class="p-8 text-center">
                    <p class="text-sm text-gray-600 dark:text-gray-400 mb-4">You have not enrolled in a course yet.</p>
                    <Link
                        :href="route('certifications.index')"
                        class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors"
                    >
                        Browse certifications
                    </Link>
                </div>

                <div v-else class="divide-y divide-gray-200 dark:divide-gray-700">
                    <div
                        v-for="enrollment in enrollments"
                        :key="enrollment.id"
                        class="p-6 flex flex-col md:flex-row md:items-center md:justify-between gap-5"
                    >
                        <div class="flex items-start gap-4 min-w-0">
                            <div
                                v-if="enrollment.course.logo_path"
                                class="w-20 h-14 rounded-lg overflow-hidden flex-shrink-0 bg-gray-100 dark:bg-gray-700"
                            >
                                <img :src="enrollment.course.logo_path" :alt="enrollment.course.name" class="w-full h-full object-cover" />
                            </div>
                            <div
                                v-else
                                class="w-20 h-14 rounded-lg flex-shrink-0 bg-gradient-to-br from-blue-500 to-indigo-600"
                            />

                            <div class="min-w-0">
                                <p class="text-xs text-gray-500 dark:text-gray-400 mb-1">Course</p>
                                <h3 class="text-base font-semibold text-gray-900 dark:text-white truncate">{{ enrollment.course.name }}</h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ enrollment.course.vendor?.name || 'zziippee' }} - Enrolled {{ formatDate(enrollment.enrolled_at) }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            <span class="px-2.5 py-1 rounded-full text-xs font-medium bg-green-100 text-green-700 dark:bg-green-900/30 dark:text-green-400">
                                Active
                            </span>
                            <Link
                                :href="enrollment.product ? route('learn.product', enrollment.product.slug) : route('courses.progress', enrollment.id)"
                                class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors"
                            >
                                Continue
                            </Link>
                        </div>
                    </div>
                </div>
            </section>
    </MainLayout>
</template>
