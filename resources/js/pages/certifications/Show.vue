<script setup lang="ts">
import MainLayout from '@/layouts/MainLayout.vue';
import type { Course } from '@/types';
import { Head, Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

interface ProductPrice {
    id: number;
    currency_code: string;
    plan: string;
    duration: number | null;
    price: number;
    discount_percent: number;
    final_price: number;
}

interface Props {
    course: Course & { logo_path?: string | null };
    product?: {
        id: number;
        name: string;
        slug: string;
        short_description: string | null;
        prices: ProductPrice[];
        primary_price: {
            currency_code: string;
            price: number;
            discount_percent: number;
            final_price: number;
        } | null;
    } | null;
    userEnrollment?: {
        status?: string;
        purchased_at?: string | null;
        product?: { id: number; name: string; slug: string } | null;
    } | null;
}

const props = defineProps<Props>();
const expandedDomain = ref<number | null>(null);

const formatDuration = (minutes: number | null): string => {
    if (!minutes) return '—';
    const h = Math.floor(minutes / 60);
    const m = minutes % 60;
    return h > 0 ? `${h}h${m > 0 ? ` ${m}m` : ''}` : `${m}m`;
};

const formatHours = (minutes: number | null): string => {
    if (!minutes) return '—';
    const h = Math.floor(minutes / 60);
    const m = minutes % 60;
    if (h === 0) return `${m}m`;
    const dec = Math.round((m / 60) * 10) / 10;
    return `${(h + dec).toFixed(1)}h`;
};

const totalLessonCount = computed(() =>
    (props.course.domains ?? []).reduce((s, d) => {
        if (d.lessons?.length) {
            return s + d.lessons.reduce((ls, l) => ls + (l.topics?.length ?? 0), 0);
        }
        return s + (d.topics?.length ?? 0);
    }, 0),
);

const totalHours = computed(() =>
    (props.course.domains ?? []).reduce((s, d) => {
        if (d.lessons?.length) {
            return s + d.lessons.reduce((ls, l) => ls + (l.topics ?? []).reduce((t, topic) => t + (topic.duration_minutes ?? 0), 0), 0);
        }
        return s + (d.topics ?? []).reduce((t, topic) => t + (topic.duration_minutes ?? 0), 0);
    }, 0),
);

const topicsCountForDomain = (domain: { lessons?: { topics?: unknown[] }[]; topics?: unknown[] }) => {
    if (domain.lessons?.length) {
        return domain.lessons.reduce((ls, l) => ls + (l.topics?.length ?? 0), 0);
    }
    return domain.topics?.length ?? 0;
};

const durationMinutesForDomain = (domain: { lessons?: { topics?: { duration_minutes?: number }[] }[]; topics?: { duration_minutes?: number }[] }) => {
    if (domain.lessons?.length) {
        return domain.lessons.reduce((ls, l) => ls + (l.topics ?? []).reduce((t, topic) => t + (topic.duration_minutes ?? 0), 0), 0);
    }
    return (domain.topics ?? []).reduce((t, topic) => t + (topic.duration_minutes ?? 0), 0);
};

const prices = computed(() => props.product?.prices ?? []);
const selectedPriceId = ref<number | null>(prices.value[0]?.id ?? null);
const selectedPrice = computed(() => prices.value.find((p) => p.id === selectedPriceId.value) ?? prices.value[0] ?? null);

const currencySymbol = computed(() => (selectedPrice.value?.currency_code === 'INR' ? '₹' : '$'));
const hasDiscount = computed(() => (selectedPrice.value?.discount_percent ?? 0) > 0);
const hasMultiplePlans = computed(() => prices.value.length > 1);

const checkoutUrl = computed(() => {
    if (!props.product?.slug) return route('library.index');
    const base = route('checkout.product', props.product.slug);
    return selectedPriceId.value ? `${base}?price_id=${selectedPriceId.value}` : base;
});
const learnUrl = computed(() => {
    const slug = props.userEnrollment?.product?.slug ?? props.product?.slug;
    return slug ? route('learn.product', slug) : route('library.index');
});

const formatMoney = (amount?: number | null): string => {
    if (amount == null) return '0';
    return Number(amount).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 });
};

const planLabel = (plan: string) =>
    ({ monthly: 'Monthly', annual: 'Annual', lifetime: 'Lifetime' })[plan] ?? plan.charAt(0).toUpperCase() + plan.slice(1);

const planSubLabel = (plan: string) => ({ monthly: '/mo', annual: '/yr', lifetime: 'one-time' })[plan] ?? '';

const annualSavingsPct = computed(() => {
    const monthly = prices.value.find((p) => p.plan === 'monthly');
    const annual = prices.value.find((p) => p.plan === 'annual');
    if (!monthly || !annual) return null;
    const pct = Math.round(((monthly.final_price * 12 - annual.final_price) / (monthly.final_price * 12)) * 100);
    return pct > 0 ? pct : null;
});

const isEnrolled = computed(() => !!props.userEnrollment?.status);

defineOptions({ layout: MainLayout });
</script>

<template>
    <Head :title="`${course.name} — Certification Prep`" />

    <!-- Page header -->
    <div class="mb-6">
        <div class="mb-3 flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
            <span class="text-gray-700 dark:text-gray-200">{{ course.name }}</span>
        </div>
        <p v-if="product?.short_description" class="mt-1 max-w-2xl text-sm text-gray-500 dark:text-gray-400">
            {{ product.short_description }}
        </p>
        <div class="mt-3 flex items-center gap-3">
            <span v-if="totalHours > 0" class="flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                <span class="material-symbols-outlined text-sm">schedule</span>
                {{ formatHours(totalHours) }} of content
            </span>
            <span v-if="totalHours > 0" class="text-gray-300 dark:text-gray-600">·</span>
            <span class="flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                <span class="material-symbols-outlined text-sm">menu_book</span>
                {{ totalLessonCount }} topics
            </span>
            <span class="text-gray-300 dark:text-gray-600">·</span>
            <span class="flex items-center gap-1 text-xs text-gray-500 dark:text-gray-400">
                <span class="material-symbols-outlined text-sm">layers</span>
                {{ course.domains?.length ?? 0 }} domains
            </span>
        </div>
    </div>

    <!-- Content grid -->
    <div class="grid grid-cols-1 gap-8 lg:grid-cols-12">
        <!-- Curriculum -->
        <div class="lg:col-span-8">
            <h2 class="mb-4 text-base font-semibold text-gray-900 dark:text-white">Course Curriculum</h2>
            <div class="space-y-2">
                <div
                    v-for="domain in course.domains"
                    :key="domain.id"
                    class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800"
                >
                    <button
                        @click="expandedDomain = expandedDomain === domain.id ? null : domain.id"
                        class="flex w-full items-center justify-between px-4 py-3.5 text-left transition-colors hover:bg-gray-50 dark:hover:bg-gray-700/50"
                    >
                        <div class="flex items-center gap-3">
                            <div class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg bg-indigo-50 dark:bg-indigo-500/10">
                                <span class="text-xs font-bold text-indigo-600 dark:text-indigo-400">
                                    {{ String(domain.number).padStart(2, '0') }}
                                </span>
                            </div>
                            <div>
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ domain.name }}</p>
                                <p class="mt-0.5 text-xs text-gray-500 dark:text-gray-400">
                                    {{ topicsCountForDomain(domain) }} topics ·
                                    {{ formatHours(durationMinutesForDomain(domain) || null) }}
                                </p>
                            </div>
                        </div>
                        <span class="material-symbols-outlined ml-2 shrink-0 text-gray-400">
                            {{ expandedDomain === domain.id ? 'keyboard_arrow_up' : 'keyboard_arrow_down' }}
                        </span>
                    </button>

                    <Transition name="accordion">
                        <div v-if="expandedDomain === domain.id && (domain.lessons?.length || domain.topics?.length)" class="space-y-2 px-4 pb-3">
                            <template v-if="domain.lessons?.length">
                                <div v-for="lesson in domain.lessons" :key="lesson.id" class="space-y-1">
                                    <p class="px-1 text-xs font-semibold text-gray-500 dark:text-gray-400">{{ lesson.code }} · {{ lesson.name }}</p>
                                    <div
                                        v-for="topic in lesson.topics || []"
                                        :key="topic.id"
                                        class="flex items-center justify-between rounded-xl bg-gray-50 px-3 py-2 dark:bg-gray-700/50"
                                    >
                                        <div class="flex min-w-0 items-center gap-2">
                                            <span class="material-symbols-outlined shrink-0 text-base text-gray-400">play_circle</span>
                                            <span class="truncate text-sm text-gray-700 dark:text-gray-300">{{ topic.name }}</span>
                                        </div>
                                        <span class="ml-4 shrink-0 font-mono text-xs text-gray-400">
                                            {{ formatDuration(topic.duration_minutes) }}
                                        </span>
                                    </div>
                                </div>
                            </template>
                            <template v-else>
                                <div
                                    v-for="topic in domain.topics"
                                    :key="topic.id"
                                    class="flex items-center justify-between rounded-xl bg-gray-50 px-3 py-2 dark:bg-gray-700/50"
                                >
                                    <div class="flex items-center gap-2">
                                        <span class="material-symbols-outlined text-base text-gray-400">play_circle</span>
                                        <span class="text-sm text-gray-700 dark:text-gray-300">{{ topic.name }}</span>
                                    </div>
                                    <span class="ml-4 shrink-0 font-mono text-xs text-gray-400">
                                        {{ formatDuration(topic.duration_minutes) }}
                                    </span>
                                </div>
                            </template>
                        </div>
                    </Transition>
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="lg:col-span-4">
            <aside class="sticky top-20">
                <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
                    <div class="relative h-36">
                        <img v-if="course.logo_path" class="h-full w-full object-cover" :alt="course.name" :src="course.logo_path" />
                        <div v-else class="flex h-full w-full items-center justify-center bg-gradient-to-br from-indigo-600 to-purple-600">
                            <span class="material-symbols-outlined text-5xl text-white/50">security</span>
                        </div>
                        <div v-if="hasDiscount" class="absolute top-2 right-2 rounded-full bg-red-500 px-2 py-0.5 text-xs font-bold text-white">
                            {{ selectedPrice?.discount_percent }}% OFF
                        </div>
                    </div>

                    <div class="space-y-4 p-4">
                        <!-- Plan selector -->
                        <div
                            v-if="hasMultiplePlans"
                            class="grid gap-1.5"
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
                                    'relative flex flex-col items-center rounded-lg border px-1.5 py-2 text-center text-xs transition-all',
                                    selectedPriceId === price.id
                                        ? 'border-indigo-500 bg-indigo-50 font-bold text-indigo-700 dark:bg-indigo-500/15 dark:text-white'
                                        : 'border-gray-200 text-gray-500 hover:border-gray-300 dark:border-gray-600 dark:text-gray-400 dark:hover:border-gray-500',
                                ]"
                            >
                                <span class="font-semibold">{{ planLabel(price.plan) }}</span>
                                <span class="mt-0.5 text-[10px] opacity-60">{{ planSubLabel(price.plan) }}</span>
                                <span
                                    v-if="price.plan === 'annual' && annualSavingsPct"
                                    class="absolute -top-2 left-1/2 -translate-x-1/2 rounded-full bg-green-500 px-1.5 py-0.5 text-[9px] font-bold whitespace-nowrap text-white"
                                >
                                    Save {{ annualSavingsPct }}%
                                </span>
                            </button>
                        </div>

                        <!-- Price -->
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-bold text-gray-900 dark:text-white">
                                {{ currencySymbol }}{{ formatMoney(selectedPrice?.final_price) }}
                            </span>
                            <span v-if="hasDiscount" class="text-sm text-gray-400 line-through">
                                {{ currencySymbol }}{{ formatMoney(selectedPrice?.price) }}
                            </span>
                            <span v-if="selectedPrice" class="text-sm text-gray-400">
                                {{ planSubLabel(selectedPrice.plan) }}
                            </span>
                        </div>

                        <!-- CTA -->
                        <div v-if="!isEnrolled" class="space-y-2">
                            <Link
                                :href="checkoutUrl"
                                class="block w-full rounded-xl bg-indigo-600 py-3 text-center text-sm font-semibold text-white transition-colors hover:bg-indigo-700"
                            >
                                Enroll Now
                            </Link>
                        </div>
                        <div
                            v-else
                            class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 p-3 dark:border-green-800 dark:bg-green-900/20"
                        >
                            <span class="material-symbols-outlined text-xl text-green-500 [font-variation-settings:'FILL']">check_circle</span>
                            <Link :href="learnUrl" class="flex-1">
                                <p class="text-center text-sm font-semibold text-gray-900 dark:text-white">Start Learning</p>
                                <p class="text-center text-xs text-gray-500 dark:text-gray-400">Access all course materials</p>
                            </Link>
                        </div>

                        <!-- Course includes -->
                        <div class="space-y-2 border-t border-gray-100 pt-3 dark:border-gray-700">
                            <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                <span class="material-symbols-outlined text-base text-indigo-500">menu_book</span>
                                {{ totalLessonCount }} topics across {{ course.domains?.length ?? 0 }} domains
                            </div>
                            <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                <span class="material-symbols-outlined text-base text-indigo-500">devices</span>
                                All devices
                            </div>
                        </div>
                    </div>
                </div>
            </aside>
        </div>
    </div>
</template>

<style scoped>
.accordion-enter-active,
.accordion-leave-active {
    transition: opacity 0.15s ease;
}
.accordion-enter-from,
.accordion-leave-to {
    opacity: 0;
}
</style>
