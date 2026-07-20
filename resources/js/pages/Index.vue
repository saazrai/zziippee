<template>
    <div class="min-h-screen bg-gray-900 transition-colors duration-300">
        <Head>
            <title>zziippee - Master Cybersecurity & Advance Your Career</title>
            <meta
                name="description"
                content="Learn cybersecurity from industry experts. Personalized paths to learn, real-world simulations, and comprehensive certification preparation."
            />
        </Head>

        <!-- HERO SECTION -->
        <section class="relative overflow-hidden">
            <!-- Animated Background -->
            <div class="absolute inset-0 bg-linear-to-br from-gray-900 via-gray-800 to-gray-900">
                <div class="absolute inset-0">
                    <!-- Animated gradient orbs -->
                    <div
                        class="animate-blob absolute top-0 -left-4 h-96 w-96 rounded-full bg-linear-to-r from-blue-500/20 to-purple-500/20 opacity-70 mix-blend-multiply blur-3xl filter"
                    ></div>
                    <div
                        class="animate-blob animation-delay-2000 absolute -top-4 -right-4 h-96 w-96 rounded-full bg-linear-to-r from-purple-500/20 to-pink-500/20 opacity-70 mix-blend-multiply blur-3xl filter"
                    ></div>
                    <div
                        class="animate-blob animation-delay-4000 absolute -bottom-8 left-20 h-96 w-96 rounded-full bg-linear-to-r from-pink-500/20 to-blue-500/20 opacity-70 mix-blend-multiply blur-3xl filter"
                    ></div>

                    <!-- Grid pattern overlay -->
                    <div
                        class="absolute inset-0 opacity-10"
                        style="
                            background-image: url(&quot;data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%239C92AC' fill-opacity='0.4'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E&quot;);
                        "
                    ></div>
                </div>
            </div>

            <div class="relative mx-auto max-w-7xl px-4 pt-32 pb-20 sm:px-6 lg:px-8">
                <div class="text-center">
                    <!-- Animated Badge -->
                    <div
                        class="animate-fade-in-up mb-8 inline-flex items-center rounded-full border border-blue-800 bg-blue-900/30 px-4 py-2 backdrop-blur-sm"
                    >
                        <span class="relative mr-2 flex h-3 w-3">
                            <span class="absolute inline-flex h-full w-full animate-ping rounded-full bg-blue-400 opacity-75"></span>
                            <span class="relative inline-flex h-3 w-3 rounded-full bg-blue-500"></span>
                        </span>
                        <span class="text-sm font-medium text-blue-200"> Professional Cybersecurity Training </span>
                    </div>

                    <!-- Main Heading with Gradient Animation -->
                    <h1 class="animate-fade-in-up animation-delay-200 mb-8 text-5xl font-bold tracking-tight md:text-7xl">
                        <span class="mb-2 block text-white"> Master Cybersecurity </span>
                        <span
                            class="bg-300% animate-gradient block bg-linear-to-r from-blue-600 via-purple-600 to-pink-600 bg-clip-text text-transparent"
                        >
                            Advance Your Career
                        </span>
                    </h1>

                    <!-- Subheading -->
                    <p class="animate-fade-in-up animation-delay-400 mx-auto mb-12 max-w-3xl text-xl leading-relaxed text-gray-300 md:text-2xl">
                        Professional cybersecurity assessment platform with
                        <span class="bg-linear-to-r from-blue-600 to-purple-600 bg-clip-text font-semibold text-transparent"
                            >interactive diagrams</span
                        >,
                        <span class="bg-linear-to-r from-blue-600 to-purple-600 bg-clip-text font-semibold text-transparent">real-time feedback</span
                        >, and
                        <span class="bg-linear-to-r from-blue-600 to-purple-600 bg-clip-text font-semibold text-transparent"
                            >enterprise-grade assessments</span
                        >
                        for security professionals.
                    </p>

                    <!-- CTA Buttons with Hover Effects -->
                    <div class="animate-fade-in-up animation-delay-600 mb-16 flex flex-col items-center justify-center gap-4 sm:flex-row">
                        <Link
                            :href="typeof route !== 'undefined' ? route('pbq.demo') : '/pbq'"
                            class="group relative transform overflow-hidden rounded-2xl bg-linear-to-r from-blue-600 to-purple-600 px-8 py-4 text-lg font-semibold text-white shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-xl"
                        >
                            <div
                                class="absolute inset-0 translate-y-full bg-linear-to-r from-blue-700 to-purple-700 transition-transform duration-300 group-hover:translate-y-0"
                            ></div>
                            <span class="relative flex items-center">
                                Take Free PBQ Assessment
                                <svg
                                    class="ml-2 h-5 w-5 transition-transform group-hover:translate-x-1"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </span>
                        </Link>
                    </div>

                    <!-- Animated Stats -->
                    <div class="animate-fade-in-up animation-delay-800 mx-auto grid max-w-4xl grid-cols-2 gap-8 md:grid-cols-4">
                        <div class="group text-center">
                            <div
                                class="mb-2 bg-linear-to-r from-blue-600 to-purple-600 bg-clip-text text-4xl font-bold text-transparent transition-transform group-hover:scale-110 md:text-5xl"
                            >
                                <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"
                                    />
                                </svg>
                            </div>
                            <div class="text-sm font-medium text-gray-400 md:text-base">Expert Content</div>
                        </div>
                        <div class="group text-center">
                            <div
                                class="mb-2 bg-linear-to-r from-purple-600 to-pink-600 bg-clip-text text-4xl font-bold text-transparent transition-transform group-hover:scale-110 md:text-5xl"
                            >
                                <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                    />
                                </svg>
                            </div>
                            <div class="text-sm font-medium text-gray-400 md:text-base">Compliance</div>
                        </div>
                        <div class="group text-center">
                            <div
                                class="mb-2 bg-linear-to-r from-pink-600 to-blue-600 bg-clip-text text-4xl font-bold text-transparent transition-transform group-hover:scale-110 md:text-5xl"
                            >
                                <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"
                                    />
                                </svg>
                            </div>
                            <div class="text-sm font-medium text-gray-400 md:text-base">Assessment</div>
                        </div>
                        <div class="group text-center">
                            <div
                                class="mb-2 bg-linear-to-r from-green-600 to-blue-600 bg-clip-text text-4xl font-bold text-transparent transition-transform group-hover:scale-110 md:text-5xl"
                            >
                                <svg class="mx-auto h-12 w-12" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192L5.636 18.364M12 2.25a9.75 9.75 0 100 19.5 9.75 9.75 0 000-19.5z"
                                    />
                                </svg>
                            </div>
                            <div class="text-sm font-medium text-gray-400 md:text-base">Support</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scroll Indicator -->
            <div class="absolute bottom-8 left-1/2 -translate-x-1/2 transform animate-bounce">
                <svg class="h-6 w-6 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                </svg>
            </div>
        </section>

        <!-- FEATURES SECTION -->
        <section class="bg-gray-800/50 py-24 transition-colors duration-300">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-20 text-center">
                    <h2 class="mb-6 text-4xl font-bold text-white md:text-5xl">Why Industry Leaders Choose Us</h2>
                    <p class="mx-auto max-w-3xl text-xl text-gray-300">
                        Experience the future of cybersecurity education with our innovative platform
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-4">
                    <!-- Feature Card 1 -->
                    <div class="group relative">
                        <div
                            class="absolute inset-0 rounded-3xl bg-linear-to-r from-blue-600 to-purple-600 opacity-20 blur-xl transition-opacity duration-300 group-hover:opacity-30"
                        ></div>
                        <div
                            class="relative transform rounded-3xl bg-gray-800 p-8 shadow-lg transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl"
                        >
                            <div
                                class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-linear-to-r from-blue-500 to-purple-500 transition-transform duration-300 group-hover:scale-110"
                            >
                                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                                    />
                                </svg>
                            </div>
                            <h3 class="mb-4 text-xl font-bold text-white">Comprehensive Analytics</h3>
                            <p class="leading-relaxed text-gray-300">
                                Detailed performance metrics and skill gap analysis for security professionals
                            </p>
                        </div>
                    </div>

                    <!-- Feature Card 2 -->
                    <div class="group relative">
                        <div
                            class="absolute inset-0 rounded-3xl bg-linear-to-r from-purple-600 to-pink-600 opacity-20 blur-xl transition-opacity duration-300 group-hover:opacity-30"
                        ></div>
                        <div
                            class="relative transform rounded-3xl bg-gray-800 p-8 shadow-lg transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl"
                        >
                            <div
                                class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-linear-to-r from-purple-500 to-pink-500 transition-transform duration-300 group-hover:scale-110"
                            >
                                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"
                                    />
                                </svg>
                            </div>
                            <h3 class="mb-4 text-xl font-bold text-white">Enterprise Security</h3>
                            <p class="leading-relaxed text-gray-300">GDPR, SOX, HIPAA compliance tools with audit logging and privacy management</p>
                        </div>
                    </div>

                    <!-- Feature Card 3 -->
                    <div class="group relative">
                        <div
                            class="absolute inset-0 rounded-3xl bg-linear-to-r from-pink-600 to-blue-600 opacity-20 blur-xl transition-opacity duration-300 group-hover:opacity-30"
                        ></div>
                        <div
                            class="relative transform rounded-3xl bg-gray-800 p-8 shadow-lg transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl"
                        >
                            <div
                                class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-linear-to-r from-pink-500 to-blue-500 transition-transform duration-300 group-hover:scale-110"
                            >
                                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                    />
                                </svg>
                            </div>
                            <h3 class="mb-4 text-xl font-bold text-white">Professional Reports</h3>
                            <p class="leading-relaxed text-gray-300">Detailed assessment reports with actionable insights and recommendations</p>
                        </div>
                    </div>

                    <!-- Feature Card 4 -->
                    <div class="group relative">
                        <div
                            class="absolute inset-0 rounded-3xl bg-linear-to-r from-green-600 to-blue-600 opacity-20 blur-xl transition-opacity duration-300 group-hover:opacity-30"
                        ></div>
                        <div
                            class="relative transform rounded-3xl bg-gray-800 p-8 shadow-lg transition-all duration-300 hover:-translate-y-2 hover:shadow-2xl"
                        >
                            <div
                                class="mb-6 flex h-14 w-14 items-center justify-center rounded-2xl bg-linear-to-r from-green-500 to-blue-500 transition-transform duration-300 group-hover:scale-110"
                            >
                                <svg class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M21 13.255A8.998 8.998 0 1112 2.246a9 9 0 019 11.009zM12 12v6m0 0l-3-3m3 3l3-3"
                                    />
                                </svg>
                            </div>
                            <h3 class="mb-4 text-xl font-bold text-white">Real-Time Results</h3>
                            <p class="leading-relaxed text-gray-300">Instant feedback and performance tracking during assessments</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- PRODUCTS SECTION -->
        <section v-if="products && products.length" class="bg-gray-900 py-24 transition-colors duration-300">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-16 text-center">
                    <h2 class="mb-6 text-4xl font-bold text-white md:text-5xl">Certifications</h2>
                    <p class="mx-auto max-w-3xl text-xl text-gray-300">
                        Choose your certification path. Flexible monthly or lifetime access with everything you need to pass.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    <div
                        v-for="product in products"
                        :key="product.id"
                        class="group relative flex flex-col overflow-hidden rounded-3xl border border-gray-700 bg-gray-800 transition-all duration-300 hover:-translate-y-1 hover:border-blue-500/50 hover:shadow-2xl"
                    >
                        <!-- Status badge -->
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

                        <!-- Header -->
                        <div class="border-b border-gray-700 px-6 pt-6 pb-4">
                            <div class="mb-3 flex items-center gap-3">
                                <div
                                    class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-purple-600"
                                >
                                    <span class="text-sm font-bold text-white">{{ product.course?.code }}</span>
                                </div>
                                <div>
                                    <p class="text-xs font-medium text-gray-400">{{ product.course?.vendor?.name }}</p>
                                    <h3 class="line-clamp-2 text-base leading-tight font-bold text-white">{{ product.name }}</h3>
                                </div>
                            </div>
                            <p v-if="product.short_description" class="line-clamp-2 text-sm text-gray-400">
                                {{ product.short_description }}
                            </p>
                        </div>

                        <!-- Pricing -->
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

                            <!-- Exam info -->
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

                        <!-- CTA -->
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

                <!-- View all link -->
                <div class="mt-12 text-center">
                    <Link
                        :href="route('library.index')"
                        class="inline-flex items-center gap-2 rounded-2xl border border-gray-600 px-8 py-4 font-medium text-gray-300 transition-all duration-300 hover:border-blue-500 hover:text-white"
                    >
                        Browse All Certifications
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                        </svg>
                    </Link>
                </div>
            </div>
        </section>

        <!-- DIAGNOSTIC FOCUS SECTION -->
        <section class="bg-gray-900 py-24 transition-colors duration-300">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-20 text-center">
                    <h2 class="mb-6 text-4xl font-bold text-white md:text-5xl">Enterprise Diagnostic Platform</h2>
                    <p class="mx-auto max-w-3xl text-xl text-gray-300">Professional cybersecurity assessment and compliance tools</p>
                </div>

                <div class="mx-auto grid max-w-4xl grid-cols-1 gap-8 md:grid-cols-2">
                    <!-- CISSP Diagnostic Card -->
                    <div class="group relative">
                        <div
                            class="absolute inset-0 rounded-3xl bg-linear-to-r from-blue-600 to-purple-600 opacity-75 blur-xl transition-opacity duration-300 group-hover:opacity-100"
                        ></div>
                        <div class="relative overflow-hidden rounded-3xl bg-linear-to-br from-gray-900 to-gray-800">
                            <!-- Badge -->
                            <div class="absolute top-4 right-4 rounded-full bg-yellow-500 px-3 py-1 text-sm font-bold text-gray-900">
                                Core Feature
                            </div>

                            <!-- Content -->
                            <div class="p-8">
                                <div class="mb-8">
                                    <h3 class="mb-2 text-3xl font-bold text-white">CISSP Diagnostic</h3>
                                    <p class="text-gray-400">Comprehensive Assessment Platform</p>
                                </div>

                                <div class="mb-8 space-y-4">
                                    <div class="flex items-center text-gray-300">
                                        <svg class="mr-3 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"
                                            ></path>
                                        </svg>
                                        <span>Real-time Assessment</span>
                                    </div>
                                    <div class="flex items-center text-gray-300">
                                        <svg class="mr-3 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"
                                            ></path>
                                        </svg>
                                        <span>Detailed Analytics</span>
                                    </div>
                                    <div class="flex items-center text-gray-300">
                                        <svg class="mr-3 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"
                                            ></path>
                                        </svg>
                                        <span>Professional Reports</span>
                                    </div>
                                </div>

                                <Link
                                    :href="typeof route !== 'undefined' ? route('pbq.demo') : '/pbq'"
                                    class="block w-full transform rounded-xl bg-white py-3 text-center font-bold text-gray-900 transition-all duration-300 hover:scale-105 hover:bg-gray-100"
                                >
                                    Start PBQ Assessment
                                </Link>
                            </div>
                        </div>
                    </div>

                    <!-- Enterprise Compliance Card -->
                    <div class="group relative">
                        <div
                            class="absolute inset-0 rounded-3xl bg-linear-to-r from-purple-600 to-pink-600 opacity-75 blur-xl transition-opacity duration-300 group-hover:opacity-100"
                        ></div>
                        <div class="relative overflow-hidden rounded-3xl bg-linear-to-br from-gray-900 to-gray-800">
                            <!-- Badge -->
                            <div class="absolute top-4 right-4 rounded-full bg-purple-500 px-3 py-1 text-sm font-bold text-white">Enterprise</div>

                            <!-- Content -->
                            <div class="p-8">
                                <div class="mb-8">
                                    <h3 class="mb-2 text-3xl font-bold text-white">Compliance</h3>
                                    <p class="text-gray-400">GDPR, SOX, HIPAA Ready</p>
                                </div>

                                <div class="mb-8 space-y-4">
                                    <div class="flex items-center text-gray-300">
                                        <svg class="mr-3 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"
                                            ></path>
                                        </svg>
                                        <span>Privacy Management</span>
                                    </div>
                                    <div class="flex items-center text-gray-300">
                                        <svg class="mr-3 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"
                                            ></path>
                                        </svg>
                                        <span>Audit Logging</span>
                                    </div>
                                    <div class="flex items-center text-gray-300">
                                        <svg class="mr-3 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                            <path
                                                fill-rule="evenodd"
                                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                                clip-rule="evenodd"
                                            ></path>
                                        </svg>
                                        <span>Enterprise Security</span>
                                    </div>
                                </div>

                                <Link
                                    :href="typeof route !== 'undefined' ? route('privacy.settings') : '/privacy/settings'"
                                    class="block w-full transform rounded-xl bg-white py-3 text-center font-bold text-gray-900 transition-all duration-300 hover:scale-105 hover:bg-gray-100"
                                >
                                    View Privacy
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- TESTIMONIALS -->
        <section class="bg-gray-800/50 py-24 transition-colors duration-300">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
                <div class="mb-20 text-center">
                    <h2 class="mb-6 text-4xl font-bold text-white md:text-5xl">Success Stories</h2>
                    <p class="mx-auto max-w-3xl text-xl text-gray-300">See what our learners have to say about their experience</p>
                </div>

                <div class="grid grid-cols-1 gap-8 md:grid-cols-3">
                    <!-- Testimonial 1 -->
                    <div class="relative">
                        <div class="absolute top-0 left-0 font-serif text-8xl text-blue-800 opacity-50">"</div>
                        <div class="relative rounded-3xl bg-gray-800 p-8 shadow-lg">
                            <div class="mb-4 flex">
                                <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20" v-for="i in 5" :key="i">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                    ></path>
                                </svg>
                            </div>
                            <p class="mb-6 text-gray-300 italic">
                                The diagnostic assessment provided clear insights into my security knowledge gaps. The detailed reports helped me
                                understand exactly where to focus.
                            </p>
                            <div class="flex items-center">
                                <img
                                    class="mr-4 h-12 w-12 rounded-full"
                                    src="https://ui-avatars.com/api/?name=Sarah+Johnson&background=3B82F6&color=fff"
                                    alt="Sarah Johnson"
                                />
                                <div>
                                    <div class="font-semibold text-white">Sarah Johnson</div>
                                    <div class="text-sm text-gray-400">Security Professional</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 2 -->
                    <div class="relative">
                        <div class="absolute top-0 left-0 font-serif text-8xl text-purple-800 opacity-50">"</div>
                        <div class="relative rounded-3xl bg-gray-800 p-8 shadow-lg">
                            <div class="mb-4 flex">
                                <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20" v-for="i in 5" :key="i">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                    ></path>
                                </svg>
                            </div>
                            <p class="mb-6 text-gray-300 italic">
                                The enterprise compliance features are exactly what we needed. Audit logging and privacy management tools save us
                                significant time.
                            </p>
                            <div class="flex items-center">
                                <img
                                    class="mr-4 h-12 w-12 rounded-full"
                                    src="https://ui-avatars.com/api/?name=Michael+Chen&background=A855F7&color=fff"
                                    alt="Michael Chen"
                                />
                                <div>
                                    <div class="font-semibold text-white">Michael Chen</div>
                                    <div class="text-sm text-gray-400">Cloud Security Specialist</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Testimonial 3 -->
                    <div class="relative">
                        <div class="absolute top-0 left-0 font-serif text-8xl text-green-800 opacity-50">"</div>
                        <div class="relative rounded-3xl bg-gray-800 p-8 shadow-lg">
                            <div class="mb-4 flex">
                                <svg class="h-5 w-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20" v-for="i in 5" :key="i">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"
                                    ></path>
                                </svg>
                            </div>
                            <p class="mb-6 text-gray-300 italic">
                                The diagnostic assessments give me confidence in my preparation. The detailed reporting shows exactly where I need to
                                focus.
                            </p>
                            <div class="flex items-center">
                                <img
                                    class="mr-4 h-12 w-12 rounded-full"
                                    src="https://ui-avatars.com/api/?name=Emily+Rodriguez&background=10B981&color=fff"
                                    alt="Emily Rodriguez"
                                />
                                <div>
                                    <div class="font-semibold text-white">Emily Rodriguez</div>
                                    <div class="text-sm text-gray-400">Security Analyst</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- FINAL CTA -->
        <section class="relative overflow-hidden py-24">
            <div class="absolute inset-0 bg-linear-to-r from-blue-600 via-purple-600 to-pink-600"></div>
            <div
                class="absolute inset-0 opacity-10"
                style="
                    background-image: url(&quot;data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23FFFFFF' fill-opacity='0.3'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E&quot;);
                "
            ></div>

            <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
                <h2 class="mb-6 text-4xl font-bold text-white md:text-5xl">Ready to Level Up Your Career?</h2>
                <p class="mx-auto mb-12 max-w-3xl text-xl leading-relaxed text-blue-100">
                    Start your cybersecurity journey today with professional diagnostics and enterprise compliance tools
                </p>
                <div class="flex flex-col items-center justify-center gap-4 sm:flex-row">
                    <Link
                        :href="typeof route !== 'undefined' ? route('register') : '/register'"
                        class="group transform rounded-2xl bg-white px-8 py-4 text-lg font-bold text-purple-600 shadow-lg transition-all duration-300 hover:scale-105 hover:bg-gray-100"
                    >
                        <span class="flex items-center">
                            Start Free Today
                            <svg
                                class="ml-2 h-5 w-5 transition-transform group-hover:translate-x-1"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                            </svg>
                        </span>
                    </Link>
                    <Link
                        :href="
                            typeof route !== 'undefined' && route().has('assessments.diagnostics.index')
                                ? route('assessments.diagnostics.index')
                                : '/diagnostics'
                        "
                        class="rounded-2xl border-2 border-white px-8 py-4 text-lg font-semibold text-white transition-all duration-300 hover:bg-white hover:text-purple-600"
                    >
                        Take Free Assessment
                    </Link>
                </div>
            </div>
        </section>
    </div>
</template>

<script setup lang="ts">
import AppLayout from '@/layouts/AppLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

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
</script>

<style scoped>
/* Blob animation */
@keyframes blob {
    0% {
        transform: translate(0px, 0px) scale(1);
    }
    33% {
        transform: translate(30px, -50px) scale(1.1);
    }
    66% {
        transform: translate(-20px, 20px) scale(0.9);
    }
    100% {
        transform: translate(0px, 0px) scale(1);
    }
}

.animate-blob {
    animation: blob 7s infinite;
}

.animation-delay-2000 {
    animation-delay: 2s;
}

.animation-delay-4000 {
    animation-delay: 4s;
}

/* Gradient animation */
@keyframes gradient {
    0%,
    100% {
        background-position: 0% 50%;
    }
    50% {
        background-position: 100% 50%;
    }
}

.animate-gradient {
    background-size: 300%;
    animation: gradient 6s ease infinite;
}

/* Fade in animations */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-fade-in-up {
    animation: fadeInUp 0.6s ease-out forwards;
}

.animation-delay-200 {
    animation-delay: 0.2s;
    opacity: 0;
}

.animation-delay-400 {
    animation-delay: 0.4s;
    opacity: 0;
}

.animation-delay-600 {
    animation-delay: 0.6s;
    opacity: 0;
}

.animation-delay-800 {
    animation-delay: 0.8s;
    opacity: 0;
}

/* Background size utility */
.bg-300\% {
    background-size: 300%;
}

.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
