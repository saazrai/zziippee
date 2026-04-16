<template>
    <AdminLayout>
        <div class="py-12">
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <div class="md:flex md:items-center md:justify-between mb-8">
                    <div class="flex-1">
                        <nav class="flex mb-6" aria-label="Breadcrumb">
                            <ol class="flex items-center space-x-2">
                                <li>
                                    <Link
                                        :href="route('admin.master.usages.index')"
                                        class="flex items-center text-sm font-medium text-gray-500 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400 transition-colors duration-200"
                                    >
                                        <ArrowLeft class="h-4 w-4 mr-1" />
                                        Usages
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

                        <h1 class="text-3xl sm:text-4xl font-bold bg-gradient-to-r from-gray-900 to-gray-600 dark:from-white dark:to-gray-300 bg-clip-text text-transparent">
                            Edit Usage
                        </h1>
                        <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">
                            Update the usage classification details
                        </p>
                    </div>
                </div>

                <!-- Form Card -->
                <Card class="bg-white/70 dark:bg-gray-800/70 backdrop-blur-xl rounded-3xl shadow-xl border border-white/20 dark:border-gray-700/20">
                    <CardContent class="p-8">
                        <form @submit.prevent="submit" class="space-y-6">
                            <Card class="bg-gray-50/50 dark:bg-gray-900/20 rounded-2xl p-6 border border-gray-100 dark:border-gray-700/30">
                                <CardContent>
                                    <!-- Name -->
                                    <div class="mb-6">
                                        <Label for="name" class="text-sm font-semibold text-gray-900 dark:text-white mb-2 block">
                                            Name <span class="text-red-500">*</span>
                                        </Label>
                                        <Input
                                            id="name"
                                            v-model="form.name"
                                            type="text"
                                            required
                                            class="h-12 bg-white/50 dark:bg-gray-800/50 border-gray-200 dark:border-gray-700 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200"
                                            :class="{ 'border-red-500 focus:ring-red-500': errors.name }"
                                            placeholder="e.g., free, exam, diagnostic, premium"
                                        />
                                        <p v-if="errors.name" class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ errors.name }}
                                        </p>
                                    </div>

                                    <!-- Description -->
                                    <div>
                                        <Label for="description" class="text-sm font-semibold text-gray-900 dark:text-white mb-2 block">
                                            Description
                                        </Label>
                                        <textarea
                                            id="description"
                                            v-model="form.description"
                                            rows="4"
                                            class="block w-full rounded-xl border border-gray-200 dark:border-gray-700 bg-white/50 dark:bg-gray-800/50 px-4 py-3 text-sm text-gray-900 dark:text-gray-100 placeholder-gray-500 dark:placeholder-gray-400 focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all duration-200 resize-none"
                                            :class="{ 'border-red-500 focus:ring-red-500': errors.description }"
                                            placeholder="Describe the purpose of this usage classification..."
                                        ></textarea>
                                        <p v-if="errors.description" class="mt-2 text-sm text-red-600 flex items-center gap-1">
                                            <AlertCircle class="h-4 w-4" />
                                            {{ errors.description }}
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
                        :href="route('admin.master.usages.index')"
                        class="inline-flex items-center px-6 py-3 bg-white dark:bg-gray-800 text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-700 focus:ring-2 focus:ring-gray-500 focus:border-transparent transition-all duration-200 font-medium"
                    >
                        Cancel
                    </Link>
                    <button
                        @click="submit"
                        :disabled="processing"
                        class="inline-flex items-center gap-2 px-6 py-3 bg-gradient-to-r from-indigo-600 to-purple-600 text-white rounded-xl hover:from-indigo-500 hover:to-purple-500 focus:ring-2 focus:ring-indigo-500 focus:border-transparent disabled:opacity-50 disabled:cursor-not-allowed transition-all duration-200 font-medium shadow-lg"
                    >
                        <span v-if="processing">
                            <svg class="animate-spin h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </span>
                        {{ processing ? 'Saving...' : 'Save Changes' }}
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { ChevronRight, ArrowLeft, AlertCircle } from 'lucide-vue-next';
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import { Card, CardContent } from '@/components/shadcn/ui/card';

const props = defineProps({
    usage: Object,
});

const processing = ref(false);
const errors = ref<Record<string, string>>({});

const form = ref({
    name: props.usage?.name || '',
    description: props.usage?.description || '',
});

const submit = () => {
    processing.value = true;
    errors.value = {};

    router.put(route('admin.master.usages.update', props.usage.id), form.value, {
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
