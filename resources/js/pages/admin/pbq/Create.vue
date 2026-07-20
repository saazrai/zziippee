<template>
    <AdminLayout pageTitle="Create PBQ">
        <div class="container mx-auto px-4 py-8">
            <!-- Header -->
            <div class="mb-6">
                <Link
                    :href="route('admin.catalog.pbqs.index')"
                    class="mb-4 inline-flex items-center gap-1 text-sm"
                    :class="[isDark ? 'text-gray-400 hover:text-gray-200' : 'text-gray-500 hover:text-gray-800']"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    Back to PBQs
                </Link>
                <h1 class="text-2xl font-bold" :class="[isDark ? 'text-white' : 'text-gray-900']">Create Performance-Based Question</h1>
                <p class="mt-1 text-sm" :class="[isDark ? 'text-gray-400' : 'text-gray-500']">
                    Fields marked <span class="text-red-500">*</span> are required.
                </p>
            </div>

            <form @submit.prevent="submit">
                <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                    <!-- ── Left: Main fields ── -->
                    <div class="space-y-6 lg:col-span-2">
                        <!-- Title + Slug -->
                        <div
                            class="space-y-4 rounded-lg border p-6"
                            :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white shadow-sm']"
                        >
                            <div>
                                <label for="pbq-title" class="mb-1.5 block text-sm font-medium" :class="[isDark ? 'text-gray-300' : 'text-gray-700']">
                                    Title <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="pbq-title"
                                    v-model="form.title"
                                    type="text"
                                    required
                                    class="w-full rounded-md border px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    :class="[
                                        isDark
                                            ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-500'
                                            : 'border-gray-300 bg-white text-gray-900',
                                    ]"
                                    placeholder="e.g. Network Firewall Configuration"
                                />
                                <p v-if="form.errors.title" class="mt-1 text-xs text-red-500">{{ form.errors.title }}</p>
                            </div>
                        </div>

                        <!-- Scenario + Instructions -->
                        <div
                            class="space-y-5 rounded-lg border p-6"
                            :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white shadow-sm']"
                        >
                            <div>
                                <div class="mb-1.5 flex items-center justify-between">
                                    <label for="pbq-scenario" class="block text-sm font-medium" :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                        >Scenario</label
                                    >
                                    <span class="text-xs" :class="[isDark ? 'text-gray-500' : 'text-gray-400']">Markdown</span>
                                </div>
                                <textarea
                                    id="pbq-scenario"
                                    v-model="form.scenario"
                                    rows="4"
                                    class="w-full resize-y rounded-md border px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    :class="[
                                        isDark
                                            ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-500'
                                            : 'border-gray-300 bg-white text-gray-900',
                                    ]"
                                    placeholder="e.g. Select the appropriate attack and remediation from each drop-down list to label the corresponding attack with its remediation."
                                ></textarea>
                                <p v-if="form.errors.scenario" class="mt-1 text-xs text-red-500">{{ form.errors.scenario }}</p>
                            </div>

                            <div>
                                <div class="mb-1.5 flex items-center justify-between">
                                    <label
                                        for="pbq-instructions"
                                        class="block text-sm font-medium"
                                        :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                    >
                                        Instructions <span class="text-red-500">*</span>
                                    </label>
                                    <span class="text-xs" :class="[isDark ? 'text-gray-500' : 'text-gray-400']">Markdown</span>
                                </div>
                                <textarea
                                    id="pbq-instructions"
                                    v-model="form.instructions"
                                    rows="5"
                                    required
                                    class="w-full resize-y rounded-md border px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                    :class="[
                                        isDark
                                            ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-500'
                                            : 'border-gray-300 bg-white text-gray-900',
                                    ]"
                                    placeholder="e.g. Not all attacks and remediation actions will be used. Click Reset All to restore the initial state."
                                ></textarea>
                                <p v-if="form.errors.instructions" class="mt-1 text-xs text-red-500">{{ form.errors.instructions }}</p>
                            </div>
                        </div>

                        <!-- Background Image -->
                        <div class="rounded-lg border p-6" :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white shadow-sm']">
                            <label class="mb-3 block text-sm font-medium" :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                >Background Image</label
                            >
                            <div
                                @click="fileInput?.click()"
                                class="cursor-pointer rounded-lg border-2 border-dashed p-8 text-center transition-colors"
                                :class="[
                                    isDark
                                        ? 'border-gray-600 hover:border-blue-500 hover:bg-gray-700'
                                        : 'border-gray-300 hover:border-blue-400 hover:bg-gray-50',
                                ]"
                            >
                                <input ref="fileInput" type="file" accept="image/*" class="hidden" @change="handleFileUpload" />
                                <svg
                                    class="mx-auto mb-2 h-10 w-10"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                    :class="[isDark ? 'text-gray-500' : 'text-gray-400']"
                                >
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"
                                    />
                                </svg>
                                <p class="text-sm" :class="[isDark ? 'text-gray-400' : 'text-gray-500']">
                                    Click to upload PNG, JPG or SVG (max 5 MB)
                                </p>
                            </div>
                            <div v-if="form.background_image" class="relative mt-3">
                                <img :src="form.background_image" alt="Background preview" class="max-h-48 rounded-lg border object-contain" />
                                <button
                                    @click="removeImage"
                                    type="button"
                                    class="absolute -top-2 -right-2 rounded-full bg-red-500 p-1 text-white hover:bg-red-600"
                                >
                                    <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </div>
                            <p v-if="form.errors.background_image" class="mt-1 text-xs text-red-500">{{ form.errors.background_image }}</p>
                        </div>
                    </div>

                    <!-- ── Right: Sidebar ── -->
                    <div class="space-y-4">
                        <!-- Publish -->
                        <div class="rounded-lg border p-5" :class="[isDark ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white shadow-sm']">
                            <h3 class="mb-4 text-sm font-semibold" :class="[isDark ? 'text-white' : 'text-gray-900']">Visibility</h3>

                            <div class="space-y-4">
                                <div>
                                    <label
                                        for="pbq-status"
                                        class="mb-1 block text-xs font-medium"
                                        :class="[isDark ? 'text-gray-400' : 'text-gray-500']"
                                        >Status</label
                                    >
                                    <select
                                        id="pbq-status"
                                        v-model="form.status"
                                        class="w-full rounded-md border px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none"
                                        :class="[isDark ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-300 bg-white text-gray-900']"
                                    >
                                        <option value="draft">Draft</option>
                                        <option value="active">Active</option>
                                        <option value="archived">Archived</option>
                                    </select>
                                </div>

                                <label class="flex cursor-pointer items-start gap-2.5">
                                    <input
                                        v-model="form.is_published"
                                        type="checkbox"
                                        class="mt-0.5 h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                                    />
                                    <div>
                                        <span class="block text-sm font-medium" :class="[isDark ? 'text-gray-300' : 'text-gray-700']">Published</span>
                                        <span class="mt-0.5 block text-xs" :class="[isDark ? 'text-gray-500' : 'text-gray-400']"
                                            >Make visible to enrolled users</span
                                        >
                                    </div>
                                </label>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="flex flex-col gap-2">
                            <button
                                type="submit"
                                :disabled="form.processing"
                                class="w-full rounded-md bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                {{ form.processing ? 'Creating…' : 'Create PBQ' }}
                            </button>
                            <Link
                                :href="route('admin.catalog.pbqs.index')"
                                class="w-full rounded-md border px-4 py-2.5 text-center text-sm font-medium transition-colors"
                                :class="[
                                    isDark
                                        ? 'border-gray-600 text-gray-400 hover:border-gray-500 hover:text-gray-200'
                                        : 'border-gray-300 text-gray-600 hover:border-gray-400 hover:text-gray-900',
                                ]"
                            >
                                Cancel
                            </Link>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import axios from 'axios';
import { ref } from 'vue';
import { route } from 'ziggy-js';

const { isAdminDark: isDark } = useTheme();

const form = useForm({
    title: '',
    scenario: '',
    instructions: '',
    background_image: null as string | null,
    status: 'draft',
    is_published: false,
});

const fileInput = ref<HTMLInputElement | null>(null);

const handleFileUpload = async (event: Event) => {
    const input = event.target as HTMLInputElement;
    const file = input.files?.[0];
    if (!file) return;

    if (file.size > 5 * 1024 * 1024) {
        form.setError('background_image', 'Image must be less than 5 MB');
        return;
    }

    const data = new FormData();
    data.append('image', file);

    try {
        const { data: json } = await axios.post(route('admin.catalog.pbqs.upload-background'), data);
        form.background_image = json.url;
        form.clearErrors('background_image');
    } catch {
        form.setError('background_image', 'Upload failed — check file type and size');
    }
};

const removeImage = () => {
    form.background_image = null;
    form.clearErrors('background_image');
    if (fileInput.value) fileInput.value.value = '';
};

const submit = () => {
    form.post(route('admin.catalog.pbqs.store'));
};
</script>
