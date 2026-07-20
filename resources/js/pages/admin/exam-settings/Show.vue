<template>
    <div class="p-6">
        <div class="mb-8 flex items-center justify-between">
            <div>
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Exam Settings Details</h1>
                <p class="mt-2 text-gray-600 dark:text-gray-400">{{ examSetting.course?.name }}</p>
            </div>
            <div class="flex space-x-3">
                <Link
                    :href="route('admin.exam-settings.edit', examSetting.id)"
                    class="inline-flex items-center rounded-md bg-indigo-600 px-4 py-2 text-white transition-colors hover:bg-indigo-700"
                >
                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"
                        />
                    </svg>
                    Edit Settings
                </Link>
                <Link
                    :href="route('admin.exam-settings.index')"
                    class="inline-flex items-center rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                >
                    Back to List
                </Link>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
            <!-- Basic Information -->
            <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Basic Information</h2>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Course</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ examSetting.course?.name }} ({{ examSetting.course?.code }})</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Exam Type</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ examSetting.examType?.name }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Question Count</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ examSetting.question_count }} questions</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Duration</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ examSetting.duration_for_humans }} ({{ examSetting.duration_minutes }} minutes)
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Passing Percentage</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ examSetting.passing_percentage }}%</dd>
                    </div>
                </dl>
            </div>

            <!-- Attempt Settings -->
            <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Attempt Settings</h2>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Maximum Attempts</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ examSetting.has_unlimited_attempts ? 'Unlimited' : examSetting.max_attempts }}
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Cooldown Period</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">
                            {{ examSetting.cooldown_minutes > 0 ? examSetting.cooldown_minutes + ' minutes' : 'No cooldown' }}
                        </dd>
                    </div>
                </dl>
            </div>

            <!-- Display Options -->
            <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Display Options</h2>
                <div class="space-y-2">
                    <div class="flex items-center">
                        <svg v-if="examSetting.randomize_questions" class="mr-2 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd"
                            />
                        </svg>
                        <svg v-else class="mr-2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Randomize question order</span>
                    </div>
                    <div class="flex items-center">
                        <svg v-if="examSetting.randomize_answers" class="mr-2 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd"
                            />
                        </svg>
                        <svg v-else class="mr-2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Randomize answer order</span>
                    </div>
                    <div class="flex items-center">
                        <svg v-if="examSetting.show_results" class="mr-2 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd"
                            />
                        </svg>
                        <svg v-else class="mr-2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Show results immediately</span>
                    </div>
                    <div class="flex items-center">
                        <svg v-if="examSetting.show_correct_answers" class="mr-2 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd"
                            />
                        </svg>
                        <svg v-else class="mr-2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Show correct answers</span>
                    </div>
                    <div class="flex items-center">
                        <svg v-if="examSetting.allow_review" class="mr-2 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd"
                            />
                        </svg>
                        <svg v-else class="mr-2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span class="text-sm text-gray-700 dark:text-gray-300">Allow answer review</span>
                    </div>
                </div>
            </div>

            <!-- Scheduling & Status -->
            <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Scheduling & Status</h2>
                <dl class="space-y-3">
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Status</dt>
                        <dd class="mt-1">
                            <span
                                v-if="examSetting.is_active"
                                class="inline-flex rounded-full bg-green-100 px-2 text-xs leading-5 font-semibold text-green-800 dark:bg-green-900 dark:text-green-200"
                            >
                                Active
                            </span>
                            <span
                                v-else
                                class="inline-flex rounded-full bg-gray-100 px-2 text-xs leading-5 font-semibold text-gray-800 dark:bg-gray-900 dark:text-gray-200"
                            >
                                Inactive
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Availability</dt>
                        <dd class="mt-1">
                            <span
                                v-if="examSetting.is_available"
                                class="inline-flex rounded-full bg-green-100 px-2 text-xs leading-5 font-semibold text-green-800 dark:bg-green-900 dark:text-green-200"
                            >
                                Currently Available
                            </span>
                            <span
                                v-else
                                class="inline-flex rounded-full bg-yellow-100 px-2 text-xs leading-5 font-semibold text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200"
                            >
                                Not Available
                            </span>
                        </dd>
                    </div>
                    <div v-if="examSetting.available_from">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Available From</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ formatDate(examSetting.available_from) }}</dd>
                    </div>
                    <div v-if="examSetting.available_until">
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Available Until</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ formatDate(examSetting.available_until) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Created</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ formatDate(examSetting.created_at) }}</dd>
                    </div>
                    <div>
                        <dt class="text-sm font-medium text-gray-500 dark:text-gray-400">Last Updated</dt>
                        <dd class="mt-1 text-sm text-gray-900 dark:text-white">{{ formatDate(examSetting.updated_at) }}</dd>
                    </div>
                </dl>
            </div>
        </div>
    </div>
</template>

<script setup>
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';

defineOptions({
    layout: AdminLayout,
});

const props = defineProps({
    examSetting: Object,
});

const formatDate = (date) => {
    if (!date) return 'N/A';
    return new Date(date).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>
