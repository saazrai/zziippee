<template>
    <AdminLayout>
        <div class="px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header -->
            <div class="sm:flex sm:items-center">
                <div class="sm:flex-auto">
                    <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Question Levels</h1>
                    <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">
                        Manage question difficulty levels used across assessments and diagnostics (L1-L6)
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
                           placeholder="Search question levels..."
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
                        Create Question Level
                    </Button>
                </div>
            </div>

            <!-- Question Levels Table -->
            <div class="mt-8 bg-white dark:bg-gray-800 shadow-sm rounded-lg overflow-hidden">
                 <div class="overflow-x-auto">
                     <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                         <thead class="bg-gray-100 dark:bg-gray-700 border-b border-gray-200 dark:border-gray-600">
                             <tr>
                                 <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                    Level
                                 </th>
                                 <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                    Code
                                 </th>
                                 <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                    Name
                                 </th>
                                 <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">
                                    Description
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
                                    <span class="inline-flex items-center justify-center bg-primary text-primary-foreground rounded-md px-2.5 py-1 text-sm font-bold min-w-[40px]">
                                        L{{ level.level }}
                                    </span>
                                 </td>
                                 <td class="whitespace-nowrap px-3 py-4 text-sm text-gray-900 dark:text-white">
                                    <span class="font-mono bg-gray-100 dark:bg-gray-700 px-2 py-1 rounded text-xs">
                                        {{ level.code }}
                                    </span>
                                 </td>
                                 <td class="px-3 py-4 text-sm text-gray-900 dark:text-white">
                                    <div class="font-medium">{{ level.name }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">Sort: {{ level.sort_order }}</div>
                                 </td>
                                 <td class="px-3 py-4 text-sm text-gray-500 dark:text-gray-400">
                                    <div class="max-w-xs truncate">{{ level.description }}</div>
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
                                            @click="level.level === 6 ? null : toggleLevel(level, level.level + 1)"
                                            variant="outline"
                                            size="sm"
                                            :disabled="level.level === 6 || !level.is_active"
                                            :class="{ 'opacity-50 cursor-not-allowed': level.level === 6 || !level.is_active }"
                                        >
                                            <ChevronUp class="h-3.5 w-3.5" />
                                            Next
                                        </Button>
                                        <Button
                                            @click="level.level === 1 ? null : toggleLevel(level, level.level - 1)"
                                            variant="outline"
                                            size="sm"
                                            :disabled="level.level === 1 || !level.is_active"
                                            :class="{ 'opacity-50 cursor-not-allowed': level.level === 1 || !level.is_active }"
                                        >
                                            <ChevronDown class="h-3.5 w-3.5" />
                                            Prev
                                        </Button>
                                        <Button
                                            @click="toggleStatus(level)"
                                           variant="ghost"
                                           size="sm"
                                        >
                                            <Power class="h-4 w-4" />
                                        </Button>
                                        <Button
                                            @click="editLevel(level)"
                                            variant="ghost"
                                            size="sm"
                                        >
                                            <Settings2 class="h-4 w-4" />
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
                        <Brain class="h-12 w-12" />
                    </div>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No question levels found</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">No question levels match your current filters.</p>
                 </div>
             </div>
        </div>

        <!-- Create/Edit Modal -->
        <QuestionLevelModal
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
    Brain,
    Plus,
    ChevronUp,
    ChevronDown,
    Power,
    Settings2
} from 'lucide-vue-next';
import { debounce } from 'lodash';
import { Button, Input, Label } from '@/components/ui';
import QuestionLevelModal from './QuestionLevelModal.vue';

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
    
    router.get(route('admin.master.question-levels.index'), filterData, {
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

const viewLevel = (level) => {
    router.visit(route('admin.master.question-levels.show', level.id));
};

const toggleStatus = (level) => {
    const newStatus = level.is_active ? 0 : 1;
    
    router.post(route('admin.master.question-levels.toggle-status', level.id), {
        is_active: newStatus,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const toggleLevel = (level, newLevel) => {
    router.put(route('admin.master.question-levels.update', level.id), {
        name: level.name,
        code: level.code,
        description: level.description,
        level: newLevel,
        sort_order: level.sort_order,
        is_active: level.is_active,
    }, {
        preserveState: true,
        preserveScroll: true,
    });
};

const editLevel = (level) => {
    selectedLevel.value = level;
    showModal.value = true;
};
</script>
