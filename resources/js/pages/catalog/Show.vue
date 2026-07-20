<template>
    <div class="min-h-screen bg-gray-50 transition-colors duration-300 dark:bg-gray-950">
        <Head>
            <title>{{ product.name }} -- zziippee</title>
            <meta name="description" :content="product.short_description || `Certification prep: ${product.name}`" />
        </Head>

        <!-- Hero -->
        <section class="relative overflow-hidden border-b border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div
                class="pointer-events-none absolute inset-0 bg-gradient-to-br from-indigo-50 to-purple-50 dark:from-indigo-950/30 dark:to-purple-950/20"
            ></div>
            <div class="relative mx-auto max-w-7xl px-4 py-12 sm:px-6 lg:px-8">
                <!-- Back link -->
                <Link
                    :href="route('catalog.index')"
                    class="group mb-8 inline-flex items-center gap-1.5 text-sm text-gray-500 transition-colors hover:text-indigo-600 dark:text-gray-400 dark:hover:text-indigo-400"
                >
                    <svg class="h-4 w-4 transition-transform group-hover:-translate-x-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                    </svg>
                    All certifications
                </Link>

                <div class="flex flex-col gap-6 sm:flex-row sm:items-start">
                    <!-- Course icon -->
                    <div
                        class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-purple-600 shadow-lg shadow-indigo-500/20"
                    >
                        <span class="text-sm font-extrabold tracking-wide text-white">{{ product.course?.code }}</span>
                    </div>

                    <div class="min-w-0 flex-1">
                        <div class="mb-2 flex-wrap items-center gap-2">
                            <span class="text-sm font-semibold text-indigo-600 dark:text-indigo-400">
                                {{ product.course?.vendor?.name }}
                            </span>
                            <span
                                v-if="product.status === 'coming_soon'"
                                class="rounded-full border border-amber-200 bg-amber-100 px-2.5 py-0.5 text-xs font-bold text-amber-700 dark:border-amber-800 dark:bg-amber-900/40 dark:text-amber-400"
                            >
                                Coming Soon
                            </span>
                            <span
                                v-else-if="product.status === 'closed'"
                                class="rounded-full border border-red-200 bg-red-100 px-2.5 py-0.5 text-xs font-bold text-red-600 dark:border-red-900 dark:bg-red-900/30 dark:text-red-400"
                            >
                                Enrollment Closed
                            </span>
                        </div>
                        <h1 class="mb-3 text-2xl leading-tight font-extrabold text-gray-900 sm:text-3xl lg:text-4xl dark:text-white">
                            {{ product.name }}
                        </h1>
                        <p v-if="product.short_description" class="max-w-2xl text-base leading-relaxed text-gray-600 dark:text-gray-400">
                            {{ product.short_description }}
                        </p>
                    </div>
                </div>

                <!-- Stats row -->
                <div
                    v-if="product.course?.exam_duration_minutes"
                    class="mt-8 flex flex-wrap gap-6 border-t border-gray-200/70 pt-8 dark:border-gray-800"
                >
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 dark:bg-blue-900/30">
                            <svg class="h-4 w-4 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ product.course.exam_duration_minutes }} min</div>
                            <div class="text-xs text-gray-400">Exam duration</div>
                        </div>
                    </div>
                    <div v-if="product.active_prices?.length" class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-50 dark:bg-emerald-900/30">
                            <svg class="h-4 w-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                />
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-gray-900 dark:text-white">From {{ currencySymbol }}{{ lowestPrice }}</div>
                            <div class="text-xs text-gray-400">Starting price</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-400">
                        <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-purple-50 dark:bg-purple-900/30">
                            <svg class="h-4 w-4 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"
                                />
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ product.course?.vendor?.name }}</div>
                            <div class="text-xs text-gray-400">Certification body</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Body: two-column layout -->
        <section class="mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                <!-- Left: details -->
                <div class="space-y-8 lg:col-span-2">
                    <!-- Product description (if any) -->
                    <div v-if="product.description" class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                        <h2 class="mb-4 flex items-center gap-2 text-lg font-bold text-gray-900 dark:text-white">
                            <span class="h-5 w-1 rounded-full bg-indigo-500"></span>
                            Overview
                        </h2>
                        <div class="text-sm leading-relaxed whitespace-pre-wrap text-gray-600 dark:text-gray-400">{{ product.description }}</div>
                    </div>

                    <!-- About this certification -->
                    <div
                        v-if="product.course?.description"
                        class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
                    >
                        <h2 class="mb-4 flex items-center gap-2 text-lg font-bold text-gray-900 dark:text-white">
                            <span class="h-5 w-1 rounded-full bg-purple-500"></span>
                            About this certification
                        </h2>
                        <p class="text-sm leading-relaxed whitespace-pre-wrap text-gray-600 dark:text-gray-400">{{ product.course.description }}</p>
                    </div>

                    <!-- Domain overview (dynamic from DB) -->
                    <template v-if="product.course?.domains?.length">
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                            <h2 class="mb-4 flex items-center gap-2 text-lg font-bold text-gray-900 dark:text-white">
                                <span class="h-5 w-1 rounded-full bg-emerald-500"></span>
                                Domain Overview
                            </h2>
                            <div class="space-y-3">
                                <div
                                    v-for="domain in product.course.domains"
                                    :key="domain.id"
                                    class="rounded-xl border border-gray-100 p-4 dark:border-gray-700"
                                >
                                    <div class="mb-2 flex items-center justify-between">
                                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white">{{ domain.name }}</h3>
                                        <span
                                            class="rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-medium text-indigo-600 dark:bg-indigo-950/30 dark:text-indigo-400"
                                            >{{ domain.weight }}%</span
                                        >
                                    </div>
                                    <div class="h-1.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-800">
                                        <div
                                            class="h-full rounded-full bg-gradient-to-r from-indigo-500 to-purple-500"
                                            :style="{ width: `${domain.weight}%` }"
                                        ></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <!-- What's included (built from DB domains, not hardcoded) -->
                    <div class="rounded-2xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
                        <h2 class="mb-5 flex items-center gap-2 text-lg font-bold text-gray-900 dark:text-white">
                            <span class="h-5 w-1 rounded-full bg-emerald-500"></span>
                            What's included
                        </h2>
                        <ul v-if="featureList.length" class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                            <li
                                v-for="feature in featureList"
                                :key="feature.title"
                                class="flex items-start gap-2.5 text-sm text-gray-600 dark:text-gray-400"
                            >
                                <svg class="mt-0.5 h-4 w-4 shrink-0 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7" />
                                </svg>
                                {{ feature.title }}
                            </li>
                        </ul>
                        <p v-else class="text-sm text-gray-400">Content is being prepared.</p>
                    </div>
                </div>

                <!-- Right: sticky pricing + CTA -->
                <div class="lg:col-span-1">
                    <div class="sticky top-28 space-y-4">
                        <!-- Pricing card -->
                        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-sm dark:border-gray-800 dark:bg-gray-900">
                            <div class="h-1 bg-gradient-to-r from-indigo-500 to-purple-500"></div>
                            <div class="p-6">
                                <h2 class="mb-4 text-base font-bold text-gray-900 dark:text-white">Choose your plan</h2>

                                <div v-if="sortedPrices.length" class="space-y-3">
                                    <div
                                        v-for="price in sortedPrices"
                                        :key="price.id"
                                        class="relative rounded-xl border p-4 transition-colors"
                                        :class="
                                            price.plan === 'lifetime'
                                                ? 'border-indigo-300 bg-indigo-50/50 dark:border-indigo-700 dark:bg-indigo-950/30'
                                                : 'border-gray-200 bg-gray-50/50 dark:border-gray-700 dark:bg-gray-800/30'
                                        "
                                    >
                                        <div v-if="price.plan === 'lifetime'" class="absolute -top-2.5 left-4">
                                            <span class="rounded-full bg-indigo-600 px-2 py-0.5 text-xs font-bold text-white">Best value</span>
                                        </div>
                                        <div class="flex items-center justify-between">
                                            <div>
                                                <div class="text-sm font-semibold text-gray-900 capitalize dark:text-white">{{ price.plan }}</div>
                                                <div class="mt-0.5 text-xs text-gray-400">
                                                    <template v-if="price.plan === 'monthly'">Billed monthly</template>
                                                    <template v-else-if="price.plan === 'annual'">Billed annually</template>
                                                    <template v-else>One-time payment</template>
                                                </div>
                                            </div>
                                            <div class="text-right">
                                                <div class="flex items-baseline justify-end gap-1.5">
                                                    <span v-if="price.discount_percent > 0" class="text-xs text-gray-400 line-through"
                                                        >{{ currencySymbol }}{{ price.price }}</span
                                                    >
                                                    <span class="text-xl font-extrabold text-gray-900 dark:text-white"
                                                        >{{ currencySymbol }}{{ price.final_price }}</span
                                                    >
                                                </div>
                                                <div class="mt-0.5 flex items-center justify-end gap-1">
                                                    <span v-if="price.plan === 'monthly'" class="text-xs text-gray-400">/month</span>
                                                    <span
                                                        v-if="price.discount_percent > 0"
                                                        class="rounded-md bg-emerald-100 px-1.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/40 dark:text-emerald-400"
                                                    >
                                                        Save {{ price.discount_percent }}%
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div v-else class="py-3 text-center text-sm text-gray-400">Free access</div>

                                <!-- CTA buttons -->
                                <div class="mt-5 space-y-2.5">
                                    <template v-if="isEnrolled">
                                        <Link
                                            :href="route('learn.product', product.slug)"
                                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 py-3 text-sm font-bold text-white shadow-sm transition-all hover:bg-indigo-700 hover:shadow-md active:scale-[0.99]"
                                        >
                                            Start Learning
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                            </svg>
                                        </Link>
                                        <Link
                                            :href="route('library.index')"
                                            class="flex w-full items-center justify-center rounded-xl border border-gray-200 py-2.5 text-sm font-semibold text-gray-700 transition-colors hover:border-indigo-300 hover:text-indigo-700 dark:border-gray-700 dark:text-gray-300 dark:hover:border-indigo-700 dark:hover:text-indigo-400"
                                        >
                                            Go to Library
                                        </Link>
                                    </template>
                                    <template v-else>
                                        <Link
                                            :href="route('catalog.show', product.slug) + '#pricing'"
                                            class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 py-3 text-sm font-bold text-white shadow-sm transition-all hover:bg-indigo-700 hover:shadow-md active:scale-[0.99]"
                                        >
                                            View & Enroll
                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                        </Link>
                                        <Link
                                            :href="route('library.index')"
                                            class="flex w-full items-center justify-center rounded-xl border border-gray-200 py-2.5 text-sm font-semibold text-gray-700 transition-colors hover:border-indigo-300 hover:text-indigo-700 dark:border-gray-700 dark:text-gray-300 dark:hover:border-indigo-700 dark:hover:text-indigo-400"
                                        >
                                            Go to Library
                                        </Link>
                                    </template>
                                </div>
                            </div>
                        </div>

                        <!-- Back to catalog -->
                        <Link
                            :href="route('catalog.index')"
                            class="flex w-full items-center justify-center gap-2 rounded-xl py-2.5 text-sm font-medium text-gray-500 transition-colors hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
                        >
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { route } from 'ziggy-js';

interface DomainRow {
    id: number;
    name: string;
    weight: number;
}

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
        passing_score?: number | null;
        total_questions?: number | null;
        description?: string | null;
        vendor?: { name?: string };
        domains?: DomainRow[];
    };
    active_prices?: PriceRow[];
}

const props = defineProps<{
    product: ProductDetail;
}>();

defineOptions({ layout: AppLayout });

type RouteProps = { auth?: { user?: { id: number; name?: string; email?: string } | null } | null };

const page = usePage<RouteProps>();
const user = computed(() => page.props.auth?.user);

const isEnrolled = computed(() => user.value !== undefined && user.value !== null);

const planOrder: Record<string, number> = { monthly: 0, annual: 1, lifetime: 2 };

const sortedPrices = computed(() => {
    if (!props.product.active_prices?.length) return [];
    return [...props.product.active_prices].sort((a, b) => (planOrder[a.plan] ?? 9) - (planOrder[b.plan] ?? 9));
});

// Pick currency symbol from the first available price; fall back to $
const currencySymbol = computed(() => {
    if (!sortedPrices.value.length) return '$';
    const code = sortedPrices.value[0].currency_code || 'USD';
    try {
        return (
            new Intl.NumberFormat('en-US', { style: 'currency', currency: code, maximumSignificantDigits: 3 })
                .format(0)
                .replace(/0/g, '')
                .trim()
                .split(/\D/)[0] || '$'
        );
    } catch {
        return '$';
    }
});

const lowestPrice = computed(() => {
    if (!sortedPrices.value.length) return null;
    const prices = sortedPrices.value.map((p) => Number(p.final_price));
    return Math.min(...prices);
});

// Build feature list from DB domains — no hardcoded static list
type FeatureItem = { title: string };

const featureList = computed<FeatureItem[]>(() => {
    const domains = props.product.course?.domains ?? [];
    if (domains.length === 0)
        return [
            { title: 'Full course access' },
            { title: 'Practice questions & quizzes' },
            { title: 'Progress tracking' },
            { title: 'Study guides & resources' },
        ];

    const items: FeatureItem[] = [];
    for (const domain of domains) {
        items.push({ title: `Domain breakdown: ${domain.name} (${domain.weight}%)` });
    }
    if (domains.length > 1) {
        items.unshift({ title: 'Full course access' });
    }
    return items;
});
</script>
