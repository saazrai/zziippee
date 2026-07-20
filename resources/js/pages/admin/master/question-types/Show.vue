<template>
    <AdminLayout>
        <div class="min-h-screen bg-gradient-to-br from-gray-50 via-white to-gray-100 dark:from-gray-900 dark:via-gray-800 dark:to-gray-900">
            <!-- Header Section -->
            <div class="relative">
                <!-- Background Pattern -->
                <div class="absolute inset-0 bg-gradient-to-r from-indigo-500/5 via-purple-500/5 to-pink-500/5"></div>

                <div class="relative px-4 py-12 sm:px-6 lg:px-8">
                    <!-- Breadcrumb -->
                    <nav class="mb-6 flex" aria-label="Breadcrumb">
                        <ol class="flex items-center space-x-2">
                            <li>
                                <Link
                                    :href="route('admin.master.question-types.index')"
                                    class="flex items-center text-sm font-medium text-gray-500 transition-colors duration-200 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400"
                                >
                                    <ArrowLeft class="mr-1 h-4 w-4" />
                                    Question Types
                                </Link>
                            </li>
                            <li>
                                <ChevronRight class="h-4 w-4 text-gray-400" />
                            </li>
                            <li>
                                <span class="text-sm font-medium text-gray-900 dark:text-white">{{ questionType.name }}</span>
                            </li>
                        </ol>
                    </nav>

                    <!-- Hero Section -->
                    <div class="flex flex-col gap-6 sm:flex-row sm:items-start sm:justify-between">
                        <div class="flex-1">
                            <div class="mb-4 flex items-center gap-4">
                                <div class="flex-shrink-0">
                                    <div
                                        class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 shadow-lg"
                                    >
                                        <span class="text-lg font-bold text-white">{{ questionType.code }}</span>
                                    </div>
                                </div>
                                <div>
                                    <h1
                                        class="bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-3xl font-bold text-transparent sm:text-4xl dark:from-white dark:to-gray-300"
                                    >
                                        {{ questionType.name }}
                                    </h1>
                                    <div class="mt-2 flex items-center gap-3">
                                        <span class="text-sm text-gray-500 dark:text-gray-400">ID: {{ questionType.id }}</span>
                                        <div class="h-1 w-1 rounded-full bg-gray-300 dark:bg-gray-600"></div>
                                        <span
                                            :class="[
                                                mapStatus(questionType) === 'active'
                                                    ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400'
                                                    : 'bg-gray-100 text-gray-700 dark:bg-gray-800 dark:text-gray-400',
                                                'inline-flex items-center rounded-full px-3 py-1 text-xs font-medium capitalize shadow-sm',
                                            ]"
                                        >
                                            <div
                                                :class="[
                                                    mapStatus(questionType) === 'active' ? 'bg-emerald-500' : 'bg-gray-400',
                                                    'mr-2 h-1.5 w-1.5 rounded-full',
                                                ]"
                                            ></div>
                                            {{ mapStatus(questionType) }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Button -->
                        <div class="flex-shrink-0">
                            <Link
                                :href="route('admin.master.question-types.edit', questionType.id)"
                                class="inline-flex items-center gap-2 rounded-xl border border-gray-200 bg-white px-6 py-3 font-medium text-gray-900 shadow-lg transition-all duration-200 hover:bg-gray-50 hover:shadow-xl dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700"
                            >
                                <Pencil class="h-4 w-4" />
                                Edit Question Type
                            </Link>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Content Section -->
            <div class="px-4 pb-12 sm:px-6 lg:px-8">
                <div class="mx-auto max-w-4xl">
                    <!-- Main Content Card -->
                    <div
                        class="overflow-hidden rounded-3xl border border-white/20 bg-white/70 shadow-xl backdrop-blur-xl dark:border-gray-700/20 dark:bg-gray-800/70"
                    >
                        <!-- Description Section -->
                        <div class="p-8">
                            <div class="mb-8">
                                <h2 class="mb-4 flex items-center gap-2 text-xl font-semibold text-gray-900 dark:text-white">
                                    <div class="h-2 w-2 rounded-full bg-indigo-500"></div>
                                    Description
                                </h2>
                                <p
                                    class="rounded-2xl border border-gray-100 bg-gray-50/50 p-6 text-lg leading-relaxed text-gray-700 dark:border-gray-700/30 dark:bg-gray-900/20 dark:text-gray-300"
                                >
                                    {{ formattedQuestionType.description }}
                                </p>
                            </div>

                            <!-- Metadata -->
                            <div class="border-t border-gray-100 pt-6 dark:border-gray-700/30">
                                <div class="flex items-center gap-6 text-xs text-gray-500 dark:text-gray-400">
                                    <span>Created {{ formatDate(formattedQuestionType.created_at) }}</span>
                                    <div class="h-1 w-1 rounded-full bg-gray-300 dark:bg-gray-600"></div>
                                    <span>Updated {{ formatDate(formattedQuestionType.updated_at) }}</span>
                                </div>
                            </div>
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
import { ArrowLeft, ChevronRight, Pencil } from 'lucide-vue-next';
import { computed } from 'vue';

const props = defineProps({
    questionType: Object,
});

const mapStatus = (questionType) => {
    return questionType.is_active ? 'active' : 'inactive';
};

const formattedQuestionType = computed(() => ({
    id: props.questionType?.id || '',
    code: props.questionType?.code || '',
    name: props.questionType?.name || '',
    status: mapStatus(props.questionType),
    created_at: props.questionType?.created_at || '',
    updated_at: props.questionType?.updated_at || '',
}));

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>
