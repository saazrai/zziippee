<script setup lang="ts">
import MainLayout from '@/layouts/MainLayout.vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import { route } from 'ziggy-js';

interface ProductPrice {
    id: number;
    plan: string;
    duration: number | null;
    currency_code: string;
    price: number;
    discount_percent: number;
    final_price: number;
}

interface CheckoutItem {
    id: number;
    name: string;
    image: string | null;
}

interface Props {
    productIds: number[];
    selectedPriceId: number | null;
    allPrices: ProductPrice[];
    items: CheckoutItem[];
}

const props = defineProps<Props>();
const page = usePage();

const user = computed(() => (page.props as any).auth?.user);

const loading = ref(false);
const processing = ref(false);
const error = ref<string | null>(null);
const gateway = ref('razorpay');
const enabledGateways = ref<string[]>([]);
const gatewaysLoaded = ref(false);
const currentOrderNumber = ref<string | null>(null);

const item = computed(() => props.items[0] ?? null);

// --- Plan selection ---
const selectedPriceId = ref<number | null>(props.selectedPriceId ?? props.allPrices[0]?.id ?? null);
const selectedPrice = computed(() => props.allPrices.find((p) => p.id === selectedPriceId.value) ?? props.allPrices[0] ?? null);
const hasMultiplePlans = computed(() => props.allPrices.length > 1);

const total = computed(() => selectedPrice.value?.final_price ?? selectedPrice.value?.price ?? 0);
const isFree = computed(() => total.value === 0);
const hasDiscount = computed(() => (selectedPrice.value?.discount_percent ?? 0) > 0);
const currencySymbol = computed(() => (selectedPrice.value?.currency_code === 'INR' ? '₹' : '$'));

const planLabel = (plan: string) =>
    ({ monthly: 'Monthly', annual: 'Annual', lifetime: 'Lifetime' })[plan] ?? plan.charAt(0).toUpperCase() + plan.slice(1);

const planSubLabel = (plan: string) => ({ monthly: '/mo', annual: '/yr', lifetime: 'one-time' })[plan] ?? '';

const annualSavingsPct = computed(() => {
    const monthly = props.allPrices.find((p) => p.plan === 'monthly');
    const annual = props.allPrices.find((p) => p.plan === 'annual');
    if (!monthly || !annual) return null;
    const pct = Math.round(((monthly.final_price * 12 - annual.final_price) / (monthly.final_price * 12)) * 100);
    return pct > 0 ? pct : null;
});

const formatMoney = (amount: number) => Number(amount).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 });

// --- Unified enrollment handler ---
const submitEnrollment = async () => {
    loading.value = true;
    error.value = null;

    try {
        const res = await fetch('/api/orders', {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content,
            },
            body: JSON.stringify({
                product_ids: props.productIds,
                product_price_ids: [selectedPriceId.value],
                gateway: isFree.value ? 'free' : gateway.value,
            }),
        });
        const data = await res.json();
        if (data.success && data.free) {
            try {
                router.visit(route('order.status', { order: data.order.order_number }));
            } catch {
                window.location.href = route('order.status', { order: data.order.order_number });
            }
        } else if (data.success) {
            currentOrderNumber.value = data.order?.order_number ?? null;
            gateway.value = data.gateway || gateway.value;
            await openPaymentGateway(data);
        } else {
            error.value = data.message || 'Enrollment failed.';
        }
    } catch (err: any) {
        console.error('[submitEnrollment] unexpected error', err);
        error.value = 'An error occurred. Please try again.';
    } finally {
        loading.value = false;
    }
};

const loadAvailableGateways = async () => {
    try {
        const response = await fetch('/api/payments/gateways', {
            headers: {
                Accept: 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content,
            },
        });
        const data = await response.json();
        enabledGateways.value = data.enabled ?? [];
        gateway.value = data.default ?? enabledGateways.value[0] ?? 'razorpay';
    } catch {
        enabledGateways.value = [];
    } finally {
        gatewaysLoaded.value = true;
    }
};

const openPaymentGateway = async (data: any) => {
    processing.value = true;

    switch (gateway.value) {
        case 'razorpay':
            openRazorpay(data.paymentData);
            break;
        case 'stripe':
            await openStripe(data.paymentData);
            break;
        default:
            error.value = 'Unsupported payment gateway.';
            processing.value = false;
    }
};

const openRazorpay = (data: any) => {
    if (typeof (window as any).Razorpay === 'undefined') {
        error.value = 'Payment gateway not available.';
        processing.value = false;
        return;
    }

    const options = {
        key: data.key,
        amount: data.amount,
        currency: data.currency,
        name: data.name || 'zziippee',
        description: data.description || 'Course Purchase',
        order_id: data.order_id,
        prefill: data.prefill || {},
        theme: { color: '#3525cd' },
        handler: (response: any) => verifyPayment(response),
    };

    const rzp = new (window as any).Razorpay(options);
    rzp.on('payment.failed', (response: any) => {
        error.value = 'Payment failed: ' + response.error.description;
        processing.value = false;
    });
    rzp.open();
};

const openStripe = async (data: any) => {
    if (typeof (window as any).Stripe === 'undefined') {
        error.value = 'Payment gateway not available.';
        processing.value = false;
        return;
    }

    const stripe = (window as any).Stripe(import.meta.env.VITE_STRIPE_KEY);

    try {
        const result = await stripe.confirmCardPayment(data.clientSecret);
        if (result.paymentIntent) {
            await verifyPayment({ paymentIntentId: result.paymentIntent.id });
        } else {
            error.value = result.error?.message || 'Payment failed.';
            processing.value = false;
        }
    } catch (err: any) {
        error.value = 'Payment failed: ' + err.message;
        processing.value = false;
    }
};

const verifyPayment = async (response: any) => {
    processing.value = true;

    const paymentDetails: Record<string, string> = { gateway: gateway.value };

    if (gateway.value === 'razorpay') {
        paymentDetails.gateway_order_id = response.razorpay_order_id;
        paymentDetails.gateway_payment_id = response.razorpay_payment_id;
        paymentDetails.gateway_signature = response.razorpay_signature;
    } else if (gateway.value === 'stripe') {
        paymentDetails.gateway_order_id = response.paymentIntentId;
        paymentDetails.gateway_payment_id = response.paymentIntentId;
        paymentDetails.status = 'succeeded';
    }

    try {
        const res = await fetch('/api/payments/verify', {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content,
            },
            body: JSON.stringify(paymentDetails),
        });

        const data = await res.json();

        if (data.success) {
            router.visit(route('order.status', { order: data.order.order_number }));
        } else {
            if (currentOrderNumber.value) {
                router.visit(route('order.status', { order: currentOrderNumber.value }));
            } else {
                error.value = data.message || 'Payment could not be verified. Please check your orders.';
            }
        }
    } catch {
        error.value = 'An error occurred. Please try again.';
        processing.value = false;
    }
};

const allGatewayOptions = [
    { id: 'razorpay', label: 'Card / UPI / Net Banking', sub: 'Powered by Razorpay', icon: 'credit_card' },
    { id: 'stripe', label: 'International Card', sub: 'Powered by Stripe', icon: 'payment' },
    { id: 'paypal', label: 'PayPal', sub: 'Powered by PayPal', icon: 'account_balance_wallet' },
];

const gatewayOptions = computed(() => allGatewayOptions.filter((opt) => enabledGateways.value.includes(opt.id)));

onMounted(() => {
    if (!isFree.value) loadAvailableGateways();
    else gatewaysLoaded.value = true;
});

defineOptions({ layout: MainLayout });
</script>

<template>
    <Head title="Checkout" />

    <!-- Page header -->
    <div class="mb-6">
        <div class="mb-3 flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
            <Link :href="route('certifications.index')" class="transition-colors hover:text-indigo-600 dark:hover:text-indigo-400">
                Certifications
            </Link>
            <span>/</span>
            <span class="text-gray-700 dark:text-gray-200">Checkout</span>
        </div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Complete your enrollment</h1>
    </div>

    <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
        <!-- Left: checkout form -->
        <div class="space-y-5 lg:col-span-7">
            <!-- Account -->
            <section class="space-y-4 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-lg text-indigo-500">person</span>
                    <h2 class="text-xs font-semibold tracking-wide text-gray-500 uppercase dark:text-gray-400">Account</h2>
                </div>
                <div class="flex items-center gap-3">
                    <img v-if="user?.avatar" :src="user.avatar" :alt="user.name" class="h-10 w-10 shrink-0 rounded-full object-cover" />
                    <div
                        v-else
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-gray-100 font-bold text-gray-600 dark:bg-gray-700 dark:text-gray-300"
                    >
                        {{ user?.name?.charAt(0)?.toUpperCase() }}
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ user?.name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ user?.email }}</p>
                    </div>
                </div>
            </section>

            <!-- Payment method — only shown when total > 0 -->
            <template v-if="!isFree && gatewaysLoaded">
                <section
                    v-if="gatewayOptions.length > 0"
                    class="space-y-4 rounded-2xl border border-gray-200 bg-white p-5 dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-lg text-indigo-500">payments</span>
                        <h2 class="text-xs font-semibold tracking-wide text-gray-500 uppercase dark:text-gray-400">Payment Method</h2>
                    </div>
                    <div class="space-y-2">
                        <button
                            v-for="opt in gatewayOptions"
                            :key="opt.id"
                            @click="gateway = opt.id"
                            :class="[
                                'flex w-full items-center justify-between rounded-xl border-2 px-4 py-3.5 text-left transition-colors',
                                gateway === opt.id
                                    ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-500/10'
                                    : 'border-gray-200 hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600',
                            ]"
                        >
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-xl text-indigo-500">{{ opt.icon }}</span>
                                <div>
                                    <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ opt.label }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ opt.sub }}</p>
                                </div>
                            </div>
                            <span
                                class="material-symbols-outlined text-xl text-indigo-500 [font-variation-settings:'FILL']"
                                :class="{ '[font-variation-settings:0]': gateway !== opt.id }"
                            >
                                {{ gateway === opt.id ? 'radio_button_checked' : 'radio_button_unchecked' }}
                            </span>
                        </button>
                    </div>
                </section>

                <section
                    v-else
                    class="flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-5 dark:border-amber-800/50 dark:bg-amber-900/20"
                >
                    <span class="material-symbols-outlined mt-0.5 shrink-0 text-xl text-amber-500">warning</span>
                    <div class="min-w-0 flex-1">
                        <p class="text-sm font-semibold text-gray-900 dark:text-white">No payment methods available</p>
                        <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                            No payment gateways are currently enabled. Please contact support or try again later.
                        </p>
                        <Link
                            :href="route('certifications.index')"
                            class="mt-3 inline-flex items-center gap-1 text-xs font-medium text-indigo-600 hover:underline dark:text-indigo-400"
                        >
                            <span class="material-symbols-outlined text-sm">arrow_back</span>
                            Back to certifications
                        </Link>
                    </div>
                </section>
            </template>

            <!-- Error -->
            <div
                v-if="error"
                class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-600 dark:border-red-500/20 dark:bg-red-500/10 dark:text-red-400"
            >
                <span class="material-symbols-outlined mt-0.5 shrink-0 text-base">error</span>
                {{ error }}
            </div>

            <!-- Terms -->
            <p class="text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                By proceeding you agree to our
                <Link :href="route('terms')" class="underline hover:text-gray-700 dark:hover:text-gray-200">Terms of Service</Link>
                and
                <Link :href="route('privacy.policy')" class="underline hover:text-gray-700 dark:hover:text-gray-200">Privacy Policy</Link>. Payments
                are encrypted and processed securely.
            </p>
        </div>

        <!-- Right: order summary -->
        <div class="lg:col-span-5">
            <div class="sticky top-20 overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
                <div class="relative h-36">
                    <img v-if="item?.image" :src="item.image" :alt="item.name" class="h-full w-full object-cover" />
                    <div v-else class="flex h-full w-full items-center justify-center bg-gradient-to-br from-indigo-600 to-purple-600">
                        <span class="material-symbols-outlined text-5xl text-white/40">shield_lock</span>
                    </div>
                </div>

                <div class="space-y-4 p-5">
                    <div>
                        <p class="mb-1 text-xs font-semibold tracking-widest text-gray-500 uppercase dark:text-gray-400">Enrolling in</p>
                        <h3 class="text-base leading-snug font-bold text-gray-900 dark:text-white">{{ item?.name }}</h3>
                    </div>

                    <!-- Plan selector -->
                    <div v-if="hasMultiplePlans" class="border-t border-gray-100 pt-4 dark:border-gray-700">
                        <p class="mb-3 text-xs font-semibold tracking-widest text-gray-500 uppercase dark:text-gray-400">Select plan</p>
                        <div
                            class="grid gap-1.5"
                            :class="
                                allPrices.length === 1
                                    ? 'grid-cols-1'
                                    : allPrices.length === 2
                                      ? 'grid-cols-2'
                                      : allPrices.length >= 3
                                        ? 'grid-cols-3'
                                        : 'grid-cols-1'
                            "
                        >
                            <button
                                v-for="price in allPrices"
                                :key="price.id"
                                @click="selectedPriceId = price.id"
                                :class="[
                                    'relative flex flex-col items-center rounded-lg border px-1.5 py-2 text-center text-xs transition-all',
                                    selectedPriceId === price.id
                                        ? 'border-indigo-500 bg-indigo-50 font-bold text-indigo-700 dark:bg-indigo-500/15 dark:text-white'
                                        : 'border-gray-200 text-gray-500 hover:border-gray-300 dark:border-gray-600 dark:text-gray-400 dark:hover:border-gray-500',
                                ]"
                            >
                                <span class="font-semibold">{{ planLabel(price.plan) }}</span>
                                <span class="mt-0.5 text-[10px] opacity-60">
                                    {{ currencySymbol }}{{ formatMoney(price.final_price) }}{{ planSubLabel(price.plan) }}
                                </span>
                                <span
                                    v-if="price.plan === 'annual' && annualSavingsPct"
                                    class="absolute -top-2 left-1/2 -translate-x-1/2 rounded-full bg-green-500 px-1.5 py-0.5 text-[9px] font-bold whitespace-nowrap text-white"
                                >
                                    Save {{ annualSavingsPct }}%
                                </span>
                            </button>
                        </div>
                    </div>

                    <!-- Price breakdown -->
                    <div class="space-y-2 border-t border-gray-100 pt-4 dark:border-gray-700">
                        <div v-if="hasDiscount" class="flex justify-between text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Original price</span>
                            <span class="text-gray-400 line-through">{{ currencySymbol }}{{ formatMoney(selectedPrice!.price) }}</span>
                        </div>
                        <div v-if="hasDiscount" class="flex justify-between text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Discount</span>
                            <span class="font-medium text-green-600 dark:text-green-400">-{{ selectedPrice!.discount_percent }}%</span>
                        </div>
                        <div class="flex justify-between border-t border-gray-100 pt-3 font-bold dark:border-gray-700">
                            <span class="text-gray-900 dark:text-white">Total</span>
                            <div class="text-right">
                                <span class="text-xl text-indigo-600 dark:text-indigo-400">{{
                                    isFree && !hasDiscount ? 'Free' : formatMoney(total)
                                }}</span>
                                <span v-if="selectedPrice" class="block text-xs font-normal text-gray-500 dark:text-gray-400">
                                    {{ planSubLabel(selectedPrice.plan) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Single Enroll CTA -->
                    <button
                        @click="submitEnrollment"
                        :disabled="loading || processing"
                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 py-3 text-sm font-semibold text-white transition-colors hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                    >
                        <span v-if="loading" class="material-symbols-outlined animate-spin text-lg">progress_activity</span>
                        {{ loading ? (isFree ? 'Enrolling\u2026' : 'Processing\u2026') : 'Enroll' }}
                    </button>

                    <!-- Trust row -->
                    <div class="flex items-center justify-center gap-5 pt-1">
                        <div class="flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                            <span class="material-symbols-outlined text-sm text-indigo-500 [font-variation-settings:'FILL']">lock</span>
                            Secure
                        </div>
                        <div class="flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                            <span class="material-symbols-outlined text-sm text-indigo-500 [font-variation-settings:'FILL']">verified_user</span>
                            Encrypted
                        </div>
                        <div class="flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                            <span class="material-symbols-outlined text-sm text-indigo-500 [font-variation-settings:'FILL']">receipt_long</span>
                            Invoice
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
