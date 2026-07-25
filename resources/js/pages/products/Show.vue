<script setup lang="ts">
import StorefrontLayout from '@/layouts/StorefrontLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed, ref } from 'vue';
import { route } from 'ziggy-js';

interface PriceRow {
    id: number;
    plan: string;
    price: number | string;
    discount_percent: number;
    final_price: number | string;
    currency_code?: string;
}

interface ProductDetail {
    id: number;
    name: string;
    slug: string;
    short_description?: string | null;
    description?: string | null;
    status?: string;
    course?: {
        code?: string;
        slug?: string;
        exam_duration_minutes?: number | null;
        description?: string | null;
        vendor?: { name?: string; code?: string };
    };
    active_prices?: PriceRow[];
}

const props = defineProps<{
    product: ProductDetail;
    userEnrollment?: { id: number; status: string; purchased_at: string | null } | null;
}>();

defineOptions({ layout: StorefrontLayout });

const page = usePage();
const isAuthed = computed(() => !!page.props.auth?.user);

const planOrder: Record<string, number> = { monthly: 0, annual: 1, lifetime: 2 };

const prices = computed(() => {
    if (!props.product.active_prices?.length) return [];
    return [...props.product.active_prices].sort((a, b) => (planOrder[a.plan] ?? 9) - (planOrder[b.plan] ?? 9));
});

const selectedPriceId = ref<number | null>(prices.value[0]?.id ?? null);
const selectedPrice = computed(() => prices.value.find((p) => p.id === selectedPriceId.value) ?? prices.value[0] ?? null);

const isEnrolled = computed(() => !!props.userEnrollment?.status);
const isAvailable = computed(() => props.product.status === 'available');
const isFree = computed(() => !prices.value.length || Number(selectedPrice.value?.final_price ?? 0) === 0);

const currencySymbol = computed(() => ((selectedPrice.value?.currency_code ?? '') === 'INR' ? '₹' : '$'));
const hasDiscount = computed(() => Number(selectedPrice.value?.discount_percent ?? 0) > 0);

const lowestPrice = computed(() => {
    if (!prices.value.length) return null;
    return Math.min(...prices.value.map((p) => Number(p.final_price)));
});

const planLabel = (plan: string) => ({ monthly: 'Monthly', annual: 'Annual', lifetime: 'Lifetime' })[plan] ?? plan;

const planSubLabel = (plan: string) => ({ monthly: '/mo', annual: '/yr', lifetime: 'one-time' })[plan] ?? '';

const annualSavingsPct = computed(() => {
    const monthly = prices.value.find((p) => p.plan === 'monthly');
    const annual = prices.value.find((p) => p.plan === 'annual');
    if (!monthly || !annual) return null;
    const pct = Math.round(((Number(monthly.final_price) * 12 - Number(annual.final_price)) / (Number(monthly.final_price) * 12)) * 100);
    return pct > 0 ? pct : null;
});

const formatMoney = (amount?: number | string | null) => {
    if (amount == null) return '0';
    return Number(amount).toLocaleString(undefined, {
        minimumFractionDigits: 0,
        maximumFractionDigits: 2,
    });
};

// Checkout URL for paid plans
const checkoutUrl = computed(() => {
    const base = route('checkout.product', props.product.slug);
    return selectedPriceId.value ? `${base}?price_id=${selectedPriceId.value}` : base;
});
</script>

<template>
    <Head :title="`${product.name} — zziippee`" />

    <div :class="isAuthed ? '' : 'min-h-screen bg-gray-100 dark:bg-gray-950'">
        <div :class="isAuthed ? '' : 'mx-auto w-full max-w-7xl px-4 py-6 sm:px-6 lg:px-8'">
            <!-- Breadcrumb -->
            <div class="mb-5 flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                <Link :href="route('catalog.index')" class="transition-colors hover:text-brand-600 dark:hover:text-brand-400">Catalog</Link>
                <svg class="h-3 w-3 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
                <span class="max-w-xs truncate text-gray-700 dark:text-gray-200">{{ product.name }}</span>
            </div>

            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-12">
                <!-- Left: Course details -->
                <div class="space-y-5 lg:col-span-8">
                    <!-- Header card -->
                    <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <div class="flex items-start gap-4">
                            <div
                                class="flex h-14 w-14 shrink-0 items-center justify-center rounded-3xl bg-gradient-to-br from-brand-500 to-purple-600 shadow-md"
                            >
                                <span class="text-sm font-bold tracking-wide text-white">{{ product.course?.code }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="mb-1 flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-semibold tracking-wide text-brand-600 uppercase dark:text-brand-400">
                                        {{ product.course?.vendor?.name }}
                                    </span>
                                    <span
                                        v-if="product.status === 'coming_soon'"
                                        class="rounded-full border border-amber-100 bg-amber-50 px-2 py-0.5 text-xs font-bold text-amber-700 dark:border-amber-800 dark:bg-amber-900/30 dark:text-amber-400"
                                        >Coming Soon</span
                                    >
                                    <span
                                        v-else-if="product.status === 'closed'"
                                        class="rounded-full border border-red-100 bg-red-50 px-2 py-0.5 text-xs font-bold text-red-600 dark:border-red-900 dark:bg-red-900/20 dark:text-red-400"
                                        >Enrollment Closed</span
                                    >
                                </div>
                                <h1 class="text-xl leading-snug font-bold text-gray-900 dark:text-white">{{ product.name }}</h1>
                                <p v-if="product.short_description" class="mt-1.5 text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                                    {{ product.short_description }}
                                </p>
                            </div>
                        </div>

                        <div
                            class="mt-4 flex flex-wrap items-center gap-4 border-t border-gray-100 pt-4 text-sm text-gray-500 dark:border-gray-700 dark:text-gray-400"
                        >
                            <span v-if="product.course?.exam_duration_minutes" class="flex items-center gap-1.5">
                                <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                                {{ product.course.exam_duration_minutes }}-minute exam
                            </span>
                            <span v-if="lowestPrice !== null && lowestPrice > 0" class="flex items-center gap-1.5">
                                <svg class="h-4 w-4 shrink-0 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                                From {{ currencySymbol }}{{ formatMoney(lowestPrice) }}
                            </span>
                            <span v-if="isFree" class="flex items-center gap-1.5 font-medium text-emerald-600 dark:text-emerald-400">
                                <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                                Free access
                            </span>
                        </div>
                    </div>

                    <!-- About -->
                    <div
                        v-if="product.course?.description || product.description"
                        class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800"
                    >
                        <h2 class="mb-3 text-base font-semibold text-gray-900 dark:text-white">About this Certification</h2>
                        <p class="text-sm leading-relaxed whitespace-pre-wrap text-gray-500 dark:text-gray-400">
                            {{ product.course?.description || product.description }}
                        </p>
                    </div>

                    <!-- What's included -->
                    <div class="rounded-3xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                        <h2 class="mb-4 text-base font-semibold text-gray-900 dark:text-white">What's Included</h2>
                        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <div
                                v-for="feature in [
                                    'Full course access',
                                    'Practice questions & quizzes',
                                    'Domain-by-domain breakdowns',
                                    'Progress tracking',
                                    'Study guides & resources',
                                    'Exam-day readiness tips',
                                ]"
                                :key="feature"
                                class="flex items-center gap-2.5 text-sm text-gray-600 dark:text-gray-300"
                            >
                                <div class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full bg-brand-50 dark:bg-brand-500/15">
                                    <svg class="h-3 w-3 text-brand-600 dark:text-brand-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            fill-rule="evenodd"
                                            d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                </div>
                                {{ feature }}
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right: Sticky pricing sidebar -->
                <div class="lg:col-span-4">
                    <div class="sticky top-20">
                        <!-- Enrolled state -->
                        <div
                            v-if="isEnrolled"
                            class="overflow-hidden rounded-3xl border border-green-200 bg-white dark:border-green-800 dark:bg-gray-800"
                        >
                            <div class="bg-gradient-to-r from-green-500 to-emerald-500 p-5 text-white">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-white/20">
                                        <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                fill-rule="evenodd"
                                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                clip-rule="evenodd"
                                            />
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="font-bold">Start Learning</p>
                                        <p class="mt-0.5 text-xs text-white/80">Access all course materials</p>
                                    </div>
                                </div>
                            </div>
                            <div class="p-5">
                                <Link
                                    :href="route('library.index')"
                                    class="block w-full rounded-xl bg-brand-600 py-3 text-center text-sm font-semibold text-white transition-colors hover:bg-brand-700"
                                    >Go to Library</Link
                                >
                            </div>
                        </div>

                        <!-- Pricing card -->
                        <div
                            v-else
                            class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800"
                        >
                            <!-- Plan selector -->
                            <div v-if="prices.length > 1" class="border-b border-gray-100 p-4 dark:border-gray-700">
                                <p class="mb-2.5 text-xs font-semibold tracking-wide text-gray-500 uppercase dark:text-gray-400">Choose a plan</p>
                                <div
                                    class="grid gap-2"
                                    :class="
                                        prices.length === 1
                                            ? 'grid-cols-1'
                                            : prices.length === 2
                                              ? 'grid-cols-2'
                                              : prices.length >= 3
                                                ? 'grid-cols-3'
                                                : 'grid-cols-1'
                                    "
                                >
                                    <button
                                        v-for="price in prices"
                                        :key="price.id"
                                        @click="selectedPriceId = price.id"
                                        :class="[
                                            'relative flex flex-col items-center rounded-xl border px-2 py-2.5 text-center text-xs font-medium transition-all',
                                            selectedPriceId === price.id
                                                ? 'border-brand-500 bg-brand-50 text-brand-700 dark:bg-brand-500/15 dark:text-brand-300'
                                                : 'border-gray-200 text-gray-500 hover:border-gray-300 dark:border-gray-600 dark:text-gray-400 dark:hover:border-gray-500',
                                        ]"
                                    >
                                        <span>{{ planLabel(price.plan) }}</span>
                                        <span class="mt-0.5 text-[10px] opacity-60">{{ planSubLabel(price.plan) }}</span>
                                        <span
                                            v-if="price.plan === 'annual' && annualSavingsPct"
                                            class="absolute -top-2 left-1/2 -translate-x-1/2 rounded-full bg-green-500 px-1.5 py-0.5 text-[9px] font-bold whitespace-nowrap text-white"
                                        >
                                            Save {{ annualSavingsPct }}%
                                        </span>
                                    </button>
                                </div>
                            </div>

                            <div class="space-y-4 p-5">
                                <!-- Price display -->
                                <div v-if="selectedPrice && !isFree">
                                    <div class="flex items-baseline gap-2">
                                        <span class="text-3xl font-bold text-gray-900 dark:text-white">
                                            {{ currencySymbol }}{{ formatMoney(selectedPrice.final_price) }}
                                        </span>
                                        <span v-if="hasDiscount" class="text-sm text-gray-400 line-through">
                                            {{ currencySymbol }}{{ formatMoney(selectedPrice.price) }}
                                        </span>
                                        <span class="text-sm text-gray-400">{{ planSubLabel(selectedPrice.plan) }}</span>
                                    </div>
                                    <div v-if="hasDiscount" class="mt-1.5">
                                        <span
                                            class="inline-flex items-center rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400"
                                        >
                                            {{ selectedPrice.discount_percent }}% off
                                        </span>
                                    </div>
                                </div>
                                <div v-else>
                                    <span class="text-2xl font-bold text-emerald-600 dark:text-emerald-400">Free</span>
                                </div>

                                <!-- CTAs -->
                                <template v-if="isAvailable">
                                    <!-- All plans route through checkout (free and paid) -->
                                    <Link
                                        :href="checkoutUrl"
                                        class="flex w-full items-center justify-center gap-2 rounded-xl bg-brand-600 py-3 text-sm font-semibold text-white shadow-sm transition-colors hover:bg-brand-700"
                                    >
                                        {{ isFree ? 'Continue to Checkout' : 'Proceed to Checkout' }}
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </Link>
                                </template>
                                <div
                                    v-else-if="product.status === 'coming_soon'"
                                    class="w-full rounded-xl border border-amber-200 bg-amber-50 py-3 text-center text-sm font-semibold text-amber-700 dark:border-amber-800 dark:bg-amber-900/20 dark:text-amber-400"
                                >
                                    Coming Soon
                                </div>
                                <div
                                    v-else
                                    class="w-full rounded-xl bg-gray-100 py-3 text-center text-sm font-semibold text-gray-400 dark:bg-gray-700/60 dark:text-gray-500"
                                >
                                    Enrollment Closed
                                </div>

                                <!-- Trust items -->
                                <div class="space-y-2 border-t border-gray-100 pt-1 dark:border-gray-700">
                                    <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                        <svg class="h-3.5 w-3.5 shrink-0 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Full course access
                                    </div>
                                    <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                        <svg class="h-3.5 w-3.5 shrink-0 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Practice questions & mock exams
                                    </div>
                                    <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                        <svg class="h-3.5 w-3.5 shrink-0 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        <span v-if="selectedPrice?.plan === 'lifetime'">Lifetime access</span>
                                        <span v-else>Cancel anytime</span>
                                    </div>
                                    <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                        <svg class="h-3.5 w-3.5 shrink-0 text-brand-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Access on all devices
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>
