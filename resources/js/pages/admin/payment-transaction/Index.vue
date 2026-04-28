<script setup>
import { ref, computed, onMounted } from 'vue';
import { Head, router } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';

const props = defineProps({
    transactions: {
        type: Object,
        default: () => ({ data: [], links: [], meta: {} })
      },
    filters: {
        type: Object,
        default: () => ({})
      },
    stats: {
        type: Object,
        default: () => ({})
     }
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
            <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
                <!-- Page Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Payment Transactions</h1>
                     <p class="text-gray-600 mt-2">View and manage all payment transactions</p>
                 </div>

                 <!-- Statistics Cards -->
                 <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                     <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                         <div class="flex items-center justify-between">
                             <div>
                                 <p class="text-sm text-gray-600">Total Transactions</p>
                                 <p class="text-2xl font-bold text-gray-900">{{ stats.total_transactions || 0 }}</p>
                             </div>
                             <div class="text-3xl">📊</div>
                         </div>
                     </div>

                     <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                         <div class="flex items-center justify-between">
                             <div>
                                 <p class="text-sm text-gray-600">Successful</p>
                                 <p class="text-2xl font-bold text-green-600">{{ stats.successful_transactions || 0 }}</p>
                             </div>
                             <div class="text-3xl">✅</div>
                         </div>
                     </div>

                     <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                         <div class="flex items-center justify-between">
                             <div>
                                 <p class="text-sm text-gray-600">Failed</p>
                                 <p class="text-2xl font-bold text-red-600">{{ stats.failed_transactions || 0 }}</p>
                             </div>
                             <div class="text-3xl">❌</div>
                         </div>
                     </div>

                     <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                         <div class="flex items-center justify-between">
                             <div>
                                 <p class="text-sm text-gray-600">Today</p>
                                 <p class="text-2xl font-bold text-blue-600">{{ stats.today?.count || 0 }}</p>
                             </div>
                             <div class="text-3xl">📅</div>
                         </div>
                     </div>
                 </div>

                 <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                     <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                         <div class="flex items-center justify-between">
                             <div>
                                 <p class="text-sm text-gray-600">Total Amount</p>
                                 <p class="text-2xl font-bold text-gray-900">${{ (stats.total_amount || 0).toFixed(2) }}</p>
                             </div>
                             <div class="text-3xl">💰</div>
                         </div>
                     </div>

                     <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                         <div class="flex items-center justify-between">
                             <div>
                                 <p class="text-sm text-gray-600">Successful Amount</p>
                                 <p class="text-2xl font-bold text-green-600">${{ (stats.successful_amount || 0).toFixed(2) }}</p>
                             </div>
                             <div class="text-3xl">💵</div>
                         </div>
                     </div>

                     <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                         <div class="flex items-center justify-between">
                             <div>
                                 <p class="text-sm text-gray-600">Refunded</p>
                                 <p class="text-2xl font-bold text-purple-600">${{ (stats.refunded_amount || 0).toFixed(2) }}</p>
                             </div>
                             <div class="text-3xl">💸</div>
                         </div>
                     </div>

                     <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                         <div class="flex items-center justify-between">
                             <div>
                                 <p class="text-sm text-gray-600">Today Amount</p>
                                 <p class="text-2xl font-bold text-blue-600">${{ (stats.today?.amount || 0).toFixed(2) }}</p>
                             </div>
                             <div class="text-3xl">📈</div>
                         </div>
                     </div>
                 </div>

                 <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                     <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                         <p class="text-sm text-gray-600 mb-2">Razorpay</p>
                         <p class="text-2xl font-bold text-gray-900">{{ stats.by_gateway?.razorpay || 0 }}</p>
                     </div>
                     <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                         <p class="text-sm text-gray-600 mb-2">Stripe</p>
                         <p class="text-2xl font-bold text-gray-900">{{ stats.by_gateway?.stripe || 0 }}</p>
                     </div>
                     <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200">
                         <p class="text-sm text-gray-600 mb-2">PayPal</p>
                         <p class="text-2xl font-bold text-gray-900">{{ stats.by_gateway?.paypal || 0 }}</p>
                     </div>
                 </div>

                 <!-- Filters -->
                 <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-200 mb-6">
                     <h3 class="text-lg font-semibold text-gray-900 mb-4">Filters</h3>

                     <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                         <div>
                             <label class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                             <select
                                v-model="filters.status"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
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
                             <label class="block text-sm font-medium text-gray-700 mb-2">Gateway</label>
                             <select
                                v-model="filters.gateway"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                             >
                                <option value="">All Gateways</option>
                                <option value="razorpay">Razorpay</option>
                                <option value="stripe">Stripe</option>
                                <option value="paypal">PayPal</option>
                             </select>
                         </div>

                         <div>
                             <label class="block text-sm font-medium text-gray-700 mb-2">From Date</label>
                             <input
                                v-model="filters.start_date"
                                type="date"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                             />
                         </div>

                         <div>
                             <label class="block text-sm font-medium text-gray-700 mb-2">To Date</label>
                             <input
                                v-model="filters.end_date"
                                type="date"
                                class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                             />
                         </div>
                     </div>

                     <div class="flex gap-4 mt-4">
                         <button
                            @click="applyFilters"
                            class="px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors"
                         >
                            Apply Filters
                         </button>
                         <button
                            @click="resetFilters"
                            class="px-6 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 font-semibold rounded-lg transition-colors"
                         >
                            Reset
                         </button>
                         <button
                            @click="exportTransactions"
                            class="ml-auto px-6 py-2 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg transition-colors"
                         >
                            Export CSV
                         </button>
                     </div>
                 </div>

                 <!-- Transactions Table -->
                 <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                     <div class="px-6 py-4 border-b border-gray-200">
                         <h3 class="text-lg font-semibold text-gray-900">Recent Transactions</h3>
                     </div>

                     <div class="overflow-x-auto">
                         <table class="w-full">
                             <thead class="bg-gray-50">
                                 <tr>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Order</th>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Customer</th>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Gateway</th>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Amount</th>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                     <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                                     <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                 </tr>
                             </thead>
                             <tbody class="bg-white divide-y divide-gray-200">
                                 <tr v-for="transaction in transactions.data" :key="transaction.id">
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">#{{ transaction.id }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ transaction.order?.order_number || '-' }}</td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                         <div>{{ transaction.order?.user?.name || '-' }}</div>
                                         <div class="text-gray-500 text-xs">{{ transaction.order?.user?.email || '-' }}</div>
                                     </td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                         {{ getGatewayIcon(transaction.payment_gateway) }} {{ transaction.payment_gateway }}
                                     </td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                         ${{ parseFloat(transaction.amount || 0).toFixed(2) }}
                                     </td>
                                     <td class="px-6 py-4 whitespace-nowrap">
                                         <span :class="['px-2 py-1 text-xs rounded-full', getStatusClass(transaction.status)]">
                                             {{ transaction.status }}
                                         </span>
                                     </td>
                                     <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                         {{ formatDate(transaction.created_at) }}
                                     </td>
                                     <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                         <button
                                            @click="viewTransaction(transaction.id)"
                                            class="text-blue-600 hover:text-blue-900"
                                         >
                                            View
                                         </button>
                                     </td>
                                 </tr>
                                 <tr v-if="!transactions.data || transactions.data.length === 0">
                                     <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                         No transactions found
                                     </td>
                                 </tr>
                             </tbody>
                         </table>
                     </div>

                     <!-- Pagination -->
                     <div v-if="transactions.links && transactions.links.length > 2" class="px-6 py-4 border-t border-gray-200">
                         <nav class="flex items-center justify-between">
                             <div class="flex-1 flex justify-between sm:hidden">
                                 <a v-if="paginationMeta.current_page > 1" href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                    Previous
                                 </a>
                                 <a v-else href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-300 bg-white cursor-not-allowed">
                                    Previous
                                 </a>
                                 <a v-if="paginationMeta.current_page < paginationMeta.last_page" href="#" class="ml-3 relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                                    Next
                                 </a>
                                 <a v-else href="#" class="relative inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-300 bg-white cursor-not-allowed">
                                    Next
                                 </a>
                             </div>
                             <div class="hidden sm:flex-1 sm:flex sm:items-center sm:justify-between">
                                 <div>
                                     <p class="text-sm text-gray-700">
                                         Showing <span class="font-medium">{{ paginationMeta.from }}</span> to <span class="font-medium">{{ paginationMeta.to }}</span> of <span class="font-medium">{{ paginationMeta.total }}</span> results
                                     </p>
                                 </div>
                                 <div>
                                     <nav class="isolate inline-flex -space-x-px rounded-md shadow-sm" aria-label="Pagination">
                                         <a
                                           v-if="paginationMeta.current_page > 1"
                                            href="#"
                                            class="relative inline-flex items-center px-2 py-2 rounded-l-md ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0"
                                         >
                                            Previous
                                         </a>
                                         <span v-else class="relative inline-flex items-center px-2 py-2 rounded-l-md ring-1 ring-inset ring-gray-300 cursor-not-allowed text-gray-400">
                                            Previous
                                         </span>

                                         <template v-for="page in 5" :key="page">
                                             <span v-if="page === paginationMeta.current_page" class="relative z-10 inline-flex items-center px-4 py-2 text-sm font-semibold text-white bg-blue-600 focus:z-20 focus-visible-outline-offset-0">
                                                 {{ page }}
                                             </span>
                                             <a v-else href="#" class="relative inline-flex items-center px-4 py-2 text-sm font-semibold text-gray-900 ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0">
                                                 {{ page }}
                                             </a>
                                         </template>

                                         <a
                                           v-if="paginationMeta.current_page < paginationMeta.last_page"
                                            href="#"
                                            class="relative inline-flex items-center px-2 py-2 rounded-r-md ring-1 ring-inset ring-gray-300 hover:bg-gray-50 focus:z-20 focus:outline-offset-0"
                                         >
                                            Next
                                         </a>
                                         <span v-else class="relative inline-flex items-center px-2 py-2 rounded-r-md ring-1 ring-inset ring-gray-300 cursor-not-allowed text-gray-400">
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
select:focus, input:focus {
    outline: none;
}
</style>
