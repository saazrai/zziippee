<template>
    <div class="min-h-screen bg-gray-50 dark:bg-gray-950 transition-colors duration-300">
        <Head>
            <title>Certifications — zziippee</title>
            <meta
                name="description"
                content="Browse certification prep products. Flexible plans and full course access."
            />
        </Head>

        <!-- Hero -->
        <section class="pt-10 pb-6 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto text-center">
                <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold mb-5 bg-indigo-50 text-indigo-700 dark:bg-indigo-900/30 dark:text-indigo-300 border border-indigo-100 dark:border-indigo-800">
                    <span class="w-1.5 h-1.5 rounded-full bg-indigo-500 animate-pulse"></span>
                    {{ products.total ?? products.data.length }} certifications available
                </div>
                <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 dark:text-white mb-4 tracking-tight">
                    Certification Prep Catalog
                </h1>
                <p class="text-lg text-gray-500 dark:text-gray-400 max-w-2xl mx-auto leading-relaxed">
                    Choose your certification path. Flexible monthly or lifetime access with everything you need to pass.
                </p>
            </div>
        </section>

        <!-- Vendor filter pills -->
        <section v-if="vendors.length" class="pb-6 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto flex flex-wrap gap-2 justify-center">
                <button
                    @click="selectedVendorId = null"
                    :class="[
                        'px-4 py-1.5 rounded-full text-sm font-medium transition-all border',
                        selectedVendorId === null
                            ? 'bg-indigo-600 border-indigo-600 text-white shadow-sm'
                            : 'bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:border-indigo-400 dark:hover:border-indigo-600 hover:text-indigo-700 dark:hover:text-indigo-400',
                    ]"
                >
                    All
                </button>
                <button
                    v-for="vendor in vendors"
                    :key="vendor.id"
                    @click="selectedVendorId = vendor.id"
                    :class="[
                        'px-4 py-1.5 rounded-full text-sm font-medium transition-all border',
                        selectedVendorId === vendor.id
                            ? 'bg-indigo-600 border-indigo-600 text-white shadow-sm'
                            : 'bg-white dark:bg-gray-900 border-gray-200 dark:border-gray-700 text-gray-600 dark:text-gray-400 hover:border-indigo-400 dark:hover:border-indigo-600 hover:text-indigo-700 dark:hover:text-indigo-400',
                    ]"
                >
                    {{ vendor.name }}
                </button>
            </div>
        </section>

        <!-- Product grid -->
        <section class="pb-20 px-4 sm:px-6 lg:px-8">
            <div class="max-w-7xl mx-auto">
                <div v-if="filteredProducts.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">
                    <div
                        v-for="product in filteredProducts"
                        :key="product.id"
                        class="group flex flex-col bg-white dark:bg-gray-900 rounded-2xl border border-gray-200 dark:border-gray-800 hover:border-indigo-300 dark:hover:border-indigo-700 hover:shadow-lg dark:hover:shadow-indigo-950/30 transition-all duration-300 overflow-hidden"
                    >
                        <!-- Top accent bar -->
                        <div class="h-1 bg-gradient-to-r from-indigo-500 to-purple-500 opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                        <!-- Header -->
                        <div class="p-6 pb-4">
                            <div class="flex items-start justify-between gap-3 mb-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-11 h-11 rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 flex items-center justify-center shrink-0 shadow-sm">
                                        <span class="text-white font-bold text-xs tracking-wide">{{ product.course?.code }}</span>
                                    </div>
                                    <div>
                                        <p class="text-xs font-medium text-gray-400 dark:text-gray-500 uppercase tracking-wide">
                                            {{ product.course?.vendor?.name }}
                                        </p>
                                    </div>
                                </div>
                                <span
                                    v-if="product.status === 'coming_soon'"
                                    class="shrink-0 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 dark:bg-amber-900/30 dark:text-amber-400 border border-amber-100 dark:border-amber-800"
                                >Soon</span>
                                <span
                                    v-else-if="product.status === 'closed'"
                                    class="shrink-0 px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 dark:bg-red-900/20 dark:text-red-400 border border-red-100 dark:border-red-900"
                                >Closed</span>
                            </div>

                            <h2 class="text-gray-900 dark:text-white font-bold text-base leading-snug mb-2 line-clamp-2">
                                {{ product.name }}
                            </h2>
                            <p v-if="product.short_description" class="text-gray-500 dark:text-gray-400 text-sm line-clamp-2 leading-relaxed">
                                {{ product.short_description }}
                            </p>
                        </div>

                        <!-- Pricing -->
                        <div class="px-6 py-4 border-t border-gray-100 dark:border-gray-800 flex-1">
                            <div v-if="product.active_prices?.length" class="space-y-2">
                                <div
                                    v-for="price in getSortedPrices(product)"
                                    :key="price.id"
                                    class="flex items-center justify-between text-sm"
                                >
                                    <span class="flex items-center gap-1.5 text-gray-500 dark:text-gray-400 capitalize">
                                        <span
                                            class="w-1.5 h-1.5 rounded-full"
                                            :class="{
                                                'bg-sky-400': price.plan === 'monthly',
                                                'bg-violet-400': price.plan === 'annual',
                                                'bg-emerald-400': price.plan === 'lifetime',
                                            }"
                                        ></span>
                                        {{ price.plan }}
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        <span v-if="price.discount_percent > 0" class="text-gray-400 text-xs line-through">
                                            ${{ price.price }}
                                        </span>
                                        <span class="text-gray-900 dark:text-white font-semibold">
                                            ${{ price.final_price
                                            }}<span v-if="price.plan === 'monthly'" class="text-gray-400 text-xs font-normal">/mo</span>
                                        </span>
                                        <span
                                            v-if="price.discount_percent > 0"
                                            class="px-1.5 py-0.5 rounded-md text-xs font-semibold bg-emerald-50 dark:bg-emerald-900/30 text-emerald-700 dark:text-emerald-400"
                                        >
                                            -{{ price.discount_percent }}%
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <span v-else class="text-gray-400 dark:text-gray-500 text-sm">Free access</span>

                            <div
                                v-if="product.course?.exam_duration_minutes"
                                class="flex items-center gap-1.5 mt-3 text-gray-400 dark:text-gray-600 text-xs"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                {{ product.course.exam_duration_minutes }}-minute exam
                            </div>
                        </div>

                        <!-- CTA -->
                        <div class="p-6 pt-4">
                            <Link
                                :href="route('catalog.show', product.slug)"
                                class="flex items-center justify-center gap-2 w-full py-2.5 rounded-xl font-semibold text-sm transition-all duration-200"
                                :class="
                                    product.status === 'available'
                                        ? 'bg-indigo-600 hover:bg-indigo-700 text-white shadow-sm hover:shadow-md active:scale-[0.98]'
                                        : 'bg-gray-100 dark:bg-gray-800 text-gray-400 dark:text-gray-600 cursor-default pointer-events-none'
                                "
                            >
                                <template v-if="product.status === 'available'">
                                    View Details
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                <div v-else class="text-center py-24">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-2xl bg-gray-100 dark:bg-gray-800 flex items-center justify-center">
                        <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                        </svg>
                    </div>
                    <h3 class="text-gray-700 dark:text-gray-300 font-semibold mb-1">No certifications found</h3>
                    <p class="text-gray-400 dark:text-gray-500 text-sm">
                        {{ selectedVendorId ? 'Try a different vendor or ' : '' }}Check back soon for new courses.
                    </p>
                    <button
                        v-if="selectedVendorId"
                        @click="selectedVendorId = null"
                        class="mt-4 text-sm text-indigo-600 dark:text-indigo-400 hover:underline"
                    >
                        Clear filter
                    </button>
                </div>

                <!-- Pagination -->
                <div v-if="products.last_page > 1" class="mt-12 flex justify-center gap-1.5 flex-wrap">
                    <Link
                        v-for="link in products.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        :class="[
                            'px-3.5 py-2 rounded-lg text-sm font-medium transition-colors',
                            link.active
                                ? 'bg-indigo-600 text-white shadow-sm'
                                : link.url
                                  ? 'bg-white dark:bg-gray-900 text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-800 border border-gray-200 dark:border-gray-700'
                                  : 'text-gray-300 dark:text-gray-700 cursor-not-allowed border border-gray-100 dark:border-gray-800',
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
import { Head, Link } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import AppLayout from '@/layouts/AppLayout.vue';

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
