<template>
    <AdminLayout>
        <div class="px-4 py-8 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="mb-8 sm:flex sm:items-center sm:justify-between">
                <div class="sm:flex-auto">
                    <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">System Logs</h1>
                    <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">Monitor application logs and security events</p>
                </div>
            </div>

            <!-- Filters -->
            <div class="mt-8 rounded-lg bg-white p-6 shadow-sm dark:bg-gray-800">
                <form @submit.prevent="loadLogs" class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <!-- File Selection -->
                    <div>
                        <Label for="log_file">Log File</Label>
                        <Select v-model="selectedFile" @update:model-value="loadLogs">
                            <SelectTrigger id="log_file" class="mt-1 text-gray-900 dark:text-gray-100">
                                <SelectValue placeholder="Select log file" />
                            </SelectTrigger>
                            <SelectContent class="bg-white dark:bg-gray-800">
                                <SelectItem v-for="file in logFiles" :key="file.name" :value="file.name">
                                    {{ file.name }} ({{ file.size }})
                                </SelectItem>
                            </SelectContent>
                        </Select>
                    </div>

                    <!-- Date Range -->
                    <div>
                        <Label for="date_preset">Date Range</Label>
                        <Select v-model="datePreset" @update:model-value="handleDatePresetChange">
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
                        <div v-if="datePreset === 'custom'" class="mt-2 grid grid-cols-2 gap-2">
                            <Input type="date" id="date_from" v-model="dateFrom" @change="loadLogs" />
                            <Input type="date" id="date_to" v-model="dateTo" @change="loadLogs" />
                        </div>
                    </div>

                    <!-- Refresh Button -->
                    <div class="flex items-end">
                        <button
                            type="submit"
                            :disabled="loading"
                            class="flex w-full items-center justify-center rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:bg-gray-400"
                        >
                            <svg v-if="loading" class="mr-2 h-4 w-4 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path
                                    class="opacity-75"
                                    fill="currentColor"
                                    d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
                                ></path>
                            </svg>
                            {{ loading ? 'Loading...' : 'Refresh' }}
                        </button>
                    </div>
                </form>
            </div>

            <!-- Log Entries -->
            <div class="mt-8 overflow-hidden rounded-lg bg-white shadow-sm dark:bg-gray-800">
                <div class="border-b border-gray-200 px-6 py-4 dark:border-gray-700">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Log Entries ({{ entries.length }} entries)</h2>
                </div>

                <div class="divide-y divide-gray-200 dark:divide-gray-700">
                    <div v-if="entries.length === 0" class="py-12 text-center">
                        <div class="mx-auto h-12 w-12 text-gray-400">
                            <FileText class="h-12 w-12" />
                        </div>
                        <h3 class="mt-2 text-sm font-medium text-gray-900 dark:text-white">No log entries found</h3>
                        <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">No log entries match your current filters.</p>
                    </div>

                    <div
                        v-for="(entry, index) in entries"
                        :key="index"
                        class="px-6 py-4 transition-colors duration-150 hover:bg-gray-50 dark:hover:bg-gray-700"
                    >
                        <div class="flex items-start">
                            <!-- Level Badge -->
                            <div class="mt-1 flex-shrink-0">
                                <span
                                    :class="getLevelBadgeClass(entry.level)"
                                    class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium"
                                >
                                    {{ entry.level.toUpperCase() }}
                                </span>
                            </div>

                            <!-- Content -->
                            <div class="ml-4 min-w-0 flex-1">
                                <div class="mb-1 flex items-center justify-between">
                                    <p class="truncate text-sm font-medium text-gray-900 dark:text-white">
                                        {{ entry.message }}
                                    </p>
                                    <p class="ml-2 text-xs whitespace-nowrap text-gray-500 dark:text-gray-400">
                                        {{ entry.timestamp }}
                                    </p>
                                </div>

                                <!-- Context Information -->
                                <div v-if="Object.keys(entry.context).length > 0" class="mt-2">
                                    <details class="group">
                                        <summary
                                            class="cursor-pointer text-xs text-blue-600 select-none hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                                        >
                                            Show Context ({{ Object.keys(entry.context).length }} items)
                                        </summary>
                                        <div class="mt-2 rounded-lg bg-gray-50 p-3 dark:bg-gray-700">
                                            <pre class="overflow-x-auto text-xs text-gray-800 dark:text-gray-200">{{
                                                JSON.stringify(entry.context, null, 2)
                                            }}</pre>
                                        </div>
                                    </details>
                                </div>

                                <!-- Environment -->
                                <div class="mt-2 flex items-center text-xs text-gray-500 dark:text-gray-400">
                                    <svg class="mr-1 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"
                                        />
                                    </svg>
                                    {{ entry.environment }}
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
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
import { FileText } from 'lucide-vue-next';
import { computed, onMounted, ref } from 'vue';

const props = defineProps({
    logFiles: Array,
    selectedFile: String,
    selectedDate: String,
    entries: Array,
    filters: Object,
});

const loading = ref(false);
const selectedFile = ref(props.selectedFile);
const datePreset = ref(props.filters?.date_preset || 'all');
const dateFrom = ref(props.filters?.date_from || '');
const dateTo = ref(props.filters?.date_to || '');

const isDatedLog = computed(() => {
    return selectedFile.value && !selectedFile.value.includes('-') && selectedFile.value !== 'security.log';
});

const loadLogs = () => {
    loading.value = true;

    const params = {
        file: selectedFile.value,
        date_preset: datePreset.value === 'all' ? '' : datePreset.value,
        date_from: dateFrom.value,
        date_to: dateTo.value,
    };

    if (selectedDate.value && isDatedLog.value) {
        params.date = selectedDate.value;
    }

    router.get(route('admin.system.logs.index'), params, {
        preserveState: true,
        preserveScroll: true,
        onFinish: () => {
            loading.value = false;
        },
    });
};

const handleDatePresetChange = (preset) => {
    const today = new Date();
    const formatDate = (date) => date.toISOString().split('T')[0];

    switch (preset) {
        case 'today':
            dateFrom.value = formatDate(today);
            dateTo.value = formatDate(today);
            break;
        case 'yesterday':
            const yesterday = new Date(today);
            yesterday.setDate(yesterday.getDate() - 1);
            dateFrom.value = formatDate(yesterday);
            dateTo.value = formatDate(yesterday);
            break;
        case 'last_7_days':
            const last7Days = new Date(today);
            last7Days.setDate(last7Days.getDate() - 7);
            dateFrom.value = formatDate(last7Days);
            dateTo.value = formatDate(today);
            break;
        case 'last_30_days':
            const last30Days = new Date(today);
            last30Days.setDate(last30Days.getDate() - 30);
            dateFrom.value = formatDate(last30Days);
            dateTo.value = formatDate(today);
            break;
        case 'this_month':
            const thisMonthStart = new Date(today.getFullYear(), today.getMonth(), 1);
            dateFrom.value = formatDate(thisMonthStart);
            dateTo.value = formatDate(today);
            break;
        case 'last_month':
            const lastMonthStart = new Date(today.getFullYear(), today.getMonth() - 1, 1);
            const lastMonthEnd = new Date(today.getFullYear(), today.getMonth(), 0);
            dateFrom.value = formatDate(lastMonthStart);
            dateTo.value = formatDate(lastMonthEnd);
            break;
        case 'custom':
            // Keep existing dates for custom range
            break;
        case 'all':
        default:
            dateFrom.value = '';
            dateTo.value = '';
            break;
    }

    if (preset !== 'custom') {
        loadLogs();
    }
};

const getLevelBadgeClass = (level) => {
    const darkMode = document.documentElement.classList.contains('dark');
    const classes = {
        emergency: darkMode ? 'bg-red-900/30 text-red-400' : 'bg-red-100 text-red-800',
        alert: darkMode ? 'bg-red-900/30 text-red-400' : 'bg-red-100 text-red-800',
        critical: darkMode ? 'bg-red-900/30 text-red-400' : 'bg-red-100 text-red-800',
        error: darkMode ? 'bg-red-900/30 text-red-400' : 'bg-red-100 text-red-800',
        warning: darkMode ? 'bg-yellow-900/30 text-yellow-400' : 'bg-yellow-100 text-yellow-800',
        notice: darkMode ? 'bg-blue-900/30 text-blue-400' : 'bg-blue-100 text-blue-800',
        info: darkMode ? 'bg-blue-900/30 text-blue-400' : 'bg-blue-100 text-blue-800',
        debug: darkMode ? 'bg-gray-900/30 text-gray-400' : 'bg-gray-100 text-gray-800',
    };

    return classes[level] || classes.info;
};

onMounted(() => {
    // Set default date to today for dated logs
    if (isDatedLog.value && !selectedDate.value) {
        selectedDate.value = new Date().toISOString().split('T')[0];
    }
});
</script>
