<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { ref, onMounted } from 'vue';
import AdminLayout from '@/layouts/AdminLayout.vue';

const stats = ref({
    totalCourses: 0,
    paidCourses: 0,
    freeCourses: 0,
    totalOrders: 0,
    totalRevenue: 0
});

const recentOrders = ref([]);

const loadStats = async () => {
    try {
        const response = await fetch('/admin/stats', {
            headers: {
                 'Accept': 'application/json',
                 'X-Requested-With': 'XMLHttpRequest',
                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
             }
          });

        const data = await response.json();
        stats.value = data;
      } catch (err) {
        console.error('Failed to load stats:', err);
      }
};

const loadRecentOrders = async () => {
    try {
        const response = await fetch('/admin/orders/recent', {
            headers: {
                 'Accept': 'application/json',
                 'X-Requested-With': 'XMLHttpRequest',
                 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
             }
         });

        const data = await response.json();
        recentOrders.value = data.orders || [];
      } catch (err) {
        console.error('Failed to load recent orders:', err);
      }
};

onMounted(() => {
    loadStats();
    loadRecentOrders();
});

const formatCurrency = (amount) => {
    return '₹' + (amount * 83).toFixed(2);
};

const getStatusBadge = (status) => {
    const badges = {
         pending: 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400',
         processing: 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400',
         completed: 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400',
         failed: 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-400',
         cancelled: 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200',
         refunded: 'bg-purple-100 text-purple-800 dark:bg-purple-900/30 dark:text-purple-400'
       };
    return badges[status] || 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200';
};
</script>

<template>
       <Head title="Admin Dashboard" />

       <AdminLayout>
           <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
               <div class="mb-8">
                   <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Dashboard</h1>
                   <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">Manage your courses and view sales metrics.</p>
               </div>

               <!-- Stats Grid -->
               <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                   <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                       <div class="flex items-center justify-between">
                           <div>
                               <p class="text-sm text-gray-600 dark:text-gray-400">Total Courses</p>
                               <p class="text-3xl font-semibold text-gray-900 dark:text-white mt-2">{{ stats.totalCourses }}</p>
                           </div>
                           <div class="w-12 h-12 rounded-full flex items-center justify-center bg-blue-100 dark:bg-blue-900/30">
                               <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253" />
                               </svg>
                           </div>
                       </div>
                   </div>

                   <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                       <div class="flex items-center justify-between">
                           <div>
                               <p class="text-sm text-gray-600 dark:text-gray-400">Paid Courses</p>
                               <p class="text-3xl font-semibold text-gray-900 dark:text-white mt-2">{{ stats.paidCourses }}</p>
                           </div>
                           <div class="w-12 h-12 rounded-full flex items-center justify-center bg-green-100 dark:bg-green-900/30">
                               <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                               </svg>
                           </div>
                       </div>
                   </div>

                   <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                       <div class="flex items-center justify-between">
                           <div>
                               <p class="text-sm text-gray-600 dark:text-gray-400">Free Courses</p>
                               <p class="text-3xl font-semibold text-gray-900 dark:text-white mt-2">{{ stats.freeCourses }}</p>
                           </div>
                           <div class="w-12 h-12 rounded-full flex items-center justify-center bg-gray-100 dark:bg-gray-700">
                               <svg class="w-6 h-6 text-gray-600 dark:text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                               </svg>
                           </div>
                       </div>
                   </div>

                   <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                       <div class="flex items-center justify-between">
                           <div>
                               <p class="text-sm text-gray-600 dark:text-gray-400">Total Revenue</p>
                               <p class="text-3xl font-semibold text-gray-900 dark:text-white mt-2">{{ formatCurrency(stats.totalRevenue) }}</p>
                           </div>
                           <div class="w-12 h-12 rounded-full flex items-center justify-center bg-purple-100 dark:bg-purple-900/30">
                               <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                   <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                               </svg>
                           </div>
                       </div>
                   </div>
               </div>

               <!-- Quick Actions -->
               <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-8">
                   <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Quick Actions</h2>
                   <div class="flex gap-4">
                       <Link
                          href="/admin/products/create"
                          class="px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg transition-colors"
                         >
                           Create New Course
                         </Link>
                         <Link
                          href="/admin/products"
                          class="px-6 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-white font-semibold rounded-lg transition-colors"
                         >
                           Manage All Courses
                         </Link>
                         <Link
                          href="/admin/orders"
                          class="px-6 py-3 bg-gray-100 hover:bg-gray-200 dark:bg-gray-700 dark:hover:bg-gray-600 text-gray-700 dark:text-white font-semibold rounded-lg transition-colors"
                         >
                           View Orders
                         </Link>
                   </div>
               </div>

               <!-- Recent Orders -->
               <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                   <div class="flex justify-between items-center mb-4">
                       <h2 class="text-xl font-semibold text-gray-900 dark:text-white">Recent Orders</h2>
                       <Link
                          href="/admin/orders"
                          class="text-sm font-medium text-blue-600 hover:text-blue-800 dark:text-blue-400 dark:hover:text-blue-300"
                         >
                           View All
                         </Link>
                   </div>
                   <div v-if="recentOrders.length === 0" class="text-center py-8 text-gray-500 dark:text-gray-400">
                      No orders yet
                   </div>
                   <div v-else class="space-y-4">
                       <div v-for="order in recentOrders" :key="order.id" class="flex justify-between items-center py-3 border-b border-gray-200 dark:border-gray-700">
                           <div>
                               <p class="font-medium text-gray-900 dark:text-white">{{ order.order_number }}</p>
                               <p class="text-sm text-gray-500 dark:text-gray-400">{{ order.items.length }} course{{ order.items.length > 1 ? 's' : '' }}</p>
                           </div>
                           <div class="text-right">
                               <p class="font-semibold text-gray-900 dark:text-white">{{ formatCurrency(order.total_amount) }}</p>
                               <span :class="['px-3 py-1 rounded-full text-xs font-medium', getStatusBadge(order.status)]">
                                   {{ order.status }}
                               </span>
                           </div>
                       </div>
                   </div>
               </div>
           </div>
       </AdminLayout>
</template>
