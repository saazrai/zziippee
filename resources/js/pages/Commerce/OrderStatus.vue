<script setup lang="ts">
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import MainLayout from '@/layouts/MainLayout.vue';

interface Props {
    order: {
        id: number;
        order_number: string;
        status: string;
        total_amount: string;
        currency_code: string;
        items: {
            product_name: string;
            course_name: string;
            product?: { slug: string } | null;
        }[];
    };
}

const props = defineProps<Props>();

const item = computed(() => props.order.items[0] ?? null);
const productSlug = computed(() => item.value?.product?.slug ?? null);
const productName = computed(() => item.value?.product_name ?? item.value?.course_name ?? 'your course');
const currencySymbol = computed(() => props.order.currency_code === 'INR' ? '₹' : '$');
const status = computed(() => props.order.status);

const isPaid = computed(() => status.value === 'paid');
const isPending = computed(() => status.value === 'pending' || status.value === 'processing');
const isFailed = computed(() => status.value === 'failed' || status.value === 'cancelled');
const isRefunded = computed(() => status.value === 'refunded' || status.value === 'partial_refunded');

const pageTitle = computed(() => {
    if (isPaid.value) return 'Purchase Successful';
    if (isPending.value) return 'Payment Processing';
    if (isFailed.value) return 'Payment Unsuccessful';
    if (isRefunded.value) return 'Order Updated';
    return 'Order Status';
});

const heading = computed(() => {
    if (isPaid.value) return "You're enrolled!";
    if (isPending.value) return 'Payment in progress';
    if (isFailed.value) return 'Payment unsuccessful';
    if (isRefunded.value) return 'Order updated';
    return 'Order status';
});

const description = computed(() => {
    if (isPaid.value) return 'Your payment was confirmed. Start learning whenever you are ready.';
    if (isPending.value) return 'Your payment is still being processed. Refresh shortly to see the latest status.';
    if (isFailed.value) return 'Your payment could not be verified. No successful charge was recorded.';
    if (isRefunded.value) return 'This order has been refunded. Access may be adjusted based on refund amount.';
    return 'We are tracking the latest state of your order.';
});

const icon = computed(() => {
    if (isPaid.value) return 'check_circle';
    if (isPending.value) return 'hourglass_top';
    if (isFailed.value) return 'cancel';
    if (isRefunded.value) return 'replay_circle_filled';
    return 'info';
});

const iconWrapperClass = computed(() => {
    if (isPaid.value) return 'bg-green-100 dark:bg-green-900/30';
    if (isPending.value) return 'bg-amber-100 dark:bg-amber-900/30';
    if (isFailed.value) return 'bg-red-100 dark:bg-red-900/30';
    if (isRefunded.value) return 'bg-blue-100 dark:bg-blue-900/30';
    return 'bg-gray-100 dark:bg-gray-800';
});

const iconClass = computed(() => {
    if (isPaid.value) return 'text-green-600 dark:text-green-400';
    if (isPending.value) return 'text-amber-600 dark:text-amber-400';
    if (isFailed.value) return 'text-red-600 dark:text-red-400';
    if (isRefunded.value) return 'text-blue-600 dark:text-blue-400';
    return 'text-gray-600 dark:text-gray-300';
});

const formatMoney = (amount: string | number) =>
    Number(amount).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 });

defineOptions({ layout: MainLayout });
</script>

<template>
    <Head :title="pageTitle" />

    <div class="max-w-lg mx-auto py-8">
        <!-- Status icon -->
        <div class="flex flex-col items-center text-center mb-8">
            <div :class="[
                'w-16 h-16 rounded-full flex items-center justify-center mb-4',
                iconWrapperClass
            ]">
                <span
                    :class="['material-symbols-outlined text-3xl', iconClass]"
                    style="font-variation-settings:'FILL' 1"
                >{{ icon }}</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ heading }}
            </h1>
            <p class="text-sm text-gray-500 dark:text-gray-400 mt-1 max-w-sm">
                {{ description }}
            </p>
        </div>

        <!-- Order summary -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden mb-6">
            <div class="px-5 py-4 border-b border-gray-100 dark:border-gray-700">
                <p class="text-xs font-semibold uppercase tracking-widest text-gray-500 dark:text-gray-400 mb-1">Enrolled in</p>
                <h2 class="font-semibold text-gray-900 dark:text-white">{{ productName }}</h2>
            </div>
            <div class="px-5 py-4 space-y-2">
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Order number</span>
                    <span class="font-mono text-xs text-gray-700 dark:text-gray-300">{{ props.order.order_number }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Amount paid</span>
                    <span class="font-semibold text-gray-900 dark:text-white">{{ currencySymbol }}{{ formatMoney(props.order.total_amount) }}</span>
                </div>
                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Status</span>
                    <span
                        :class="[
                            'flex items-center gap-1 font-medium',
                            isPaid ? 'text-green-600 dark:text-green-400'
                                : isPending ? 'text-amber-600 dark:text-amber-400'
                                    : isFailed ? 'text-red-600 dark:text-red-400'
                                        : isRefunded ? 'text-blue-600 dark:text-blue-400'
                                            : 'text-gray-600 dark:text-gray-300',
                        ]"
                    >
                        <span class="material-symbols-outlined text-sm" style="font-variation-settings:'FILL' 1">{{ icon }}</span>
                        {{ status.replaceAll('_', ' ') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- CTAs -->
        <div class="space-y-2">
            <Link
                v-if="isPaid && productSlug"
                :href="route('certifications.show', productSlug)"
                class="flex items-center justify-center gap-2 w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm transition-colors"
            >
                <span class="material-symbols-outlined text-base">play_circle</span>
                Start Learning
            </Link>
            <Link
                v-if="isPending"
                :href="route('order.status', { order: props.order.order_number })"
                class="flex items-center justify-center w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm transition-colors"
            >
                Refresh Status
            </Link>
            <Link
                :href="route('certifications.index')"
                :class="[
                    'flex items-center justify-center w-full py-3 rounded-xl font-semibold text-sm transition-colors',
                    isPaid && productSlug
                        ? 'bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-300'
                        : 'bg-indigo-600 hover:bg-indigo-700 text-white'
                ]"
            >
                {{ isPaid ? 'Browse Certifications' : 'Back to Certifications' }}
            </Link>
        </div>

        <p class="text-center text-xs text-gray-400 dark:text-gray-500 mt-6">
            <template v-if="isPaid">A confirmation and receipt have been sent to your email.</template>
            <template v-else-if="isPending">Your payment provider may still be finalizing this transaction.</template>
            <template v-else>
                Need help?
                <a href="mailto:support@zziippee.com" class="underline hover:text-gray-600 dark:hover:text-gray-300">Contact support</a>
            </template>
        </p>
    </div>
</template>
