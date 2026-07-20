<template>
    <div class="min-h-screen bg-gray-900 transition-colors duration-300">
        <Head>
            <title>Certifications — zziippee</title>
            <meta name="description" content="Browse certification prep products. Flexible plans and full course access." />
        </Head>

        <section class="py-16 sm:py-24">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-14 text-center">
                    <h1 class="mb-4 text-4xl font-bold text-white md:text-5xl">Certifications</h1>
                    <p class="mx-auto max-w-2xl text-lg text-gray-300">
                        Choose your certification path. Flexible monthly or lifetime access with everything you need to pass.
                    </p>
                </div>

                <div v-if="products.data.length" class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="product in products.data"
                        :key="product.id"
                        class="group relative flex flex-col overflow-hidden rounded-3xl border border-gray-700 bg-gray-800 transition-all duration-300 hover:-translate-y-1 hover:border-blue-500/50 hover:shadow-2xl"
                    >
                        <div class="absolute top-4 right-4 z-10">
                            <span v-if="product.status === 'coming_soon'" class="rounded-full bg-yellow-500 px-3 py-1 text-xs font-bold text-gray-900"
                                >Coming Soon</span
                            >
                            <span
                                v-else-if="product.status === 'closed'"
                                class="rounded-full border border-red-500/30 bg-red-500/20 px-3 py-1 text-xs font-bold text-red-400"
                                >Closed</span
                            >
                        </div>

                        <div class="border-b border-gray-700 px-6 pt-6 pb-4">
                            <div class="mb-3 flex items-center gap-3">
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-purple-600"
                                >
                                    <span class="text-sm font-bold text-white">{{ product.course?.code }}</span>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-gray-400">{{ product.course?.vendor?.name }}</p>
                                    <h2 class="line-clamp-2 text-base leading-tight font-bold text-white">
                                        {{ product.name }}
                                    </h2>
                                </div>
                            </div>
                            <p v-if="product.short_description" class="line-clamp-2 text-sm text-gray-400">
                                {{ product.short_description }}
                            </p>
                        </div>

                        <div class="flex-1 px-6 py-4">
                            <div v-if="product.active_prices && product.active_prices.length" class="space-y-2">
                                <div v-for="price in sortedPrices(product.active_prices)" :key="price.id" class="flex items-center justify-between">
                                    <span class="text-sm text-gray-400 capitalize">{{ price.plan }}</span>
                                    <div class="flex items-center gap-2">
                                        <span v-if="price.discount_percent > 0" class="text-xs text-gray-500 line-through"> ${{ price.price }} </span>
                                        <span class="font-semibold text-white">
                                            ${{ price.final_price }}
                                            <span v-if="price.plan === 'monthly'" class="text-xs font-normal text-gray-400">/mo</span>
                                        </span>
                                        <span
                                            v-if="price.discount_percent > 0"
                                            class="rounded bg-green-900/40 px-1.5 py-0.5 text-xs font-medium text-green-400"
                                        >
                                            -{{ price.discount_percent }}%
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="text-sm text-gray-500">Free access</div>

                            <div v-if="product.course?.exam_duration_minutes" class="mt-4 flex items-center gap-1 text-xs text-gray-500">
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

                        <div class="px-6 pb-6">
                            <Link
                                :href="route('catalog.show', product.slug)"
                                class="block w-full rounded-xl py-3 text-center text-sm font-semibold transition-all duration-300"
                                :class="
                                    product.status === 'available'
                                        ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white hover:from-blue-700 hover:to-purple-700'
                                        : 'pointer-events-none cursor-default bg-gray-700 text-gray-400'
                                "
                            >
                                {{
                                    product.status === 'coming_soon'
                                        ? 'Coming Soon'
                                        : product.status === 'closed'
                                          ? 'Enrollment Closed'
                                          : 'View Certification'
                                }}
                            </Link>
                        </div>
                    </div>
                </div>

                <p v-else class="py-16 text-center text-gray-400">No certifications are available yet.</p>

                <div v-if="products.last_page > 1" class="mt-12 flex flex-wrap justify-center gap-2">
                    <Link
                        v-for="link in products.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        :class="[
                            'rounded px-3 py-1.5 text-sm',
                            link.active
                                ? 'bg-blue-600 text-white'
                                : link.url
                                  ? 'border border-gray-600 bg-gray-800 text-gray-200 hover:bg-gray-700'
                                  : 'cursor-not-allowed border border-gray-800 bg-gray-900 text-gray-600',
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

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
