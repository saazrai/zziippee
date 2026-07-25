<template>
    <div class="min-h-screen bg-gray-100 transition-colors duration-300 dark:bg-gray-950">
        <Head>
            <title>Certifications — zziippee</title>
            <meta name="description" content="Browse certification prep products. Flexible plans and full course access." />
        </Head>

        <!-- Hero -->
        <section class="px-6 pt-16 pb-8 sm:pt-24">
            <div class="mx-auto max-w-3xl text-center">
                <h1 class="text-4xl font-semibold tracking-tight text-gray-900 sm:text-5xl dark:text-white">Certifications</h1>
                <p class="mx-auto mt-4 max-w-2xl text-lg leading-relaxed text-gray-500 dark:text-gray-400">
                    Choose your certification path. Flexible monthly or lifetime access with everything you need to pass.
                </p>
            </div>
        </section>

        <!-- Product grid -->
        <section class="px-6 pb-24">
            <div class="mx-auto max-w-6xl">
                <div v-if="products.data.length" class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="product in products.data"
                        :key="product.id"
                        class="group flex flex-col overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm transition-all duration-200 hover:border-gray-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:hover:border-gray-600"
                    >
                        <!-- Header -->
                        <div class="p-6 pb-4">
                            <div class="mb-4 flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-900 dark:bg-white">
                                        <span class="text-xs font-bold tracking-wide text-white dark:text-gray-900">{{ product.course?.code }}</span>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium tracking-wide text-gray-400 uppercase dark:text-gray-500">
                                            {{ product.course?.vendor?.name }}
                                        </p>
                                    </div>
                                </div>
                                <span
                                    v-if="product.status === 'coming_soon'"
                                    class="shrink-0 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700 dark:bg-amber-900/30 dark:text-amber-400"
                                    >Soon</span
                                >
                                <span
                                    v-else-if="product.status === 'closed'"
                                    class="shrink-0 rounded-full bg-red-50 px-2.5 py-1 text-xs font-medium text-red-600 dark:bg-red-900/20 dark:text-red-400"
                                    >Closed</span
                                >
                            </div>

                            <h2 class="line-clamp-2 text-base leading-snug font-semibold text-gray-900 dark:text-white">
                                {{ product.name }}
                            </h2>
                            <p v-if="product.short_description" class="mt-1.5 line-clamp-2 text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                                {{ product.short_description }}
                            </p>
                        </div>

                        <!-- Pricing -->
                        <div class="flex-1 border-t border-gray-100 px-6 py-4 dark:border-gray-700">
                            <div v-if="product.active_prices && product.active_prices.length" class="space-y-2">
                                <div
                                    v-for="price in sortedPrices(product.active_prices)"
                                    :key="price.id"
                                    class="flex items-center justify-between text-sm"
                                >
                                    <span class="text-gray-500 capitalize dark:text-gray-400">{{ price.plan }}</span>
                                    <div class="flex items-center gap-2">
                                        <span v-if="price.discount_percent > 0" class="text-xs text-gray-400 line-through dark:text-gray-500">
                                            ${{ price.price }}
                                        </span>
                                        <span class="font-semibold text-gray-900 dark:text-white">
                                            ${{ price.final_price }}
                                            <span v-if="price.plan === 'monthly'" class="text-xs font-normal text-gray-400 dark:text-gray-500"
                                                >/mo</span
                                            >
                                        </span>
                                        <span
                                            v-if="price.discount_percent > 0"
                                            class="rounded bg-emerald-50 px-1.5 py-0.5 text-xs font-medium text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400"
                                        >
                                            -{{ price.discount_percent }}%
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="text-sm text-gray-400 dark:text-gray-500">Free access</div>

                            <div
                                v-if="product.course?.exam_duration_minutes"
                                class="mt-3 flex items-center gap-1.5 text-xs text-gray-400 dark:text-gray-500"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                                {{ product.course.exam_duration_minutes }} min exam
                            </div>
                        </div>

                        <!-- CTA -->
                        <div class="p-6 pt-4">
                            <Link
                                :href="route('catalog.show', product.slug)"
                                class="flex w-full items-center justify-center gap-2 rounded-full border py-2.5 text-sm font-medium transition-colors duration-200 focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 focus-visible:outline-none dark:focus-visible:ring-offset-gray-900"
                                :class="
                                    product.status === 'available'
                                        ? 'border-brand-600 text-brand-600 hover:bg-brand-600 hover:text-white dark:text-brand-400 dark:hover:text-white'
                                        : 'pointer-events-none cursor-default border-transparent bg-gray-100 text-gray-400 dark:bg-gray-800 dark:text-gray-500'
                                "
                            >
                                <template v-if="product.status === 'available'">
                                    View Certification
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                    </svg>
                                </template>
                                <template v-else-if="product.status === 'coming_soon'">Coming Soon</template>
                                <template v-else>Enrollment Closed</template>
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Empty state -->
                <div v-else class="py-24 text-center">
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-3xl bg-gray-100 dark:bg-gray-800">
                        <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                            />
                        </svg>
                    </div>
                    <h3 class="mb-1 font-semibold text-gray-700 dark:text-gray-300">No certifications available yet</h3>
                    <p class="text-sm text-gray-400 dark:text-gray-500">Check back soon for new courses.</p>
                </div>

                <!-- Pagination -->
                <div v-if="products.last_page > 1" class="mt-12 flex flex-wrap justify-center gap-1.5">
                    <Link
                        v-for="(link, i) in products.links"
                        :key="i"
                        :href="link.url || '#'"
                        :preserve-scroll="true"
                        :class="[
                            'inline-flex h-11 min-w-11 items-center justify-center rounded-lg px-3 text-sm font-medium transition-colors focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 focus-visible:outline-none dark:focus-visible:ring-offset-gray-950',
                            link.active
                                ? 'bg-brand-600 text-white'
                                : link.url
                                  ? 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800'
                                  : 'cursor-not-allowed border border-gray-100 text-gray-300 dark:border-gray-800 dark:text-gray-700',
                        ]"
                        :aria-label="i === 0 ? 'Previous page' : i === products.links.length - 1 ? 'Next page' : `Page ${link.label}`"
                        :aria-current="link.active ? 'page' : undefined"
                    >
                        <svg v-if="i === 0" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        <svg v-else-if="i === products.links.length - 1" class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                        <span v-else>{{ link.label }}</span>
                    </Link>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

interface PriceRow {
    id: number;
    plan: string;
    price: number | string;
    discount_percent: number;
    final_price: number | string;
}

interface ProductRow {
    id: number;
    name: string;
    slug: string;
    short_description?: string | null;
    status?: string;
    course?: {
        code?: string;
        exam_duration_minutes?: number | null;
        vendor?: { name?: string };
    };
    active_prices?: PriceRow[];
}

defineProps<{
    products: {
        data: ProductRow[];
        links: { url: string | null; label: string; active: boolean }[];
        current_page: number;
        last_page: number;
    };
    vendors: { id: number; name: string; code: string; logo_url?: string | null }[];
}>();

defineOptions({ layout: AppLayout });

const sortedPrices = (prices: PriceRow[]) => {
    const order: Record<string, number> = { monthly: 0, annual: 1, lifetime: 2 };
    return [...prices].sort((a, b) => (order[a.plan] ?? 9) - (order[b.plan] ?? 9));
};
</script>
