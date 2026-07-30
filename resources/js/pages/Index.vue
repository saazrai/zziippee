<template>
    <div class="min-h-screen bg-white transition-colors duration-300 dark:bg-gray-950">
        <Head>
            <title>zziippee - Master Cybersecurity & Advance Your Career</title>
            <meta
                name="description"
                content="Learn cybersecurity from industry experts. Personalized paths to learn, real-world simulations, and comprehensive certification preparation."
            />
        </Head>

        <!-- HERO -->
        <section class="relative overflow-hidden">
            <!-- Single soft accent glow (kept subtle for a clean look) -->
            <div
                class="pointer-events-none absolute -top-40 left-1/2 h-[36rem] w-[36rem] -translate-x-1/2 rounded-full bg-brand-500/10 blur-3xl dark:bg-brand-500/15"
            ></div>

            <div class="relative mx-auto max-w-4xl px-6 pt-24 pb-20 text-center sm:pt-32 sm:pb-28">
                <div
                    class="mb-8 inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white/60 px-3.5 py-1.5 text-xs font-medium text-gray-600 backdrop-blur-sm dark:border-gray-800 dark:bg-gray-900/60 dark:text-gray-300"
                >
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span>
                    Professional Cybersecurity Training
                </div>

                <h1 class="text-4xl font-semibold tracking-tight text-gray-900 sm:text-5xl md:text-6xl dark:text-white">
                    Master Cybersecurity.
                    <br class="hidden sm:block" />
                    <span class="text-brand-600 dark:text-brand-400">Advance your career.</span>
                </h1>

                <p class="mx-auto mt-6 max-w-2xl text-lg leading-relaxed text-gray-500 sm:text-xl dark:text-gray-400">
                    A professional cybersecurity assessment platform with interactive diagrams, real-time feedback, and enterprise-grade assessments
                    for security professionals.
                </p>

                <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <Link
                        :href="route('register')"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-brand-600 px-7 py-3.5 text-base font-medium text-white transition-colors duration-200 hover:bg-brand-700 focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 focus-visible:outline-none sm:w-auto dark:focus-visible:ring-offset-gray-950"
                    >
                        Get Started Free
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </Link>
                    <Link
                        :href="route('catalog.index')"
                        class="inline-flex w-full items-center justify-center rounded-full border border-gray-300 px-7 py-3.5 text-base font-medium text-gray-900 transition-colors duration-200 hover:bg-gray-50 focus-visible:ring-2 focus-visible:ring-brand-500 focus-visible:ring-offset-2 focus-visible:outline-none sm:w-auto dark:border-gray-700 dark:text-white dark:hover:bg-gray-900 dark:focus-visible:ring-offset-gray-950"
                    >
                        Browse Certifications
                    </Link>
                </div>

                <!-- Stats -->
                <div class="mx-auto mt-16 grid max-w-3xl grid-cols-2 gap-x-8 gap-y-10 sm:grid-cols-4">
                    <div v-for="stat in stats" :key="stat.label" class="text-center">
                        <div class="text-3xl font-semibold tracking-tight text-gray-900 sm:text-4xl dark:text-white">{{ stat.value }}</div>
                        <div class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ stat.label }}</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FEATURES -->
        <section class="border-t border-gray-100 bg-gray-50 py-24 transition-colors duration-300 sm:py-32 dark:border-gray-900 dark:bg-gray-900/40">
            <div class="mx-auto max-w-6xl px-6">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-3xl font-semibold tracking-tight text-gray-900 sm:text-4xl dark:text-white">Why industry leaders choose us</h2>
                    <p class="mt-4 text-lg text-gray-500 dark:text-gray-400">The future of cybersecurity education, built for professionals.</p>
                </div>

                <div class="mt-16 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                    <div
                        v-for="feature in features"
                        :key="feature.title"
                        class="rounded-3xl border border-gray-200 bg-white p-6 transition-shadow duration-200 hover:shadow-sm dark:border-gray-800 dark:bg-gray-900"
                    >
                        <div
                            class="mb-5 flex h-11 w-11 items-center justify-center rounded-xl bg-brand-50 text-brand-600 dark:bg-brand-500/10 dark:text-brand-400"
                        >
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" :d="feature.icon" />
                            </svg>
                        </div>
                        <h3 class="text-base font-semibold text-gray-900 dark:text-white">{{ feature.title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-gray-500 dark:text-gray-400">{{ feature.description }}</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- PRODUCTS -->
        <section v-if="products && products.length" class="bg-white py-24 transition-colors duration-300 sm:py-32 dark:bg-gray-950">
            <div class="mx-auto max-w-6xl px-6">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-3xl font-semibold tracking-tight text-gray-900 sm:text-4xl dark:text-white">Certifications</h2>
                    <p class="mt-4 text-lg text-gray-500 dark:text-gray-400">
                        Choose your path. Flexible monthly or lifetime access with everything you need to pass.
                    </p>
                </div>

                <div class="mt-16 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="product in products"
                        :key="product.id"
                        class="group flex flex-col overflow-hidden rounded-3xl border border-gray-200 bg-white transition-all duration-200 hover:border-gray-300 hover:shadow-md dark:border-gray-800 dark:bg-gray-900 dark:hover:border-gray-700"
                    >
                        <!-- Header -->
                        <div class="p-6 pb-4">
                            <div class="mb-4 flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-gray-900 dark:bg-white">
                                        <span class="text-xs font-bold text-white dark:text-gray-900">{{ product.course?.code }}</span>
                                    </div>
                                    <p class="text-xs font-medium tracking-wide text-gray-400 uppercase dark:text-gray-500">
                                        {{ product.course?.vendor?.name }}
                                    </p>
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
                            <h3 class="line-clamp-2 text-base leading-snug font-semibold text-gray-900 dark:text-white">{{ product.name }}</h3>
                            <p v-if="product.short_description" class="mt-1.5 line-clamp-2 text-sm text-gray-500 dark:text-gray-400">
                                {{ product.short_description }}
                            </p>
                        </div>

                        <!-- Pricing -->
                        <div class="flex-1 border-t border-gray-100 px-6 py-4 dark:border-gray-800">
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

                <div class="mt-12 text-center">
                    <Link
                        :href="route('catalog.index')"
                        class="inline-flex items-center gap-1.5 text-sm font-medium text-brand-600 transition-colors hover:text-brand-700 focus-visible:underline focus-visible:outline-none dark:text-brand-400 dark:hover:text-brand-300"
                    >
                        Browse all certifications
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </Link>
                </div>
            </div>
        </section>

        <!-- TESTIMONIALS -->
        <!-- TODO(content): replace `testimonials` data below with real, verified customer testimonials. -->
        <section v-if="testimonials.length" class="bg-white py-24 transition-colors duration-300 sm:py-32 dark:bg-gray-950">
            <div class="mx-auto max-w-6xl px-6">
                <div class="mx-auto max-w-2xl text-center">
                    <h2 class="text-3xl font-semibold tracking-tight text-gray-900 sm:text-4xl dark:text-white">Success stories</h2>
                    <p class="mt-4 text-lg text-gray-500 dark:text-gray-400">What our learners say about their experience.</p>
                </div>

                <div class="mt-16 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
                    <figure
                        v-for="testimonial in testimonials"
                        :key="testimonial.name"
                        class="flex flex-col rounded-3xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900"
                    >
                        <div class="mb-4 flex gap-0.5">
                            <svg v-for="i in 5" :key="i" class="h-4 w-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                ></path>
                            </svg>
                        </div>
                        <blockquote class="flex-1 text-sm leading-relaxed text-gray-600 dark:text-gray-300">{{ testimonial.quote }}</blockquote>
                        <figcaption class="mt-6 flex items-center gap-3">
                            <img
                                class="h-10 w-10 rounded-full"
                                :src="testimonial.avatar"
                                :alt="testimonial.name"
                                width="40"
                                height="40"
                                loading="lazy"
                            />
                            <div>
                                <div class="text-sm font-semibold text-gray-900 dark:text-white">{{ testimonial.name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">{{ testimonial.role }}</div>
                            </div>
                        </figcaption>
                    </figure>
                </div>
            </div>
        </section>

        <!-- FINAL CTA -->
        <section class="bg-white px-6 pb-24 transition-colors duration-300 sm:pb-32 dark:bg-gray-950">
            <div class="mx-auto max-w-5xl rounded-3xl bg-gray-900 px-6 py-16 text-center sm:py-20 dark:bg-gray-900 dark:ring-1 dark:ring-gray-800">
                <h2 class="text-3xl font-semibold tracking-tight text-white sm:text-4xl">Ready to level up your career?</h2>
                <p class="mx-auto mt-4 max-w-2xl text-lg text-gray-300">
                    Start your cybersecurity journey today with professional diagnostics and enterprise compliance tools.
                </p>
                <div class="mt-10 flex flex-col items-center justify-center gap-3 sm:flex-row">
                    <Link
                        :href="route('register')"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-full bg-white px-7 py-3.5 text-base font-medium text-gray-900 transition-colors duration-200 hover:bg-gray-100 focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-gray-900 focus-visible:outline-none sm:w-auto"
                    >
                        Start Free Today
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </Link>
                    <Link
                        :href="route('catalog.index')"
                        class="inline-flex w-full items-center justify-center rounded-full border border-gray-600 px-7 py-3.5 text-base font-medium text-white transition-colors duration-200 hover:bg-white/10 focus-visible:ring-2 focus-visible:ring-white focus-visible:ring-offset-2 focus-visible:ring-offset-gray-900 focus-visible:outline-none sm:w-auto"
                    >
                        Browse Certifications
                    </Link>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';
import { route } from 'ziggy-js';

defineProps<{
    canLogin?: boolean;
    canRegister?: boolean;
    products?: any[];
}>();

defineOptions({ layout: AppLayout });

const sortedPrices = (prices: any[]) => {
    const order = { monthly: 0, annual: 1, lifetime: 2 };
    return [...prices].sort((a, b) => (order[a.plan as keyof typeof order] ?? 9) - (order[b.plan as keyof typeof order] ?? 9));
};

// TODO(content): confirm these headline figures with real platform metrics before launch.
const stats = [
    { value: '1,000+', label: 'Practice Questions' },
    { value: '8', label: 'Certification Tracks' },
    { value: '24/7', label: 'Access' },
    { value: '98%', label: 'Learner Satisfaction' },
];

const features = [
    {
        title: 'Comprehensive Analytics',
        description: 'Detailed performance metrics and skill gap analysis for security professionals.',
        icon: 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
    },
    {
        title: 'Enterprise Security',
        description: 'GDPR, SOX, HIPAA compliance tools with audit logging and privacy management.',
        icon: 'M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z',
    },
    {
        title: 'Professional Reports',
        description: 'Detailed assessment reports with actionable insights and recommendations.',
        icon: 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
    },
    {
        title: 'Real-Time Results',
        description: 'Instant feedback and performance tracking during assessments.',
        icon: 'M21 13.255A8.998 8.998 0 1112 2.246a9 9 0 019 11.009zM12 12v6m0 0l-3-3m3 3l3-3',
    },
];

// TODO(content): replace with real, verified customer testimonials (name, role, quote, avatar).
const testimonials = [
    {
        name: 'Sarah Johnson',
        role: 'Security Professional',
        quote: 'SaazAcademy helped me identify exactly where my preparation was falling short. The diagnostic assessment and detailed performance insights allowed me to focus my study time on the areas that mattered most.',
        avatar: 'https://ui-avatars.com/api/?name=Sarah+Johnson&background=6366F1&color=fff',
    },
    {
        name: 'Michael Chen',
        role: 'Cloud Security Specialist',
        quote: 'The practice questions go beyond simple recall and challenge you to apply security concepts in realistic scenarios. The explanations helped me understand not just the correct answer, but the reasoning behind it.',
        avatar: 'https://ui-avatars.com/api/?name=Michael+Chen&background=A855F7&color=fff',
    },
    {
        name: 'Emily Rodriguez',
        role: 'Security Analyst',
        quote: 'The detailed performance reports made my preparation much more structured. I could track my progress, identify weaker domains, and focus my revision where I needed it most.',
        avatar: 'https://ui-avatars.com/api/?name=Emily+Rodriguez&background=10B981&color=fff',
    },
];
</script>
