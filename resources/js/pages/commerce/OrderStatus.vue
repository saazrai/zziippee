<script setup lang="ts">
import MainLayout from '@/layouts/MainLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed } from 'vue';

interface Props {
    order: {
        id: number;
        order_number: string;
        status: string;
        total_amount: string;
        currency_code: string;
        items: {
            product_name: string;
            product?: { slug: string } | null;
        }[];
    };
}

const props = defineProps<Props>();

const item = computed(() => props.order.items[0] ?? null);
const productSlug = computed(() => item.value?.product?.slug ?? null);
const productName = computed(() => item.value?.product_name ?? 'your course');
const currencySymbol = computed(() => (props.order.currency_code === 'INR' ? '₹' : '$'));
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

const formatMoney = (amount: string | number) => Number(amount).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 });

defineOptions({ layout: MainLayout });
</script>

<template>
    <Head :title="pageTitle" />

    <div class="mx-auto max-w-lg py-8">
        <!-- Status icon -->
        <div class="mb-8 flex flex-col items-center text-center">
            <div :class="['mb-4 flex h-16 w-16 items-center justify-center rounded-full', iconWrapperClass]">
                <span :class="['material-symbols-outlined text-3xl', iconClass, '[font-variation-settings:\'FILL\']']">{{ icon }}</span>
            </div>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ heading }}
            </h1>
            <p class="mt-1 max-w-sm text-sm text-gray-500 dark:text-gray-400">
                {{ description }}
            </p>
        </div>

        <!-- Order summary -->
        <div class="mb-6 overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
            <div class="border-b border-gray-100 px-5 py-4 dark:border-gray-700">
                <p class="mb-1 text-xs font-semibold tracking-widest text-gray-500 uppercase dark:text-gray-400">Enrolled in</p>
                <h2 class="font-semibold text-gray-900 dark:text-white">{{ productName }}</h2>
            </div>
            <div class="space-y-2 px-5 py-4">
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
                            isPaid
                                ? 'text-green-600 dark:text-green-400'
                                : isPending
                                  ? 'text-amber-600 dark:text-amber-400'
                                  : isFailed
                                    ? 'text-red-600 dark:text-red-400'
                                    : isRefunded
                                      ? 'text-blue-600 dark:text-blue-400'
                                      : 'text-gray-600 dark:text-gray-300',
                        ]"
                    >
                        <span class="material-symbols-outlined text-sm [font-variation-settings:'FILL']">{{ icon }}</span>
                        {{ status.replaceAll('_', ' ') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- CTAs -->
        <div class="space-y-2">
            <Link
                v-if="isPaid && productSlug"
                :href="route('learn.product', productSlug)"
                class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 py-3 text-sm font-semibold text-white transition-colors hover:bg-indigo-700"
            >
                <span class="material-symbols-outlined text-base">play_circle</span>
                Start Learning
            </Link>
            <Link
                v-if="isPending"
                :href="route('order.status', { order: props.order.order_number })"
                class="flex w-full items-center justify-center rounded-xl bg-amber-500 py-3 text-sm font-semibold text-white transition-colors hover:bg-amber-600"
            >
                Refresh Status
            </Link>
            <Link
                :href="route('certifications.index')"
                :class="[
                    'flex w-full items-center justify-center rounded-xl py-3 text-sm font-semibold transition-colors',
                    isPaid && productSlug
                        ? 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'
                        : 'bg-indigo-600 text-white hover:bg-indigo-700',
                ]"
            >
                {{ isPaid ? 'Browse Certifications' : 'Back to Certifications' }}
            </Link>
        </div>

        <p class="mt-6 text-center text-xs text-gray-400 dark:text-gray-500">
            <template v-if="isPaid">A confirmation and receipt have been sent to your email.</template>
            <template v-else-if="isPending">Your payment provider may still be finalizing this transaction.</template>
            <template v-else>
                Need help?
                <a href="mailto:support@zziippee.com" class="underline hover:text-gray-600 dark:hover:text-gray-300">Contact support</a>
            </template>
        </p>
    </div>
</template>
