<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';

interface ProductPrice {
    id: number;
    plan: string;
    currency_code: string;
    price: string;
    discount_percent: number;
    final_price: number;
    duration: number | null;
    is_active: boolean;
}

interface Enrollment {
    id: number;
    status: string;
    purchased_at: string;
    user: { id: number; name: string; email: string };
}

interface Product {
    id: number;
    name: string;
    slug: string;
    short_description: string | null;
    description: string | null;
    is_active: boolean;
    status: string;
    starts_at: string | null;
    ends_at: string | null;
    created_at: string;
    course: { id: number; name: string; code: string; vendor: { name: string; code: string } };
    prices: ProductPrice[];
    enrollments: Enrollment[];
}

interface SalesData {
    total_sales: number;
    total_revenue: string;
    monthly: Array<{ month: string; sales: number; revenue: string }>;
}

const props = defineProps<{ product: Product; salesData: SalesData }>();

const { isDark } = useTheme();

const toggleStatus = () => {
    router.post(route('admin.products.toggle-status', props.product.slug), {}, { preserveScroll: true });
};

const formatDate = (d: string | null) => {
    if (!d) return '—';
    return new Date(d).toLocaleDateString('en-US', { year: 'numeric', month: 'short', day: 'numeric' });
};

const statusBadge = () => {
    if (!props.product.is_active) return { label: 'Inactive', cls: isDark.value ? 'bg-gray-700 text-gray-400' : 'bg-gray-100 text-gray-600' };
    if (props.product.status === 'coming_soon') return { label: 'Coming Soon', cls: 'bg-yellow-900/40 text-yellow-400' };
    if (props.product.status === 'closed') return { label: 'Closed', cls: 'bg-red-900/40 text-red-400' };
    return { label: 'Active', cls: isDark.value ? 'bg-green-900/40 text-green-400' : 'bg-green-100 text-green-700' };
};

const enrollmentStatusCls = (status: string) => {
    const map: Record<string, string> = {
        active: isDark.value ? 'bg-green-900/40 text-green-400' : 'bg-green-100 text-green-700',
        revoked: isDark.value ? 'bg-red-900/40 text-red-400' : 'bg-red-100 text-red-700',
        expired: isDark.value ? 'bg-gray-700 text-gray-400' : 'bg-gray-100 text-gray-600',
        completed: isDark.value ? 'bg-blue-900/40 text-blue-400' : 'bg-blue-100 text-blue-700',
    };
    return map[status] ?? (isDark.value ? 'bg-gray-700 text-gray-400' : 'bg-gray-100 text-gray-600');
};
</script>

<template>
    <AdminLayout>
        <Head :title="product.name" />

        <div class="mx-auto max-w-5xl space-y-6 p-6">
            <!-- Header -->
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div class="flex items-center gap-4">
                    <Link
                        :href="route('admin.products.index')"
                        :class="['shrink-0 rounded-lg p-2', isDark ? 'text-gray-400 hover:bg-gray-700' : 'text-gray-500 hover:bg-gray-100']"
                    >
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                    </Link>
                    <div>
                        <div class="flex items-center gap-3">
                            <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ product.name }}</h1>
                            <span :class="['rounded-full px-2.5 py-1 text-xs font-medium', statusBadge().cls]">{{ statusBadge().label }}</span>
                        </div>
                        <p :class="['mt-0.5 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                            {{ product.course?.vendor?.name }} · {{ product.course?.code }}
                        </p>
                    </div>
                </div>
                <div class="flex shrink-0 items-center gap-2">
                    <button
                        @click="toggleStatus"
                        :class="[
                            'rounded-lg px-4 py-2 text-sm font-medium transition-colors',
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
                    <Link
                        :href="route('admin.products.edit', product.slug)"
                        class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                    >
                        Edit
                    </Link>
                </div>
            </div>

            <!-- Stats row -->
            <div class="grid grid-cols-2 gap-4 sm:grid-cols-4">
                <div
                    v-for="(card, i) in [
                        { label: 'Total Sales', value: String(salesData.total_sales), icon: '🛒' },
                        { label: 'Revenue', value: '$' + salesData.total_revenue, icon: '💰' },
                        { label: 'Enrollments', value: String(product.enrollments.length), icon: '🎓' },
                        { label: 'Price Plans', value: String(product.prices.length), icon: '💳' },
                    ]"
                    :key="i"
                    :class="['rounded-xl p-5', isDark ? 'border border-gray-700 bg-gray-800' : 'border border-gray-200 bg-white shadow-sm']"
                >
                    <p :class="['mb-1 text-2xl', isDark ? 'text-white' : 'text-gray-900']">{{ card.icon }}</p>
                    <p :class="['text-xl font-bold', isDark ? 'text-white' : 'text-gray-900']">{{ card.value }}</p>
                    <p :class="['text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">{{ card.label }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Left: details + prices -->
                <div class="space-y-6 lg:col-span-2">
                    <!-- Details -->
                    <div :class="['rounded-xl p-6', isDark ? 'border border-gray-700 bg-gray-800' : 'border border-gray-200 bg-white shadow-sm']">
                        <h2 :class="['mb-4 font-semibold', isDark ? 'text-white' : 'text-gray-900']">Details</h2>
                        <dl class="space-y-3 text-sm">
                            <div class="flex gap-4">
                                <dt :class="['w-32 shrink-0 font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Course</dt>
                                <dd :class="isDark ? 'text-gray-200' : 'text-gray-700'">{{ product.course?.name }}</dd>
                            </div>
                            <div class="flex gap-4">
                                <dt :class="['w-32 shrink-0 font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Slug</dt>
                                <dd :class="['font-mono text-xs', isDark ? 'text-gray-300' : 'text-gray-600']">{{ product.slug }}</dd>
                            </div>
                            <div class="flex gap-4">
                                <dt :class="['w-32 shrink-0 font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Opens</dt>
                                <dd :class="isDark ? 'text-gray-200' : 'text-gray-700'">{{ formatDate(product.starts_at) }}</dd>
                            </div>
                            <div class="flex gap-4">
                                <dt :class="['w-32 shrink-0 font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Closes</dt>
                                <dd :class="isDark ? 'text-gray-200' : 'text-gray-700'">{{ formatDate(product.ends_at) }}</dd>
                            </div>
                            <div class="flex gap-4">
                                <dt :class="['w-32 shrink-0 font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Created</dt>
                                <dd :class="isDark ? 'text-gray-200' : 'text-gray-700'">{{ formatDate(product.created_at) }}</dd>
                            </div>
                            <div v-if="product.short_description" class="flex gap-4">
                                <dt :class="['w-32 shrink-0 font-medium', isDark ? 'text-gray-400' : 'text-gray-500']">Summary</dt>
                                <dd :class="isDark ? 'text-gray-200' : 'text-gray-700'">{{ product.short_description }}</dd>
                            </div>
                        </dl>
                    </div>

                    <!-- Pricing table -->
                    <div
                        :class="[
                            'overflow-hidden rounded-xl',
                            isDark ? 'border border-gray-700 bg-gray-800' : 'border border-gray-200 bg-white shadow-sm',
                        ]"
                    >
                        <div class="flex items-center justify-between px-6 py-4">
                            <h2 :class="['font-semibold', isDark ? 'text-white' : 'text-gray-900']">Pricing Plans</h2>
                            <Link
                                :href="route('admin.products.edit', product.slug)"
                                :class="['text-xs font-medium', isDark ? 'text-blue-400 hover:text-blue-300' : 'text-blue-600 hover:text-blue-800']"
                            >
                                Edit prices
                            </Link>
                        </div>
                        <div v-if="!product.prices.length" :class="['px-6 pb-6 text-sm', isDark ? 'text-gray-500' : 'text-gray-400']">
                            No pricing plans configured.
                        </div>
                        <table v-else class="w-full text-sm">
                            <thead>
                                <tr
                                    :class="[
                                        'border-t text-xs tracking-wider uppercase',
                                        isDark ? 'border-gray-700 text-gray-400' : 'border-gray-200 text-gray-500',
                                    ]"
                                >
                                    <th class="px-6 py-3 text-left font-medium">Plan</th>
                                    <th class="px-6 py-3 text-left font-medium">Duration</th>
                                    <th class="px-6 py-3 text-left font-medium">Price</th>
                                    <th class="px-6 py-3 text-left font-medium">Discount</th>
                                    <th class="px-6 py-3 text-left font-medium">Final</th>
                                    <th class="px-6 py-3 text-left font-medium">Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr
                                    v-for="price in product.prices"
                                    :key="price.id"
                                    :class="['border-t', isDark ? 'border-gray-700' : 'border-gray-100']"
                                >
                                    <td :class="['px-6 py-3 font-medium capitalize', isDark ? 'text-white' : 'text-gray-900']">{{ price.plan }}</td>
                                    <td :class="['px-6 py-3', isDark ? 'text-gray-300' : 'text-gray-600']">
                                        {{ price.duration ? price.duration + ' mo' : '∞' }}
                                    </td>
                                    <td :class="['px-6 py-3', isDark ? 'text-gray-300' : 'text-gray-600']">${{ price.price }}</td>
                                    <td :class="['px-6 py-3', isDark ? 'text-gray-300' : 'text-gray-600']">{{ price.discount_percent }}%</td>
                                    <td :class="['px-6 py-3 font-semibold', isDark ? 'text-green-400' : 'text-green-600']">
                                        ${{ price.final_price }}
                                    </td>
                                    <td class="px-6 py-3">
                                        <span
                                            :class="[
                                                'rounded-full px-2 py-0.5 text-xs font-medium',
                                                price.is_active
                                                    ? isDark
                                                        ? 'bg-green-900/40 text-green-400'
                                                        : 'bg-green-100 text-green-700'
                                                    : isDark
                                                      ? 'bg-gray-700 text-gray-500'
                                                      : 'bg-gray-100 text-gray-500',
                                            ]"
                                        >
                                            {{ price.is_active ? 'Active' : 'Off' }}
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- Right: enrollments -->
                <div
                    :class="[
                        'self-start overflow-hidden rounded-xl',
                        isDark ? 'border border-gray-700 bg-gray-800' : 'border border-gray-200 bg-white shadow-sm',
                    ]"
                >
                    <div class="px-5 py-4">
                        <h2 :class="['text-sm font-semibold', isDark ? 'text-white' : 'text-gray-900']">Recent Enrollments</h2>
                    </div>
                    <div v-if="!product.enrollments.length" :class="['px-5 pb-5 text-sm', isDark ? 'text-gray-500' : 'text-gray-400']">
                        No enrollments yet.
                    </div>
                    <ul v-else class="divide-y" :class="isDark ? 'divide-gray-700' : 'divide-gray-100'">
                        <li v-for="enrollment in product.enrollments" :key="enrollment.id" class="px-5 py-3">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p :class="['truncate text-sm font-medium', isDark ? 'text-gray-200' : 'text-gray-800']">
                                        {{ enrollment.user?.name }}
                                    </p>
                                    <p :class="['truncate text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">{{ enrollment.user?.email }}</p>
                                </div>
                                <span
                                    :class="[
                                        'shrink-0 rounded-full px-2 py-0.5 text-xs font-medium capitalize',
                                        enrollmentStatusCls(enrollment.status),
                                    ]"
                                >
                                    {{ enrollment.status }}
                                </span>
                            </div>
                            <p :class="['mt-1 text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">{{ formatDate(enrollment.purchased_at) }}</p>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
