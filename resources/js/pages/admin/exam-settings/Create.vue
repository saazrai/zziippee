<template>
    <div class="p-6">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Create Exam Settings</h1>
            <p class="mt-2 text-gray-600 dark:text-gray-400">Configure exam settings for a course</p>
        </div>

        <form @submit.prevent="submit" class="max-w-4xl">
            <div class="space-y-6 rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                <!-- Course Selection -->
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Course <span class="text-red-500">*</span>
                    </label>
                    <select
                        v-model="form.course_id"
                        class="w-full rounded-md border-gray-300 bg-white px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400"
                        required
                    >
                        <option value="">Select a course</option>
                        <option v-for="course in courses" :key="course.id" :value="course.id">{{ course.name }} ({{ course.code }})</option>
                    </select>
                    <div v-if="form.errors.course_id" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        {{ form.errors.course_id }}
                    </div>
                </div>

                <!-- Exam Type -->
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Exam Type <span class="text-red-500">*</span>
                    </label>
                    <select
                        v-model="form.exam_type_id"
                        class="w-full rounded-md border-gray-300 bg-white px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400"
                        required
                    >
                        <option value="">Select exam type</option>
                        <option v-for="type in examTypes" :key="type.id" :value="type.id">
                            {{ type.name }}
                        </option>
                    </select>
                    <div v-if="form.errors.exam_type_id" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        {{ form.errors.exam_type_id }}
                    </div>
                </div>

                <!-- Basic Settings -->
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Question Count <span class="text-red-500">*</span>
                        </label>
                        <input
                            v-model.number="form.question_count"
                            type="number"
                            min="1"
                            max="500"
                            class="w-full rounded-md border-gray-300 bg-white px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400"
                            required
                        />
                        <div v-if="form.errors.question_count" class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ form.errors.question_count }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Duration (minutes) <span class="text-red-500">*</span>
                        </label>
                        <input
                            v-model.number="form.duration_minutes"
                            type="number"
                            min="1"
                            max="600"
                            class="w-full rounded-md border-gray-300 bg-white px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400"
                            required
                        />
                        <div v-if="form.errors.duration_minutes" class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ form.errors.duration_minutes }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Passing Percentage <span class="text-red-500">*</span>
                        </label>
                        <input
                            v-model.number="form.passing_percentage"
                            type="number"
                            min="0"
                            max="100"
                            class="w-full rounded-md border-gray-300 bg-white px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400"
                            required
                        />
                        <div v-if="form.errors.passing_percentage" class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ form.errors.passing_percentage }}
                        </div>
                    </div>
                </div>

                <!-- Attempt Settings -->
                <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Max Attempts <span class="text-red-500">*</span>
                        </label>
                        <input
                            v-model.number="form.max_attempts"
                            type="number"
                            min="0"
                            max="100"
                            class="w-full rounded-md border-gray-300 bg-white px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400"
                            required
                        />
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Set to 0 for unlimited attempts</p>
                        <div v-if="form.errors.max_attempts" class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ form.errors.max_attempts }}
                        </div>
                    </div>

                    <div>
                        <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Cooldown (minutes) <span class="text-red-500">*</span>
                        </label>
                        <input
                            v-model.number="form.cooldown_minutes"
                            type="number"
                            min="0"
                            max="10080"
                            class="w-full rounded-md border-gray-300 bg-white px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400"
                            required
                        />
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Time to wait between attempts (0 = no cooldown)</p>
                        <div v-if="form.errors.cooldown_minutes" class="mt-1 text-sm text-red-600 dark:text-red-400">
                            {{ form.errors.cooldown_minutes }}
                        </div>
                    </div>
                </div>

                <!-- Display Options -->
                <div class="border-t pt-6 dark:border-gray-700">
                    <h3 class="mb-4 text-lg font-medium text-gray-900 dark:text-white">Display Options</h3>
                    <div class="space-y-3">
                        <label class="flex items-center">
                            <input
                                v-model="form.randomize_questions"
                                type="checkbox"
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600"
                            />
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300"> Randomize question order </span>
                        </label>

                        <label class="flex items-center">
                            <input
                                v-model="form.randomize_answers"
                                type="checkbox"
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600"
                            />
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300"> Randomize answer order </span>
                        </label>

                        <label class="flex items-center">
                            <input
                                v-model="form.show_results"
                                type="checkbox"
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600"
                            />
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300"> Show results immediately after completion </span>
                        </label>

                        <label class="flex items-center">
                            <input
                                v-model="form.show_correct_answers"
                                type="checkbox"
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600"
                            />
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300"> Show correct answers in results </span>
                        </label>

                        <label class="flex items-center">
                            <input
                                v-model="form.allow_review"
                                type="checkbox"
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600"
                            />
                            <span class="ml-2 text-sm text-gray-700 dark:text-gray-300"> Allow users to review their answers after submission </span>
                        </label>
                    </div>
                </div>

                <!-- Scheduling -->
                <div class="border-t pt-6 dark:border-gray-700">
                    <h3 class="mb-4 text-lg font-medium text-gray-900 dark:text-white">Scheduling (Optional)</h3>
                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Available From </label>
                            <input
                                v-model="form.available_from"
                                type="datetime-local"
                                class="w-full rounded-md border-gray-300 bg-white px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400"
                            />
                            <div v-if="form.errors.available_from" class="mt-1 text-sm text-red-600 dark:text-red-400">
                                {{ form.errors.available_from }}
                            </div>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Available Until </label>
                            <input
                                v-model="form.available_until"
                                type="datetime-local"
                                class="w-full rounded-md border-gray-300 bg-white px-3 py-2 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400"
                            />
                            <div v-if="form.errors.available_until" class="mt-1 text-sm text-red-600 dark:text-red-400">
                                {{ form.errors.available_until }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Status -->
                <div class="border-t pt-6 dark:border-gray-700">
                    <label class="flex items-center">
                        <input
                            v-model="form.is_active"
                            type="checkbox"
                            class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 dark:border-gray-600"
                        />
                        <span class="ml-2 text-sm text-gray-700 dark:text-gray-300"> Active </span>
                    </label>
                </div>

                <!-- Form Actions -->
                <div class="flex justify-end space-x-3 border-t pt-6 dark:border-gray-700">
                    <Link
                        :href="route('admin.exam-settings.index')"
                        class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                    >
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Creating...' : 'Create Exam Settings' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</template>

<script setup>
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';

defineOptions({
    layout: AdminLayout,
});

const props = defineProps({
    courses: Array,
    examTypes: Array,
    defaultSettings: Object,
});

const form = useForm({
    course_id: '',
    exam_type_id: '',
    question_count: props.defaultSettings.question_count,
    duration_minutes: props.defaultSettings.duration_minutes,
    passing_percentage: props.defaultSettings.passing_percentage,
    max_attempts: props.defaultSettings.max_attempts,
    cooldown_minutes: props.defaultSettings.cooldown_minutes,
    randomize_questions: props.defaultSettings.randomize_questions,
    randomize_answers: props.defaultSettings.randomize_answers,
    show_results: props.defaultSettings.show_results,
    show_correct_answers: props.defaultSettings.show_correct_answers,
    allow_review: props.defaultSettings.allow_review,
    available_from: '',
    available_until: '',
    is_active: props.defaultSettings.is_active,
});

const submit = () => {
    form.post(route('admin.exam-settings.store'));
};
</script>
