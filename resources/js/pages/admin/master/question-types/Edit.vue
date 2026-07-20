<template>
    <AdminLayout>
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <div class="mb-8 md:flex md:items-center md:justify-between">
                    <div class="flex-1">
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
                                    <span class="text-sm font-medium text-gray-900 dark:text-white">Edit</span>
                                </li>
                            </ol>
                        </nav>

                        <h1
                            class="bg-gradient-to-r from-gray-900 to-gray-600 bg-clip-text text-3xl font-bold text-transparent sm:text-4xl dark:from-white dark:to-gray-300"
                        >
                            Edit Question Type
                        </h1>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">Update the question type information</p>
                    </div>
                </div>

                <!-- Form Card -->
                <Card class="rounded-3xl border border-white/20 bg-white/70 shadow-xl backdrop-blur-xl dark:border-gray-700/20 dark:bg-gray-800/70">
                    <CardContent class="p-8">
                        <form @submit.prevent="submit" class="space-y-6">
                            <Card class="rounded-2xl border border-gray-100 bg-gray-50/50 p-6 dark:border-gray-700/30 dark:bg-gray-900/20">
                                <CardContent>
                                    <!-- Code -->
                                    <div class="mb-6">
                                        <Label for="code" class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">
                                            Code <span class="text-red-500">*</span>
                                        </Label>
                                        <Input
                                            id="code"
                                            v-model="form.code"
                                            type="text"
                                            required
                                            class="h-12 rounded-xl border-gray-200 bg-white/50 transition-all duration-200 focus:border-transparent focus:ring-2 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800/50"
                                            :class="{ 'border-red-500 focus:ring-red-500': errors.code }"
                                            placeholder="e.g., MCQ, TF, SA"
                                            maxlength="10"
                                        />
                                        <p v-if="errors.code" class="mt-2 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ errors.code }}
                                        </p>
                                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Short unique identifier (max 10 characters)</p>
                                    </div>

                                    <!-- Name -->
                                    <div class="mb-6">
                                        <Label for="name" class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">
                                            Name <span class="text-red-500">*</span>
                                        </Label>
                                        <Input
                                            id="name"
                                            v-model="form.name"
                                            type="text"
                                            required
                                            class="h-12 rounded-xl border-gray-200 bg-white/50 transition-all duration-200 focus:border-transparent focus:ring-2 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800/50"
                                            :class="{ 'border-red-500 focus:ring-red-500': errors.name }"
                                            placeholder="e.g., Multiple Choice Question"
                                        />
                                        <p v-if="errors.name" class="mt-2 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ errors.name }}
                                        </p>
                                    </div>

                                    <!-- Description -->
                                    <div class="mb-6">
                                        <Label for="description" class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">
                                            Description
                                        </Label>
                                        <textarea
                                            id="description"
                                            v-model="form.description"
                                            rows="4"
                                            class="block w-full resize-none rounded-xl border border-gray-200 bg-white/50 px-4 py-3 text-sm text-gray-900 placeholder-gray-500 transition-all duration-200 focus:border-transparent focus:ring-2 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800/50 dark:text-gray-100 dark:placeholder-gray-400"
                                            :class="{ 'border-red-500 focus:ring-red-500': errors.description }"
                                            placeholder="Describe the question type and its use cases..."
                                        ></textarea>
                                        <p v-if="errors.description" class="mt-2 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ errors.description }}
                                        </p>
                                    </div>

                                    <!-- Status -->
                                    <div>
                                        <Label for="status" class="mb-2 block text-sm font-semibold text-gray-900 dark:text-white">
                                            Status <span class="text-red-500">*</span>
                                        </Label>
                                        <Select v-model="form.status" required>
                                            <SelectTrigger
                                                class="h-12 rounded-xl border-gray-200 bg-white/50 text-gray-900 transition-all duration-200 focus:border-transparent focus:ring-2 focus:ring-indigo-500 dark:border-gray-700 dark:bg-gray-800/50 dark:text-gray-100"
                                            >
                                                <SelectValue placeholder="Select status" />
                                            </SelectTrigger>
                                            <SelectContent
                                                class="rounded-xl border border-gray-200 bg-white/95 shadow-xl backdrop-blur-xl dark:border-gray-700 dark:bg-gray-900/95"
                                            >
                                                <SelectItem value="active" class="rounded-lg text-gray-900 dark:text-gray-100">Active</SelectItem>
                                                <SelectItem value="inactive" class="rounded-lg text-gray-900 dark:text-gray-100">Inactive</SelectItem>
                                            </SelectContent>
                                        </Select>
                                        <p v-if="errors.status" class="mt-2 flex items-center gap-1 text-sm text-red-600">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ errors.status }}
                                        </p>
                                    </div>
                                </CardContent>
                            </Card>
                        </form>
                    </CardContent>
                </Card>

                <!-- Actions -->
                <div class="mt-8 flex justify-end space-x-4">
                    <Link
                        :href="route('admin.master.question-types.index')"
                        class="inline-flex items-center rounded-xl border border-gray-300 bg-white px-6 py-3 font-medium text-gray-700 transition-all duration-200 hover:bg-gray-50 focus:border-transparent focus:ring-2 focus:ring-gray-500 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                    >
                        Cancel
                    </Link>
                    <button
                        @click="submit"
                        :disabled="processing"
                        class="inline-flex items-center gap-2 rounded-xl bg-gradient-to-r from-indigo-600 to-purple-600 px-6 py-3 font-medium text-white shadow-lg transition-all duration-200 hover:from-indigo-500 hover:to-purple-500 focus:border-transparent focus:ring-2 focus:ring-indigo-500 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span v-if="processing">
                            <svg class="h-5 w-5 animate-spin" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                ></path>
                            </svg>
                        </span>
                        {{ processing ? 'Updating...' : 'Update Question Type' }}
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { Card, CardContent } from '@/components/shadcn/ui/card';
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/shadcn/ui/select';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { AlertCircle, ArrowLeft, ChevronRight } from 'lucide-vue-next';
import { ref, watch } from 'vue';

const props = defineProps({
    questionType: Object,
});

const processing = ref(false);
const errors = ref({});

const form = ref({
    code: props.questionType?.code || '',
    name: props.questionType?.name || '',
    description: props.questionType?.description || '',
    status: props.questionType?.status || 'active',
});

watch(
    () => props.questionType,
    (newQuestionType) => {
        if (newQuestionType) {
            form.value = {
                code: newQuestionType.code || '',
                name: newQuestionType.name || '',
                description: newQuestionType.description || '',
                status: newQuestionType.status || 'active',
            };
        }
    },
    { immediate: true },
);

const submit = () => {
    processing.value = true;
    errors.value = {};

    router.put(route('admin.master.question-types.update', props.questionType.id), form.value, {
        onSuccess: () => {
            processing.value = false;
        },
        onError: (responseErrors) => {
            errors.value = responseErrors;
            processing.value = false;
        },
    });
};
</script>
