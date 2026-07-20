<script setup lang="ts">
import { Badge } from '@/components/shadcn/ui/badge';
import { Button } from '@/components/shadcn/ui/button';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components/shadcn/ui/dropdown-menu';
import { Input } from '@/components/shadcn/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/shadcn/ui/select';
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { BarChart3, CheckCircle, DollarSign, Download, Eye, MoreHorizontal, ShoppingCart, TrendingUp, X, XCircle } from 'lucide-vue-next';
import { computed, ref } from 'vue';

interface OrderItem {
    id: number;
    product?: {
        name: string;
        description: string;
    };
    product_id: number;
    voucher_id?: number;
    price: number;
}

interface Order {
    id: number;
    user?: {
        name: string;
        email: string;
    };
    items: OrderItem[];
    final_amount: number;
    discount_amount?: number;
    status: string;
    created_at: string;
    updated_at?: string;
}

interface Stats {
    total_orders: number;
    total_revenue: string;
    average_order_value: string;
    conversion_rate: number;
}

interface Props {
    orders: {
        data: Order[];
        current_page: number;
        last_page: number;
        from: number;
        to: number;
        total: number;
        prev_page_url: string | null;
        next_page_url: string | null;
    };
    stats: Stats;
    filters: {
        search?: string;
        status?: string;
        date_from?: string;
        date_to?: string;
    };
    statusOptions: Record<string, string>;
}

const props = defineProps<Props>();

const { isAdminDark } = useTheme();
const isDark = computed(() => isAdminDark.value);

// Filter state
const searchQuery = ref(props.filters.search || '');
const statusFilter = ref(props.filters.status || 'all');
const dateFrom = ref(props.filters.date_from || '');
const dateTo = ref(props.filters.date_to || '');

// Debounced search
let searchTimeout: ReturnType<typeof setTimeout> | null = null;
const debouncedSearch = () => {
    if (searchTimeout) {
        clearTimeout(searchTimeout);
    }
    searchTimeout = setTimeout(() => {
        applyFilters();
    }, 500);
};

// Apply filters
const applyFilters = () => {
    const params: Record<string, string | undefined> = {};

    if (searchQuery.value) params.search = searchQuery.value;
    if (statusFilter.value && statusFilter.value !== 'all') params.status = statusFilter.value;
    if (dateFrom.value) params.date_from = dateFrom.value;
    if (dateTo.value) params.date_to = dateTo.value;

    router.get(route('admin.orders.index'), params, {
        preserveState: true,
        preserveScroll: true,
    });
};

// Clear filters
const clearFilters = () => {
    searchQuery.value = '';
    statusFilter.value = 'all';
    dateFrom.value = '';
    dateTo.value = '';
    applyFilters();
};

// Export orders
const exportOrders = () => {
    const params = new URLSearchParams();
    if (searchQuery.value) params.append('search', searchQuery.value);
    if (statusFilter.value && statusFilter.value !== 'all') params.append('status', statusFilter.value);
    if (dateFrom.value) params.append('date_from', dateFrom.value);
    if (dateTo.value) params.append('date_to', dateTo.value);

    window.open(route('admin.orders.export', params.toString()), '_blank');
};

// View order details
const viewOrder = (order: Order) => {
    router.visit(route('admin.orders.show', order.id));
};

// Update order status
const updateOrderStatus = (order: Order, status: string) => {
    if (confirm(`Are you sure you want to mark this order as ${status}?`)) {
        router.patch(
            route('admin.orders.update-status', order.id),
            { status },
            {
                preserveState: true,
                preserveScroll: true,
                onSuccess: () => {
                    // Update local state
                    order.status = status;
                },
            },
        );
    }
};

// Pagination
const goToPage = (page: number) => {
    const params = { ...props.filters, page };
    router.get(route('admin.orders.index'), params, {
        preserveState: true,
        preserveScroll: true,
    });
};

// Get status badge variant
const getStatusVariant = (status: string) => {
    const variants: Record<string, 'default' | 'secondary' | 'destructive' | 'outline'> = {
        pending: 'secondary',
        processing: 'default',
        completed: 'default',
        cancelled: 'destructive',
        refunded: 'secondary',
    };
    return variants[status] || 'secondary';
};

// Format date
const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <Head title="Orders" />

    <AdminLayout>
        <div class="container mx-auto px-4 py-8" :class="{ dark: isDark }">
            <!-- Header -->
            <div class="mb-8 flex flex-col items-start justify-between md:flex-row md:items-center">
                <div>
                    <h1 class="text-3xl font-bold" :class="isDark ? 'text-white' : 'text-gray-900'">Orders</h1>
                    <p :class="isDark ? 'text-gray-300' : 'text-gray-600'">Track and manage customer orders and purchase history</p>
                </div>
                <div class="mt-4 flex flex-col gap-4 sm:flex-row md:mt-0">
                    <Button variant="outline" @click="exportOrders">
                        <Download class="mr-2 h-4 w-4" />
                        Export Orders
                    </Button>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                <div :class="isDark ? 'bg-gray-800 text-white' : 'bg-white'" class="rounded-lg p-6 shadow-sm">
                    <div class="flex items-center">
                        <div class="rounded-lg bg-blue-100 p-2">
                            <ShoppingCart class="h-6 w-6 text-blue-600" />
                        </div>
                        <div class="ml-4">
                            <p :class="isDark ? 'text-gray-300' : 'text-gray-600'">Total Orders</p>
                            <p :class="isDark ? 'text-white' : 'text-gray-900'" class="text-2xl font-bold">
                                {{ stats.total_orders }}
                            </p>
                        </div>
                    </div>
                </div>

                <div :class="isDark ? 'bg-gray-800 text-white' : 'bg-white'" class="rounded-lg p-6 shadow-sm">
                    <div class="flex items-center">
                        <div class="rounded-lg bg-green-100 p-2">
                            <DollarSign class="h-6 w-6 text-green-600" />
                        </div>
                        <div class="ml-4">
                            <p :class="isDark ? 'text-gray-300' : 'text-gray-600'">Total Revenue</p>
                            <p :class="isDark ? 'text-white' : 'text-gray-900'" class="text-2xl font-bold">
                                {{ stats.total_revenue }}
                            </p>
                        </div>
                    </div>
                </div>

                <div :class="isDark ? 'bg-gray-800 text-white' : 'bg-white'" class="rounded-lg p-6 shadow-sm">
                    <div class="flex items-center">
                        <div class="rounded-lg bg-purple-100 p-2">
                            <TrendingUp class="h-6 w-6 text-purple-600" />
                        </div>
                        <div class="ml-4">
                            <p :class="isDark ? 'text-gray-300' : 'text-gray-600'">Avg Order Value</p>
                            <p :class="isDark ? 'text-white' : 'text-gray-900'" class="text-2xl font-bold">
                                {{ stats.average_order_value }}
                            </p>
                        </div>
                    </div>
                </div>

                <div :class="isDark ? 'bg-gray-800 text-white' : 'bg-white'" class="rounded-lg p-6 shadow-sm">
                    <div class="flex items-center">
                        <div class="rounded-lg bg-orange-100 p-2">
                            <BarChart3 class="h-6 w-6 text-orange-600" />
                        </div>
                        <div class="ml-4">
                            <p :class="isDark ? 'text-gray-300' : 'text-gray-600'">Conversion Rate</p>
                            <p :class="isDark ? 'text-white' : 'text-gray-900'" class="text-2xl font-bold">{{ stats.conversion_rate }}%</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters and Actions -->
            <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="mb-6 rounded-lg p-6 shadow-sm">
                <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
                    <div class="grid flex-1 grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                        <!-- Search -->
                        <div>
                            <Input
                                v-model="searchQuery"
                                placeholder="Search orders..."
                                class="w-full"
                                :class="isDark ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400' : ''"
                                @input="debouncedSearch"
                            />
                        </div>

                        <!-- Status Filter -->
                        <div>
                            <Select v-model="statusFilter" @update:model-value="applyFilters">
                                <SelectTrigger :class="isDark ? 'border-gray-600 bg-gray-700 text-white' : ''">
                                    <SelectValue placeholder="All Statuses" />
                                </SelectTrigger>
                                <SelectContent :class="isDark ? 'border-gray-600 bg-gray-700' : ''">
                                    <SelectItem value="all" :class="isDark ? 'text-white hover:bg-gray-600' : ''"> All Statuses </SelectItem>
                                    <SelectItem
                                        v-for="(label, value) in statusOptions"
                                        :key="value"
                                        :value="value"
                                        :class="isDark ? 'text-white hover:bg-gray-600' : ''"
                                    >
                                        {{ label }}
                                    </SelectItem>
                                </SelectContent>
                            </Select>
                        </div>

                        <!-- Date From -->
                        <div>
                            <Input
                                v-model="dateFrom"
                                type="date"
                                placeholder="From date"
                                :class="isDark ? 'border-gray-600 bg-gray-700 text-white' : ''"
                                @change="applyFilters"
                            />
                        </div>

                        <!-- Date To -->
                        <div>
                            <Input
                                v-model="dateTo"
                                type="date"
                                placeholder="To date"
                                :class="isDark ? 'border-gray-600 bg-gray-700 text-white' : ''"
                                @change="applyFilters"
                            />
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-2">
                        <Button variant="outline" @click="clearFilters">
                            <X class="mr-2 h-4 w-4" />
                            Clear
                        </Button>
                        <Button variant="outline" @click="exportOrders">
                            <Download class="mr-2 h-4 w-4" />
                            Export
                        </Button>
                    </div>
                </div>
            </div>

            <!-- Orders Table -->
            <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm">
                <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                    <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium">Recent Orders</h3>
                </div>

                <div class="overflow-x-auto">
                    <table :class="isDark ? 'divide-y divide-gray-700' : 'divide-y divide-gray-200'" class="min-w-full">
                        <thead :class="isDark ? 'bg-gray-700' : 'bg-gray-50'">
                            <tr>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium tracking-wider uppercase"
                                >
                                    Order ID
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium tracking-wider uppercase"
                                >
                                    Customer
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium tracking-wider uppercase"
                                >
                                    Products
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium tracking-wider uppercase"
                                >
                                    Amount
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium tracking-wider uppercase"
                                >
                                    Status
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium tracking-wider uppercase"
                                >
                                    Date
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-right text-xs font-medium tracking-wider uppercase"
                                >
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody :class="isDark ? 'divide-y divide-gray-700 bg-gray-800' : 'divide-y divide-gray-200 bg-white'">
                            <tr
                                v-for="order in orders.data"
                                :key="order.id"
                                :class="isDark ? 'hover:bg-gray-700' : 'hover:bg-gray-50'"
                                class="transition-colors"
                            >
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">#{{ order.id }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm">
                                        {{ order.user?.name || 'Guest' }}
                                    </div>
                                    <div :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-sm">
                                        {{ order.user?.email }}
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm">
                                        <div v-for="item in order.items" :key="item.id" class="truncate">
                                            {{ item.product?.name || 'Product #' + item.product_id }}
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">
                                        {{ order.final_amount }}
                                    </div>
                                    <div
                                        v-if="order.discount_amount && order.discount_amount > 0"
                                        :class="isDark ? 'text-gray-400' : 'text-gray-500'"
                                        class="text-xs"
                                    >
                                        Discount: ${{ order.discount_amount }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <Badge :variant="getStatusVariant(order.status)" class="text-xs">
                                        {{ statusOptions[order.status] || order.status }}
                                    </Badge>
                                </td>
                                <td class="px-6 py-4 text-sm whitespace-nowrap" :class="isDark ? 'text-gray-400' : 'text-gray-500'">
                                    {{ formatDate(order.created_at) }}
                                </td>
                                <td class="px-6 py-4 text-right text-sm font-medium whitespace-nowrap">
                                    <DropdownMenu>
                                        <DropdownMenuTrigger asChild>
                                            <Button variant="ghost" size="sm">
                                                <MoreHorizontal class="h-4 w-4" />
                                            </Button>
                                        </DropdownMenuTrigger>
                                        <DropdownMenuContent :class="isDark ? 'border-gray-600 bg-gray-700' : ''" align="end">
                                            <DropdownMenuItem @click="viewOrder(order)" :class="isDark ? 'text-white hover:bg-gray-600' : ''">
                                                <Eye class="mr-2 h-4 w-4" />
                                                View Details
                                            </DropdownMenuItem>
                                            <DropdownMenuItem
                                                @click="updateOrderStatus(order, 'completed')"
                                                v-if="order.status !== 'completed'"
                                                :class="isDark ? 'text-white hover:bg-gray-600' : ''"
                                            >
                                                <CheckCircle class="mr-2 h-4 w-4" />
                                                Mark Completed
                                            </DropdownMenuItem>
                                            <DropdownMenuItem
                                                @click="updateOrderStatus(order, 'cancelled')"
                                                v-if="order.status === 'pending'"
                                                :class="isDark ? 'text-white hover:bg-gray-600' : ''"
                                            >
                                                <XCircle class="mr-2 h-4 w-4" />
                                                Cancel Order
                                            </DropdownMenuItem>
                                        </DropdownMenuContent>
                                    </DropdownMenu>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div :class="isDark ? 'border-t border-gray-700' : 'border-t border-gray-200'" class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="text-sm" :class="isDark ? 'text-gray-300' : 'text-gray-700'">
                            Showing {{ orders.from }} to {{ orders.to }} of {{ orders.total }} results
                        </div>
                        <div class="flex gap-2">
                            <Button variant="outline" size="sm" :disabled="!orders.prev_page_url" @click="goToPage(orders.current_page - 1)">
                                Previous
                            </Button>
                            <Button variant="outline" size="sm" :disabled="!orders.next_page_url" @click="goToPage(orders.current_page + 1)">
                                Next
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
