<template>
    <Head :title="`Resources - ${product.name}`" />

    <LearnLayout
        :course="course"
        :product="product"
        :page-title="`Resources — ${product.name}`"
        :back-url="route('learn.product', product.slug)"
        back-text="Back to course home"
        :show-blocks-sidebar="false"
        content-class="max-w-7xl mx-auto w-full p-6"
    >
        <div :class="['min-h-screen w-full', isDarkMode ? 'bg-gray-900' : 'bg-gray-50']">
            <!-- Header -->
            <div class="mb-8">
                <h1 :class="['mb-2 text-3xl font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">Learn resources</h1>
                <p :class="['text-lg', isDarkMode ? 'text-gray-300' : 'text-gray-600']">
                    Explore videos, documents, and flashcards to support how you learn
                </p>
            </div>

            <!-- Resource Cards Grid -->
            <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-3">
                <!-- Videos Card -->
                <Link
                    :href="route('learn.resources.videos', { product: product.slug })"
                    :class="[
                        'group relative overflow-hidden rounded-2xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-xl',
                        isDarkMode ? 'bg-gray-800' : 'bg-white',
                    ]"
                >
                    <div class="p-8">
                        <!-- Icon -->
                        <div
                            :class="[
                                'mb-4 flex h-16 w-16 items-center justify-center rounded-full transition-colors',
                                isDarkMode ? 'bg-blue-900/50 group-hover:bg-blue-800/50' : 'bg-blue-100 group-hover:bg-blue-200',
                            ]"
                        >
                            <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"
                                ></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                        </div>

                        <!-- Content -->
                        <h2 :class="['mb-2 text-2xl font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">Video Library</h2>
                        <p :class="['mb-4', isDarkMode ? 'text-gray-400' : 'text-gray-600']">Watch expert-led video tutorials and lectures</p>

                        <!-- Stats -->
                        <div class="flex items-center justify-between">
                            <span :class="['text-3xl font-bold', isDarkMode ? 'text-blue-400' : 'text-blue-600']">
                                {{ stats.videos }}
                            </span>
                            <span :class="['text-sm', isDarkMode ? 'text-gray-500' : 'text-gray-400']"> Videos Available </span>
                        </div>

                        <!-- Arrow Icon -->
                        <div class="absolute right-4 bottom-4 translate-x-2 transform transition-transform group-hover:translate-x-0">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Gradient Overlay -->
                    <div
                        class="absolute inset-0 bg-gradient-to-br from-blue-600/10 to-transparent opacity-0 transition-opacity group-hover:opacity-100"
                    ></div>
                </Link>

                <!-- Documents Card -->
                <Link
                    :href="route('learn.resources.documents', { product: product.slug })"
                    :class="[
                        'group relative overflow-hidden rounded-2xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-xl',
                        isDarkMode ? 'bg-gray-800' : 'bg-white',
                    ]"
                >
                    <div class="p-8">
                        <!-- Icon -->
                        <div
                            :class="[
                                'mb-4 flex h-16 w-16 items-center justify-center rounded-full transition-colors',
                                isDarkMode ? 'bg-green-900/50 group-hover:bg-green-800/50' : 'bg-green-100 group-hover:bg-green-200',
                            ]"
                        >
                            <svg class="h-8 w-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                ></path>
                            </svg>
                        </div>

                        <!-- Content -->
                        <h2 :class="['mb-2 text-2xl font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">Documents</h2>
                        <p :class="['mb-4', isDarkMode ? 'text-gray-400' : 'text-gray-600']">Access study guides, PDFs, and reference materials</p>

                        <!-- Stats -->
                        <div class="flex items-center justify-between">
                            <span :class="['text-3xl font-bold', isDarkMode ? 'text-green-400' : 'text-green-600']">
                                {{ stats.documents }}
                            </span>
                            <span :class="['text-sm', isDarkMode ? 'text-gray-500' : 'text-gray-400']"> Documents Available </span>
                        </div>

                        <!-- Arrow Icon -->
                        <div class="absolute right-4 bottom-4 translate-x-2 transform transition-transform group-hover:translate-x-0">
                            <svg class="h-6 w-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Gradient Overlay -->
                    <div
                        class="absolute inset-0 bg-gradient-to-br from-green-600/10 to-transparent opacity-0 transition-opacity group-hover:opacity-100"
                    ></div>
                </Link>

                <!-- Flashcards Card -->
                <Link
                    :href="route('learn.resources.flashcards', { product: product.slug })"
                    :class="[
                        'group relative overflow-hidden rounded-2xl shadow-lg transition-all duration-300 hover:scale-105 hover:shadow-xl',
                        isDarkMode ? 'bg-gray-800' : 'bg-white',
                    ]"
                >
                    <div class="p-8">
                        <!-- Icon -->
                        <div
                            :class="[
                                'mb-4 flex h-16 w-16 items-center justify-center rounded-full transition-colors',
                                isDarkMode ? 'bg-purple-900/50 group-hover:bg-purple-800/50' : 'bg-purple-100 group-hover:bg-purple-200',
                            ]"
                        >
                            <svg class="h-8 w-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
                                ></path>
                            </svg>
                        </div>

                        <!-- Content -->
                        <h2 :class="['mb-2 text-2xl font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">Flashcards</h2>
                        <p :class="['mb-4', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                            Practice with interactive flashcards and spaced repetition
                        </p>

                        <!-- Stats -->
                        <div class="flex items-center justify-between">
                            <span :class="['text-3xl font-bold', isDarkMode ? 'text-purple-400' : 'text-purple-600']">
                                {{ stats.flashcards }}
                            </span>
                            <span :class="['text-sm', isDarkMode ? 'text-gray-500' : 'text-gray-400']"> Flashcards Available </span>
                        </div>

                        <!-- Arrow Icon -->
                        <div class="absolute right-4 bottom-4 translate-x-2 transform transition-transform group-hover:translate-x-0">
                            <svg class="h-6 w-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </div>
                    </div>

                    <!-- Gradient Overlay -->
                    <div
                        class="absolute inset-0 bg-gradient-to-br from-purple-600/10 to-transparent opacity-0 transition-opacity group-hover:opacity-100"
                    ></div>
                </Link>
            </div>

            <!-- Quick Access Section -->
            <div :class="['rounded-2xl p-6', isDarkMode ? 'bg-gray-800' : 'bg-white']">
                <h2 :class="['mb-4 text-xl font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">Quick Access</h2>

                <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-3">
                    <!-- Recent Videos -->
                    <div :class="['rounded-lg border p-4', isDarkMode ? 'border-gray-700 bg-gray-900/50' : 'border-gray-200 bg-gray-50']">
                        <div class="mb-3 flex items-center space-x-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100">
                                <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                    ></path>
                                </svg>
                            </div>
                            <h3 :class="['font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Recently Added Videos</h3>
                        </div>
                        <Link
                            :href="route('learn.resources.videos', { product: product.slug })"
                            class="text-sm font-medium text-blue-600 hover:text-blue-700"
                        >
                            View all videos →
                        </Link>
                    </div>

                    <!-- Popular Documents -->
                    <div :class="['rounded-lg border p-4', isDarkMode ? 'border-gray-700 bg-gray-900/50' : 'border-gray-200 bg-gray-50']">
                        <div class="mb-3 flex items-center space-x-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-green-100">
                                <svg class="h-5 w-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"
                                    ></path>
                                </svg>
                            </div>
                            <h3 :class="['font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Popular Documents</h3>
                        </div>
                        <Link
                            :href="route('learn.resources.documents', { product: product.slug })"
                            class="text-sm font-medium text-green-600 hover:text-green-700"
                        >
                            Browse documents →
                        </Link>
                    </div>

                    <!-- Flashcard Decks -->
                    <div :class="['rounded-lg border p-4', isDarkMode ? 'border-gray-700 bg-gray-900/50' : 'border-gray-200 bg-gray-50']">
                        <div class="mb-3 flex items-center space-x-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-full bg-purple-100">
                                <svg class="h-5 w-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                </svg>
                            </div>
                            <h3 :class="['font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Study with Flashcards</h3>
                        </div>
                        <Link
                            :href="route('learn.resources.flashcards', { product: product.slug })"
                            class="text-sm font-medium text-purple-600 hover:text-purple-700"
                        >
                            Start practicing →
                        </Link>
                    </div>
                </div>
            </div>

            <!-- Learn tips -->
            <div
                :class="[
                    'mt-8 rounded-2xl border p-6',
                    isDarkMode
                        ? 'border-blue-800/50 bg-gradient-to-r from-blue-900/20 to-purple-900/20'
                        : 'border-blue-200 bg-gradient-to-r from-blue-50 to-purple-50',
                ]"
            >
                <h3 :class="['mb-3 text-lg font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">💡 Learn tips</h3>
                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                    <div>
                        <h4 :class="['mb-1 font-semibold', isDarkMode ? 'text-blue-300' : 'text-blue-700']">Watch Videos First</h4>
                        <p :class="['text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-600']">
                            Start with video content to get visual explanations of complex concepts
                        </p>
                    </div>
                    <div>
                        <h4 :class="['mb-1 font-semibold', isDarkMode ? 'text-green-300' : 'text-green-700']">Reference Documents</h4>
                        <p :class="['text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-600']">
                            Use documents for in-depth study and as quick reference guides
                        </p>
                    </div>
                    <div>
                        <h4 :class="['mb-1 font-semibold', isDarkMode ? 'text-purple-300' : 'text-purple-700']">Practice with Flashcards</h4>
                        <p :class="['text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-600']">
                            Reinforce your knowledge with spaced repetition flashcard practice
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>

<script setup>
import { useTheme } from '@/composables/useTheme';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

const { isDark } = useTheme();
const isDarkMode = isDark;

const props = defineProps({
    product: Object,
    course: Object,
    stats: {
        type: Object,
        default: () => ({
            videos: 0,
            documents: 0,
            flashcards: 0,
        }),
    },
});
</script>

<style scoped>
/* Smooth hover transitions */
.group:hover {
    transform: translateY(-4px);
}

/* Card shadow enhancement on hover */
.group:hover {
    box-shadow:
        0 20px 25px -5px rgba(0, 0, 0, 0.1),
        0 10px 10px -5px rgba(0, 0, 0, 0.04);
}

/* Dark mode shadow enhancement */
.dark .group:hover {
    box-shadow:
        0 20px 25px -5px rgba(0, 0, 0, 0.5),
        0 10px 10px -5px rgba(0, 0, 0, 0.3);
}
</style>
