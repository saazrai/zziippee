<script setup>
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    refunds: {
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
const processingRefund = ref(null);
const refundForm = ref({
    amount: '',
    reason: '',
});
const selectedPayment = ref(null);

const filters = ref({
    gateway: props.filters.gateway || '',
    start_date: props.filters.start_date || '',
    end_date: props.filters.end_date || '',
});

const gatewayInfo = computed(() => ({
    razorpay: { name: 'Razorpay', icon: '💳' },
    stripe: { name: 'Stripe', icon: '🌍' },
    paypal: { name: 'PayPal', icon: '🅿️' },
}));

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
    router.get('/refunds', filters.value, {
        preserveState: true,
    });
};

const resetFilters = () => {
    filters.value = {
        gateway: '',
        start_date: '',
        end_date: '',
    };
    applyFilters();
};

const openRefundModal = (payment) => {
    selectedPayment.value = payment;
    refundForm.value = {
        amount: payment.amount.toString(),
        reason: '',
    };
};

const closeRefundModal = () => {
    selectedPayment.value = null;
    refundForm.value = {
        amount: '',
        reason: '',
    };
};

const processRefund = async (full = false) => {
    if (!selectedPayment.value) return;

    processingRefund.value = selectedPayment.value.id;
    refundForm.value.amount = full ? selectedPayment.value.amount : refundForm.value.amount;

    try {
        const endpoint = full ? `/refunds/${selectedPayment.value.id}/full` : `/refunds/${selectedPayment.value.id}/partial`;

        const response = await fetch(endpoint, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({
                amount: parseFloat(refundForm.value.amount),
                reason: refundForm.value.reason,
            }),
        });

        const result = await response.json();

        if (result.success) {
            alert('Refund processed successfully!');
            closeRefundModal();
            router.visit('/refunds');
        } else {
            alert(`Refund failed: ${result.message}`);
        }
    } catch (err) {
        alert(`Error: ${err.message}`);
    } finally {
        processingRefund.value = null;
    }
};

const canRefund = (payment) => {
    return payment.status === 'captured' || payment.status === 'completed' || payment.status === 'authorized';
};
</script>

<template>
    <Head title="Refunds Management" />

    <AdminLayout>
        <div class="py-12">
            <div class="mx-auto max-w-7xl sm:px-6 lg:px-8">
                <!-- Page Header -->
                <div class="mb-8">
                    <h1 class="text-3xl font-bold text-gray-900">Refunds Management</h1>
                    <p class="mt-2 text-gray-600">Process and manage payment refunds</p>
                </div>

                <!-- Statistics -->
                <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-4">
                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Total Refunds</p>
                                <p class="text-2xl font-bold text-purple-600">{{ stats.total_refunds || 0 }}</p>
                            </div>
                            <div class="text-3xl">💸</div>
                        </div>
                    </div>

                    <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm">
                        <div class="flex items-center justify-between">
                            <div>
                                <p class="text-sm text-gray-600">Total Refunded</p>
                                <p class="text-2xl font-bold text-purple-600">${{ (stats.total_refunded_amount || 0).toFixed(2) }}</p>
                            </div>
                            <div class="text-3xl">💵</div>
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

                <!-- Gateway Breakdown -->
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

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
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
                    </div>
                </div>

                <!-- Refunds Table -->
                <div class="overflow-hidden bg-white shadow-sm sm:rounded-lg">
                    <div class="border-b border-gray-200 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-900">Refunded Transactions</h3>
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
                                    <th class="px-6 py-3 text-left text-xs font-medium tracking-wider text-gray-500 uppercase">Refunded At</th>
                                    <th class="px-6 py-3 text-right text-xs font-medium tracking-wider text-gray-500 uppercase">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 bg-white">
                                <tr v-for="refund in refunds.data" :key="refund.id">
                                    <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">#{{ refund.id }}</td>
                                    <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">{{ refund.order?.order_number || '-' }}</td>
                                    <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">
                                        <div>{{ refund.order?.user?.name || '-' }}</div>
                                        <div class="text-xs text-gray-500">{{ refund.order?.user?.email || '-' }}</div>
                                    </td>
                                    <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-900">
                                        {{ gatewayInfo[refund.payment_gateway]?.icon }} {{ gatewayInfo[refund.payment_gateway]?.name }}
                                    </td>
                                    <td class="px-6 py-4 text-sm font-medium whitespace-nowrap text-gray-900">
                                        ${{ parseFloat(refund.amount || 0).toFixed(2) }}
                                    </td>
                                    <td class="px-6 py-4 text-sm whitespace-nowrap text-gray-500">
                                        {{ formatDate(refund.paid_at) }}
                                    </td>
                                    <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                        <button class="mr-4 text-blue-600 hover:text-blue-900">View Details</button>
                                    </td>
                                </tr>
                                <tr v-if="!refunds.data || refunds.data.length === 0">
                                    <td colspan="7" class="px-6 py-12 text-center text-gray-500">No refunds found</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <!-- Refund Modal -->
        <div v-if="selectedPayment" class="bg-opacity-50 fixed inset-0 z-50 flex items-center justify-center bg-black">
            <div class="mx-4 w-full max-w-md rounded-lg bg-white p-6">
                <h3 class="mb-4 text-xl font-semibold text-gray-900">Process Refund</h3>

                <div class="mb-4">
                    <p class="mb-2 text-sm text-gray-600">Payment ID: #{{ selectedPayment.id }}</p>
                    <p class="mb-2 text-sm text-gray-600">Order: {{ selectedPayment.order?.order_number }}</p>
                    <p class="mb-2 text-sm text-gray-600">Customer: {{ selectedPayment.order?.user?.name }}</p>
                    <p class="text-lg font-semibold text-gray-900">Amount: ${{ parseFloat(selectedPayment.amount || 0).toFixed(2) }}</p>
                </div>

                <div class="mb-4">
                    <label class="mb-2 block text-sm font-medium text-gray-700">Refund Amount</label>
                    <input
                        v-model="refundForm.amount"
                        type="number"
                        step="0.01"
                        min="0.01"
                        :max="selectedPayment.amount"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                    />
                </div>

                <div class="mb-6">
                    <label class="mb-2 block text-sm font-medium text-gray-700">Reason (Optional)</label>
                    <textarea
                        v-model="refundForm.reason"
                        rows="3"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:ring-2 focus:ring-blue-500"
                        placeholder="Enter refund reason..."
                    ></textarea>
                </div>

                <div class="flex gap-4">
                    <button
                        @click="processRefund(false)"
                        :disabled="processingRefund === selectedPayment.id"
                        class="flex-1 rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition-colors hover:bg-blue-700 disabled:bg-gray-400"
                    >
                        {{ processingRefund === selectedPayment.id ? 'Processing...' : 'Partial Refund' }}
                    </button>
                    <button
                        @click="processRefund(true)"
                        :disabled="processingRefund === selectedPayment.id"
                        class="flex-1 rounded-lg bg-red-600 px-4 py-2 font-semibold text-white transition-colors hover:bg-red-700 disabled:bg-gray-400"
                    >
                        {{ processingRefund === selectedPayment.id ? 'Processing...' : 'Full Refund' }}
                    </button>
                    <button
                        @click="closeRefundModal"
                        class="rounded-lg bg-gray-200 px-4 py-2 font-semibold text-gray-800 transition-colors hover:bg-gray-300"
                    >
                        Cancel
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<style scoped>
select:focus,
input:focus,
textarea:focus {
    outline: none;
}
</style>
