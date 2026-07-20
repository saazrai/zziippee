<script setup lang="ts">
import { Button } from '@/components/shadcn/ui/button';
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/shadcn/ui/select';
import { Sheet, SheetContent, SheetDescription, SheetFooter, SheetHeader, SheetTitle } from '@/components/shadcn/ui/sheet';
import { Textarea } from '@/components/shadcn/ui/textarea';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import { Shapes } from 'lucide-vue-next';
import { computed, ref } from 'vue';

const props = defineProps<{
    productTypes: {
        id: number;
        name: string;
        slug: string;
        description?: string;
        is_active: boolean;
        products_count: number;
    }[];
    filters: {
        search?: string;
        status?: string;
    };
}>();

const filters = ref({
    search: props.filters.search || '',
    status: props.filters.status || 'all',
});

const isEditModalOpen = ref(false);
const editForm = ref<{
    id: number | null;
    name: string;
    slug: string;
    description: string;
    is_active: boolean;
}>({
    id: null,
    name: '',
    slug: '',
    description: '',
    is_active: true,
});

const hasActiveFilters = computed(() => {
    return filters.value.search || (filters.value.status && filters.value.status !== 'all');
});

const statusLabel = (isActive: boolean) => (isActive ? 'active' : 'inactive');

const applyFilters = () => {
    const filterData: Record<string, string> = {};
    if (filters.value.search) filterData.search = filters.value.search;
    if (filters.value.status && filters.value.status !== 'all') {
        filterData.status = filters.value.status === 'active' ? '1' : '0';
    }

    router.get(route('admin.master.product-types.index'), filterData, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const debouncedSearch = debounce(applyFilters, 300);

const clearFilters = () => {
    filters.value = {
        search: '',
        status: 'all',
    };
    applyFilters();
};

const openEditModal = (productType: (typeof props.productTypes)[0]) => {
    editForm.value = {
        id: productType.id,
        name: productType.name,
        slug: productType.slug,
        description: productType.description || '',
        is_active: productType.is_active,
    };
    isEditModalOpen.value = true;
};

const updateProductType = () => {
    if (!editForm.value.id) return;

    router.put(
        route('admin.master.product-types.update', editForm.value.id),
        {
            name: editForm.value.name,
            description: editForm.value.description,
            is_active: editForm.value.is_active,
        },
        {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                isEditModalOpen.value = false;
            },
        },
    );
};

const toggleStatus = (productType: (typeof props.productTypes)[0]) => {
    router.post(
        route('admin.master.product-types.status.toggle', productType.id),
        {},
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const destroyProductType = (productType: (typeof props.productTypes)[0]) => {
    if (!confirm(`Delete "${productType.name}"?`)) return;

    router.delete(route('admin.master.product-types.destroy', productType.id), {
        preserveState: true,
        preserveScroll: true,
        onError: () => {},
    });
};

const canDelete = (productType: (typeof props.productTypes)[0]) => {
    const count = productType.products_count ?? 0;
    return typeof count === 'number' ? count === 0 : true;
};
</script>

<template>
    <AdminLayout>
        <div class="px-4 py-8 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-6 sm:flex sm:items-center sm:justify-between">
                <div class="flex-1">
                    <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Product Types</h1>
                    <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">Manage product types used across the platform</p>
                </div>
                <Button as-child class="bg-indigo-600 text-white hover:bg-indigo-500">
                    <Link :href="route('admin.master.product-types.create')"> Create Product Type </Link>
                </Button>
            </div>

            <!-- Filters -->
            <div class="admin-panel mt-6 p-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <!-- Search -->
                    <div>
                        <Label for="search">Search</Label>
                        <Input
                            type="text"
                            id="search"
                            v-model="filters.search"
                            @input="debouncedSearch"
                            placeholder="Search product types..."
                            class="mt-1 h-10"
                        />
                    </div>

                    <!-- Status Filter -->
                    <div>
                        <Label for="status">Status</Label>
                        <Select v-model="filters.status" @update:model-value="applyFilters">
                            <SelectTrigger id="status" class="mt-1 text-gray-900 dark:text-gray-100">
                                <SelectValue placeholder="All Statuses" />
                            </SelectTrigger>
                            <SelectContent class="bg-white dark:bg-gray-800">
                                <SelectItem value="all" class="text-gray-900 dark:text-gray-100">All Statuses</SelectItem>
                                <SelectItem value="active" class="text-gray-900 dark:text-gray-100">Active</SelectItem>
                                <SelectItem value="inactive" class="text-gray-900 dark:text-gray-100">Inactive</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                </div>

                <!-- Clear Filters -->
                <div v-if="hasActiveFilters" class="mt-4">
                    <button
                        @click="clearFilters"
                        class="text-sm text-indigo-600 hover:text-indigo-500 dark:text-indigo-400 dark:hover:text-indigo-300"
                    >
                        Clear all filters
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div class="admin-panel mt-6 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="admin-table-header border-b border-gray-200 dark:border-gray-600">
                            <tr>
                                <th scope="col" class="px-4 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Name</th>
                                <th scope="col" class="px-4 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Slug</th>
                                <th scope="col" class="px-4 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Description</th>
                                <th scope="col" class="px-4 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Products</th>
                                <th scope="col" class="px-4 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Status</th>
                                <th scope="col" class="px-4 py-3.5 text-right text-sm font-semibold text-gray-900 dark:text-white">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-900">
                            <tr
                                v-for="productType in productTypes"
                                :key="productType.id"
                                :class="[!productType.is_active ? 'text-gray-400 line-through dark:text-gray-500' : '']"
                            >
                                <td class="px-4 py-4 text-sm font-medium text-gray-900 dark:text-white">
                                    {{ productType.name }}
                                </td>
                                <td class="px-4 py-4 text-sm whitespace-nowrap text-gray-500 dark:text-gray-400">
                                    <span class="rounded bg-gray-100 px-2 py-1 font-mono text-xs dark:bg-gray-700">
                                        {{ productType.slug }}
                                    </span>
                                </td>
                                <td class="max-w-xs truncate px-4 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    {{ productType.description || '—' }}
                                </td>
                                <td class="px-4 py-4 text-center text-sm text-gray-500 dark:text-gray-400">
                                    {{ productType.products_count }}
                                </td>
                                <td class="px-4 py-4 text-center text-sm whitespace-nowrap">
                                    <div class="flex items-center justify-center gap-3">
                                        <button
                                            @click="toggleStatus(productType)"
                                            :class="[
                                                productType.is_active ? 'bg-indigo-600' : 'bg-gray-200 dark:bg-gray-700',
                                                'relative inline-flex h-5 w-9 flex-shrink-0 cursor-pointer rounded-full border-2 border-transparent transition-colors duration-200 ease-in-out focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 focus:outline-none',
                                            ]"
                                        >
                                            <span
                                                :class="[
                                                    productType.is_active ? 'translate-x-4' : 'translate-x-0',
                                                    'pointer-events-none inline-block h-4 w-4 transform rounded-full bg-white shadow ring-0 transition duration-200 ease-in-out',
                                                ]"
                                            />
                                        </button>
                                    </div>
                                </td>
                                <td class="px-4 py-4 text-right text-sm whitespace-nowrap">
                                    <div class="flex items-center justify-end gap-3">
                                        <Link
                                            :href="route('admin.master.product-types.show', productType.id)"
                                            class="text-blue-600 hover:text-blue-900 dark:text-blue-400 dark:hover:text-blue-300"
                                        >
                                            View
                                        </Link>
                                        <Link
                                            :href="route('admin.master.product-types.edit', productType.id)"
                                            class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300"
                                        >
                                            Edit
                                        </Link>
                                        <button
                                            @click="destroyProductType(productType)"
                                            :disabled="!canDelete(productType)"
                                            class="text-red-600 hover:text-red-900 disabled:cursor-not-allowed disabled:opacity-50 dark:text-red-400 dark:hover:text-red-300"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div v-if="productTypes.length === 0" class="py-12 text-center">
                    <div class="mx-auto h-12 w-12 text-gray-400">
                        <Shapes class="h-12 w-12" />
                    </div>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No product types found</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">No product types match your current filters.</p>
                </div>
            </div>
        </div>

        <!-- Edit Slide Over -->
        <Sheet :open="isEditModalOpen" @update:open="isEditModalOpen = $event">
            <SheetContent
                side="right"
                class="overflow-y-auto border-l border-gray-200/20 bg-white/90 backdrop-blur-xl dark:border-gray-700/30 dark:bg-gray-950/90"
            >
                <SheetHeader>
                    <SheetTitle class="text-lg font-semibold text-gray-900 dark:text-white"> Edit Product Type </SheetTitle>
                    <SheetDescription class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Update the name, description, and status for this product type.
                    </SheetDescription>
                </SheetHeader>

                <form @submit.prevent="updateProductType" class="space-y-6 py-6">
                    <div class="space-y-4">
                        <div>
                            <Label for="edit-name" class="text-sm font-medium text-gray-700 dark:text-gray-400">Name</Label>
                            <Input
                                id="edit-name"
                                v-model="editForm.name"
                                type="text"
                                required
                                class="mt-1.5 border-gray-300 bg-white text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100"
                            />
                        </div>

                        <div>
                            <Label for="edit-slug" class="text-sm font-medium text-gray-700 dark:text-gray-400">Slug</Label>
                            <Input
                                id="edit-slug"
                                v-model="editForm.slug"
                                type="text"
                                readonly
                                class="mt-1.5 cursor-not-allowed border-gray-300 bg-gray-100 text-gray-500 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-400"
                            />
                        </div>

                        <div>
                            <Label for="edit-description" class="text-gray-700 dark:text-gray-300">Description</Label>
                            <Textarea
                                id="edit-description"
                                v-model="editForm.description"
                                rows="4"
                                class="mt-1.5 border-gray-300 bg-white text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100"
                            />
                        </div>

                        <div>
                            <Label for="edit-status" class="text-gray-700 dark:text-gray-300">Status</Label>
                            <Select v-model="editForm.is_active" asChild>
                                <SelectTrigger
                                    id="edit-status"
                                    class="mt-1.5 border-gray-300 bg-white text-gray-900 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-100"
                                >
                                    <SelectValue />
                                </SelectTrigger>
                                <SelectContent class="bg-white dark:bg-gray-800">
                                    <SelectItem value="true" class="text-gray-900 dark:text-gray-100">Active</SelectItem>
                                    <SelectItem value="false" class="text-gray-900 dark:text-gray-100">Inactive</SelectItem>
                                </SelectContent>
                            </Select>
                        </div>
                    </div>

                    <SheetFooter class="flex justify-end gap-3 border-t border-gray-200 pt-6 dark:border-gray-700">
                        <Button
                            type="button"
                            variant="outline"
                            @click="isEditModalOpen = false"
                            class="border-gray-300 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                        >
                            Cancel
                        </Button>
                        <Button type="submit" class="bg-blue-600 text-white hover:bg-blue-700"> Save Changes </Button>
                    </SheetFooter>
                </form>
            </SheetContent>
        </Sheet>
    </AdminLayout>
</template>
