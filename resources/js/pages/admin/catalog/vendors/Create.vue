<template>
    <AdminLayout pageTitle="Create Vendor">
        <div class="container mx-auto px-4 py-8">
            <div class="mx-auto max-w-2xl">
                <!-- Header -->
                <div class="mb-6">
                    <Link
                        :href="route('admin.catalog.vendors.index')"
                        class="mb-4 flex items-center gap-1 text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200"
                    >
                        <ArrowLeft class="h-4 w-4" />
                        Back to Vendors
                    </Link>
                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Create New Vendor</h1>
                    <p :class="[isDark ? 'text-gray-400' : 'text-gray-600']">Add a new certification vendor to the catalog</p>
                </div>

                <!-- Form -->
                <div :class="[isDark ? 'border-gray-700 bg-gray-800' : 'bg-white shadow-sm']" class="rounded-lg border p-6">
                    <form @submit.prevent="submit">
                        <div class="space-y-6">
                            <!-- Name -->
                            <div>
                                <label
                                    :for="`vendor-name`"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                    class="mb-2 block text-sm font-medium"
                                >
                                    Vendor Name <span class="text-red-500">*</span>
                                </label>
                                <input
                                    id="vendor-name"
                                    v-model="form.name"
                                    type="text"
                                    required
                                    :class="[
                                        isDark
                                            ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                                            : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
                                        'w-full rounded-md border px-3 py-2',
                                    ]"
                                    placeholder="e.g., Pearson Vue"
                                />
                                <p v-if="form.errors.name" :class="['mt-1 text-sm text-red-500']">{{ form.errors.name || '' }}</p>
                            </div>

                            <!-- Code -->
                            <div>
                                <label
                                    :for="`vendor-code`"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                    class="mb-2 block text-sm font-medium"
                                >
                                    Vendor Code <span class="text-red-500">*</span>
                                </label>
                                <div class="flex gap-2">
                                    <input
                                        id="vendor-code"
                                        v-model="form.code"
                                        type="text"
                                        required
                                        uppercase
                                        :class="[
                                            isDark
                                                ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                                                : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
                                            'flex-1 rounded-md border px-3 py-2',
                                        ]"
                                        placeholder="e.g., PV"
                                    />
                                    <span
                                        :class="[isDark ? 'bg-gray-700 text-gray-400' : 'bg-gray-100 text-gray-500']"
                                        class="self-start rounded-md px-3 py-2 font-mono text-sm"
                                    >
                                        AUTO-UPPERCASE
                                    </span>
                                </div>
                                <p :class="[isDark ? 'text-gray-500' : 'text-gray-500']" class="mt-1 text-xs">
                                    Short code identifier (max 10 characters)
                                </p>
                                <p v-if="form.errors.code" :class="['mt-1 text-sm text-red-500']">{{ form.errors.code || '' }}</p>
                            </div>

                            <!-- Description -->
                            <div>
                                <label
                                    :for="`vendor-description`"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                    class="mb-2 block text-sm font-medium"
                                >
                                    Description
                                </label>
                                <textarea
                                    id="vendor-description"
                                    v-model="form.description"
                                    rows="4"
                                    :class="[
                                        isDark
                                            ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                                            : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
                                        'w-full rounded-md border px-3 py-2',
                                    ]"
                                    placeholder="Brief description of the vendor..."
                                ></textarea>
                                <p v-if="form.errors.description" :class="['mt-1 text-sm text-red-500']">{{ form.errors.description || '' }}</p>
                            </div>

                            <!-- Website -->
                            <div>
                                <label
                                    :for="`vendor-website`"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                    class="mb-2 block text-sm font-medium"
                                >
                                    Website URL
                                </label>
                                <input
                                    id="vendor-website"
                                    v-model="form.website"
                                    type="url"
                                    :class="[
                                        isDark
                                            ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                                            : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
                                        'w-full rounded-md border px-3 py-2',
                                    ]"
                                    placeholder="https://example.com"
                                />
                                <p v-if="form.errors.website" :class="['mt-1 text-sm text-red-500']">{{ form.errors.website || '' }}</p>
                            </div>

                            <!-- Logo URL -->
                            <div>
                                <label
                                    :for="`vendor-logo`"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                    class="mb-2 block text-sm font-medium"
                                >
                                    Logo URL
                                </label>
                                <input
                                    id="vendor-logo"
                                    v-model="form.logo_url"
                                    type="url"
                                    :class="[
                                        isDark
                                            ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                                            : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
                                        'w-full rounded-md border px-3 py-2',
                                    ]"
                                    placeholder="https://example.com/logo.png"
                                />
                                <p v-if="form.errors.logo_url" :class="['mt-1 text-sm text-red-500']">{{ form.errors.logo_url || '' }}</p>
                            </div>

                            <!-- Sort Order -->
                            <div>
                                <label
                                    :for="`vendor-sort`"
                                    :class="[isDark ? 'text-gray-300' : 'text-gray-700']"
                                    class="mb-2 block text-sm font-medium"
                                >
                                    Sort Order
                                </label>
                                <input
                                    id="vendor-sort"
                                    v-model.number="form.sort_order"
                                    type="number"
                                    min="0"
                                    :class="[
                                        isDark ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-300 bg-white text-gray-900',
                                        'w-full rounded-md border px-3 py-2',
                                    ]"
                                    value="0"
                                />
                                <p v-if="form.errors.sort_order" :class="['mt-1 text-sm text-red-500']">{{ form.errors.sort_order || '' }}</p>
                            </div>

                            <!-- Status -->
                            <div>
                                <label class="mb-2 block text-sm font-medium"> Status </label>
                                <div class="flex items-center gap-2">
                                    <input
                                        id="vendor-active"
                                        v-model="form.is_active"
                                        type="checkbox"
                                        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-600"
                                    />
                                    <label for="vendor-active" :class="[isDark ? 'text-gray-300' : 'text-gray-700']"> Active </label>
                                </div>
                                <p v-if="form.errors.is_active" :class="['mt-1 text-sm text-red-500']">{{ form.errors.is_active || '' }}</p>
                            </div>
                        </div>

                        <!-- Actions -->
                        <div class="mt-8 flex items-center justify-end gap-3 border-t border-gray-200 pt-6 dark:border-gray-700">
                            <Link
                                :href="route('admin.catalog.vendors.index')"
                                :class="[isDark ? 'text-gray-400 hover:text-gray-300' : 'text-gray-600 hover:text-gray-900']"
                                class="text-sm"
                            >
                                Cancel
                            </Link>
                            <button
                                type="submit"
                                :class="[
                                    form.processing ? 'cursor-not-allowed bg-indigo-400' : 'bg-indigo-600 hover:bg-indigo-700',
                                    'rounded-md px-6 py-2 font-medium text-white',
                                ]"
                                :disabled="form.processing"
                            >
                                {{ form.processing ? 'Creating...' : 'Create Vendor' }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, useForm } from '@inertiajs/vue3';
import { ArrowLeft } from 'lucide-vue-next';
import { computed } from 'vue';

const form = useForm({
    name: '',
    code: '',
    description: '',
    website: '',
    logo_url: '',
    sort_order: 0,
    is_active: true,
});

const { isAdminDark } = useTheme();
const isDark = computed(() => isAdminDark.value);

const submit = () => {
    form.post(route('admin.catalog.vendors.store'), {
        onSuccess: () => {
            // Redirect to vendors list
        },
        onError: (errors) => {
            // Errors are handled by the form object
        },
    });
};
</script>
