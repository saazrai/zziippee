<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3'
import { ref, onMounted, onUnmounted, computed } from 'vue'
import AdminLayout from '@/layouts/AdminLayout.vue'
import { Button } from '@/components/shadcn/ui/button'
import { Input } from '@/components/shadcn/ui/input'
import { Badge } from '@/components/shadcn/ui/badge'
import {
    Select,
    SelectContent,
    SelectItem,
    SelectTrigger,
    SelectValue,
} from '@/components/shadcn/ui/select'
import {
    DropdownMenu,
    DropdownMenuContent,
    DropdownMenuItem,
    DropdownMenuTrigger,
} from '@/components/shadcn/ui/dropdown-menu'
import { useTheme } from '@/composables/useTheme'
import {
    ShoppingCart,
    DollarSign,
    TrendingUp,
    BarChart3,
    Download,
    X,
    Eye,
    MoreHorizontal,
    CheckCircle,
    XCircle,
} from 'lucide-vue-next'

interface OrderItem {
    id: number
    product?: {
        name: string
        description: string
    }
    product_id: number
    voucher_id?: number
    price: number
}

interface Order {
    id: number
    user?: {
        name: string
        email: string
    }
    items: OrderItem[]
    final_amount: number
    discount_amount?: number
    status: string
    created_at: string
    updated_at?: string
}

interface Stats {
    total_orders: number
    total_revenue: string
    average_order_value: string
    conversion_rate: number
}

interface Props {
    orders: {
        data: Order[]
        current_page: number
        last_page: number
        from: number
        to: number
        total: number
        prev_page_url: string | null
        next_page_url: string | null
    }
    stats: Stats
    filters: {
        search?: string
        status?: string
        date_from?: string
        date_to?: string
    }
    statusOptions: Record<string, string>
}

const props = defineProps<Props>()

const { isAdminDark } = useTheme()
const isDark = computed(() => isAdminDark.value)

// Filter state
const searchQuery = ref(props.filters.search || '')
const statusFilter = ref(props.filters.status || 'all')
const dateFrom = ref(props.filters.date_from || '')
const dateTo = ref(props.filters.date_to || '')

// Debounced search
let searchTimeout: ReturnType<typeof setTimeout> | null = null
const debouncedSearch = () => {
    if (searchTimeout) {
        clearTimeout(searchTimeout)
    }
    searchTimeout = setTimeout(() => {
        applyFilters()
    }, 500)
}

// Apply filters
const applyFilters = () => {
    const params: Record<string, string | undefined> = {}

    if (searchQuery.value) params.search = searchQuery.value
    if (statusFilter.value && statusFilter.value !== 'all') params.status = statusFilter.value
    if (dateFrom.value) params.date_from = dateFrom.value
    if (dateTo.value) params.date_to = dateTo.value

    router.get(route('admin.orders.index'), params, {
        preserveState: true,
        preserveScroll: true,
    })
}

// Clear filters
const clearFilters = () => {
    searchQuery.value = ''
    statusFilter.value = 'all'
    dateFrom.value = ''
    dateTo.value = ''
    applyFilters()
}

// Export orders
const exportOrders = () => {
    const params = new URLSearchParams()
    if (searchQuery.value) params.append('search', searchQuery.value)
    if (statusFilter.value && statusFilter.value !== 'all') params.append('status', statusFilter.value)
    if (dateFrom.value) params.append('date_from', dateFrom.value)
    if (dateTo.value) params.append('date_to', dateTo.value)

    window.open(route('admin.orders.export', params.toString()), '_blank')
}

// View order details
const viewOrder = (order: Order) => {
    router.visit(route('admin.orders.show', order.id))
}

// Update order status
const updateOrderStatus = (order: Order, status: string) => {
    if (confirm(`Are you sure you want to mark this order as ${status}?`)) {
        router.patch(route('admin.orders.update-status', order.id), { status }, {
            preserveState: true,
            preserveScroll: true,
            onSuccess: () => {
                // Update local state
                order.status = status
            },
        })
    }
}

// Pagination
const goToPage = (page: number) => {
    const params = { ...props.filters, page }
    router.get(route('admin.orders.index'), params, {
        preserveState: true,
        preserveScroll: true,
    })
}

// Get status badge variant
const getStatusVariant = (status: string) => {
    const variants: Record<string, 'default' | 'secondary' | 'destructive' | 'outline'> = {
        pending: 'secondary',
        processing: 'default',
        completed: 'default',
        cancelled: 'destructive',
        refunded: 'secondary',
    }
    return variants[status] || 'secondary'
}

// Format date
const formatDate = (dateString: string) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    })
}
</script>

<template>
    <Head title="Orders" />

    <AdminLayout>
        <div class="container mx-auto px-4 py-8" :class="{ 'dark': isDark }">
            <!-- Header -->
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8">
                <div>
                    <h1 class="text-3xl font-bold" :class="isDark ? 'text-white' : 'text-gray-900'">
                        Orders
                    </h1>
                    <p :class="isDark ? 'text-gray-300' : 'text-gray-600'">
                        Track and manage customer orders and purchase history
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row gap-4 mt-4 md:mt-0">
                    <Button variant="outline" @click="exportOrders">
                        <Download class="h-4 w-4 mr-2" />
                        Export Orders
                    </Button>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
                <div :class="isDark ? 'bg-gray-800 text-white' : 'bg-white'" class="rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-blue-100 rounded-lg">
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

                <div :class="isDark ? 'bg-gray-800 text-white' : 'bg-white'" class="rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-green-100 rounded-lg">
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

                <div :class="isDark ? 'bg-gray-800 text-white' : 'bg-white'" class="rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-purple-100 rounded-lg">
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

                <div :class="isDark ? 'bg-gray-800 text-white' : 'bg-white'" class="rounded-lg shadow-sm p-6">
                    <div class="flex items-center">
                        <div class="p-2 bg-orange-100 rounded-lg">
                            <BarChart3 class="h-6 w-6 text-orange-600" />
                        </div>
                        <div class="ml-4">
                            <p :class="isDark ? 'text-gray-300' : 'text-gray-600'">Conversion Rate</p>
                            <p :class="isDark ? 'text-white' : 'text-gray-900'" class="text-2xl font-bold">
                                {{ stats.conversion_rate }}%
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters and Actions -->
            <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm p-6 mb-6">
                <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 flex-1">
                        <!-- Search -->
                        <div>
                            <Input
                                v-model="searchQuery"
                                placeholder="Search orders..."
                                class="w-full"
                                :class="isDark ? 'bg-gray-700 border-gray-600 text-white placeholder-gray-400' : ''"
                                @input="debouncedSearch"
                            />
                        </div>

                        <!-- Status Filter -->
                        <div>
                            <Select v-model="statusFilter" @update:model-value="applyFilters">
                                <SelectTrigger :class="isDark ? 'bg-gray-700 border-gray-600 text-white' : ''">
                                    <SelectValue placeholder="All Statuses" />
                                </SelectTrigger>
                                <SelectContent :class="isDark ? 'bg-gray-700 border-gray-600' : ''">
                                    <SelectItem value="all" :class="isDark ? 'text-white hover:bg-gray-600' : ''">
                                        All Statuses
                                    </SelectItem>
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
                                :class="isDark ? 'bg-gray-700 border-gray-600 text-white' : ''"
                                @change="applyFilters"
                            />
                        </div>

                        <!-- Date To -->
                        <div>
                            <Input
                                v-model="dateTo"
                                type="date"
                                placeholder="To date"
                                :class="isDark ? 'bg-gray-700 border-gray-600 text-white' : ''"
                                @change="applyFilters"
                            />
                        </div>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-2">
                        <Button variant="outline" @click="clearFilters">
                            <X class="h-4 w-4 mr-2" />
                            Clear
                        </Button>
                        <Button variant="outline" @click="exportOrders">
                            <Download class="h-4 w-4 mr-2" />
                            Export
                        </Button>
                    </div>
                </div>
            </div>

            <!-- Orders Table -->
            <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm">
                <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                    <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium">
                        Recent Orders
                    </h3>
                </div>

                <div class="overflow-x-auto">
                    <table :class="isDark ? 'divide-y divide-gray-700' : 'divide-y divide-gray-200'" class="min-w-full">
                        <thead :class="isDark ? 'bg-gray-700' : 'bg-gray-50'">
                            <tr>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider"
                                >
                                    Order ID
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider"
                                >
                                    Customer
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider"
                                >
                                    Products
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider"
                                >
                                    Amount
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider"
                                >
                                    Status
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-left text-xs font-medium uppercase tracking-wider"
                                >
                                    Date
                                </th>
                                <th
                                    :class="isDark ? 'text-gray-300' : 'text-gray-500'"
                                    class="px-6 py-3 text-right text-xs font-medium uppercase tracking-wider"
                                >
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody :class="isDark ? 'bg-gray-800 divide-y divide-gray-700' : 'bg-white divide-y divide-gray-200'">
                            <tr
                                v-for="order in orders.data"
                                :key="order.id"
                                :class="isDark ? 'hover:bg-gray-700' : 'hover:bg-gray-50'"
                                class="transition-colors"
                            >
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">
                                        #{{ order.id }}
                                    </div>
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
                                <td class="px-6 py-4 whitespace-nowrap text-sm" :class="isDark ? 'text-gray-400' : 'text-gray-500'">
                                    {{ formatDate(order.created_at) }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                    <DropdownMenu>
                                        <DropdownMenuTrigger asChild>
                                            <Button variant="ghost" size="sm">
                                                <MoreHorizontal class="h-4 w-4" />
                                            </Button>
                                        </DropdownMenuTrigger>
                                        <DropdownMenuContent :class="isDark ? 'bg-gray-700 border-gray-600' : ''" align="end">
                                            <DropdownMenuItem
                                                @click="viewOrder(order)"
                                                :class="isDark ? 'text-white hover:bg-gray-600' : ''"
                                            >
                                                <Eye class="h-4 w-4 mr-2" />
                                                View Details
                                            </DropdownMenuItem>
                                            <DropdownMenuItem
                                                @click="updateOrderStatus(order, 'completed')"
                                                v-if="order.status !== 'completed'"
                                                :class="isDark ? 'text-white hover:bg-gray-600' : ''"
                                            >
                                                <CheckCircle class="h-4 w-4 mr-2" />
                                                Mark Completed
                                            </DropdownMenuItem>
                                            <DropdownMenuItem
                                                @click="updateOrderStatus(order, 'cancelled')"
                                                v-if="order.status === 'pending'"
                                                :class="isDark ? 'text-white hover:bg-gray-600' : ''"
                                            >
                                                <XCircle class="h-4 w-4 mr-2" />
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
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="!orders.prev_page_url"
                                @click="goToPage(orders.current_page - 1)"
                            >
                                Previous
                            </Button>
                            <Button
                                variant="outline"
                                size="sm"
                                :disabled="!orders.next_page_url"
                                @click="goToPage(orders.current_page + 1)"
                            >
                                Next
                            </Button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
