<template>
    <Head>
        <title>Certifications — zziippee</title>
        <meta name="description" content="Browse certification prep products. Flexible plans and full course access." />
    </Head>

    <MainLayout pageTitle="Certifications">
        <div>
            <!-- Vendor filter pills -->
            <div v-if="vendors.length" class="mb-6 flex flex-wrap gap-2">
                <button
                    @click="selectedVendorId = null"
                    :class="[
                        'rounded-full border px-3.5 py-1.5 text-xs font-semibold transition-all',
                        selectedVendorId === null
                            ? 'border-indigo-600 bg-indigo-600 text-white shadow-sm'
                            : 'border-gray-200 bg-white text-gray-600 hover:border-indigo-400 hover:text-indigo-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:border-indigo-600 dark:hover:text-indigo-300',
                    ]"
                >
                    All
                </button>
                <button
                    v-for="vendor in vendors"
                    :key="vendor.id"
                    @click="selectedVendorId = vendor.id"
                    :class="[
                        'rounded-full border px-3.5 py-1.5 text-xs font-semibold transition-all',
                        selectedVendorId === vendor.id
                            ? 'border-indigo-600 bg-indigo-600 text-white shadow-sm'
                            : 'border-gray-200 bg-white text-gray-600 hover:border-indigo-400 hover:text-indigo-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-400 dark:hover:border-indigo-600 dark:hover:text-indigo-300',
                    ]"
                >
                    {{ vendor.name }}
                </button>
            </div>

            <!-- Product grid -->
            <div v-if="filteredProducts.length" class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
                <div
                    v-for="product in filteredProducts"
                    :key="product.id"
                    class="group flex flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white transition-all duration-200 hover:border-indigo-300 hover:shadow-md dark:border-gray-700 dark:bg-gray-800 dark:hover:border-indigo-600 dark:hover:shadow-indigo-950/20"
                >
                    <!-- Top accent -->
                    <div
                        class="h-0.5 bg-gradient-to-r from-indigo-500 to-purple-500 opacity-0 transition-opacity duration-200 group-hover:opacity-100"
                    ></div>

                    <div class="flex flex-1 flex-col p-5">
                        <!-- Header -->
                        <div class="mb-3 flex items-start justify-between gap-3">
                            <div class="flex min-w-0 items-center gap-3">
                                <div
                                    class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 to-purple-600 shadow-sm"
                                >
                                    <span class="text-xs font-bold tracking-wide text-white">{{ product.course?.code }}</span>
                                </div>
                                <div class="min-w-0">
                                    <p class="truncate text-xs font-medium tracking-wide text-gray-400 uppercase dark:text-gray-500">
                                        {{ product.course?.vendor?.name }}
                                    </p>
                                    <h2 class="mt-0.5 line-clamp-2 text-sm leading-snug font-semibold text-gray-900 dark:text-white">
                                        {{ product.name }}
                                    </h2>
                                </div>
                            </div>
                            <span
                                v-if="product.status === 'coming_soon'"
                                class="shrink-0 rounded-full border border-amber-100 bg-amber-50 px-2 py-0.5 text-xs font-bold text-amber-700 dark:border-amber-800 dark:bg-amber-900/30 dark:text-amber-400"
                                >Soon</span
                            >
                            <span
                                v-else-if="product.status === 'closed'"
                                class="shrink-0 rounded-full border border-red-100 bg-red-50 px-2 py-0.5 text-xs font-bold text-red-600 dark:border-red-900 dark:bg-red-900/20 dark:text-red-400"
                                >Closed</span
                            >
                        </div>

                        <p v-if="product.short_description" class="mb-3 line-clamp-2 text-xs leading-relaxed text-gray-500 dark:text-gray-400">
                            {{ product.short_description }}
                        </p>

                        <!-- Pricing -->
                        <div class="mt-auto">
                            <div v-if="product.active_prices?.length" class="mb-3 space-y-1.5">
                                <div v-for="price in getSortedPrices(product)" :key="price.id" class="flex items-center justify-between text-xs">
                                    <span class="flex items-center gap-1.5 text-gray-500 capitalize dark:text-gray-400">
                                        <span
                                            class="h-1.5 w-1.5 shrink-0 rounded-full"
                                            :class="{
                                                'bg-sky-400': price.plan === 'monthly',
                                                'bg-violet-400': price.plan === 'annual',
                                                'bg-emerald-400': price.plan === 'lifetime',
                                            }"
                                        ></span>
                                        {{ price.plan }}
                                    </span>
                                    <div class="flex items-center gap-1.5">
                                        <span v-if="price.discount_percent > 0" class="text-gray-400 line-through"> ${{ price.price }} </span>
                                        <span class="font-semibold text-gray-900 dark:text-white">
                                            ${{ price.final_price }}<span v-if="price.plan === 'monthly'" class="font-normal text-gray-400">/mo</span>
                                        </span>
                                        <span
                                            v-if="price.discount_percent > 0"
                                            class="rounded bg-emerald-50 px-1 py-0.5 text-[10px] font-semibold text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-400"
                                            >-{{ price.discount_percent }}%</span
                                        >
                                    </div>
                                </div>
                            </div>
                            <div v-else class="mb-3 text-xs text-gray-400 dark:text-gray-500">Free access</div>

                            <div
                                v-if="product.course?.exam_duration_minutes"
                                class="mb-3 flex items-center gap-1 text-xs text-gray-400 dark:text-gray-600"
                            >
                                <svg class="h-3.5 w-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                                {{ product.course.exam_duration_minutes }}-min exam
                            </div>
                        </div>
                    </div>

                    <!-- CTA -->
                    <div class="px-5 pb-5">
                        <Link
                            :href="route('certifications.show', product.slug)"
                            class="flex w-full items-center justify-center gap-1.5 rounded-xl py-2.5 text-sm font-semibold transition-all duration-200"
                            :class="
                                product.status !== 'available'
                                    ? 'pointer-events-none cursor-default bg-gray-100 text-gray-400 dark:bg-gray-700 dark:text-gray-500'
                                    : product.user_enrollment
                                      ? 'bg-green-600 text-white shadow-sm hover:bg-green-700 active:scale-[0.98]'
                                      : 'bg-indigo-600 text-white shadow-sm hover:bg-indigo-700 active:scale-[0.98]'
                            "
                        >
                            <template v-if="product.status === 'available'">
                                <span v-if="product.user_enrollment">Start Learning</span>
                                <span v-else>View & Enroll</span>
                                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
            <div v-else class="py-20 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 dark:bg-gray-800">
                    <svg class="h-7 w-7 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                    {{ selectedVendorId ? 'Try a different vendor filter.' : 'Check back soon.' }}
                </p>
                <button
                    v-if="selectedVendorId"
                    @click="selectedVendorId = null"
                    class="mt-3 text-sm text-indigo-600 hover:underline dark:text-indigo-400"
                >
                    Clear filter
                </button>
            </div>

            <!-- Pagination -->
            <div v-if="products.last_page > 1" class="mt-10 flex flex-wrap justify-center gap-1.5">
                <Link
                    v-for="link in products.links"
                    :key="link.label"
                    :href="link.url || '#'"
                    :class="[
                        'rounded-lg px-3.5 py-2 text-sm font-medium transition-colors',
                        link.active
                            ? 'bg-indigo-600 text-white shadow-sm'
                            : link.url
                              ? 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700'
                              : 'cursor-not-allowed border border-gray-100 text-gray-300 dark:border-gray-800 dark:text-gray-700',
                    ]"
                    v-html="link.label"
                    :preserve-scroll="true"
                />
            </div>
        </div>
    </MainLayout>
</template>

<script setup lang="ts">
import MainLayout from '@/layouts/MainLayout.vue';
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
    user_enrollment?: { id: number; status: string; purchased_at: string } | null;
}

const props = defineProps<{
    products: {
        data: ProductRow[];
        links: { url: string | null; label: string; active: boolean }[];
        current_page: number;
        last_page: number;
    };
    vendors: { id: number; name: string; code: string; logo_url?: string | null }[];
}>();

const selectedVendorId = ref<number | null>(null);
const planOrder: Record<string, number> = { monthly: 0, annual: 1, lifetime: 2 };

function getSortedPrices(product: ProductRow): PriceRow[] {
    if (!product.active_prices?.length) return [];
    return [...product.active_prices].sort((a, b) => (planOrder[a.plan] ?? 9) - (planOrder[b.plan] ?? 9));
}

const filteredProducts = computed(() => {
    if (selectedVendorId.value === null) return props.products.data;
    return props.products.data.filter((p) => {
        const vendor = props.vendors.find((v) => v.id === selectedVendorId.value);
        return vendor && p.course?.vendor?.name === vendor.name;
    });
});
</script>
