<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import axios from 'axios';
import { AlertCircle, CheckCircle, Loader2 } from 'lucide-vue-next';
import { computed, onUnmounted, ref } from 'vue';
import { route } from 'ziggy-js';

interface ProductPrice {
    id: number;
    plan: string;
    currency_code: string;
    price: string;
    discount_percent: number;
    final_price: number;
    is_active: boolean;
}

interface Product {
    id: number;
    name: string;
    slug: string;
    short_description: string | null;
    is_active: boolean;
    status: string;
    starts_at: string | null;
    ends_at: string | null;
    sales_count: number;
    revenue: string;
    enrollments_count: number;
    course: { id: number; name: string; code: string; vendor: { name: string } };
    active_prices: ProductPrice[];
}

interface Stats {
    total: number;
    active: number;
    inactive: number;
    revenue: string;
}

const props = defineProps<{
    products: {
        data: Product[];
        current_page: number;
        last_page: number;
        from: number;
        to: number;
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    stats: Stats;
    filters: { search?: string; status?: string };
}>();

const { isAdminDark } = useTheme();
const isDark = computed(() => isAdminDark.value);

const search = ref(props.filters.search ?? '');
const statusFilter = ref(props.filters.status ?? '');

const applyFilters = () => {
    router.get(
        route('admin.products.index'),
        {
            search: search.value || undefined,
            status: statusFilter.value || undefined,
        },
        { preserveState: true, replace: true },
    );
};

const clearFilters = () => {
    search.value = '';
    statusFilter.value = '';
    applyFilters();
};

const toggleStatus = (product: Product) => {
    router.post(
        route('admin.products.toggle-status', product.slug),
        {},
        {
            preserveScroll: true,
        },
    );
};

const deleteProduct = (product: Product) => {
    if (!confirm(`Delete "${product.name}"? This cannot be undone.`)) return;
    router.delete(route('admin.products.destroy', product.slug), { preserveScroll: true });
};

const lowestPrice = (prices: ProductPrice[]) => {
    if (!prices?.length) return null;
    return prices.reduce((a, b) => (a.final_price < b.final_price ? a : b));
};

const statusBadge = (product: Product) => {
    if (!product.is_active) return { label: 'Inactive', cls: isDark.value ? 'bg-gray-700 text-gray-400' : 'bg-gray-100 text-gray-600' };
    if (product.status === 'coming_soon') return { label: 'Coming Soon', cls: 'bg-yellow-900/40 text-yellow-400' };
    if (product.status === 'closed') return { label: 'Closed', cls: 'bg-red-900/40 text-red-400' };
    return { label: 'Active', cls: isDark.value ? 'bg-green-900/40 text-green-400' : 'bg-green-100 text-green-700' };
};

// Sync state
const syncing = ref(false);
const syncStatus = ref<'idle' | 'queued' | 'processing' | 'done'>('idle');
const syncProgress = ref(0);
const syncError = ref('');
const importId = ref('');
const importResult = ref({ created: 0, updated: 0, price_created: 0, price_updated: 0, processed: 0, total: 0, errors: 0 });
const errorMessages = ref<string[]>([]);
let importStream: EventSource | null = null;
let pollInterval: ReturnType<typeof setInterval> | null = null;

const showOverlay = computed(
    () => syncing.value || syncStatus.value === 'queued' || syncStatus.value === 'processing' || syncStatus.value === 'done',
);

function resetOverlay() {
    syncing.value = false;
    syncStatus.value = 'idle';
    syncProgress.value = 0;
    syncError.value = '';
    importId.value = '';
    importResult.value = { created: 0, updated: 0, price_created: 0, price_updated: 0, processed: 0, total: 0, errors: 0 };
    errorMessages.value = [];
    if (importStream) {
        importStream.close();
        importStream = null;
    }
    if (pollInterval) {
        clearInterval(pollInterval);
        pollInterval = null;
    }
}

function applySnapshot(data: Record<string, unknown>) {
    syncProgress.value = (data.progress as number) ?? 0;
    syncStatus.value =
        (data.status as string) === 'completed'
            ? 'done'
            : (data.status as string) === 'failed'
              ? 'done'
              : (data.status as string) === 'processing'
                ? 'processing'
                : 'queued';
    const d = (data.data as Record<string, unknown>) ?? {};
    importResult.value = {
        created: (d.created as number) ?? 0,
        updated: (d.updated as number) ?? 0,
        price_created: (d.price_created as number) ?? 0,
        price_updated: (d.price_updated as number) ?? 0,
        processed: (d.processed as number) ?? 0,
        total: (d.total as number) ?? 0,
        errors: (d.errors as number) ?? 0,
    };
    errorMessages.value = (d.errorMessages as string[]) ?? [];
    if (data.status === 'failed') {
        syncError.value = (data.message as string) ?? 'Import failed.';
    }
}

function startPollFallback(id: string) {
    if (pollInterval) return;
    pollInterval = setInterval(async () => {
        try {
            const res = await axios.get(route('admin.products.sync-catalog-status', { importId: id }));
            applySnapshot(res.data);
            if (res.data.status === 'completed' || res.data.status === 'failed') {
                clearInterval(pollInterval!);
                pollInterval = null;
                syncing.value = false;
            }
        } catch {
            /* ignore */
        }
    }, 2000);
}

function setupEventSource(id: string) {
    importStream = new EventSource(route('admin.products.sync-catalog-stream', { importId: id }));
    importStream.addEventListener('progress', (e: MessageEvent) => {
        try {
            const data = JSON.parse(e.data);
            applySnapshot(data);
            if (data.status === 'completed' || data.status === 'failed') {
                importStream?.close();
                importStream = null;
                syncing.value = false;
            }
        } catch {
            /* ignore */
        }
    });
    importStream.onerror = () => {
        importStream?.close();
        importStream = null;
        startPollFallback(id);
    };
}

async function syncFromSheets() {
    const sheetName = window.prompt('Google Sheets document name:', 'Products');
    if (sheetName === null) return;

    resetOverlay();
    syncing.value = true;
    syncStatus.value = 'queued';
    syncError.value = '';

    try {
        const res = await axios.post(route('admin.products.sync-catalog'), { sheet_name: sheetName || 'Products' });
        importId.value = res.data.importId;
        setupEventSource(res.data.importId);
    } catch (err: unknown) {
        syncing.value = false;
        syncStatus.value = 'idle';
        if (axios.isAxiosError(err)) {
            syncError.value = err.response?.data?.message ?? 'Failed to start import.';
        } else {
            syncError.value = 'Failed to start import.';
        }
    }
}

function reloadProducts() {
    resetOverlay();
    router.reload();
}

onUnmounted(() => {
    importStream?.close();
    if (pollInterval) clearInterval(pollInterval);
});
</script>

<template>
    <AdminLayout>
        <Head title="Products" />

        <!-- Import overlay -->
        <Teleport to="body">
            <div v-if="showOverlay" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 backdrop-blur-sm">
                <div
                    :class="[
                        'mx-4 w-full max-w-md space-y-4 rounded-2xl p-6 shadow-2xl',
                        isDark ? 'border border-gray-700 bg-gray-800' : 'border border-gray-200 bg-white',
                    ]"
                >
                    <!-- Header -->
                    <div class="flex items-center gap-3">
                        <Loader2 v-if="syncStatus !== 'done'" class="h-5 w-5 shrink-0 animate-spin text-blue-500" />
                        <CheckCircle v-else-if="importResult.errors === 0" class="h-5 w-5 shrink-0 text-green-500" />
                        <AlertCircle v-else class="h-5 w-5 shrink-0 text-yellow-500" />
                        <h3 :class="['text-base font-semibold', isDark ? 'text-white' : 'text-gray-900']">
                            {{ syncStatus === 'queued' ? 'Queued…' : syncStatus === 'processing' ? 'Importing Products…' : 'Import Complete' }}
                        </h3>
                    </div>

                    <!-- Progress bar -->
                    <div :class="['h-2 overflow-hidden rounded-full', isDark ? 'bg-gray-700' : 'bg-gray-100']">
                        <div class="h-full bg-blue-500 transition-all duration-300" :style="{ width: syncProgress + '%' }" />
                    </div>
                    <p :class="['text-center text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">{{ syncProgress }}%</p>

                    <!-- Stats grid -->
                    <div v-if="syncStatus === 'done'" class="grid grid-cols-2 gap-3 text-center text-sm">
                        <div :class="['rounded-lg p-3', isDark ? 'bg-gray-700' : 'bg-gray-50']">
                            <div :class="['text-xl font-bold text-green-500']">{{ importResult.created }}</div>
                            <div :class="['mt-0.5 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Products created</div>
                        </div>
                        <div :class="['rounded-lg p-3', isDark ? 'bg-gray-700' : 'bg-gray-50']">
                            <div :class="['text-xl font-bold text-blue-500']">{{ importResult.updated }}</div>
                            <div :class="['mt-0.5 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Products updated</div>
                        </div>
                        <div :class="['rounded-lg p-3', isDark ? 'bg-gray-700' : 'bg-gray-50']">
                            <div :class="['text-xl font-bold text-emerald-500']">{{ importResult.price_created }}</div>
                            <div :class="['mt-0.5 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Prices created</div>
                        </div>
                        <div :class="['rounded-lg p-3', isDark ? 'bg-gray-700' : 'bg-gray-50']">
                            <div :class="['text-xl font-bold text-indigo-500']">{{ importResult.price_updated }}</div>
                            <div :class="['mt-0.5 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">Prices updated</div>
                        </div>
                    </div>

                    <!-- Errors -->
                    <div v-if="errorMessages.length" class="max-h-32 space-y-1 overflow-y-auto">
                        <p v-for="(msg, i) in errorMessages" :key="i" class="rounded bg-red-900/20 px-2 py-1 text-xs text-red-400">{{ msg }}</p>
                    </div>

                    <!-- Actions -->
                    <div v-if="syncStatus === 'done'" class="flex gap-3">
                        <button
                            @click="reloadProducts"
                            class="flex-1 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                        >
                            Reload Products
                        </button>
                        <button
                            @click="resetOverlay"
                            :class="[
                                'rounded-lg px-4 py-2 text-sm font-medium transition-colors',
                                isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200',
                            ]"
                        >
                            Dismiss
                        </button>
                    </div>
                    <div v-else class="flex justify-end">
                        <button
                            @click="resetOverlay"
                            :class="[
                                'rounded-lg px-4 py-2 text-sm font-medium transition-colors',
                                isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200',
                            ]"
                        >
                            Dismiss
                        </button>
                    </div>
                </div>
            </div>
        </Teleport>

        <div class="space-y-6 p-6">
            <!-- Header -->
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Products</h1>
                    <p :class="['mt-1 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">Manage certification prep products and pricing</p>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        @click="syncFromSheets"
                        :disabled="syncing || syncStatus === 'queued' || syncStatus === 'processing'"
                        :class="[
                            'inline-flex items-center gap-2 rounded-lg px-4 py-2 text-sm font-medium transition-colors disabled:cursor-not-allowed disabled:opacity-50',
                            isDark ? 'bg-emerald-700 text-white hover:bg-emerald-600' : 'bg-emerald-600 text-white hover:bg-emerald-700',
                        ]"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"
                            />
                        </svg>
                        Sync from Sheets
                    </button>
                    <Link
                        :href="route('admin.products.create')"
                        class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        New Product
                    </Link>
                </div>
            </div>

            <!-- Sync error -->
            <div v-if="syncError" class="flex items-center gap-2 rounded-lg border border-red-700/40 bg-red-900/20 px-4 py-3 text-sm text-red-400">
                <AlertCircle class="h-4 w-4 shrink-0" />
                {{ syncError }}
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-2 gap-4 lg:grid-cols-4">
                <div
                    :class="[
                        'flex items-center gap-4 rounded-xl p-5',
                        isDark ? 'border border-gray-700 bg-gray-800' : 'border border-gray-200 bg-white shadow-sm',
                    ]"
                >
                    <div :class="['flex h-10 w-10 shrink-0 items-center justify-center rounded-lg', isDark ? 'bg-blue-900/50' : 'bg-blue-100']">
                        <svg class="h-5 w-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                            />
                        </svg>
                    </div>
                    <div>
                        <p :class="['text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Total</p>
                        <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ stats.total }}</p>
                    </div>
                </div>
                <div
                    :class="[
                        'flex items-center gap-4 rounded-xl p-5',
                        isDark ? 'border border-gray-700 bg-gray-800' : 'border border-gray-200 bg-white shadow-sm',
                    ]"
                >
                    <div :class="['flex h-10 w-10 shrink-0 items-center justify-center rounded-lg', isDark ? 'bg-green-900/50' : 'bg-green-100']">
                        <svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <div>
                        <p :class="['text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Active</p>
                        <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ stats.active }}</p>
                    </div>
                </div>
                <div
                    :class="[
                        'flex items-center gap-4 rounded-xl p-5',
                        isDark ? 'border border-gray-700 bg-gray-800' : 'border border-gray-200 bg-white shadow-sm',
                    ]"
                >
                    <div :class="['flex h-10 w-10 shrink-0 items-center justify-center rounded-lg', isDark ? 'bg-gray-700' : 'bg-gray-100']">
                        <svg class="h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                    </div>
                    <div>
                        <p :class="['text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Inactive</p>
                        <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ stats.inactive }}</p>
                    </div>
                </div>
                <div
                    :class="[
                        'flex items-center gap-4 rounded-xl p-5',
                        isDark ? 'border border-gray-700 bg-gray-800' : 'border border-gray-200 bg-white shadow-sm',
                    ]"
                >
                    <div :class="['flex h-10 w-10 shrink-0 items-center justify-center rounded-lg', isDark ? 'bg-purple-900/50' : 'bg-purple-100']">
                        <svg class="h-5 w-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                    </div>
                    <div>
                        <p :class="['text-xs font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Revenue</p>
                        <p :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">${{ stats.revenue }}</p>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div :class="['rounded-xl p-4', isDark ? 'border border-gray-700 bg-gray-800' : 'border border-gray-200 bg-white shadow-sm']">
                <div class="flex flex-col gap-3 sm:flex-row">
                    <input
                        v-model="search"
                        type="text"
                        placeholder="Search by product or course name…"
                        :class="[
                            'flex-1 rounded-lg border px-3 py-2 text-sm',
                            isDark
                                ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                                : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
                        ]"
                        @keydown.enter="applyFilters"
                    />
                    <select
                        v-model="statusFilter"
                        :class="[
                            'rounded-lg border px-3 py-2 text-sm',
                            isDark ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-300 bg-white text-gray-900',
                        ]"
                    >
                        <option value="">All Statuses</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                    <button
                        @click="applyFilters"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                    >
                        Filter
                    </button>
                    <button
                        v-if="filters.search || filters.status"
                        @click="clearFilters"
                        :class="[
                            'rounded-lg px-4 py-2 text-sm font-medium transition-colors',
                            isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200',
                        ]"
                    >
                        Clear
                    </button>
                </div>
            </div>

            <!-- Table -->
            <div :class="['overflow-hidden rounded-xl', isDark ? 'border border-gray-700 bg-gray-800' : 'border border-gray-200 bg-white shadow-sm']">
                <!-- Empty state -->
                <div v-if="!products.data.length" class="flex flex-col items-center justify-center py-16 text-center">
                    <svg class="mb-4 h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="1.5"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"
                        />
                    </svg>
                    <p :class="['font-medium', isDark ? 'text-gray-300' : 'text-gray-700']">No products found</p>
                    <p :class="['mt-1 text-sm', isDark ? 'text-gray-500' : 'text-gray-400']">Create your first product or adjust your filters</p>
                </div>

                <table v-else class="w-full text-sm">
                    <thead>
                        <tr
                            :class="[
                                'border-b text-xs tracking-wider uppercase',
                                isDark ? 'border-gray-700 text-gray-400' : 'border-gray-200 text-gray-500',
                            ]"
                        >
                            <th class="px-6 py-3 text-left font-medium">Product</th>
                            <th class="px-6 py-3 text-left font-medium">Course</th>
                            <th class="px-6 py-3 text-left font-medium">Pricing</th>
                            <th class="px-6 py-3 text-left font-medium">Status</th>
                            <th class="px-6 py-3 text-left font-medium">Enrollments</th>
                            <th class="px-6 py-3 text-right font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr
                            v-for="product in products.data"
                            :key="product.id"
                            :class="['border-b transition-colors', isDark ? 'hover:bg-gray-750 border-gray-700' : 'border-gray-100 hover:bg-gray-50']"
                        >
                            <!-- Product -->
                            <td class="px-6 py-4">
                                <div :class="['font-medium', isDark ? 'text-white' : 'text-gray-900']">{{ product.name }}</div>
                                <div
                                    v-if="product.short_description"
                                    :class="['mt-0.5 line-clamp-1 text-xs', isDark ? 'text-gray-400' : 'text-gray-500']"
                                >
                                    {{ product.short_description }}
                                </div>
                            </td>

                            <!-- Course -->
                            <td class="px-6 py-4">
                                <div :class="['font-medium', isDark ? 'text-gray-200' : 'text-gray-700']">{{ product.course?.code }}</div>
                                <div :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">{{ product.course?.vendor?.name }}</div>
                            </td>

                            <!-- Pricing -->
                            <td class="px-6 py-4">
                                <template v-if="lowestPrice(product.active_prices)">
                                    <div :class="['font-semibold', isDark ? 'text-white' : 'text-gray-900']">
                                        from ${{ lowestPrice(product.active_prices)!.final_price }}
                                    </div>
                                    <div :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">
                                        {{ product.active_prices.length }} plan{{ product.active_prices.length !== 1 ? 's' : '' }}
                                    </div>
                                </template>
                                <span v-else :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">No prices</span>
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4">
                                <span :class="['rounded-full px-2.5 py-1 text-xs font-medium', statusBadge(product).cls]">
                                    {{ statusBadge(product).label }}
                                </span>
                            </td>

                            <!-- Enrollments -->
                            <td class="px-6 py-4">
                                <span :class="['font-medium', isDark ? 'text-gray-200' : 'text-gray-700']">{{ product.enrollments_count }}</span>
                            </td>

                            <!-- Actions -->
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-2">
                                    <Link
                                        :href="route('admin.products.show', product.slug)"
                                        :class="[
                                            'rounded-lg px-3 py-1.5 text-xs font-medium transition-colors',
                                            isDark
                                                ? 'text-gray-300 hover:bg-gray-700 hover:text-white'
                                                : 'text-gray-600 hover:bg-gray-100 hover:text-gray-900',
                                        ]"
                                    >
                                        View
                                    </Link>
                                    <Link
                                        :href="route('admin.products.edit', product.slug)"
                                        :class="[
                                            'rounded-lg px-3 py-1.5 text-xs font-medium transition-colors',
                                            isDark
                                                ? 'bg-blue-900/40 text-blue-400 hover:bg-blue-900/60'
                                                : 'bg-blue-50 text-blue-600 hover:bg-blue-100',
                                        ]"
                                    >
                                        Edit
                                    </Link>
                                    <button
                                        @click="toggleStatus(product)"
                                        :class="[
                                            'rounded-lg px-3 py-1.5 text-xs font-medium transition-colors',
                                            product.is_active
                                                ? isDark
                                                    ? 'bg-yellow-900/40 text-yellow-400 hover:bg-yellow-900/60'
                                                    : 'bg-yellow-50 text-yellow-600 hover:bg-yellow-100'
                                                : isDark
                                                  ? 'bg-green-900/40 text-green-400 hover:bg-green-900/60'
                                                  : 'bg-green-50 text-green-600 hover:bg-green-100',
                                        ]"
                                    >
                                        {{ product.is_active ? 'Deactivate' : 'Activate' }}
                                    </button>
                                    <button
                                        @click="deleteProduct(product)"
                                        :class="[
                                            'rounded-lg px-3 py-1.5 text-xs font-medium transition-colors',
                                            isDark ? 'bg-red-900/40 text-red-400 hover:bg-red-900/60' : 'bg-red-50 text-red-600 hover:bg-red-100',
                                        ]"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>

                <!-- Pagination -->
                <div
                    v-if="products.last_page > 1"
                    :class="['flex items-center justify-between border-t px-6 py-4', isDark ? 'border-gray-700' : 'border-gray-200']"
                >
                    <p :class="['text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">
                        Showing {{ products.from }}–{{ products.to }} of {{ products.total }}
                    </p>
                    <div class="flex gap-2">
                        <Link
                            v-if="products.prev_page_url"
                            :href="products.prev_page_url"
                            :class="[
                                'rounded-lg px-3 py-1.5 text-xs font-medium',
                                isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200',
                            ]"
                            >Previous</Link
                        >
                        <Link
                            v-if="products.next_page_url"
                            :href="products.next_page_url"
                            :class="[
                                'rounded-lg px-3 py-1.5 text-xs font-medium',
                                isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-100 text-gray-600 hover:bg-gray-200',
                            ]"
                            >Next</Link
                        >
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
.line-clamp-1 {
    display: -webkit-box;
    -webkit-line-clamp: 1;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
