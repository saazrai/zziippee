<template>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-950 transition-colors duration-300">
        <Head>
            <title>{{ product.name }} — zziippee</title>
            <meta
                name="description"
                :content="product.short_description || `Certification prep: ${product.name}`"
            />
        </Head>

        <!-- Hero -->
        <section class="relative overflow-hidden bg-white dark:bg-gray-900 border-b border-gray-200 dark:border-gray-800">
            <div class="absolute inset-0 bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-950/30 dark:to-purple-950/20 pointer-events-none"></div>
            <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <!-- Back link -->
                <Link
                    :href="route('catalog.index')"
                    class="inline-flex items-center gap-1.5 text-sm text-gray-500 dark:text-gray-400 hover:text-indigo-600 dark:hover:text-indigo-400 mb-8 transition-colors group"
                >
                    <svg class="w-4 h-4 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    All certifications
                </Link>

                <div class="flex flex-col sm:flex-row sm:items-start gap-6">
                    <!-- Course icon -->
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shrink-0 shadow-lg shadow-indigo-500/20">
                        <span class="text-white font-extrabold text-sm tracking-wide">{{ product.course?.code }}</span>
                    </div>

                    <div class="flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2 mb-2">
                            <span class="text-sm font-semibold text-indigo-600 dark:text-indigo-400">
                                {{ product.course?.vendor?.name }}
                            </span>
                            <span v-if="product.status === 'coming_soon'" class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-amber-100 text-amber-700 dark:bg-amber-900/40 dark:text-amber-400 border border-amber-200 dark:border-amber-800">
                                Coming Soon
                            </span>
                            <span v-else-if="product.status === 'closed'" class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-red-100 text-red-600 dark:bg-red-900/30 dark:text-red-400 border border-red-200 dark:border-red-900">
                                Enrollment Closed
                            </span>
                        </div>
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-extrabold text-gray-900 dark:text-white leading-tight mb-3">
                            {{ product.name }}
                        </h1>
                        <p v-if="product.short_description" class="text-base text-gray-600 dark:text-gray-400 max-w-2xl leading-relaxed">
                            {{ product.short_description }}
                        </p>
                    </div>
                </div>

                <!-- Stats row -->
                <div v-if="product.course?.exam_duration_minutes" class="flex flex-wrap gap-6 mt-8 pt-8 border-t border-gray-200/70 dark:border-gray-800">
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <div class="w-8 h-8 rounded-lg bg-blue-50 dark:bg-blue-900/30 flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900 dark:text-white text-sm">{{ product.course.exam_duration_minutes }} min</div>
                            <div class="text-xs text-gray-400">Exam duration</div>
                        </div>
                    </div>
                    <div v-if="product.active_prices?.length" class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <div class="w-8 h-8 rounded-lg bg-emerald-50 dark:bg-emerald-900/30 flex items-center justify-center">
                            <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900 dark:text-white text-sm">From ${{ lowestPrice }}</div>
                            <div class="text-xs text-gray-400">Starting price</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <div class="w-8 h-8 rounded-lg bg-purple-50 dark:bg-purple-900/30 flex items-center justify-center">
                            <svg class="w-4 h-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z" />
                            </svg>
                        </div>
                        <div>
                            <div class="font-semibold text-gray-900 dark:text-white text-sm">{{ product.course?.vendor?.name }}</div>
                            <div class="text-xs text-gray-400">Certification body</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Body: two-column layout -->
        <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                <!-- Left: details -->
                <div class="lg:col-span-2 space-y-8">

                    <!-- Product description -->
                    <div v-if="product.description" class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6">
                        <h2 class="text-gray-900 dark:text-white font-bold text-lg mb-4 flex items-center gap-2">
                            <span class="w-1 h-5 rounded-full bg-indigo-500"></span>
                            Overview
                        </h2>
                        <div class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed whitespace-pre-wrap">{{ product.description }}</div>
                    </div>

                    <!-- About this certification -->
                    <div v-if="product.course?.description" class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6">
                        <h2 class="text-gray-900 dark:text-white font-bold text-lg mb-4 flex items-center gap-2">
                            <span class="w-1 h-5 rounded-full bg-purple-500"></span>
                            About this certification
                        </h2>
                        <p class="text-gray-600 dark:text-gray-400 text-sm leading-relaxed whitespace-pre-wrap">{{ product.course.description }}</p>
                    </div>

                    <!-- What's included -->
                    <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 p-6">
                        <h2 class="text-gray-900 dark:text-white font-bold text-lg mb-5 flex items-center gap-2">
                            <span class="w-1 h-5 rounded-full bg-emerald-500"></span>
                            What's included
                        </h2>
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <li v-for="feature in features" :key="feature" class="flex items-start gap-2.5 text-sm text-gray-600 dark:text-gray-400">
                                <svg class="w-4 h-4 text-emerald-500 mt-0.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                                {{ feature }}
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Right: sticky pricing + CTA -->
                <div class="lg:col-span-1">
                    <div class="sticky top-28 space-y-4">

                        <!-- Pricing card -->
                        <div class="bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 overflow-hidden shadow-sm">
                            <div class="h-1 bg-gradient-to-r from-indigo-500 to-purple-500"></div>
                            <div class="p-6">
                                <h2 class="text-gray-900 dark:text-white font-bold text-base mb-4">Choose your plan</h2>

                                <div v-if="sortedPrices.length" class="space-y-3">
                                    <div
                                        v-for="price in sortedPrices"
                                        :key="price.id"
                                        class="relative rounded-xl border p-4 transition-colors"
                                        :class="price.plan === 'lifetime'
                                            ? 'border-indigo-300 dark:border-indigo-700 bg-indigo-50/50 dark:bg-indigo-950/30'
                                            : 'border-gray-200 dark:border-gray-700 bg-gray-50/50 dark:bg-gray-800/30'"
                                    >
                                        <div v-if="price.plan === 'lifetime'" class="absolute -top-2.5 left-4">
                                            <span class="px-2 py-0.5 rounded-full text-xs font-bold bg-indigo-600 text-white">Best value</span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-sm font-semibold text-gray-900 dark:text-white capitalize">{{ price.plan }}</div>
                                                <div class="text-xs text-gray-400 mt-0.5">
                                                    <template v-if="price.plan === 'monthly'">Billed monthly</template>
                                                    <template v-else-if="price.plan === 'annual'">Billed annually</template>
                                                    <template v-else>One-time payment</template>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <div class="flex items-baseline gap-1.5 justify-end">
                                                    <span v-if="price.discount_percent > 0" class="text-xs text-gray-400 line-through">${{ price.price }}</span>
                                                    <span class="text-xl font-extrabold text-gray-900 dark:text-white">${{ price.final_price }}</span>
                                                </div>
                                                <div class="flex items-center justify-end gap-1 mt-0.5">
                                                    <span v-if="price.plan === 'monthly'" class="text-xs text-gray-400">/month</span>
                                                    <span v-if="price.discount_percent > 0" class="px-1.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-100 dark:bg-emerald-900/40 text-emerald-700 dark:text-emerald-400">
                                                        Save {{ price.discount_percent }}%
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div v-else class="py-3 text-center text-gray-400 text-sm">Free access</div>

                                <!-- CTA buttons -->
                                <div class="mt-5 space-y-2.5">
                                    <Link
                                        v-if="user && product.status === 'available'"
                                        :href="route('library.index')"
                                        class="flex items-center justify-center gap-2 w-full py-3 rounded-xl font-bold text-sm bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm hover:shadow-md active:scale-[0.99] transition-all"
                                    >
                                        Go to library
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </Link>
                                    <Link
                                        v-else-if="!user && product.status === 'available'"
                                        :href="route('login')"
                                        class="flex items-center justify-center gap-2 w-full py-3 rounded-xl font-bold text-sm bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm hover:shadow-md active:scale-[0.99] transition-all"
                                    >
                                        Sign in to enroll
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                        </svg>
                                    </Link>
                                    <div
                                        v-else
                                        class="flex items-center justify-center gap-2 w-full py-3 rounded-xl font-bold text-sm bg-gray-100 dark:bg-gray-800 text-gray-400 dark:text-gray-600 cursor-not-allowed"
                                    >
                                        {{ product.status === 'coming_soon' ? 'Coming Soon' : 'Enrollment Closed' }}
                                    </div>
                                    <Link
                                        v-if="!user && product.status === 'available'"
                                        :href="route('register')"
                                        class="flex items-center justify-center w-full py-2.5 rounded-xl font-semibold text-sm border border-gray-200 dark:border-gray-700 text-gray-700 dark:text-gray-300 hover:border-indigo-300 dark:hover:border-indigo-700 hover:text-indigo-700 dark:hover:text-indigo-400 transition-colors"
                                    >
                                        Create free account
                                    </Link>
                                </div>
                            </div>
                        </div>

                        <!-- Back to catalog -->
                        <Link
                            :href="route('catalog.index')"
                            class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition-colors"
                        >
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h7" />
                            </svg>
                            Browse all certifications
                        </Link>
                    </div>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup lang="ts">
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';

interface PriceRow {
    id: number;
    plan: string;
    price: number | string;
    discount_percent: number;
    final_price: number | string;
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
        vendor?: { name?: string };
    };
    active_prices?: PriceRow[];
}

const props = defineProps<{
    product: ProductDetail;
}>();

defineOptions({ layout: AppLayout });

const page = usePage();
const user = computed(() => page.props.auth?.user);

const planOrder: Record<string, number> = { monthly: 0, annual: 1, lifetime: 2 };

const sortedPrices = computed(() => {
    if (!props.product.active_prices?.length) return [];
    return [...props.product.active_prices].sort((a, b) => (planOrder[a.plan] ?? 9) - (planOrder[b.plan] ?? 9));
});

const lowestPrice = computed(() => {
    if (!sortedPrices.value.length) return null;
    const prices = sortedPrices.value.map((p) => Number(p.final_price));
    return Math.min(...prices);
});

const features = [
    'Full course access',
    'Practice questions & quizzes',
    'Domain-by-domain breakdowns',
    'Progress tracking',
    'Study guides & resources',
    'Exam-day readiness tips',
];
</script>
