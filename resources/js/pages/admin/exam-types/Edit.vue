<template>
    <div class="p-6">
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Edit Exam Type</h1>
            <p class="mt-2 text-gray-600 dark:text-gray-400">Update exam type: {{ examType.name }}</p>
        </div>

        <form @submit.prevent="submit" class="max-w-4xl">
            <div class="space-y-6 rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                <!-- Name -->
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Name <span class="text-red-500">*</span> </label>
                    <input
                        v-model="form.name"
                        type="text"
                        class="w-full rounded-md border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400"
                        required
                    />
                    <div v-if="form.errors.name" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        {{ form.errors.name }}
                    </div>
                </div>

                <!-- Code -->
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Code <span class="text-red-500">*</span> </label>
                    <input
                        v-model="form.code"
                        type="text"
                        class="w-full rounded-md border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400"
                        required
                    />
                    <div v-if="form.errors.code" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        {{ form.errors.code }}
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Unique identifier (e.g., linear_navigable, cat)</p>
                </div>

                <!-- Description -->
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">
                        Description <span class="text-red-500">*</span>
                    </label>
                    <textarea
                        v-model="form.description"
                        rows="6"
                        class="w-full rounded-md border-gray-300 bg-white px-3 py-2 text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400"
                        required
                    ></textarea>
                    <div v-if="form.errors.description" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        {{ form.errors.description }}
                    </div>
                </div>

                <!-- Configuration (JSON) -->
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300"> Configuration </label>
                    <textarea
                        v-model="form.configuration"
                        rows="8"
                        class="w-full rounded-md border-gray-300 bg-white px-3 py-2 font-mono text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-400"
                        placeholder='{"adaptive_questioning": false, "pre_selected_question_set": true}'
                    ></textarea>
                    <div v-if="form.errors.configuration" class="mt-1 text-sm text-red-600 dark:text-red-400">
                        {{ form.errors.configuration }}
                    </div>
                    <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">JSON configuration for exam behavior</p>
                </div>

                <!-- Status -->
                <div>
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
                        :href="route('admin.exam-types.index')"
                        class="rounded-md border border-gray-300 px-4 py-2 text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:text-gray-300 dark:hover:bg-gray-700"
                    >
                        Cancel
                    </Link>
                    <button
                        type="submit"
                        :disabled="form.processing"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-white hover:bg-indigo-700 disabled:opacity-50"
                    >
                        {{ form.processing ? 'Updating...' : 'Update Exam Type' }}
                    </button>
                </div>
            </div>
        </form>
    </div>
</template>

<script setup>
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

defineOptions({
    layout: AdminLayout,
});

const props = defineProps({
    examType: Object,
});

const form = useForm({
    name: props.examType.name,
    code: props.examType.code,
    description: props.examType.description,
    configuration: JSON.stringify(props.examType.configuration, null, 2),
    is_active: props.examType.is_active,
});

const submit = () => {
    let parsedConfiguration = {};
    try {
        parsedConfiguration = form.configuration?.trim() ? JSON.parse(form.configuration) : {};
    } catch {
        form.setError('configuration', 'Configuration must be valid JSON.');
        return;
    }

    form.transform((data) => ({
        ...data,
        configuration: parsedConfiguration,
    })).put(route('admin.exam-types.update', props.examType.id), {
        onSuccess: () => {
            form.reset();
            form.clearErrors('configuration');
        },
    });
};
</script>
