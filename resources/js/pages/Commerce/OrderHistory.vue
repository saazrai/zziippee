<script setup>
import { ref, onMounted } from 'vue';
import { Head, Link } from '@inertiajs/vue3';
import AppLayout from '@/Layouts/AppLayout.vue';

const orders = ref([]);
const loading = ref(false);
const error = ref(null);

const loadOrders = async () => {
    loading.value = true;
    error.value = null;

    try {
        const response = await fetch('/api/v1/orders', {
            headers: {
                 'Accept': 'application/json',
                 'X-Requested-With': 'XMLHttpRequest',
                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
             }
         });

        const data = await response.json();

        if (data.orders) {
            orders.value = data.orders;
         }
     } catch (err) {
        error.value = 'Failed to load orders';
        console.error(err);
     } finally {
        loading.value = false;
     }
};

const getStatusBadge = (status) => {
    const badges = {
         pending: 'bg-yellow-100 text-yellow-800',
         processing: 'bg-blue-100 text-blue-800',
         completed: 'bg-green-100 text-green-800',
         failed: 'bg-red-100 text-red-800',
         cancelled: 'bg-gray-100 text-gray-800',
         refunded: 'bg-purple-100 text-purple-800'
     };
    return badges[status] || 'bg-gray-100 text-gray-800';
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
         year: 'numeric',
         month: 'short',
         day: 'numeric',
         hour: '2-digit',
         minute: '2-digit'
     });
};

onMounted(() => {
    loadOrders();
});
</script>

<template>
    <Head title="Order History" />

    <AppLayout>
         <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
             <div class="mb-8">
                 <h1 class="text-3xl font-bold text-gray-900">Order History</h1>
                 <p class="text-gray-600 mt-2">View and manage your past orders.</p>
             </div>

             <div v-if="loading" class="flex items-center justify-center py-12">
                 <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
              </div>

              <div v-else-if="error" class="bg-red-50 border border-red-200 rounded-lg p-4 text-red-600">
                  {{ error }}
              </div>

              <div v-else-if="orders.length === 0" class="text-center py-12">
                  <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                  </svg>
                  <h3 class="mt-2 text-sm font-medium text-gray-900">No orders yet</h3>
                  <p class="mt-1 text-sm text-gray-500">Your purchase history will appear here.</p>
                  <Link
                      href="/courses"
                      class="mt-4 inline-block px-6 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg"
                  >
                      Browse Courses
                  </Link>
              </div>

              <div v-else class="space-y-4">
                  <div v-for="order in orders" :key="order.id" class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                      <div class="px-6 py-4 border-b border-gray-200">
                          <div class="flex justify-between items-start">
                              <div>
                                  <p class="text-sm text-gray-600">Order Number</p>
                                  <p class="text-lg font-semibold text-gray-900">{{ order.order_number }}</p>
                              </div>
                              <span :class="['px-3 py-1 rounded-full text-sm font-medium', getStatusBadge(order.status)]">
                                  {{ order.status }}
                              </span>
                          </div>
                      </div>

                      <div class="px-6 py-4">
                          <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                              <div>
                                  <p class="text-sm text-gray-600">Date</p>
                                  <p class="text-gray-900">{{ formatDate(order.created_at) }}</p>
                              </div>
                              <div>
                                  <p class="text-sm text-gray-600">Total Amount</p>
                                  <p class="text-gray-900 font-semibold">
                                      ₹{{ (order.total_amount * 83).toFixed(2) }}
                                      <span class="text-sm text-gray-500">({{ order.currency || 'INR' }})</span>
                                  </p>
                              </div>
                              <div>
                                  <p class="text-sm text-gray-600">Payment Method</p>
                                  <p class="text-gray-900">{{ order.payment_method || 'N/A' }}</p>
                              </div>
                          </div>

                          <div class="border-t pt-4">
                              <p class="text-sm font-medium text-gray-700 mb-2">Courses:</p>
                              <ul class="space-y-2">
                                  <li v-for="item in order.items" :key="item.id" class="flex justify-between items-center">
                                      <span class="text-gray-900">{{ item.course_name }}</span>
                                      <span class="text-sm text-gray-600">₹{{ (item.unit_price * 83).toFixed(2) }}</span>
                                  </li>
                              </ul>
                          </div>

                          <div class="mt-4 flex gap-3">
                              <Link
                                  v-if="order.status === 'completed'"
                                  :href="route('library.index')"
                                  class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg"
                              >
                                  Access Courses
                              </Link>
                              <Link
                                  :href="`/orders/${order.id}`"
                                  class="px-4 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold rounded-lg"
                              >
                                  View Details
                              </Link>
                          </div>
                      </div>
                  </div>
              </div>
          </div>
      </AppLayout>
</template>
