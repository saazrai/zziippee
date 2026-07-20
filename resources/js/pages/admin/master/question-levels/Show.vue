<template>
    <AdminLayout>
        <div class="px-4 py-8 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6">
                <div class="sm:flex sm:items-center sm:justify-between">
                    <div>
                        <h1 class="text-3xl font-bold text-gray-900 dark:text-white">{{ level.name }} {{ level.code }}</h1>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Question Level L{{ level.level }} - {{ level.description }}</p>
                    </div>
                    <div class="mt-4 flex space-x-3 sm:mt-0">
                        <Link
                            :href="route('admin.master.question-levels.edit', level.id)"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors duration-200 hover:bg-indigo-700"
                        >
                            Edit Level
                        </Link>
                        <Link
                            :href="route('admin.master.question-levels.index')"
                            class="rounded-lg bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition-colors duration-200 hover:bg-gray-50 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
                        >
                            Back to List
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Detail Cards -->
            <div class="grid grid-cols-1 gap-6">
                <!-- Main Details -->
                <div class="rounded-lg bg-white shadow-sm dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Level Details</h2>
                    </div>
                    <div class="px-6 py-4">
                        <dl class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Code</dt>
                                <dd class="mt-1">
                                    <span
                                        class="inline-flex items-center rounded-md bg-indigo-50 px-2.5 py-1 text-sm font-medium text-indigo-700 dark:bg-indigo-900/20 dark:text-indigo-400"
                                    >
                                        {{ level.code }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Level Number</dt>
                                <dd class="mt-1">
                                    <span
                                        class="inline-flex items-center rounded-md bg-indigo-50 px-2.5 py-1 text-sm font-medium text-indigo-700 dark:bg-indigo-900/20 dark:text-indigo-400"
                                    >
                                        Level {{ level.level }}
                                    </span>
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Sort Order</dt>
                                <dd class="mt-1 text-sm text-gray-900 dark:text-gray-300">
                                    {{ level.sort_order }}
                                </dd>
                            </div>
                            <div>
                                <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                                <dd class="mt-1">
                                    <span
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                        :class="
                                            level.is_active
                                                ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400'
                                                : 'bg-gray-100 text-gray-800 dark:bg-gray-900/20 dark:text-gray-400'
                                        "
                                    >
                                        {{ level.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </dd>
                            </div>
                        </dl>
                    </div>
                </div>

                <!-- Description -->
                <div class="rounded-lg bg-white shadow-sm dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Description</h2>
                    </div>
                    <div class="px-6 py-4">
                        <div class="prose prose-sm dark:prose-invert max-w-none">
                            <p class="text-gray-600 dark:text-gray-300">{{ level.description }}</p>
                        </div>
                    </div>
                </div>

                <!-- Statistics -->
                <div class="rounded-lg bg-white shadow-sm dark:bg-gray-800">
                    <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                        <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Statistics</h2>
                    </div>
                    <div class="grid grid-cols-1 gap-4 px-6 py-4 sm:grid-cols-4">
                        <div class="text-center">
                            <p class="text-3xl font-bold text-indigo-600 dark:text-indigo-400">{{ level.questions_count }}</p>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Questions at this level</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';

const props = defineProps({
    level: {
        type: Object,
        required: true,
        default: () => ({
            id: null,
            name: '',
            code: '',
            level: 1,
            sort_order: 1,
            description: '',
            is_active: true,
            questions_count: 0,
        }),
    },
});
</script>
