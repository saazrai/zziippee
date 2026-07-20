<template>
    <AdminLayout page-title="Study Notes">
        <div class="container mx-auto px-4 py-8 text-gray-900 dark:text-white">
            <div class="mb-8 flex flex-col items-start justify-between md:flex-row md:items-center">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Study Notes Workspace</h1>
                    <p class="text-gray-600 dark:text-gray-300">Choose a course to open topic-level study note management.</p>
                </div>
                <Link
                    :href="route('admin.content.study-notes.generate')"
                    class="mt-4 inline-flex items-center rounded-md bg-emerald-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-emerald-700 md:mt-0 dark:bg-emerald-700 dark:hover:bg-emerald-800"
                >
                    Global Generate Workspace
                </Link>
            </div>

            <div v-if="courses.length" class="grid grid-cols-1 gap-5 md:grid-cols-2 xl:grid-cols-3">
                <Link
                    v-for="course in courses"
                    :key="course.id"
                    :href="
                        course.workspace_product_slug ? route('admin.learn.study-notes.workspace', { product: course.workspace_product_slug }) : '#'
                    "
                    :class="[
                        'rounded-xl border border-gray-200 bg-white p-5 transition-all dark:border-gray-700 dark:bg-gray-800',
                        course.workspace_product_slug
                            ? 'hover:border-blue-400 hover:shadow-md dark:hover:border-blue-500'
                            : 'cursor-not-allowed opacity-60',
                    ]"
                    @click="!course.workspace_product_slug && $event.preventDefault()"
                >
                    <div class="mb-3 flex items-center justify-between">
                        <h2 class="line-clamp-2 text-lg font-semibold text-gray-900 dark:text-white">{{ course.name }}</h2>
                        <span class="rounded-full bg-gray-100 px-2 py-1 text-xs text-gray-700 dark:bg-gray-700 dark:text-gray-300">
                            {{ course.code || 'Course' }}
                        </span>
                    </div>
                    <p class="mb-4 line-clamp-2 text-sm text-gray-600 dark:text-gray-400">
                        {{ course.description || 'Open this course to view topics and manage study notes.' }}
                    </p>
                    <div class="grid grid-cols-3 gap-2 text-center text-xs">
                        <div class="rounded bg-gray-50 p-2 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                            <div class="font-semibold">{{ course.domains_count }}</div>
                            <div>Domains</div>
                        </div>
                        <div class="rounded bg-gray-50 p-2 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                            <div class="font-semibold">{{ course.products_count }}</div>
                            <div>Products</div>
                        </div>
                        <div class="rounded bg-gray-50 p-2 text-gray-700 dark:bg-gray-700 dark:text-gray-200">
                            <div class="font-semibold">{{ course.study_notes_count }}</div>
                            <div>Notes</div>
                        </div>
                    </div>
                </Link>
            </div>

            <div v-else class="py-16 text-center">
                <p class="text-gray-600 dark:text-gray-400">No courses found.</p>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

defineProps({
    courses: {
        type: Array,
        default: () => [],
    },
});
</script>
