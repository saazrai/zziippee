<template>
    <AdminLayout pageTitle="Vendors">
        <div class="container mx-auto px-4 py-8">
            <!-- Import Overlay -->
            <Transition
                enter-active-class="transition ease-out duration-200"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="transition ease-in duration-150"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div
                    v-if="showOverlay"
                    class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-sm dark:bg-gray-900/70"
                >
                    <div class="w-full max-w-lg rounded-lg bg-white p-8 text-center shadow-xl dark:bg-gray-800">
                        <Loader2
                            v-if="syncStatus === 'queued' || syncStatus === 'processing'"
                            class="mx-auto mb-6 h-16 w-16 animate-spin text-blue-500"
                        />
                        <CheckCircle v-else-if="syncStatus === 'done' && errorMessages.length === 0" class="mx-auto mb-6 h-16 w-16 text-green-500" />
                        <AlertCircle v-else-if="syncStatus === 'done'" class="mx-auto mb-6 h-16 w-16 text-yellow-500" />
                        <h3 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white">{{ statusTitle }}</h3>

                        <div class="mb-4 rounded-lg border border-gray-200 bg-gray-50 p-3 text-left dark:border-gray-700 dark:bg-gray-900/40">
                            <p class="mb-2 text-xs font-semibold tracking-wide text-gray-500 uppercase dark:text-gray-400">Import Details</p>
                            <div class="max-h-48 overflow-y-auto pr-1">
                                <ul class="space-y-1 text-sm text-gray-700 dark:text-gray-200">
                                    <li v-for="(line, index) in detailLines" :key="index">{{ line }}</li>
                                </ul>
                            </div>
                        </div>

                        <div
                            v-if="syncStatus === 'done' && errorMessages.length > 0"
                            class="mb-4 max-h-32 overflow-y-auto rounded-lg bg-red-50 p-3 text-left dark:bg-red-900/20"
                        >
                            <ul class="list-inside list-disc text-xs text-red-700 dark:text-red-300">
                                <li v-for="(err, index) in errorMessages" :key="index">{{ err }}</li>
                            </ul>
                        </div>

                        <div v-if="syncStatus === 'queued' || syncStatus === 'processing'">
                            <div class="mb-2 h-3 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-blue-500 to-blue-600 transition-all duration-300"
                                    :style="{ width: `${progressPercent}%` }"
                                ></div>
                            </div>
                            <p class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ Math.round(progressPercent) }}%</p>
                            <button
                                type="button"
                                class="mt-4 text-xs text-gray-400 underline hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300"
                                @click="resetOverlay"
                            >
                                Dismiss
                            </button>
                        </div>

                        <div v-if="syncStatus === 'done'" class="mt-2 flex items-center justify-center gap-3">
                            <button
                                type="button"
                                class="inline-flex items-center rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                                @click="resetOverlay"
                            >
                                Close
                            </button>
                            <button
                                type="button"
                                class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
                                @click="reloadVendors"
                            >
                                Reload Vendors
                            </button>
                        </div>
                    </div>
                </div>
            </Transition>

            <!-- Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Vendors</h1>
                    <p :class="['mt-1 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">Certification body / vendor management</p>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        type="button"
                        :disabled="syncing"
                        :class="[
                            'inline-flex items-center gap-2 rounded-md border px-4 py-2 text-sm font-medium disabled:cursor-not-allowed disabled:opacity-50',
                            isDark
                                ? 'border-gray-600 bg-gray-700 text-gray-200 hover:bg-gray-600'
                                : 'border-gray-300 bg-white text-gray-700 hover:bg-gray-50',
                        ]"
                        @click="syncFromSheets"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM17 13l-5 5-5-5h3V9h4v4h3z"
                            />
                        </svg>
                        {{ syncing ? 'Connecting...' : 'Sync from Sheets' }}
                    </button>
                    <Link
                        :href="route('admin.catalog.vendors.create')"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                    >
                        + New Vendor
                    </Link>
                </div>
            </div>

            <!-- Sync Error -->
            <div v-if="syncError" class="mb-4 rounded-md bg-red-50 px-4 py-3 text-sm text-red-700 dark:bg-red-900/20 dark:text-red-300">
                {{ syncError }}
            </div>

            <!-- Filters -->
            <div :class="['mb-6 flex flex-wrap gap-4 rounded-lg p-4', isDark ? 'border border-gray-700 bg-gray-800' : 'bg-white shadow-sm']">
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search by name or code…"
                    :class="[
                        'min-w-48 flex-1 rounded-md border px-3 py-2 text-sm',
                        isDark
                            ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                            : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
                    ]"
                    @input="debouncedSearch"
                />
                <select
                    v-model="statusFilter"
                    :class="[
                        'rounded-md border px-3 py-2 text-sm',
                        isDark ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-300 bg-white text-gray-900',
                    ]"
                    @change="applyFilters"
                >
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <!-- Table -->
            <div :class="['overflow-hidden rounded-lg', isDark ? 'border border-gray-700 bg-gray-800' : 'bg-white shadow-sm']">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr :class="[isDark ? 'bg-gray-750 border-b border-gray-700' : 'border-b border-gray-200 bg-gray-50']">
                                <th
                                    :class="[
                                        'px-6 py-3 text-left text-xs font-medium tracking-wider uppercase',
                                        isDark ? 'text-gray-400' : 'text-gray-500',
                                    ]"
                                >
                                    Vendor
                                </th>
                                <th
                                    :class="[
                                        'px-6 py-3 text-left text-xs font-medium tracking-wider uppercase',
                                        isDark ? 'text-gray-400' : 'text-gray-500',
                                    ]"
                                >
                                    Code
                                </th>
                                <th
                                    :class="[
                                        'px-6 py-3 text-left text-xs font-medium tracking-wider uppercase',
                                        isDark ? 'text-gray-400' : 'text-gray-500',
                                    ]"
                                >
                                    Website
                                </th>
                                <th
                                    :class="[
                                        'px-6 py-3 text-left text-xs font-medium tracking-wider uppercase',
                                        isDark ? 'text-gray-400' : 'text-gray-500',
                                    ]"
                                >
                                    Courses
                                </th>
                                <th
                                    :class="[
                                        'px-6 py-3 text-left text-xs font-medium tracking-wider uppercase',
                                        isDark ? 'text-gray-400' : 'text-gray-500',
                                    ]"
                                >
                                    Status
                                </th>
                                <th
                                    :class="[
                                        'px-6 py-3 text-left text-xs font-medium tracking-wider uppercase',
                                        isDark ? 'text-gray-400' : 'text-gray-500',
                                    ]"
                                >
                                    Order
                                </th>
                                <th
                                    :class="[
                                        'px-6 py-3 text-right text-xs font-medium tracking-wider uppercase',
                                        isDark ? 'text-gray-400' : 'text-gray-500',
                                    ]"
                                >
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody :class="['divide-y', isDark ? 'divide-gray-700' : 'divide-gray-200']">
                            <tr v-if="vendors.data.length === 0">
                                <td colspan="7" :class="['px-6 py-12 text-center text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                                    No vendors found.
                                </td>
                            </tr>
                            <tr v-for="vendor in vendors.data" :key="vendor.id" :class="[isDark ? 'hover:bg-gray-750' : 'hover:bg-gray-50']">
                                <td class="px-6 py-4">
                                    <Link
                                        :href="route('admin.catalog.vendors.show', vendor.id)"
                                        :class="['font-medium', isDark ? 'text-white' : 'text-gray-900']"
                                    >
                                        {{ vendor.name }}
                                    </Link>
                                </td>
                                <td class="px-6 py-4">
                                    <code
                                        :class="[
                                            'rounded px-2 py-0.5 font-mono text-xs',
                                            isDark ? 'bg-gray-700 text-gray-200' : 'bg-gray-100 text-gray-700',
                                        ]"
                                    >
                                        {{ vendor.code }}
                                    </code>
                                </td>
                                <td class="px-6 py-4">
                                    <a
                                        v-if="vendor.website"
                                        :href="vendor.website"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        :class="[
                                            'block max-w-xs truncate text-sm',
                                            isDark ? 'text-blue-400 hover:text-blue-300' : 'text-blue-600 hover:text-blue-800',
                                        ]"
                                    >
                                        {{ vendor.website }}
                                    </a>
                                    <span v-else :class="['text-sm', isDark ? 'text-gray-600' : 'text-gray-400']">—</span>
                                </td>
                                <td class="px-6 py-4">
                                    <span :class="['text-sm', isDark ? 'text-gray-300' : 'text-gray-700']">
                                        {{ vendor.courses_count }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        :class="[
                                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium',
                                            vendor.is_active
                                                ? 'bg-green-100 text-green-800 dark:bg-green-900/20 dark:text-green-400'
                                                : 'bg-red-100 text-red-800 dark:bg-red-900/20 dark:text-red-400',
                                        ]"
                                    >
                                        {{ vendor.is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span :class="['text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">{{ vendor.sort_order }}</span>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <Link
                                            :href="route('admin.catalog.vendors.show', vendor.id)"
                                            :class="[
                                                'rounded px-3 py-1.5 text-xs font-medium',
                                                isDark
                                                    ? 'bg-gray-700 text-gray-200 hover:bg-gray-600'
                                                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                                            ]"
                                        >
                                            View
                                        </Link>
                                        <Link
                                            :href="route('admin.catalog.vendors.edit', vendor.id)"
                                            :class="[
                                                'rounded px-3 py-1.5 text-xs font-medium',
                                                isDark
                                                    ? 'bg-indigo-900/30 text-indigo-400 hover:bg-indigo-900/50'
                                                    : 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100',
                                            ]"
                                        >
                                            Edit
                                        </Link>
                                        <button
                                            v-if="vendor.courses_count === 0"
                                            class="rounded bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100 dark:bg-red-900/20 dark:text-red-400 dark:hover:bg-red-900/40"
                                            @click="deleteVendor(vendor)"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="vendors.last_page > 1" class="mt-4 flex justify-center gap-2">
                <Link
                    v-for="link in vendors.links"
                    :key="link.label"
                    :href="link.url || '#'"
                    :class="[
                        'rounded px-3 py-1.5 text-sm',
                        link.active
                            ? 'bg-indigo-600 text-white'
                            : link.url
                              ? isDark
                                  ? 'bg-gray-700 text-gray-200 hover:bg-gray-600'
                                  : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50'
                              : isDark
                                ? 'cursor-not-allowed bg-gray-800 text-gray-600'
                                : 'cursor-not-allowed bg-gray-50 text-gray-400',
                    ]"
                    v-html="link.label"
                    :preserve-scroll="true"
                />
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { debounce } from 'lodash';
import { AlertCircle, CheckCircle, Loader2 } from 'lucide-vue-next';
import { computed, onUnmounted, ref } from 'vue';
import { route } from 'ziggy-js';

const props = defineProps({
    vendors: { type: Object, required: true },
    filters: { type: Object, default: () => ({}) },
});

const { isAdminDark } = useTheme();
const isDark = computed(() => isAdminDark.value);
const search = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || '');

onUnmounted(() => {
    if (importStream) importStream.close();
    if (pollInterval) clearInterval(pollInterval);
});

const applyFilters = () => {
    router.get(
        route('admin.catalog.vendors.index'),
        {
            search: search.value || undefined,
            status: statusFilter.value || undefined,
        },
        { preserveState: true, replace: true },
    );
};

const debouncedSearch = debounce(applyFilters, 300);

const deleteVendor = (vendor: any) => {
    if (!confirm(`Delete vendor "${vendor.name}"? This cannot be undone.`)) return;
    router.delete(route('admin.catalog.vendors.destroy', vendor.id));
};

// ── Sheets sync ──────────────────────────────────────────────────────────────

const syncing = ref(false);
const syncError = ref('');
const syncStatus = ref<'idle' | 'queued' | 'processing' | 'done'>('idle');
const importId = ref('');
const importResult = ref({ created: 0, updated: 0, processed: 0, total: 0, errors: 0 });
const errorMessages = ref<string[]>([]);
const progressMessages = ref<string[]>([]);
let importStream: EventSource | null = null;
let pollInterval: ReturnType<typeof setInterval> | null = null;

const showOverlay = computed(
    () => syncing.value || syncStatus.value === 'queued' || syncStatus.value === 'processing' || syncStatus.value === 'done',
);
const progressPercent = computed(() =>
    importResult.value.total > 0 ? Math.min(99, Math.round((importResult.value.processed / importResult.value.total) * 100)) : 5,
);
const statusTitle = computed(() => {
    if (syncStatus.value === 'queued') return 'Queued For Processing';
    if (syncStatus.value === 'processing') return 'Syncing Vendors';
    if (syncStatus.value === 'done') return errorMessages.value.length ? 'Sync Finished With Errors' : 'Sync Complete';
    return 'Connecting...';
});
const detailLines = computed(() => {
    const lines: string[] = [];
    lines.push(`Created: ${importResult.value.created}`);
    lines.push(`Updated: ${importResult.value.updated}`);
    lines.push(`Errors: ${importResult.value.errors}`);
    if (progressMessages.value.length > 0) {
        lines.push('--- Activity ---');
        lines.push(...progressMessages.value.slice(-20));
    }
    return lines;
});

const addProgressMessage = (message?: string) => {
    if (!message) return;
    const stamp = new Date().toLocaleTimeString('en-US', { hour12: false });
    progressMessages.value.push(`[${stamp}] ${message}`);
};

const resetOverlay = () => {
    syncStatus.value = 'idle';
    syncing.value = false;
    importId.value = '';
    errorMessages.value = [];
    progressMessages.value = [];
    importResult.value = { created: 0, updated: 0, processed: 0, total: 0, errors: 0 };
    syncError.value = '';
};

const reloadVendors = () => {
    resetOverlay();
    router.reload();
};

const applyImportEvent = (event: any) => {
    const data = event.data || {};
    if (event.status === 'queued' || event.status === 'processing') {
        syncStatus.value = event.status;
        addProgressMessage(event.message);
        importResult.value = {
            created: data.created ?? importResult.value.created,
            updated: data.updated ?? importResult.value.updated,
            processed: data.processed ?? importResult.value.processed,
            total: data.total ?? importResult.value.total,
            errors: data.errors ?? importResult.value.errors,
        };
        return;
    }
    if (['completed', 'failed'].includes(event.status)) {
        syncStatus.value = 'done';
        addProgressMessage(event.message || 'Sync finished.');
        importResult.value = {
            created: data.created ?? 0,
            updated: data.updated ?? 0,
            processed: data.processed ?? 0,
            total: data.total ?? 0,
            errors: data.errors ?? 0,
        };
        errorMessages.value = data.errorMessages || [];
        syncing.value = false;
        if (importStream) {
            importStream.close();
            importStream = null;
        }
        if (pollInterval) {
            clearInterval(pollInterval);
            pollInterval = null;
        }
    }
};

const setupEventListener = () => {
    if (importStream) {
        importStream.close();
        importStream = null;
    }
    const streamUrl = route('admin.catalog.vendors.import-stream', importId.value);
    importStream = new EventSource(streamUrl, { withCredentials: true });
    importStream.addEventListener('progress', (event: MessageEvent) => {
        const payload = JSON.parse(event.data || '{}');
        if (payload.importId !== importId.value) return;
        applyImportEvent(payload);
    });
    importStream.addEventListener('error', () => {
        if (importStream) {
            importStream.close();
            importStream = null;
        }
        if (!pollInterval) {
            pollInterval = setInterval(async () => {
                if (!importId.value) return;
                const res = await axios.get(route('admin.catalog.vendors.import-status', importId.value));
                applyImportEvent(res.data);
            }, 2000);
        }
    });
};

const syncFromSheets = async () => {
    const name = window.prompt('Google Sheets document name to sync from:', 'Vendors');
    if (name === null) return;

    const sheetName = name.trim() || 'Vendors';
    syncError.value = '';
    importResult.value = { created: 0, updated: 0, processed: 0, total: 0, errors: 0 };
    syncing.value = true;
    syncStatus.value = 'queued';
    errorMessages.value = [];
    progressMessages.value = [`[${new Date().toLocaleTimeString('en-US', { hour12: false })}] Connecting to Google Sheets: ${sheetName}`];

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const response = await axios.post(
            route('admin.catalog.vendors.sync-from-sheets'),
            { sheet_name: sheetName },
            { headers: { 'X-CSRF-TOKEN': csrfToken } },
        );
        importId.value = response.data?.importId || '';
        setupEventListener();
    } catch (err) {
        const msg = (err as any)?.response?.data?.message || 'Failed to connect to Google Sheets.';
        syncError.value = msg;
        syncStatus.value = 'idle';
        syncing.value = false;
    }
};
</script>
