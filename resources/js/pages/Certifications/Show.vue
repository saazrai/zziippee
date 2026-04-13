<script setup lang="ts">
import { Link, Head } from '@inertiajs/vue3';
import { ref, computed } from 'vue';
import MainLayout from '@/layouts/MainLayout.vue';
import type { Course } from '@/types';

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
    course: Course & { image_url?: string | null };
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
     }, 0)
);

const totalHours = computed(() =>
    (props.course.domains ?? []).reduce((s, d) => {
        if (d.lessons?.length) {
            return (
                s +
                d.lessons.reduce(
                    (ls, l) =>
                        ls + (l.topics ?? []).reduce((t, topic) => t + (topic.duration_minutes ?? 0), 0),
                    0,
                 )
             );
         }
        return s + (d.topics ?? []).reduce((t, topic) => t + (topic.duration_minutes ?? 0), 0);
     }, 0)
);

const topicsCountForDomain = (domain: { lessons?: { topics?: unknown[] }[]; topics?: unknown[] }) => {
    if (domain.lessons?.length) {
        return domain.lessons.reduce((ls, l) => ls + (l.topics?.length ?? 0), 0);
     }
    return domain.topics?.length ?? 0;
};

const durationMinutesForDomain = (domain: {
    lessons?: { topics?: { duration_minutes?: number }[] }[];
    topics?: { duration_minutes?: number }[];
}) => {
    if (domain.lessons?.length) {
        return domain.lessons.reduce(
            (ls, l) =>
                ls + (l.topics ?? []).reduce((t, topic) => t + (topic.duration_minutes ?? 0), 0),
            0,
         );
     }
    return (domain.topics ?? []).reduce((t, topic) => t + (topic.duration_minutes ?? 0), 0);
};

const prices = computed(() => props.product?.prices ?? []);
const selectedPriceId = ref<number | null>(prices.value[0]?.id ?? null);
const selectedPrice = computed(() =>
    prices.value.find(p => p.id === selectedPriceId.value) ?? prices.value[0] ?? null
);

const currencySymbol = computed(() => selectedPrice.value?.currency_code === 'INR' ? '₹' : '$');
const hasDiscount = computed(() => (selectedPrice.value?.discount_percent ?? 0) > 0);
const hasMultiplePlans = computed(() => prices.value.length > 1);

const checkoutUrl = computed(() => {
    if (!props.product?.slug) return route('library.index');
    const base = route('checkout.product', props.product.slug);
    return selectedPriceId.value ? `${base}?price_id=${selectedPriceId.value}` : base;
});

const formatMoney = (amount?: number | null): string => {
    if (amount == null) return '0';
    return Number(amount).toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: 2 });
};

const planLabel = (plan: string) =>
    ({ monthly: 'Monthly', annual: 'Annual', lifetime: 'Lifetime' }[plan] ?? plan.charAt(0).toUpperCase() + plan.slice(1));

const planSubLabel = (plan: string) =>
    ({ monthly: '/mo', annual: '/yr', lifetime: 'one-time' }[plan] ?? '');

const annualSavingsPct = computed(() => {
    const monthly = prices.value.find(p => p.plan === 'monthly');
    const annual = prices.value.find(p => p.plan === 'annual');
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
         <div class="flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400 mb-3">
             <Link :href="route('certifications.index')" class="hover:text-indigo-600 dark:hover:text-indigo-400 transition-colors">
                Certifications
             </Link>
             <span>/</span>
             <span class="text-gray-700 dark:text-gray-200">{{ course.name }}</span>
         </div>
         <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ course.name }}</h1>
         <p v-if="product?.short_description" class="text-sm text-gray-500 dark:text-gray-400 mt-1 max-w-2xl">
             {{ product.short_description }}
         </p>
         <div class="flex items-center gap-3 mt-3">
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
     <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">

         <!-- Curriculum -->
         <div class="lg:col-span-8">
             <h2 class="text-base font-semibold text-gray-900 dark:text-white mb-4">Course Curriculum</h2>
             <div class="space-y-2">
                 <div
                    v-for="domain in course.domains"
                     :key="domain.id"
                    class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden"
                 >
                     <button
                         @click="expandedDomain = expandedDomain === domain.id ? null : domain.id"
                        class="w-full flex items-center justify-between px-4 py-3.5 text-left hover:bg-gray-50 dark:hover:bg-gray-700/50 transition-colors"
                     >
                         <div class="flex items-center gap-3">
                             <div class="w-8 h-8 rounded-lg bg-indigo-50 dark:bg-indigo-500/10 flex items-center justify-center shrink-0">
                                 <span class="text-indigo-600 dark:text-indigo-400 font-bold text-xs">
                                     {{ String(domain.number).padStart(2, '0') }}
                                 </span>
                             </div>
                             <div>
                                 <p class="font-semibold text-sm text-gray-900 dark:text-white">{{ domain.name }}</p>
                                 <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                                     {{ topicsCountForDomain(domain) }} topics ·
                                     {{ formatHours(durationMinutesForDomain(domain) || null) }}
                                 </p>
                             </div>
                         </div>
                         <span class="material-symbols-outlined text-gray-400 shrink-0 ml-2">
                             {{ expandedDomain === domain.id ? 'keyboard_arrow_up' : 'keyboard_arrow_down' }}
                         </span>
                     </button>

                     <Transition name="accordion">
                         <div
                            v-if="expandedDomain === domain.id && (domain.lessons?.length || domain.topics?.length)"
                            class="px-4 pb-3 space-y-2"
                         >
                             <template v-if="domain.lessons?.length">
                                 <div v-for="lesson in domain.lessons" :key="lesson.id" class="space-y-1">
                                     <p class="text-xs font-semibold text-gray-500 dark:text-gray-400 px-1">
                                         {{ lesson.code }} · {{ lesson.name }}
                                     </p>
                                     <div
                                        v-for="topic in lesson.topics || []"
                                         :key="topic.id"
                                        class="flex items-center justify-between py-2 px-3 rounded-xl bg-gray-50 dark:bg-gray-700/50"
                                     >
                                         <div class="flex items-center gap-2 min-w-0">
                                             <span class="material-symbols-outlined text-gray-400 text-base shrink-0">play_circle</span>
                                             <span class="text-sm text-gray-700 dark:text-gray-300 truncate">{{ topic.name }}</span>
                                         </div>
                                         <span class="text-xs text-gray-400 font-mono shrink-0 ml-4">
                                             {{ formatDuration(topic.duration_minutes) }}
                                         </span>
                                     </div>
                                 </div>
                             </template>
                             <template v-else>
                                 <div
                                    v-for="topic in domain.topics"
                                     :key="topic.id"
                                    class="flex items-center justify-between py-2 px-3 rounded-xl bg-gray-50 dark:bg-gray-700/50"
                                 >
                                     <div class="flex items-center gap-2">
                                         <span class="material-symbols-outlined text-gray-400 text-base">play_circle</span>
                                         <span class="text-sm text-gray-700 dark:text-gray-300">{{ topic.name }}</span>
                                     </div>
                                     <span class="text-xs text-gray-400 font-mono shrink-0 ml-4">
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
                 <div class="bg-white dark:bg-gray-800 rounded-2xl border border-gray-200 dark:border-gray-700 overflow-hidden">
                     <div class="relative h-36">
                         <img v-if="course.image_url" class="w-full h-full object-cover" :alt="course.name" :src="course.image_url" />
                         <div v-else class="w-full h-full bg-gradient-to-br from-indigo-600 to-purple-600 flex items-center justify-center">
                             <span class="material-symbols-outlined text-white/50 text-5xl">security</span>
                         </div>
                         <div v-if="hasDiscount" class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-0.5 rounded-full">
                             {{ selectedPrice?.discount_percent }}% OFF
                         </div>
                     </div>

                     <div class="p-4 space-y-4">
                         <!-- Plan selector -->
                         <div v-if="hasMultiplePlans" class="grid gap-1.5" :style="`grid-template-columns: repeat(${prices.length}, 1fr)`">
                             <button
                                v-for="price in prices"
                                 :key="price.id"
                                 @click="selectedPriceId = price.id"
                                 :class="[
                                     'relative flex flex-col items-center py-2 px-1.5 rounded-lg border text-center transition-all text-xs',
                                    selectedPriceId === price.id
                                         ? 'border-indigo-500 bg-indigo-50 dark:bg-indigo-500/15 text-indigo-700 dark:text-white font-bold'
                                         : 'border-gray-200 dark:border-gray-600 text-gray-500 dark:text-gray-400 hover:border-gray-300 dark:hover:border-gray-500'
                                 ]"
                             >
                                 <span class="font-semibold">{{ planLabel(price.plan) }}</span>
                                 <span class="opacity-60 mt-0.5" style="font-size:10px">{{ planSubLabel(price.plan) }}</span>
                                 <span
                                    v-if="price.plan === 'annual' && annualSavingsPct"
                                    class="absolute -top-2 left-1/2 -translate-x-1/2 bg-green-500 text-white font-bold px-1.5 py-0.5 rounded-full whitespace-nowrap"
                                    style="font-size:9px"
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
                             <span v-if="hasDiscount" class="text-gray-400 line-through text-sm">
                                 {{ currencySymbol }}{{ formatMoney(selectedPrice?.price) }}
                             </span>
                             <span v-if="selectedPrice" class="text-gray-400 text-sm">
                                 {{ planSubLabel(selectedPrice.plan) }}
                             </span>
                         </div>

                         <!-- CTA -->
                         <div v-if="!isEnrolled" class="space-y-2">
                             <Link
                                 :href="checkoutUrl"
                                class="block w-full bg-indigo-600 hover:bg-indigo-700 text-white text-center py-3 rounded-xl font-semibold text-sm transition-colors"
                             >
                                Enroll Now
                             </Link>
                         </div>
                         <div v-else class="flex items-center gap-3 p-3 rounded-xl bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800">
                             <span class="material-symbols-outlined text-green-500 text-xl" style="font-variation-settings:'FILL' 1">check_circle</span>
                             <Link
                                 :href="route('my-courses.index')"
                                 class="flex-1"
                             >
                                 <p class="text-sm font-semibold text-gray-900 dark:text-white text-center">Start Learning</p>
                                 <p class="text-xs text-gray-500 dark:text-gray-400 text-center">Access all course materials</p>
                             </Link>
                         </div>

                         <!-- Course includes -->
                         <div class="space-y-2 pt-3 border-t border-gray-100 dark:border-gray-700">
                             <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                 <span class="material-symbols-outlined text-indigo-500 text-base">menu_book</span>
                                 {{ totalLessonCount }} topics across {{ course.domains?.length ?? 0 }} domains
                             </div>
                             <div class="flex items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                 <span class="material-symbols-outlined text-indigo-500 text-base">devices</span>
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
