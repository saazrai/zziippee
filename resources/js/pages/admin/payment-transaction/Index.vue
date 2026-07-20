<script setup>
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    transactions: {
        type: Object,
        default: () => ({ data: [], links: [], meta: {} }),
    },
    filters: {
        type: Object,
        default: () => ({}),
    },
    stats: {
        type: Object,
        default: () => ({}),
    },
});

const loading = ref(false);
const filters = ref({
    status: props.filters.status || '',
    gateway: props.filters.gateway || '',
    start_date: props.filters.start_date || '',
    end_date: props.filters.end_date || '',
});

const searchQuery = ref('');
const currentPage = ref(1);
const paginationMeta = computed(() => {
    const raw = props.transactions?.meta ?? {};
    const fromTopLevel = props.transactions ?? {};
    return {
        current_page: Number(raw.current_page ?? fromTopLevel.current_page ?? 1),
        last_page: Number(raw.last_page ?? fromTopLevel.last_page ?? 1),
        from: raw.from ?? fromTopLevel.from ?? 0,
        to: raw.to ?? fromTopLevel.to ?? 0,
        total: raw.total ?? fromTopLevel.total ?? 0,
    };
});

const getStatusClass = (status) => {
    const classes = {
        captured: 'bg-green-100 text-green-800',
        authorized: 'bg-green-100 text-green-800',
        completed: 'bg-green-100 text-green-800',
        created: 'bg-blue-100 text-blue-800',
        pending: 'bg-yellow-100 text-yellow-800',
        failed: 'bg-red-100 text-red-800',
        refunded: 'bg-purple-100 text-purple-800',
    };
    return classes[status] || 'bg-gray-100 text-gray-800';
};

const getGatewayIcon = (gateway) => {
    const icons = {
        razorpay: '💳',
        stripe: '🌍',
        paypal: '🅿️',
    };
    return icons[gateway] || '💰';
};

const formatDate = (date) => {
    return new Date(date).toLocaleString('en-US', {
        month: 'short',
        day: 'numeric',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};

const applyFilters = () => {
    loading.value = true;
    router.get('/payment-transactions', filters.value, {
        preserveState: true,
        onFinish: () => {
            loading.value = false;
        },
    });
};

const resetFilters = () => {
    filters.value = {
        status: '',
        gateway: '',
        start_date: '',
        end_date: '',
    };
    applyFilters();
};

const exportTransactions = () => {
    const params = new URLSearchParams({
        ...filters.value,
    }).toString();
    window.location.href = `/payment-transactions/export?${params}`;
};

const viewTransaction = (paymentId) => {
    router.visit(`/payment-transactions/${paymentId}`);
};

const totalAmount = (transactions) => {
    return transactions.reduce((sum, t) => sum + parseFloat(t.amount || 0), 0).toFixed(2);
};
</script>

<template>
    <Head title="Payment Transactions" />

    <AdminLayout>
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- Page Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Payment Transactions</h1>
                    <p class="mt-2 text-gray-600">View and manage all payment transactions</p>
                </div>

                <!-- Statistics Cards -->
                <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Total Transactions</p>
                                <p class="text-2xl font-bold text-gray-900">{{ stats.total_transactions || 0 }}</p>
                            </div>
                            <div class="text-3xl">📊</div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Successful</p>
                                <p class="text-2xl font-bold text-green-600">{{ stats.successful_transactions || 0 }}</p>
                            </div>
                            <div class="text-3xl">✅</div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Failed</p>
                                <p class="text-2xl font-bold text-red-600">{{ stats.failed_transactions || 0 }}</p>
                            </div>
                            <div class="text-3xl">❌</div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Today</p>
                                <p class="text-2xl font-bold text-blue-600">{{ stats.today?.count || 0 }}</p>
                            </div>
                            <div class="text-3xl">📅</div>
                        </div>
                    </div>
                </div>

                <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-4">
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Total Amount</p>
                                <p class="text-2xl font-bold text-gray-900">${{ (stats.total_amount || 0).toFixed(2) }}</p>
                            </div>
                            <div class="text-3xl">💰</div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Successful Amount</p>
                                <p class="text-2xl font-bold text-green-600">${{ (stats.successful_amount || 0).toFixed(2) }}</p>
                            </div>
                            <div class="text-3xl">💵</div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Refunded</p>
                                <p class="text-2xl font-bold text-purple-600">${{ (stats.refunded_amount || 0).toFixed(2) }}</p>
                            </div>
                            <div class="text-3xl">💸</div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Today Amount</p>
                                <p class="text-2xl font-bold text-blue-600">${{ (stats.today?.amount || 0).toFixed(2) }}</p>
                            </div>
                            <div class="text-3xl">📈</div>
                        </div>
                    </div>
                </div>

                <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-3">
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <p class="mb-2 text-sm text-gray-600">Razorpay</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.by_gateway?.razorpay || 0 }}</p>
                    </div>
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <p class="mb-2 text-sm text-gray-600">Stripe</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.by_gateway?.stripe || 0 }}</p>
                    </div>
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <p class="mb-2 text-sm text-gray-600">PayPal</p>
                        <p class="text-2xl font-bold text-gray-900">{{ stats.by_gateway?.paypal || 0 }}</p>
                    </div>
                </div>

                <!-- Filters -->
                <div class="mb-6 rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900">Filters</h3>

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">Status</label>
                            <select
                                v-model="filters.status"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                            >
                                <option value="">All Statuses</option>
                                <option value="created">Created</option>
                                <option value="captured">Captured</option>
                                <option value="authorized">Authorized</option>
                                <option value="completed">Completed</option>
                                <option value="failed">Failed</option>
                                <option value="refunded">Refunded</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">Gateway</label>
                            <select
                                v-model="filters.gateway"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                            >
                                <option value="">All Gateways</option>
                                <option value="razorpay">Razorpay</option>
                                <option value="stripe">Stripe</option>
                                <option value="paypal">PayPal</option>
                            </select>
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">From Date</label>
                            <input
                                v-model="filters.start_date"
                                type="date"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                            />
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-medium text-gray-700">To Date</label>
                            <input
                                v-model="filters.end_date"
                                type="date"
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                            />
                        </div>
                    </div>

                    <div class="mt-4 flex gap-4">
                        <button
                            @click="applyFilters"
                            class="rounded-lg bg-blue-600 px-6 py-2 font-semibold text-white transition-colors hover:bg-blue-700"
                        >
                            Apply Filters
                        </button>
                        <button
                            @click="resetFilters"
                            class="rounded-lg bg-gray-200 px-6 py-2 font-semibold text-gray-800 transition-colors hover:bg-gray-300"
                        >
                            Reset
                        </button>
                        <button
                            @click="exportTransactions"
                            class="ml-auto rounded-lg bg-green-600 px-6 py-2 font-semibold text-white transition-colors hover:bg-green-700"
                        >
                            Export CSV
                        </button>
                    </div>
                </div>

                <!-- Transactions Table -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Recent Transactions</h3>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">ID</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Order</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Customer</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Gateway</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Amount</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Date</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium tracking-wider text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                <tr v-for="transaction in transactions.data" :key="transaction.id">
                                    <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">#{{ transaction.id }}</td>
                                    <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">{{ transaction.order?.order_number || '-' }}</td>
                                    <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">
                                        <div>{{ transaction.order?.user?.name || '-' }}</div>
                                        <div class="text-xs text-gray-500">{{ transaction.order?.user?.email || '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">
                                        {{ getGatewayIcon(transaction.payment_gateway) }} {{ transaction.payment_gateway }}
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium whitespace-nowrap text-gray-900">
                                        ${{ parseFloat(transaction.amount || 0).toFixed(2) }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap">
                                        <span :class="['rounded-full px-2 py-1 text-xs', getStatusClass(transaction.status)]">
                                            {{ transaction.status }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-500">
                                        {{ formatDate(transaction.created_at) }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                        <button @click="viewTransaction(transaction.id)" class="text-blue-600 hover:text-blue-900">View</button>
                                    </td>
                                </tr>
                                <tr v-if="!transactions.data || transactions.data.length === 0">
                                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">No transactions found</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div v-if="transactions.links && transactions.links.length > 2" class="border-t border-gray-200 px-6 py-4">
                        <nav class="flex items-center justify-between">
                            <div class="flex flex-1 justify-between sm:hidden">
                                <a
                                    v-if="paginationMeta.current_page > 1"
                                    href="#"
                                    class="relative inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                                >
                                    Previous
                                </a>
                                <a
                                    v-else
                                    href="#"
                                    class="relative inline-flex cursor-not-allowed items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-300"
                                >
                                    Previous
                                </a>
                                <a
                                    v-if="paginationMeta.current_page < paginationMeta.last_page"
                                    href="#"
                                    class="relative ml-3 inline-flex items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50"
                                >
                                    Next
                                </a>
                                <a
                                    v-else
                                    href="#"
                                    class="relative inline-flex cursor-not-allowed items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-300"
                                >
                                    Next
                                </a>
                            </div>
                            <div class="hidden sm:flex sm:flex-1 sm:items-center sm:justify-between">
                                <div>
                                    <p class="text-sm text-gray-700">
                                        Showing <span class="font-medium">{{ paginationMeta.from }}</span> to
                                        <span class="font-medium">{{ paginationMeta.to }}</span> of
                                        <span class="font-medium">{{ paginationMeta.total }}</span> results
                                    </p>
                                </div>
                                <div>
                                    <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                                        <a
                                            v-if="paginationMeta.current_page > 1"
                                            href="#"
                                            class="relative inline-flex items-center rounded-l-md px-2 py-2 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus:z-20 focus:outline-offset-0"
                                        >
                                            Previous
                                        </a>
                                        <span
                                            v-else
                                            class="relative inline-flex cursor-not-allowed items-center rounded-l-md px-2 py-2 text-gray-400 ring-1 ring-gray-300 ring-inset"
                                        >
                                            Previous
                                        </span>

                                        <template v-for="page in 5" :key="page">
                                            <span
                                                v-if="page === paginationMeta.current_page"
                                                class="focus-visible-outline-offset-0 relative z-10 inline-flex items-center bg-blue-600 px-4 py-2 text-sm font-semibold text-white focus:z-20"
                                            >
                                                {{ page }}
                                            </span>
                                            <a
                                                v-else
                                                href="#"
                                                class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus:z-20 focus:outline-offset-0"
                                            >
                                                {{ page }}
                                            </a>
                                        </template>

                                        <a
                                            v-if="paginationMeta.current_page < paginationMeta.last_page"
                                            href="#"
                                            class="relative inline-flex items-center rounded-r-md px-2 py-2 ring-1 ring-gray-300 ring-inset hover:bg-gray-50 focus:z-20 focus:outline-offset-0"
                                        >
                                            Next
                                        </a>
                                        <span
                                            v-else
                                            class="relative inline-flex cursor-not-allowed items-center rounded-r-md px-2 py-2 text-gray-400 ring-1 ring-gray-300 ring-inset"
                                        >
                                            Next
                                        </span>
                                    </nav>
                                </div>
                            </div>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
select:focus,
input:focus {
    outline: none;
}
</style>
