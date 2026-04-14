<template>
    <div class="min-h-screen bg-gray-900 transition-colors duration-300">
        <Head>
            <title>Certifications — zziippee</title>
            <meta
                name="description"
                content="Browse certification prep products. Flexible plans and full course access."
            />
        </Head>

        <section class="py-16 sm:py-24">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="text-center mb-14">
                    <h1 class="text-4xl md:text-5xl font-bold text-white mb-4">Certifications</h1>
                    <p class="text-lg text-gray-300 max-w-2xl mx-auto">
                        Choose your certification path. Flexible monthly or lifetime access with everything you need to
                        pass.
                    </p>
                </div>

                <div v-if="products.data.length" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <div
                        v-for="product in products.data"
                        :key="product.id"
                        class="group relative flex flex-col bg-gray-800 rounded-3xl overflow-hidden border border-gray-700 hover:border-blue-500/50 transition-all duration-300 hover:-translate-y-1 hover:shadow-2xl"
                    >
                        <div class="absolute top-4 right-4 z-10">
                            <span
                                v-if="product.status === 'coming_soon'"
                                class="px-3 py-1 rounded-full text-xs font-bold bg-yellow-500 text-gray-900"
                                >Coming Soon</span
                            >
                            <span
                                v-else-if="product.status === 'closed'"
                                class="px-3 py-1 rounded-full text-xs font-bold bg-red-500/20 text-red-400 border border-red-500/30"
                                >Closed</span
                            >
                        </div>

                        <div class="px-6 pt-6 pb-4 border-b border-gray-700">
                            <div class="flex items-center gap-3 mb-3">
                                <div
                                    class="w-12 h-12 rounded-xl bg-gradient-to-br from-blue-600 to-purple-600 flex items-center justify-center shrink-0"
                                >
                                    <span class="text-white font-bold text-sm">{{ product.course?.code }}</span>
                                </div>
                                <div>
                                    <p class="text-xs text-gray-400 font-medium">{{ product.course?.vendor?.name }}</p>
                                    <h2 class="text-white font-bold text-base leading-tight line-clamp-2">
                                        {{ product.name }}
                                    </h2>
                                </div>
                            </div>
                            <p v-if="product.short_description" class="text-gray-400 text-sm line-clamp-2">
                                {{ product.short_description }}
                            </p>
                        </div>

                        <div class="px-6 py-4 flex-1">
                            <div v-if="product.active_prices && product.active_prices.length" class="space-y-2">
                                <div
                                    v-for="price in sortedPrices(product.active_prices)"
                                    :key="price.id"
                                    class="flex items-center justify-between"
                                >
                                    <span class="text-gray-400 text-sm capitalize">{{ price.plan }}</span>
                                    <div class="flex items-center gap-2">
                                        <span
                                            v-if="price.discount_percent > 0"
                                            class="text-gray-500 text-xs line-through"
                                        >
                                            ${{ price.price }}
                                        </span>
                                        <span class="text-white font-semibold">
                                            ${{ price.final_price }}
                                            <span v-if="price.plan === 'monthly'" class="text-gray-400 text-xs font-normal"
                                                >/mo</span
                                            >
                                        </span>
                                        <span
                                            v-if="price.discount_percent > 0"
                                            class="px-1.5 py-0.5 bg-green-900/40 text-green-400 text-xs rounded font-medium"
                                        >
                                            -{{ price.discount_percent }}%
                                        </span>
                                    </div>
                                </div>
                            </div>
                            <div v-else class="text-gray-500 text-sm">Free access</div>

                            <div
                                v-if="product.course?.exam_duration_minutes"
                                class="flex items-center gap-1 mt-4 text-gray-500 text-xs"
                            >
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                class="block w-full text-center py-3 rounded-xl font-semibold text-sm transition-all duration-300"
                                :class="
                                    product.status === 'available'
                                        ? 'bg-gradient-to-r from-blue-600 to-purple-600 text-white hover:from-blue-700 hover:to-purple-700'
                                        : 'bg-gray-700 text-gray-400 cursor-default pointer-events-none'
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

                <p v-else class="text-center text-gray-400 py-16">No certifications are available yet.</p>

                <div v-if="products.last_page > 1" class="mt-12 flex justify-center gap-2 flex-wrap">
                    <Link
                        v-for="link in products.links"
                        :key="link.label"
                        :href="link.url || '#'"
                        :class="[
                            'px-3 py-1.5 rounded text-sm',
                            link.active
                                ? 'bg-blue-600 text-white'
                                : link.url
                                  ? 'bg-gray-800 text-gray-200 hover:bg-gray-700 border border-gray-600'
                                  : 'bg-gray-900 text-gray-600 cursor-not-allowed border border-gray-800',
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
import AppLayout from '@/Layouts/AppLayout.vue';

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
