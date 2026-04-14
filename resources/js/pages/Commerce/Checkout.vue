<script setup lang="ts">
import { ref, computed, onMounted } from 'vue';
import { Head, Link, router, usePage } from '@inertiajs/vue3';
import MainLayout from '@/layouts/MainLayout.vue';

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
const selectedPrice = computed(() =>
    props.allPrices.find(p => p.id === selectedPriceId.value) ?? props.allPrices[0] ?? null
);
const hasMultiplePlans = computed(() => props.allPrices.length > 1);

const total = computed(() => selectedPrice.value?.final_price ?? selectedPrice.value?.price ?? 0);
const isFree = computed(() => total.value === 0);
const hasDiscount = computed(() => (selectedPrice.value?.discount_percent ?? 0) > 0);
const currencySymbol = computed(() => selectedPrice.value?.currency_code === 'INR' ? '₹' : '$');

const planLabel = (plan: string) =>
    ({ monthly: 'Monthly', annual: 'Annual', lifetime: 'Lifetime' }[plan] ?? plan.charAt(0).toUpperCase() + plan.slice(1));

const planSubLabel = (plan: string) =>
    ({ monthly: '/mo', annual: '/yr', lifetime: 'one-time' }[plan] ?? '');

const annualSavingsPct = computed(() => {
    const monthly = props.allPrices.find(p => p.plan === 'monthly');
    const annual = props.allPrices.find(p => p.plan === 'annual');
    if (!monthly || !annual) return null;
    const pct = Math.round(((monthly.final_price * 12 - annual.final_price) / (monthly.final_price * 12)) * 100);
    return pct > 0 ? pct : null;
});

const formatMoney = (amount: number) =>
    Number(amount).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 });

const enrollFree = async () => {
    loading.value = true;
    error.value = null;

    try {
        const res = await fetch('/api/v1/orders', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content,
            },
            body: JSON.stringify({
                product_ids: props.productIds,
                product_price_ids: [selectedPriceId.value],
                gateway: 'free',
            }),
        });
        const data = await res.json();
        if (data.success) {
            router.visit(route('order.status', { order: data.order.order_number }));
        } else {
            error.value = data.message || 'Enrollment failed.';
        }
    } catch {
        error.value = 'An error occurred. Please try again.';
    } finally {
        loading.value = false;
    }
};

const loadAvailableGateways = async () => {
    try {
        const response = await fetch('/api/v1/payments/gateways', {
            headers: {
                'Accept': 'application/json',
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

const placeOrder = async () => {
    loading.value = true;
    error.value = null;

    try {
        const response = await fetch('/api/v1/orders', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': (document.querySelector('meta[name="csrf-token"]') as HTMLMetaElement)?.content,
            },
            body: JSON.stringify({
                product_ids: props.productIds,
                product_price_ids: [selectedPriceId.value],
                gateway: gateway.value,
            }),
        });

        const data = await response.json();

        if (data.success && data.free) {
            router.visit(route('order.status', { order: data.order.order_number }));
        } else if (data.success) {
            currentOrderNumber.value = data.order?.order_number ?? null;
            gateway.value = data.gateway || gateway.value;
            await openPaymentGateway(data);
        } else {
            error.value = data.message || 'Failed to create order.';
        }
    } catch {
        error.value = 'An error occurred. Please try again.';
    } finally {
        loading.value = false;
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
        const res = await fetch('/api/v1/payments/verify', {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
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

const gatewayOptions = computed(() =>
    allGatewayOptions.filter(opt => enabledGateways.value.includes(opt.id))
);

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
        <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400 mb-3">
            <Link :href="route('certifications.index')" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                Certifications
            </Link>
            <span>/</span>
            <span class="text-gray-700 dark:text-gray-200">Checkout</span>
        </div>
        <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Complete your enrollment</h1>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Left: checkout form -->
        <div class="lg:col-span-7 space-y-5">

            <!-- Account -->
            <section class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 space-y-4">
                <div class="flex items-center gap-2">
                    <span class="material-symbols-outlined text-indigo-500 text-lg">person</span>
                    <h2 class="font-semibold text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Account</h2>
                </div>
                <div class="flex items-center gap-3">
                    <img v-if="user?.avatar" :src="user.avatar" :alt="user.name" class="w-10 h-10 rounded-full object-cover shrink-0" />
                    <div v-else class="w-10 h-10 rounded-full bg-gray-100 dark:bg-gray-700 flex items-center justify-center shrink-0 font-bold text-gray-600 dark:text-gray-300">
                        {{ user?.name?.charAt(0)?.toUpperCase() }}
                    </div>
                    <div>
                        <p class="font-semibold text-sm text-gray-900 dark:text-white">{{ user?.name }}</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400">{{ user?.email }}</p>
                    </div>
                </div>
            </section>

            <!-- Payment method -->
            <template v-if="!isFree && gatewaysLoaded">
                <section v-if="gatewayOptions.length > 0" class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 p-5 space-y-4">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-indigo-500 text-lg">payments</span>
                        <h2 class="font-semibold text-xs uppercase tracking-wide text-gray-500 dark:text-gray-400">Payment Method</h2>
                    </div>
                    <div class="space-y-2">
                        <button
                            v-for="opt in gatewayOptions"
                            :key="opt.id"
                            @click="gateway = opt.id"
                            :class="[
                                'w-full flex items-center justify-between px-4 py-3.5 rounded-xl border-2 transition-colors text-left',
                                gateway === opt.id
                                    ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-500/10'
                                    : 'border-gray-200 dark:border-gray-700 hover:border-gray-300 dark:hover:border-gray-600'
                            ]"
                        >
                            <div class="flex items-center gap-3">
                                <span class="material-symbols-outlined text-indigo-500 text-xl">{{ opt.icon }}</span>
                                <div>
                                    <p class="font-semibold text-sm text-gray-900 dark:text-white">{{ opt.label }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ opt.sub }}</p>
                                </div>
                            </div>
                            <span
                                class="material-symbols-outlined text-indigo-500 text-xl [font-variation-settings:'FILL']"
                                :class="{ '[font-variation-settings:0]': gateway !== opt.id }"
                            >
                                {{ gateway === opt.id ? 'radio_button_checked' : 'radio_button_unchecked' }}
                            </span>
                        </button>
                    </div>
                </section>

                <section v-else class="rounded-2xl border border-amber-200 dark:border-amber-800/50 bg-amber-50 dark:bg-amber-900/20 p-5 flex items-start gap-3">
                    <span class="material-symbols-outlined text-amber-500 text-xl shrink-0 mt-0.5">warning</span>
                    <div class="flex-1 min-w-0">
                        <p class="font-semibold text-sm text-gray-900 dark:text-white">No payment methods available</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">No payment gateways are currently enabled. Please contact support or try again later.</p>
                        <Link
                            :href="route('certifications.index')"
                            class="inline-flex items-center gap-1 mt-3 text-xs font-medium text-indigo-600 dark:text-indigo-400 hover:underline"
                        >
                            <span class="material-symbols-outlined text-sm">arrow_back</span>
                            Back to certifications
                        </Link>
                    </div>
                </section>
            </template>

            <!-- Error -->
            <div v-if="error" class="flex items-start gap-3 p-4 rounded-xl bg-red-50 dark:bg-red-500/10 border border-red-200 dark:border-red-500/20 text-red-600 dark:text-red-400 text-sm">
                <span class="material-symbols-outlined text-base shrink-0 mt-0.5">error</span>
                {{ error }}
            </div>

            <!-- Terms -->
            <p class="text-xs text-gray-500 dark:text-gray-400 leading-relaxed">
                By proceeding you agree to our
                <Link :href="route('terms')" class="underline hover:text-gray-700 dark:hover:text-gray-200">Terms of Service</Link>
                and
                <Link :href="route('privacy.policy')" class="underline hover:text-gray-700 dark:hover:text-gray-200">Privacy Policy</Link>.
                Payments are encrypted and processed securely.
            </p>
        </div>

        <!-- Right: order summary -->
        <div class="lg:col-span-5">
            <div class="rounded-2xl border border-gray-200 dark:border-gray-700 bg-white dark:bg-gray-800 overflow-hidden sticky top-20">
                <div class="relative h-36">
                    <img v-if="item?.image" :src="item.image" :alt="item.name" class="w-full h-full object-cover" />
                    <div v-else class="w-full h-full bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center">
                        <span class="material-symbols-outlined text-white/40 text-5xl">shield_lock</span>
                    </div>
                </div>

                <div class="p-5 space-y-4">
                    <div>
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-500 dark:text-gray-400 mb-1">Enrolling in</p>
                        <h3 class="font-bold text-base text-gray-900 dark:text-white leading-snug">{{ item?.name }}</h3>
                    </div>

                    <!-- Plan selector -->
                    <div v-if="hasMultiplePlans" class="pt-4 border-t border-gray-100 dark:border-gray-700">
                        <p class="text-xs font-semibold uppercase tracking-widest text-gray-500 dark:text-gray-400 mb-3">Select plan</p>
                        <div class="grid gap-1.5" :class="`grid-cols-${allPrices.length}`">
                            <button
                                v-for="price in allPrices"
                                :key="price.id"
                                @click="selectedPriceId = price.id"
                                :class="[
                                    'relative flex flex-col items-center py-2 px-1.5 rounded-lg border text-center transition-all text-xs',
                                    selectedPriceId === price.id
                                        ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-500/15 text-indigo-700 dark:text-white font-bold'
                                        : 'border-gray-200 dark:border-gray-600 text-gray-500 dark:text-gray-400 hover:border-gray-300 dark:hover:border-gray-500'
                                ]"
                            >
                                <span class="font-semibold">{{ planLabel(price.plan) }}</span>
                                <span class="opacity-60 mt-0.5 text-[10px]">
                                    {{ currencySymbol }}{{ formatMoney(price.final_price) }}{{ planSubLabel(price.plan) }}
                                </span>
                                <span
                                    v-if="price.plan === 'annual' && annualSavingsPct"
                                    class="absolute -top-2 left-1/2 -translate-x-1/2 bg-green-500 text-white text-[9px] font-bold px-1.5 py-0.5 rounded-full whitespace-nowrap"
                                >
                                    Save {{ annualSavingsPct }}%
                                </span>
                            </button>
                        </div>
                    </div>

                    <!-- Price breakdown -->
                    <div class="space-y-2 pt-4 border-t border-gray-100 dark:border-gray-700">
                        <div v-if="hasDiscount" class="flex justify-between text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Original price</span>
                            <span class="line-through text-gray-400">{{ currencySymbol }}{{ formatMoney(selectedPrice!.price) }}</span>
                        </div>
                        <div v-if="hasDiscount" class="flex justify-between text-sm">
                            <span class="text-gray-500 dark:text-gray-400">Discount</span>
                            <span class="text-green-600 dark:text-green-400 font-medium">-{{ selectedPrice!.discount_percent }}%</span>
                        </div>
                        <div class="flex justify-between pt-3 border-t border-gray-100 dark:border-gray-700 font-bold">
                            <span class="text-gray-900 dark:text-white">Total</span>
                            <div class="text-right">
                                <span class="text-xl text-indigo-600 dark:text-indigo-400">{{ currencySymbol }}{{ formatMoney(total) }}</span>
                                <span v-if="selectedPrice" class="block text-xs text-gray-500 dark:text-gray-400 font-normal">
                                    {{ planSubLabel(selectedPrice.plan) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- CTA -->
                    <button
                        v-if="isFree"
                        @click="enrollFree"
                        :disabled="loading"
                        class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span v-if="loading" class="material-symbols-outlined text-lg animate-spin">progress_activity</span>
                        {{ loading ? 'Enrolling…' : 'Enroll for Free' }}
                    </button>
                    <button
                        v-else
                        @click="placeOrder"
                        :disabled="loading || processing || gatewayOptions.length === 0"
                        class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm transition-colors flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                    >
                        <span v-if="loading || processing" class="material-symbols-outlined text-lg animate-spin">progress_activity</span>
                        {{ loading || processing ? 'Processing…' : 'Proceed to Payment' }}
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
