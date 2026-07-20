<template>
    <AdminLayout>
        <div class="px-4 py-8 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8 sm:flex sm:items-center sm:justify-between">
                <div class="sm:flex-auto">
                    <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Audit Logs</h1>
                    <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">Track all changes and activities across the system</p>
                </div>
            </div>

            <!-- Statistics -->
            <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-4">
                <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                    <div class="flex items-center">
                        <div class="rounded-lg bg-blue-500/10 p-2">
                            <Users class="h-6 w-6 text-blue-600 dark:text-blue-400" />
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Total Audits</p>
                            <p class="text-2xl font-semibold text-gray-900 dark:text-white">
                                {{ stats.total_audits?.toLocaleString() || '0' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                    <div class="flex items-center">
                        <div class="rounded-lg bg-green-500/10 p-2">
                            <Plus class="h-6 w-6 text-green-600 dark:text-green-400" />
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Creates</p>
                            <p class="text-2xl font-semibold text-gray-900 dark:text-white">
                                {{ stats.event_counts?.created || '0' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                    <div class="flex items-center">
                        <div class="rounded-lg bg-yellow-500/10 p-2">
                            <Pencil class="h-6 w-6 text-yellow-600 dark:text-yellow-400" />
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Updates</p>
                            <p class="text-2xl font-semibold text-gray-900 dark:text-white">
                                {{ stats.event_counts?.updated || '0' }}
                            </p>
                        </div>
                    </div>
                </div>

                <div class="rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                    <div class="flex items-center">
                        <div class="rounded-lg bg-red-500/10 p-2">
                            <Trash2 class="h-6 w-6 text-red-600 dark:text-red-400" />
                        </div>
                        <div class="ml-4">
                            <p class="text-sm font-medium text-gray-500 dark:text-gray-400">Deletes</p>
                            <p class="text-2xl font-semibold text-gray-900 dark:text-white">
                                {{ stats.event_counts?.deleted || '0' }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="mt-8 rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                <form @submit.prevent="applyFilters" class="grid grid-cols-1 gap-4 md:grid-cols-5">
                    <!-- Date Range -->
                    <div>
                        <Label for="date_preset">Date Range</Label>
                        <Select v-model="filters.date_preset" @update:model-value="handleDatePresetChange">
                            <SelectTrigger id="date_preset" class="mt-1 text-gray-900 dark:text-gray-100">
                                <SelectValue placeholder="Select date range" />
                            </SelectTrigger>
                            <SelectContent class="bg-white dark:bg-gray-800">
                                <SelectItem value="all">All Time</SelectItem>
                                <SelectItem value="today">Today</SelectItem>
                                <SelectItem value="yesterday">Yesterday</SelectItem>
                                <SelectItem value="last_7_days">Last 7 Days</SelectItem>
                                <SelectItem value="last_30_days">Last 30 Days</SelectItem>
                                <SelectItem value="this_month">This Month</SelectItem>
                                <SelectItem value="last_month">Last Month</SelectItem>
                                <SelectItem value="custom">Custom Range</SelectItem>
                            </SelectContent>
                        </Select>

                        <!-- Custom Date Inputs -->
                        <div v-if="filters.date_preset === 'custom'" class="mt-2 grid grid-cols-2 gap-2">
                            <Input type="date" id="date_from" v-model="filters.date_from" @change="applyFilters" />
                            <Input type="date" id="date_to" v-model="filters.date_to" @change="applyFilters" />
                        </div>
                    </div>

                    <!-- Event Type -->
                    <div>
                        <Label for="event">Event Type</Label>
                        <Select v-model="filters.event">
                            <SelectTrigger id="event" class="mt-1 text-gray-900 dark:text-gray-100">
                                <SelectValue placeholder="All Events" />
                            </SelectTrigger>
                            <SelectContent class="bg-white dark:bg-gray-800">
                                <SelectItem value="all">All Events</SelectItem>
                                <SelectItem v-for="event in filterOptions.events" :key="event" :value="event">
                                    {{ event.charAt(0).toUpperCase() + event.slice(1) }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <!-- Model Type -->
                    <div>
                        <Label for="model_type">Model Type</Label>
                        <Select v-model="filters.auditable_type">
                            <SelectTrigger id="model_type" class="mt-1 text-gray-900 dark:text-gray-100">
                                <SelectValue placeholder="All Models" />
                            </SelectTrigger>
                            <SelectContent class="bg-white dark:bg-gray-800">
                                <SelectItem value="all">All Models</SelectItem>
                                <SelectItem v-for="model in filterOptions.models" :key="model.value" :value="model.value">
                                    {{ model.label }}
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <!-- Search -->
                    <div>
                        <Label for="search">Search</Label>
                        <Input id="search" v-model="filters.search" type="text" placeholder="User, IP, URL..." class="mt-1" />
                    </div>

                    <!-- Actions -->
                    <div class="flex items-end gap-2">
                        <button type="submit" class="flex-1 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700">
                            Apply
                        </button>
                        <button
                            type="button"
                            @click="clearFilters"
                            class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                        >
                            Clear
                        </button>
                    </div>
                </form>
            </div>

            <!-- Audit Logs Table -->
            <div class="mt-8 overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
                        <thead class="border-b border-gray-200 bg-gray-100 dark:border-gray-600 dark:bg-gray-700">
                            <tr>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Event</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Model</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">User</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">IP Address</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Date</th>
                                <th scope="col" class="px-3 py-3.5 text-left text-sm font-semibold text-gray-900 dark:text-white">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white dark:divide-gray-700 dark:bg-gray-800">
                            <tr
                                v-for="audit in audits.data"
                                :key="audit.id"
                                class="cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700"
                                @click="$inertia.visit(route('admin.audits.show', audit.id))"
                            >
                                <td class="px-3 py-4 whitespace-nowrap">
                                    <span
                                        :class="getEventBadgeClass(audit.event)"
                                        class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                    >
                                        {{ audit.event.charAt(0).toUpperCase() + audit.event.slice(1) }}
                                    </span>
                                </td>
                                <td class="px-3 py-4">
                                    <div class="text-sm font-medium text-gray-900 dark:text-white">
                                        {{ getModelName(audit.auditable_type) }}
                                    </div>
                                    <div class="text-sm text-gray-500 dark:text-gray-400">ID: {{ audit.auditable_id }}</div>
                                </td>
                                <td class="px-3 py-4">
                                    <div v-if="audit.user" class="text-sm text-gray-900 dark:text-white">
                                        {{ audit.user.name }}
                                    </div>
                                    <div v-if="audit.user" class="text-sm text-gray-500 dark:text-gray-400">
                                        {{ audit.user.email }}
                                    </div>
                                    <div v-else class="text-sm text-gray-500 dark:text-gray-400">System</div>
                                </td>
                                <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-900 dark:text-white">
                                    {{ audit.ip_address || 'N/A' }}
                                </td>
                                <td class="px-3 py-4 text-sm whitespace-nowrap text-gray-900 dark:text-white">
                                    {{ formatDate(audit.created_at) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Empty State -->
                <div v-if="audits.data.length === 0" class="py-12 text-center">
                    <div class="mx-auto h-12 w-12 text-gray-400">
                        <Shield class="h-12 w-12" />
                    </div>
                    <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No audit logs found</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">No audit logs match your current filters.</p>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="audits.links.length > 3" class="mt-6">
                <nav class="flex items-center justify-between">
                    <div class="flex flex-1 justify-between sm:hidden">
                        <button
                            v-if="audits.prev_page_url"
                            @click.prevent="$inertia.visit(audits.prev_page_url)"
                            class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                        >
                            Previous
                        </button>
                        <button
                            v-if="audits.next_page_url"
                            @click.prevent="$inertia.visit(audits.next_page_url)"
                            class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                        >
                            Next
                        </button>
                    </div>
                    <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm text-gray-700 dark:text-gray-300">
                                Showing {{ audits.from || 0 }} to {{ audits.to || 0 }} of {{ audits.total || 0 }} results
                            </p>
                        </div>
                        <div>
                            <nav class="relative z-0 inline-flex -space-x-px rounded-md shadow-sm">
                                <template v-for="link in audits.links" :key="link.label">
                                    <button
                                        v-if="link.url !== null"
                                        @click.prevent="$inertia.visit(link.url)"
                                        :class="[
                                            'relative inline-flex items-center border px-4 py-2 text-sm font-medium',
                                            link.active
                                                ? 'z-10 border-indigo-500 bg-indigo-50 text-indigo-600 dark:border-indigo-400 dark:bg-indigo-900/20 dark:text-indigo-300'
                                                : 'border-gray-300 bg-white text-gray-500 hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600',
                                        ]"
                                    >
                                        {{ link.label }}
                                    </button>
                                    <span
                                        v-else
                                        class="relative inline-flex cursor-not-allowed items-center border border-gray-300 bg-gray-100 px-4 py-2 text-sm font-medium text-gray-400 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-500"
                                    >
                                        {{ link.label }}
                                    </span>
                                </template>
                            </nav>
                        </div>
                    </div>
                </nav>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { Input } from '@/components/shadcn/ui/input';
import { Label } from '@/components/shadcn/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/shadcn/ui/select';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { router } from '@inertiajs/vue3';
import { Pencil, Plus, Shield, Trash2, Users } from 'lucide-vue-next';
import { reactive } from 'vue';

const props = defineProps({
    audits: Object,
    stats: Object,
    filterOptions: Object,
    filters: Object,
});

const filters = reactive({
    date_from: props.filters?.date_from || '',
    date_to: props.filters?.date_to || '',
    date_preset: props.filters?.date_preset || 'all',
    event: props.filters?.event || 'all',
    auditable_type: props.filters?.auditable_type || 'all',
    search: props.filters?.search || '',
});

const applyFilters = () => {
    const processedFilters = Object.keys(filters).reduce((acc, key) => {
        if (filters[key] === 'all' && (key === 'event' || key === 'auditable_type')) {
            acc[key] = '';
        } else {
            acc[key] = filters[key];
        }
        return acc;
    }, {});

    router.get(route('admin.audits.index'), processedFilters, {
        preserveState: true,
        replace: true,
    });
};

const clearFilters = () => {
    Object.keys(filters).forEach((key) => {
        if (key === 'date_preset' || key === 'event' || key === 'auditable_type') {
            filters[key] = 'all';
        } else {
            filters[key] = '';
        }
    });
    applyFilters();
};

const handleDatePresetChange = (preset) => {
    const today = new Date();
    const formatDate = (date) => date.toISOString().split('T')[0];

    switch (preset) {
        case 'today':
            filters.date_from = formatDate(today);
            filters.date_to = formatDate(today);
            break;
        case 'yesterday':
            const yesterday = new Date(today);
            yesterday.setDate(yesterday.getDate() - 1);
            filters.date_from = formatDate(yesterday);
            filters.date_to = formatDate(yesterday);
            break;
        case 'last_7_days':
            const last7Days = new Date(today);
            last7Days.setDate(last7Days.getDate() - 7);
            filters.date_from = formatDate(last7Days);
            filters.date_to = formatDate(today);
            break;
        case 'last_30_days':
            const last30Days = new Date(today);
            last30Days.setDate(last30Days.getDate() - 30);
            filters.date_from = formatDate(last30Days);
            filters.date_to = formatDate(today);
            break;
        case 'this_month':
            const thisMonthStart = new Date(today.getFullYear(), today.getMonth(), 1);
            filters.date_from = formatDate(thisMonthStart);
            filters.date_to = formatDate(today);
            break;
        case 'last_month':
            const lastMonthStart = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            const lastMonthEnd = new Date(today.getFullYear(), today.getMonth(), 0);
            filters.date_from = formatDate(lastMonthStart);
            filters.date_to = formatDate(lastMonthEnd);
            break;
        case 'custom':
            // Keep existing dates for custom range
            break;
        case 'all':
        default:
            filters.date_from = '';
            filters.date_to = '';
            break;
    }

    if (preset !== 'custom') {
        applyFilters();
    }
};

const getEventBadgeClass = (event) => {
    const darkMode = document.documentElement.classList.contains('dark');
    if (darkMode) {
        const darkClasses = {
            created: 'bg-green-900/30 text-green-400',
            updated: 'bg-yellow-900/30 text-yellow-400',
            deleted: 'bg-red-900/30 text-red-400',
            restored: 'bg-blue-900/30 text-blue-400',
        };
        return darkClasses[event] || 'bg-gray-700/30 text-gray-300';
    } else {
        const lightClasses = {
            created: 'bg-green-100 text-green-800',
            updated: 'bg-yellow-100 text-yellow-800',
            deleted: 'bg-red-100 text-red-800',
            restored: 'bg-blue-100 text-blue-800',
        };
        return lightClasses[event] || 'bg-gray-100 text-gray-800';
    }
};

const getModelName = (auditableType) => {
    if (!auditableType) return 'Unknown';
    return auditableType.split('\\').pop();
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleString();
};
</script>
