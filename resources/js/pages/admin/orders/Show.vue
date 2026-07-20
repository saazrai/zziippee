<script setup lang="ts">
import { Badge } from '@/components/shadcn/ui/badge';
import { Button } from '@/components/shadcn/ui/button';
import { DropdownMenu, DropdownMenuContent, DropdownMenuItem, DropdownMenuTrigger } from '@/components/shadcn/ui/dropdown-menu';
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import { CheckCircle, ChevronLeft, Clock, RefreshCw, Settings, XCircle } from 'lucide-vue-next';

interface Product {
    id: number;
    name: string;
    description: string;
}

interface Payment {
    id: number;
    payment_method?: string;
    amount: number;
    status: string;
    created_at: string;
}

interface User {
    id: number;
    name: string;
    email: string;
    created_at: string;
}

interface OrderItem {
    id: number;
    product?: Product;
    product_id: number;
    voucher_id?: number;
    price: number;
}

interface Order {
    id: number;
    user?: User;
    items: OrderItem[];
    payments?: Payment[];
    total_amount: number;
    final_amount: number;
    discount_amount?: number;
    coupon_id?: number;
    status: string;
    created_at: string;
    updated_at?: string;
}

interface Props {
    order: Order;
}

const props = defineProps<Props>();

const { isDark } = useTheme();

// Update order status
const updateStatus = (status: string) => {
    if (confirm(`Are you sure you want to change the order status to ${status}?`)) {
        router.patch(
            route('admin.orders.update-status', props.order.id),
            { status },
            {
                preserveState: true,
                onSuccess: () => {
                    // Update local state
                    props.order.status = status;
                },
            },
        );
    }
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
    if (!dateString) return 'N/A';
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
    });
};
</script>

<template>
    <Head title="Order Details" />

    <AdminLayout>
        <!-- Back Navigation -->
        <div class="mb-6">
            <Link
                href="route('admin.orders.index')"
                class="inline-flex items-center text-sm font-medium text-blue-600 transition-colors hover:text-blue-800"
            >
                <ChevronLeft class="mr-1 h-4 w-4" />
                Back to Orders
            </Link>
        </div>

        <!-- Order Header -->
        <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="mb-6 rounded-lg p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900">Order #{{ order.id }}</h1>
                    <p class="mt-1 text-sm text-gray-600">Placed on {{ formatDate(order.created_at) }}</p>
                </div>
                <div class="flex items-center gap-4">
                    <Badge :variant="getStatusVariant(order.status)" class="text-sm">
                        {{ order.status.charAt(0).toUpperCase() + order.status.slice(1) }}
                    </Badge>
                    <DropdownMenu>
                        <DropdownMenuTrigger asChild>
                            <Button variant="outline">
                                <Settings class="mr-2 h-4 w-4" />
                                Actions
                            </Button>
                        </DropdownMenuTrigger>
                        <DropdownMenuContent align="end">
                            <DropdownMenuItem @click="updateStatus('completed')" v-if="order.status !== 'completed'">
                                <CheckCircle class="mr-2 h-4 w-4" />
                                Mark as Completed
                            </DropdownMenuItem>
                            <DropdownMenuItem @click="updateStatus('processing')" v-if="order.status === 'pending'">
                                <Clock class="mr-2 h-4 w-4" />
                                Mark as Processing
                            </DropdownMenuItem>
                            <DropdownMenuItem @click="updateStatus('cancelled')" v-if="order.status === 'pending'">
                                <XCircle class="mr-2 h-4 w-4" />
                                Cancel Order
                            </DropdownMenuItem>
                            <DropdownMenuItem @click="updateStatus('refunded')" v-if="order.status === 'completed'">
                                <RefreshCw class="mr-2 h-4 w-4" />
                                Refund Order
                            </DropdownMenuItem>
                        </DropdownMenuContent>
                    </DropdownMenu>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
            <!-- Main Content -->
            <div class="space-y-6 lg:col-span-2">
                <!-- Order Items -->
                <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm">
                    <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                        <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium">Order Items</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div
                                v-for="item in order.items"
                                :key="item.id"
                                class="flex items-center justify-between border-b border-gray-100 py-4 last:border-b-0"
                                :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-100'"
                            >
                                <div class="flex-1">
                                    <h4 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">
                                        {{ item.product?.name || 'Product #' + item.product_id }}
                                    </h4>
                                    <p class="mt-1 text-sm text-gray-500" v-if="item.product?.description">
                                        {{ item.product.description.substring(0, 100) }}...
                                    </p>
                                    <div class="mt-2 flex items-center gap-4 text-xs text-gray-500">
                                        <span>Product ID: {{ item.product_id }}</span>
                                        <span v-if="item.voucher_id">Voucher ID: {{ item.voucher_id }}</span>
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">
                                        {{ item.price }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payment Information -->
                <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm" v-if="order.payments && order.payments.length > 0">
                    <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                        <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium">Payment Information</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div
                                v-for="payment in order.payments"
                                :key="payment.id"
                                class="flex items-center justify-between border-b border-gray-100 py-3 last:border-b-0"
                                :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-100'"
                            >
                                <div>
                                    <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">
                                        {{ payment.payment_method || 'Credit Card' }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ formatDate(payment.created_at) }}
                                    </div>
                                </div>
                                <div class="text-right">
                                    <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">
                                        {{ payment.amount }}
                                    </div>
                                    <Badge :variant="payment.status === 'completed' ? 'default' : 'secondary'" class="text-xs">
                                        {{ payment.status }}
                                    </Badge>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Customer Information -->
                <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm">
                    <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                        <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium">Customer</h3>
                    </div>
                    <div class="p-6">
                        <div class="mb-4 flex items-center gap-3">
                            <div :class="isDark ? 'bg-gray-700' : 'bg-gray-200'" class="flex h-10 w-10 items-center justify-center rounded-full">
                                <span :class="isDark ? 'text-white' : 'text-gray-900'" class="font-semibold">
                                    {{ order.user?.name?.charAt(0).toUpperCase() || 'G' }}
                                </span>
                            </div>
                            <div>
                                <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">
                                    {{ order.user?.name || 'Guest User' }}
                                </div>
                                <div :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-sm">
                                    {{ order.user?.email || 'No email' }}
                                </div>
                            </div>
                        </div>
                        <div class="space-y-2 text-sm">
                            <div class="flex justify-between">
                                <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Customer since:</span>
                                <span :class="isDark ? 'text-white' : 'text-gray-900'">
                                    {{ formatDate(order.user?.created_at) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm">
                    <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                        <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium">Order Summary</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-3">
                            <div class="flex justify-between text-sm">
                                <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Subtotal:</span>
                                <span :class="isDark ? 'text-white' : 'text-gray-900'">{{ order.total_amount }}</span>
                            </div>
                            <div class="flex justify-between text-sm" v-if="order.discount_amount && order.discount_amount > 0">
                                <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Discount:</span>
                                <span class="text-red-600">-${{ order.discount_amount }}</span>
                            </div>
                            <div class="flex justify-between text-sm" v-if="order.coupon_id">
                                <span :class="isDark ? 'text-gray-400' : 'text-gray-500'">Coupon Applied:</span>
                                <span class="text-green-600">Yes</span>
                            </div>
                            <div :class="isDark ? 'border-t border-gray-700' : 'border-t border-gray-200'" class="pt-3">
                                <div class="flex justify-between">
                                    <span :class="isDark ? 'text-white' : 'text-gray-900'" class="text-base font-medium"> Total: </span>
                                    <span :class="isDark ? 'text-white' : 'text-gray-900'" class="text-base font-medium">
                                        {{ order.final_amount }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Order Timeline -->
                <div :class="isDark ? 'bg-gray-800' : 'bg-white'" class="rounded-lg shadow-sm">
                    <div :class="isDark ? 'border-b border-gray-700' : 'border-b border-gray-200'" class="px-6 py-4">
                        <h3 :class="isDark ? 'text-white' : 'text-gray-900'" class="text-lg font-medium">Order Timeline</h3>
                    </div>
                    <div class="p-6">
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <div class="mt-2 h-2 w-2 rounded-full bg-blue-500"></div>
                                <div>
                                    <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">Order Placed</div>
                                    <div :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-xs">
                                        {{ formatDate(order.created_at) }}
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-start gap-3" v-if="order.status !== 'pending'">
                                <div class="mt-2 h-2 w-2 rounded-full bg-yellow-500"></div>
                                <div>
                                    <div :class="isDark ? 'text-white' : 'text-gray-900'" class="text-sm font-medium">Status: {{ order.status }}</div>
                                    <div :class="isDark ? 'text-gray-400' : 'text-gray-500'" class="text-xs">
                                        {{ formatDate(order.updated_at) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
