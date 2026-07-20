<template>
    <AdminLayout>
        <div class="px-4 py-8 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-4xl">
                <!-- Header -->
                <div class="mb-8 flex items-center justify-between">
                    <div>
                        <Link
                            :href="route('admin.master.difficulty-levels.index')"
                            class="mb-2 inline-block text-sm text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-100"
                        >
                            ← Back to Difficulty Levels
                        </Link>
                        <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">{{ level.name }}</h1>
                        <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">Difficulty Level Details</p>
                    </div>
                    <div class="flex gap-3">
                        <Link
                            :href="route('admin.master.difficulty-levels.edit', level.id)"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-indigo-700"
                        >
                            Edit
                        </Link>
                        <button
                            @click="toggleStatus()"
                            class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                        >
                            {{ level.is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                    </div>
                </div>

                <!-- Details Card -->
                <div class="mb-6 rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                    <dl class="grid grid-cols-1 gap-x-4 gap-y-6 sm:grid-cols-2">
                        <!-- Difficulty Score -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Difficulty Score</dt>
                            <dd class="mt-1">
                                <span
                                    :class="getScoreBadgeClass(level.difficulty_score)"
                                    class="inline-flex items-center rounded-md px-2.5 py-1 text-sm font-bold text-white"
                                >
                                    {{ level.difficulty_score }}
                                </span>
                            </dd>
                        </div>

                        <!-- Sort Order -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Sort Order</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ level.sort_order }}</dd>
                        </div>

                        <!-- Status -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                            <dd class="mt-1">
                                <span
                                    :class="[
                                        level.is_active
                                            ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
                                            : 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400',
                                        'inline-flex items-center rounded-md px-2.5 py-1 text-sm font-medium capitalize',
                                    ]"
                                >
                                    {{ level.is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </dd>
                        </div>

                        <!-- Questions Count -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Questions</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ level.pbq_count || 0 }} questions</dd>
                        </div>

                        <!-- Created At -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created At</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ formatDate(level.created_at) }}</dd>
                        </div>

                        <!-- Updated At -->
                        <div>
                            <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Updated At</dt>
                            <dd class="mt-1 text-sm text-gray-900 dark:text-gray-100">{{ formatDate(level.updated_at) }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- Description -->
                <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                    <h2 class="mb-3 text-lg font-semibold text-gray-900 dark:text-white">Description</h2>
                    <p class="text-sm leading-relaxed text-gray-700 dark:text-gray-300">
                        {{ level.description || 'No description provided.' }}
                    </p>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';

const props = defineProps({
    level: Object,
});

const getScoreBadgeClass = (score: number) => {
    const colors = [
        'bg-blue-500', // Score 1
        'bg-green-500', // Score 2
        'bg-yellow-500', // Score 3
        'bg-orange-500', // Score 4
        'bg-red-500', // Score 5
    ];
    return colors[score - 1] || 'bg-gray-500';
};

const formatDate = (date: string) => {
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const toggleStatus = () => {
    router.post(route('admin.master.difficulty-levels.toggle-status', props.level.id));
};
</script>
