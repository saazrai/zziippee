<template>
    <AdminLayout>
        <div class="px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Usages</h1>
                    <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                        Manage usage classifications (e.g., free, exam, diagnostic, premium)
                    </p>
                </div>
            </div>

            <!-- Filters -->
            <div class="mt-8 bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <!-- Search -->
                    <div>
                        <Label for="search">Search</Label>
                        <Input
                            type="text"
                            id="search"
                            v-model="filters.search"
                            @input="debouncedSearch"
                            placeholder="Search usages..."
                            class="mt-1 h-10"
                        />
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

            <div class="mt-6 sm:flex sm:items-center sm:justify-between">
                <div class="sm:mt-0">
                    <Link :href="route('admin.master.usages.create')" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition-colors duration-200 font-medium text-sm">
                        <Plus class="h-4 w-4" />
                        Create Usage
                    </Link>
                </div>
            </div>

            <!-- Usages Table -->
            <div class="mt-8 bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-100 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                            <tr>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                    Name
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                    Description
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                            <tr
                                v-for="usage in usages.data"
                                :key="usage.id"
                                class="hover:bg-gray-50 dark:hover:bg-gray-700"
                            >
                                <td class="px-3 py-4 text-sm text-gray-900 dark:text-white">
                                    <div class="font-medium">{{ usage.name }}</div>
                                </td>
                                <td class="px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    <div class="max-w-xs">{{ usage.description || '-' }}</div>
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm">
                                    <div class="flex items-center space-x-3">
                                        <Link
                                            :href="route('admin.master.usages.edit', usage.id)"
                                            class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300"
                                        >
                                            Edit
                                        </Link>
                                        <button
                                            @click="deleteUsage(usage)"
                                            class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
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
                <div v-if="usages.data.length === 0" class="text-center py-12">
                    <div class="mx-auto h-12 w-12 text-gray-400">
                        <Brain class="h-12 w-12" />
                    </div>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No usages found</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">No usages match your current filters.</p>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="usages.data.length > 0" class="mt-6">
                <nav class="flex items-center justify-between">
                    <div class="flex flex-1 justify-between sm:hidden">
                        <Button
                            :disabled="!usages.prev_page_url"
                            @click="navigate(usages.prev_page_url)"
                            variant="outline"
                        >
                            Previous
                        </Button>
                        <Button
                            :disabled="!usages.next_page_url"
                            @click="navigate(usages.next_page_url)"
                            variant="outline"
                            class="ml-3"
                        >
                            Next
                        </Button>
                    </div>
                    <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700 dark:text-gray-300">
                                Showing
                                <span class="font-medium">{{ usages.from }}</span>
                                to
                                <span class="font-medium">{{ usages.to }}</span>
                                of
                                <span class="font-medium">{{ usages.total }}</span>
                                results
                            </p>
                        </div>
                        <div>
                            <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                                <Button
                                    variant="outline"
                                    :disabled="!usages.prev_page_url"
                                    @click="navigate(usages.prev_page_url)"
                                    class="rounded-l-md"
                                >
                                    Previous
                                </Button>
                                <Button
                                    variant="outline"
                                    :disabled="!usages.next_page_url"
                                    @click="navigate(usages.next_page_url)"
                                    class="rounded-r-md"
                                >
                                    Next
                                </Button>
                            </nav>
                        </div>
                    </div>
                </nav>
            </div>
        </div>

    </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { Link, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Brain, Plus } from 'lucide-vue-next';
import { debounce } from 'lodash';
import { Button, Input, Label } from '@/components/ui';

const props = defineProps({
    usages: Object,
    filters: Object,
});

// State
const filters = ref({
    search: props.filters.search || '',
});

const hasActiveFilters = computed(() => {
    return filters.value.search;
});

// Methods
const applyFilters = () => {
    const filterData = Object.fromEntries(
        Object.entries({
            search: filters.value.search,
        }).filter(([, value]) => value !== '' && value !== null && value !== undefined)
    );

    router.get(route('admin.master.usages.index'), filterData, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const debouncedSearch = debounce(applyFilters, 300);

const clearFilters = () => {
    filters.value = {
        search: '',
    };
    applyFilters();
};

const navigate = (url: string | null) => {
    if (url) {
        router.get(url, {}, {
            preserveState: true,
            preserveScroll: true,
        });
    }
};

const deleteUsage = (usage) => {
    if (confirm('Are you sure you want to delete this usage?')) {
        router.delete(route('admin.master.usages.destroy', usage.id), {
            preserveState: true,
            preserveScroll: true,
        });
    }
};


</script>
