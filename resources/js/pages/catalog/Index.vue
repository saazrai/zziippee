<template>
    <div class="min-h-screen bg-gray-50 transition-colors duration-300 dark:bg-gray-950">
        <Head>
            <title>Certifications — zziippee</title>
            <meta name="description" content="Browse certification prep products. Flexible plans and full course access." />
        </Head>

        <!-- Hero -->
        <section class="px-4 pt-10 pb-6 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl text-center">
                <div
                    class="mb-5 inline-flex items-center gap-2 rounded-full border border-indigo-100 bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700 dark:border-indigo-800 dark:bg-indigo-900/30 dark:text-indigo-300"
                >
                    <span class="h-1.5 w-1.5 animate-pulse rounded-full bg-indigo-500"></span>
                    {{ products.total ?? products.data.length }} certifications available
                </div>
                <h1 class="mb-4 text-4xl font-extrabold tracking-tight text-gray-900 md:text-5xl dark:text-white">Certification Prep Catalog</h1>
                <p class="mx-auto max-w-2xl text-lg leading-relaxed text-gray-500 dark:text-gray-400">
                    Choose your certification path. Flexible monthly or lifetime access with everything you need to pass.
                </p>
            </div>
        </section>

        <!-- Vendor filter pills -->
        <section v-if="vendors.length" class="px-4 pb-6 sm:px-6 lg:px-8">
            <div class="mx-auto flex max-w-7xl flex-wrap justify-center gap-2">
                <button
                    @click="selectedVendorId = null"
                    :class="[
                        'rounded-full border px-4 py-1.5 text-sm font-medium transition-all',
                        selectedVendorId === null
                            ? 'border-indigo-600 bg-indigo-600 text-white shadow-sm'
                            : 'border-gray-200 bg-white text-gray-600 hover:border-indigo-400 hover:text-indigo-700 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-400 dark:hover:border-indigo-600 dark:hover:text-indigo-400',
                    ]"
                >
                    All
                </button>
                <button
                    v-for="vendor in vendors"
                    :key="vendor.id"
                    @click="selectedVendorId = vendor.id"
                    :class="[
                        'rounded-full border px-4 py-1.5 text-sm font-medium transition-all',
                        selectedVendorId === vendor.id
                            ? 'border-indigo-600 bg-indigo-600 text-white shadow-sm'
                            : 'border-gray-200 bg-white text-gray-600 hover:border-indigo-400 hover:text-indigo-700 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-400 dark:hover:border-indigo-600 dark:hover:text-indigo-400',
                    ]"
                >
                    {{ vendor.name }}
                </button>
            </div>
        </section>

        <!-- Product grid -->
        <section class="px-4 pb-20 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl">
                <div v-if="filteredProducts.length" class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="product in filteredProducts"
                        :key="product.id"
                        class="group flex flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white transition-all duration-300 hover:border-indigo-300 hover:shadow-lg dark:border-gray-800 dark:bg-gray-900 dark:hover:border-indigo-700 dark:hover:shadow-indigo-950/30"
                    >
                        <!-- Top accent bar -->
                        <div
                            class="h-1 bg-gradient-to-r from-indigo-500 to-purple-500 opacity-0 transition-opacity duration-300 group-hover:opacity-100"
                        ></div>

                        <!-- Header -->
                        <div class="p-6 pb-4">
                            <div class="mb-4 flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 shadow-sm"
                                    >
                                        <span class="text-xs font-bold tracking-wide text-white">{{ product.course?.code }}</span>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium tracking-wide text-gray-400 uppercase dark:text-gray-500">
                                            {{ product.course?.vendor?.name }}
                                        </p>
                                    </div>
                                </div>
                                <span
                                    v-if="product.status === 'coming_soon'"
                                    class="shrink-0 rounded-full border border-amber-100 bg-amber-50 px-2.5 py-1 text-xs font-bold text-amber-700 dark:border-amber-800 dark:bg-amber-900/30 dark:text-amber-400"
                                    >Soon</span
                                >
                                <span
                                    v-else-if="product.status === 'closed'"
                                    class="shrink-0 rounded-full border border-red-100 bg-red-50 px-2.5 py-1 text-xs font-bold text-red-600 dark:border-red-900 dark:bg-red-900/20 dark:text-red-400"
                                    >Closed</span
                                >
                            </div>

                            <h2 class="mb-2 line-clamp-2 text-base leading-snug font-bold text-gray-900 dark:text-white">
                                {{ product.name }}
                            </h2>
                            <p v-if="product.short_description" class="line-clamp-2 text-sm leading-relaxed text-gray-500 dark:text-gray-400">
                                {{ product.short_description }}
                            </p>
                        </div>

                        <!-- Pricing -->
                        <div class="flex-1 border-t border-gray-100 px-6 py-4 dark:border-gray-800">
                            <div v-if="product.active_prices?.length" class="space-y-2">
                                <div v-for="price in getSortedPrices(product)" :key="price.id" class="flex items-center justify-between text-sm">
                                    <span class="flex items-center gap-1.5 text-gray-500 capitalize dark:text-gray-400">
                                        <span
                                            class="h-1.5 w-1.5 rounded-full"
                                            :class="{
                                                'bg-sky-400': price.plan === 'monthly',
                                                'bg-violet-400': price.plan === 'annual',
                                                'bg-emerald-400': price.plan === 'lifetime',
                                            }"
                                        ></span>
                                        {{ price.plan }}
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        <span v-if="price.discount_percent > 0" class="text-xs text-gray-400 line-through"> ${{ price.price }} </span>
                                        <span class="font-semibold text-gray-900 dark:text-white">
                                            ${{ price.final_price
                                            }}<span v-if="price.plan === 'monthly'" class="text-xs font-normal text-gray-400">/mo</span>
                                        </span>
                                        <span
                                            v-if="price.discount_percent > 0"
                                            class="rounded-md bg-emerald-50 px-1.5 py-0.5 text-xs font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400"
                                        >
                                            -{{ price.discount_percent }}%
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <span v-else class="text-sm text-gray-400 dark:text-gray-500">Free access</span>

                            <div
                                v-if="product.course?.exam_duration_minutes"
                                class="mt-3 flex items-center gap-1.5 text-xs text-gray-400 dark:text-gray-600"
                            >
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                                {{ product.course.exam_duration_minutes }}-minute exam
                            </div>
                        </div>

                        <!-- CTA -->
                        <div class="p-6 pt-4">
                            <Link
                                :href="route('catalog.show', product.slug)"
                                class="flex w-full items-center justify-center gap-2 rounded-xl py-2.5 text-sm font-semibold transition-all duration-200"
                                :class="
                                    product.status === 'available'
                                        ? 'bg-indigo-600 text-white shadow-sm hover:bg-indigo-700 hover:shadow-md active:scale-[0.98]'
                                        : 'pointer-events-none cursor-default bg-gray-100 text-gray-400 dark:bg-gray-800 dark:text-gray-600'
                                "
                            >
                                <template v-if="product.status === 'available'">
                                    View Details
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
                    <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-2xl bg-gray-100 dark:bg-gray-800">
                        <svg class="h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="1.5"
                                d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"
                            />
                        </svg>
                    </div>
                    <h3 class="mb-1 font-semibold text-gray-700 dark:text-gray-300">No certifications found</h3>
                    <p class="text-sm text-gray-400 dark:text-gray-500">
                        {{ selectedVendorId ? 'Try a different vendor or ' : '' }}Check back soon for new courses.
                    </p>
                    <button
                        v-if="selectedVendorId"
                        @click="selectedVendorId = null"
                        class="mt-4 text-sm text-indigo-600 hover:underline dark:text-indigo-400"
                    >
                        Clear filter
                    </button>
                </div>

                <!-- Pagination -->
                <div v-if="products.last_page > 1" class="mt-12 flex flex-wrap justify-center gap-1.5">
                    <Link
                        v-for="link in products.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        :class="[
                            'rounded-lg px-3.5 py-2 text-sm font-medium transition-colors',
                            link.active
                                ? 'bg-indigo-600 text-white shadow-sm'
                                : link.url
                                  ? 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800'
                                  : 'cursor-not-allowed border border-gray-100 text-gray-300 dark:border-gray-800 dark:text-gray-700',
                        ]"
                        v-html="link.label"
                        :preserve-scroll="true"
                    />
                </div>
            </div>
        </section>
    </div>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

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
        vendor?: { id?: number; name?: string };
    };
    active_prices?: PriceRow[];
}

const props = defineProps<{
    products: {
        data: ProductRow[];
        links: { url: string | null; label: string; active: boolean }[];
        current_page: number;
        last_page: number;
        total?: number;
    };
    vendors: { id: number; name: string; code: string; logo_url?: string | null }[];
}>();

defineOptions({ layout: AppLayout });

const selectedVendorId = ref<number | null>(null);

const planOrder: Record<string, number> = { monthly: 0, annual: 1, lifetime: 2 };

function getSortedPrices(product: ProductRow): PriceRow[] {
    if (!product.active_prices?.length) return [];
    return [...product.active_prices].sort((a, b) => (planOrder[a.plan] ?? 9) - (planOrder[b.plan] ?? 9));
}

const filteredProducts = computed(() => {
    if (selectedVendorId.value === null) return props.products.data;
    const vendor = props.vendors.find((v) => v.id === selectedVendorId.value);
    if (!vendor) return props.products.data;
    return props.products.data.filter((p) => p.course?.vendor?.name === vendor.name);
});
</script>
