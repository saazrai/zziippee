<template>
    <AdminLayout>
        <div class="px-4 py-8 sm:px-6 lg:px-8">
            <div class="sm:flex sm:items-center sm:justify-between">
                <div class="sm:flex-auto">
                    <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Question Levels</h1>
                    <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">Manage question levels used for assessments.</p>
                </div>
                <div class="mt-4 sm:mt-0">
                    <Button as-child>
                        <Link :href="route('admin.master.question-levels.create')">Create Question Level</Link>
                    </Button>
                </div>
            </div>

            <div class="mt-8 rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                <div>
                    <Label for="search">Search</Label>
                    <Input
                        id="search"
                        v-model="search"
                        placeholder="Search by code, name, or description"
                        class="mt-1 h-10"
                        @input="debouncedSearch"
                    />
                </div>
            </div>

            <div class="mt-8 overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="border-b border-gray-200 bg-gray-100 dark:border-gray-600 dark:bg-gray-700">
                            <tr>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Level</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Code</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Name</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Status</th>
                                <th class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr v-for="level in levels.data" :key="level.id" class="hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-3 py-4 text-sm text-gray-900 dark:text-white">L{{ level.level }}</td>
                                <td class="px-3 py-4 text-sm text-gray-900 dark:text-white">{{ level.code }}</td>
                                <td class="px-3 py-4 text-sm text-gray-900 dark:text-white">{{ level.name }}</td>
                                <td class="px-3 py-4 text-sm">
                                    <span
                                        :class="[
                                            level.is_active
                                                ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400'
                                                : 'bg-gray-100 text-gray-800 dark:bg-gray-900/30 dark:text-gray-400',
                                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                        ]"
                                    >
                                        {{ level.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-3 py-4 text-sm">
                                    <div class="flex items-center gap-3">
                                        <Link
                                            :href="route('admin.master.question-levels.show', level.id)"
                                            class="text-indigo-600 hover:text-indigo-500"
                                            >View</Link
                                        >
                                        <Link
                                            :href="route('admin.master.question-levels.edit', level.id)"
                                            class="text-indigo-600 hover:text-indigo-500"
                                            >Edit</Link
                                        >
                                        <button class="text-amber-600 hover:text-amber-500" @click="toggleStatus(level.id)">Toggle</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div v-if="levels.data.length === 0" class="py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                    No question levels found.
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { Button } from '@/components/shadcn/ui/button';
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import { ref } from 'vue';

const props = defineProps<{
    levels: {
        data: Array<Record<string, any>>;
    };
    filters: {
        search?: string;
    };
}>();

const search = ref(props.filters?.search ?? '');

const applyFilters = () => {
    router.get(
        route('admin.master.question-levels.index'),
        { search: search.value || undefined },
        { preserveState: true, preserveScroll: true, replace: true },
    );
};

const debouncedSearch = debounce(applyFilters, 300);

const toggleStatus = (id: number) => {
    router.post(
        route('admin.master.question-levels.toggle-status', id),
        {},
        {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => router.reload({ only: ['levels'] }),
        },
    );
};
</script>
