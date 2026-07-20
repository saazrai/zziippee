<template>
    <AdminLayout>
        <div class="px-4 py-8 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Difficulty Levels</h1>
                    <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">Manage difficulty levels used for assessments and diagnostics (1-5)</p>
                </div>
            </div>

            <!-- Filters -->
            <div class="mt-8 rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <!-- Search -->
                    <div>
                        <Label for="search">Search</Label>
                        <Input
                            type="text"
                            id="search"
                            v-model="filters.search"
                            @input="debouncedSearch"
                            placeholder="Search difficulty levels..."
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

            <!-- Difficulty Levels Table -->
            <div class="mt-8 overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="border-b border-gray-200 bg-gray-100 dark:border-gray-600 dark:bg-gray-700">
                            <tr>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Score</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Name</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Description</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Sort Order</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Status</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr
                                v-for="level in levels.data"
                                :key="level.id"
                                class="cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700"
                                @click="viewLevel(level)"
                            >
                                <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-900 dark:text-white">
                                    <span
                                        :class="getScoreColorClass(level.difficulty_score)"
                                        class="inline-flex min-w-[40px] items-center justify-center rounded-md px-2.5 py-1 text-sm font-bold text-white"
                                    >
                                        {{ level.difficulty_score }}
                                    </span>
                                </td>
                                <td class="px-3 py-4 text-sm text-gray-900 dark:text-white">
                                    <div class="font-medium">{{ level.name }}</div>
                                </td>
                                <td class="px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    <div class="max-w-xs truncate">{{ level.description }}</div>
                                </td>
                                <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-900 dark:text-white">
                                    {{ level.sort_order }}
                                </td>
                                <td class="px-3 py-4 text-sm whitespace-nowrap">
                                    <span
                                        :class="[
                                            level.is_active
                                                ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
                                                : 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400',
                                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium capitalize',
                                        ]"
                                    >
                                        {{ level.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-500 dark:text-gray-600" @click.stop>
                                    <div class="flex items-center gap-2">
                                        <Button @click="editLevel(level)" variant="ghost" size="sm">
                                            <SettingsIcon class="h-4 w-4" />
                                        </Button>
                                        <Button @click="toggleStatus(level)" variant="ghost" size="sm">
                                            <Power class="h-4 w-4" />
                                        </Button>
                                        <Button
                                            @click="confirmDelete(level)"
                                            variant="ghost"
                                            size="sm"
                                            class="text-red-600 hover:text-red-700 dark:text-red-400 dark:hover:text-red-300"
                                        >
                                            <TrashIcon class="h-4 w-4" />
                                        </Button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div v-if="levels.data.length === 0" class="py-12 text-center">
                    <div class="mx-auto h-12 w-12 text-gray-400">
                        <Dribbble class="h-12 w-12" />
                    </div>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No difficulty levels found</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">No difficulty levels match your current filters.</p>
                </div>

                <!-- Pagination -->
                <div
                    v-if="levels.last_page > 1"
                    class="flex items-center justify-between border-t border-gray-200 bg-white px-4 py-3 sm:px-6 dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="flex flex-1 justify-between sm:justify-end">
                        <Button variant="outline" size="sm" :disabled="!levels.prev_page_url" @click="navigateTo(levels.prev_page_url)" class="mr-2">
                            Previous
                        </Button>
                        <span class="text-sm text-gray-700 dark:text-gray-300"> Page {{ levels.current_page }} of {{ levels.last_page }} </span>
                        <Button variant="outline" size="sm" :disabled="!levels.next_page_url" @click="navigateTo(levels.next_page_url)" class="ml-2">
                            Next
                        </Button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Edit Modal -->
        <DifficultyLevelModal :show="showModal" :level="selectedLevel" :is-editing="true" @close="showModal = false" @saved="handleLevelSaved" />
    </AdminLayout>
</template>

<script setup lang="ts">
import { Button, Input, Label } from '@/components/ui';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import { Dribbble, Power, SettingsIcon, TrashIcon } from 'lucide-vue-next';
import { computed, ref } from 'vue';
import DifficultyLevelModal from './DifficultyLevelModal.vue';

const props = defineProps({
    levels: Object,
    filters: Object,
});

// State
const filters = ref({
    search: props.filters.search || '',
});

const hasActiveFilters = computed(() => {
    return filters.value.search;
});

// Modal state
const showModal = ref(false);
const selectedLevel = ref(null);

// Methods
const applyFilters = () => {
    const filterData = Object.fromEntries(
        Object.entries({
            search: filters.value.search,
        }).filter(([, value]) => value !== '' && value !== null && value !== undefined),
    );

    router.get(route('admin.master.difficulty-levels.index'), filterData, {
        preserveState: true,
        preserveScroll: true,
        replace: true,
    });
};

const handleLevelSaved = () => {
    showModal.value = false;
    selectedLevel.value = null;
};

const debouncedSearch = debounce(applyFilters, 300);

const clearFilters = () => {
    filters.value = {
        search: '',
    };
    applyFilters();
};

const navigateTo = (url: string | null) => {
    if (url) {
        router.get(
            url,
            {},
            {
                preserveState: true,
                preserveScroll: true,
            },
        );
    }
};

const viewLevel = (level) => {
    router.visit(route('admin.master.difficulty-levels.show', level.id));
};

const toggleStatus = (level) => {
    router.post(
        route('admin.master.difficulty-levels.toggle-status', level.id),
        {},
        {
            preserveState: true,
            preserveScroll: true,
        },
    );
};

const editLevel = (level) => {
    selectedLevel.value = level;
    showModal.value = true;
};

const confirmDelete = (level) => {
    if (confirm(`Are you sure you want to delete the difficulty level "${level.name}"? This action cannot be undone.`)) {
        router.delete(route('admin.master.difficulty-levels.destroy', level.id), {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                // Reload page
            },
        });
    }
};

const getScoreColorClass = (score: number) => {
    const colors = [
        'bg-blue-500', // Score 1
        'bg-green-500', // Score 2
        'bg-yellow-500', // Score 3
        'bg-orange-500', // Score 4
        'bg-red-500', // Score 5
    ];
    return colors[score - 1] || 'bg-gray-500';
};
</script>
