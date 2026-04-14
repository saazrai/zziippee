<template>
    <AdminLayout>
        <div class="px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Difficulty Levels</h1>
                    <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                        Manage difficulty levels used for assessments and diagnostics (1-5)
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

            <div class="mt-6 sm:flex sm:items-center sm:justify-between">
                <div class="sm:mt-0">
                    <Button @click="showCreateModal = true" class="inline-flex items-center gap-2">
                        <Plus class="h-4 w-4" />
                        Create Difficulty Level
                    </Button>
                </div>
            </div>

            <!-- Difficulty Levels Table -->
            <div class="mt-8 bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="bg-gray-100 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                            <tr>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                    Score
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                    Name
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                    Description
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                    Sort Order
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                    Status
                                </th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 dark:divide-gray-700 bg-white dark:bg-gray-800">
                            <tr 
                                v-for="level in levels.data" 
                                :key="level.id" 
                                class="hover:bg-gray-50 dark:hover:bg-gray-700 cursor-pointer"
                                @click="viewLevel(level)"
                            >
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900 dark:text-white">
                                    <span 
                                        :class="getScoreColorClass(level.difficulty_score)" 
                                        class="inline-flex items-center justify-center rounded-md px-2.5 py-1 text-sm font-bold min-w-[40px] text-white"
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
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900 dark:text-white">
                                    {{ level.sort_order }}
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm">
                                    <span
                                        :class="[
                                            level.is_active
                                                ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
                                                : 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400',
                                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium capitalize'
                                        ]"
                                    >
                                        {{ level.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-500 dark:text-gray-600" @click.stop>
                                    <div class="flex items-center gap-2">
                                        <Button
                                            @click="editLevel(level)"
                                            variant="ghost"
                                            size="sm"
                                        >
                                            <SettingsIcon class="h-4 w-4" />
                                        </Button>
                                        <Button
                                            @click="toggleStatus(level)"
                                            variant="ghost"
                                            size="sm"
                                         >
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
                <div v-if="levels.data.length === 0" class="text-center py-12">
                    <div class="mx-auto h-12 w-12 text-gray-400">
                        <Dribbble class="h-12 w-12" />
                    </div>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No difficulty levels found</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">No difficulty levels match your current filters.</p>
                </div>

                <!-- Pagination -->
                <div v-if="levels.last_page > 1" class="bg-white dark:bg-gray-800 px-4 py-3 flex items-center justify-between border-t border-gray-200 dark:border-gray-700 sm:px-6">
                    <div class="flex-1 flex justify-between sm:justify-end">
                        <Button
                            variant="outline"
                            size="sm"
                            :disabled="!levels.prev_page_url"
                            @click="navigateTo(levels.prev_page_url)"
                            class="mr-2"
                        >
                            Previous
                        </Button>
                        <span class="text-sm text-gray-700 dark:text-gray-300">
                            Page {{ levels.current_page }} of {{ levels.last_page }}
                        </span>
                        <Button
                            variant="outline"
                            size="sm"
                            :disabled="!levels.next_page_url"
                            @click="navigateTo(levels.next_page_url)"
                            class="ml-2"
                        >
                            Next
                        </Button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Create/Edit Modal -->
        <DifficultyLevelModal
            :show="showModal"
            :level="selectedLevel"
            :is-editing="!!selectedLevel"
            @close="showModal = false"
            @saved="handleLevelSaved"
        />
    </AdminLayout>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { router } from '@inertiajs/vue3';
import AdminLayout from '@/Layouts/AdminLayout.vue';
import { 
    Dribbble,
    Plus,
    SettingsIcon,
    TrashIcon,
    Power
} from 'lucide-vue-next';
import { debounce } from 'lodash';
import { Button, Input, Label } from '@/Components/ui';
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
        }).filter(([, value]) => value !== '' && value !== null && value !== undefined)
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
    router.reload();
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
        router.get(url, {}, {
            preserveState: true,
            preserveScroll: true,
        });
    }
};

const viewLevel = (level) => {
    router.visit(route('admin.master.difficulty-levels.show', level.id));
};

const toggleStatus = (level) => {
    router.post(route('admin.master.difficulty-levels.toggle-status', level.id), {}, {
        preserveState: true,
        preserveScroll: true,
    });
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
        'bg-blue-500',        // Score 1
        'bg-green-500',       // Score 2
        'bg-yellow-500',      // Score 3
        'bg-orange-500',      // Score 4
        'bg-red-500',         // Score 5
    ];
    return colors[score - 1] || 'bg-gray-500';
};
</script>
