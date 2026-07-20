<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { ArrowLeft, ChevronRight, Package, Pencil, Trash2 } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import { route } from 'ziggy-js';

const props = defineProps<{
    productType: {
        id: number;
        name: string;
        slug: string;
        description?: string;
        is_active: boolean;
        products_count?: number;
        created_at: string;
        updated_at: string;
    } & Record<string, unknown>;
}>();

const showDeleteConfirm = ref(false);

const statusLabel = computed(() => (props.productType.is_active ? 'Active' : 'Inactive'));

const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const destroy = () => {
    if (!confirm(`Delete "${props.productType.name}"?`)) return;

    router.delete(route('admin.master.product-types.destroy', props.productType.id), {
        preserveScroll: true,
    });
};
</script>

<template>
    <AdminLayout>
        <div class="px-4 py-8 sm:px-6 lg:px-8">
            <!-- Breadcrumb -->
            <nav class="mb-6 flex" aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2">
                    <li>
                        <Link
                            :href="route('admin.master.product-types.index')"
                            class="flex items-center text-sm font-medium text-gray-500 transition-colors duration-200 hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400"
                        >
                            <ArrowLeft class="mr-1 h-4 w-4 rotate-180" />
                            Product Types
                        </Link>
                    </li>
                    <li>
                        <ChevronRight class="h-4 w-4 text-gray-400" />
                    </li>
                    <li>
                        <span class="text-sm font-medium text-gray-900 dark:text-white">{{ productType.name }}</span>
                    </li>
                </ol>
            </nav>

            <!-- Header -->
            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                <div class="flex-1">
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                        {{ productType.name }}
                    </h1>
                    <div class="mt-1 flex items-center gap-3">
                        <span class="rounded bg-gray-100 px-2 py-1 font-mono text-xs text-gray-600 dark:bg-gray-700 dark:text-gray-300">
                            {{ productType.slug }}
                        </span>
                        <span
                            :class="[
                                productType.is_active
                                    ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400'
                                    : 'bg-gray-100 text-gray-600 dark:bg-gray-800 dark:text-gray-400',
                                'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                            ]"
                        >
                            <span :class="[productType.is_active ? 'bg-emerald-500' : 'bg-gray-400', 'mr-1.5 h-1.5 w-1.5 rounded-full']"></span>
                            {{ statusLabel }}
                        </span>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <Link
                        :href="route('admin.master.product-types.edit', productType.id)"
                        class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-900 shadow-sm transition-all duration-200 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:hover:bg-gray-700"
                    >
                        <Pencil class="h-4 w-4" />
                        Edit
                    </Link>
                    <button
                        @click="destroy"
                        :disabled="(productType.products_count ?? 0) > 0"
                        class="inline-flex items-center gap-2 rounded-lg border border-red-200 bg-white px-4 py-2 text-sm font-medium text-red-600 transition-all duration-200 hover:bg-red-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-red-900/30 dark:bg-gray-800 dark:text-red-400 dark:hover:bg-red-900/20"
                    >
                        <Trash2 class="h-4 w-4" />
                        Delete
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="space-y-6 p-6">
                    <!-- Description -->
                    <div v-if="productType.description">
                        <h2 class="mb-3 flex items-center gap-2 text-sm font-semibold text-gray-900 dark:text-white">
                            <span class="h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
                            Description
                        </h2>
                        <p
                            class="rounded-lg border border-gray-100 bg-gray-50/50 p-4 text-sm leading-relaxed text-gray-700 dark:border-gray-700/30 dark:bg-gray-900/20 dark:text-gray-300"
                        >
                            {{ productType.description }}
                        </p>
                    </div>

                    <!-- Products Count -->
                    <div class="flex items-center gap-3 text-sm text-gray-600 dark:text-gray-400">
                        <Package class="h-4 w-4" />
                        <span
                            >{{ productType.products_count ?? 0 }} linked {{ (productType.products_count ?? 0) === 1 ? 'product' : 'products' }}</span
                        >
                    </div>

                    <!-- Metadata -->
                    <div class="border-t border-gray-100 pt-4 dark:border-gray-700/30">
                        <div class="flex items-center gap-6 text-xs text-gray-500 dark:text-gray-400">
                            <span>Created: {{ formatDate(String(productType.created_at)) }}</span>
                            <span>Updated: {{ formatDate(String(productType.updated_at)) }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
