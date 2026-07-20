<template>
    <LearnLayout
        :course="course"
        :product="product"
        page-title="Study notes"
        :back-url="route('learn.study-notes.index', product.slug)"
        back-text="Back to study notes"
        :show-blocks-sidebar="false"
        content-class="max-w-6xl mx-auto w-full"
    >
        <div class="space-y-8">
            <!-- Welcome Section -->
            <div class="rounded-2xl bg-gradient-to-r from-blue-600 to-indigo-700 p-6 text-white shadow-xl shadow-blue-900/20 md:p-8">
                <div class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-center">
                    <div class="flex-1">
                        <h2 class="mb-3 text-xl font-bold md:text-2xl">Welcome to Study Notes</h2>
                        <p class="mb-4 max-w-2xl text-sm text-blue-100 md:text-base">
                            Comprehensive, professional study materials designed to help you master cybersecurity concepts. Navigate through organized
                            content, track your progress, and achieve certification success.
                        </p>
                        <div class="flex flex-wrap items-center gap-4 md:gap-6">
                            <div class="flex items-center gap-2">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/20">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                                        ></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium">{{ getTotalTopics() }} Study Topics</span>
                            </div>
                            <div class="flex items-center gap-2">
                                <div class="flex h-8 w-8 items-center justify-center rounded-lg bg-white/20">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"
                                        ></path>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium">{{ course.domains?.length || 0 }} Domains</span>
                            </div>
                        </div>
                    </div>
                    <div class="hidden flex-shrink-0 lg:block">
                        <div class="flex h-24 w-24 items-center justify-center rounded-2xl bg-white/10 md:h-32 md:w-32">
                            <svg class="h-12 w-12 text-white/80 md:h-16 md:w-16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="1.5"
                                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
                                ></path>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Stats -->
            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 md:gap-6 lg:grid-cols-3">
                <div
                    class="rounded-2xl border border-slate-200/60 bg-white/80 p-4 shadow-lg shadow-slate-900/5 backdrop-blur-sm transition-all duration-300 hover:shadow-xl hover:shadow-slate-900/10 md:p-6"
                >
                    <div class="flex items-center gap-3 md:gap-4">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-green-500 to-emerald-600 md:h-12 md:w-12"
                        >
                            <svg class="h-5 w-5 text-white md:h-6 md:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                ></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xl font-bold text-slate-900 md:text-2xl">{{ getAvailableNotes() }}</p>
                            <p class="text-xs text-slate-600 md:text-sm">Notes Available</p>
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-slate-200/60 bg-white/80 p-4 shadow-lg shadow-slate-900/5 backdrop-blur-sm transition-all duration-300 hover:shadow-xl hover:shadow-slate-900/10 md:p-6"
                >
                    <div class="flex items-center gap-3 md:gap-4">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 md:h-12 md:w-12"
                        >
                            <svg class="h-5 w-5 text-white md:h-6 md:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"
                                ></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xl font-bold text-slate-900 md:text-2xl">{{ getEstimatedTime() }}</p>
                            <p class="text-xs text-slate-600 md:text-sm">Est. Study Time</p>
                        </div>
                    </div>
                </div>

                <div
                    class="rounded-2xl border border-slate-200/60 bg-white/80 p-4 shadow-lg shadow-slate-900/5 backdrop-blur-sm transition-all duration-300 hover:shadow-xl hover:shadow-slate-900/10 sm:col-span-2 md:p-6 lg:col-span-1"
                >
                    <div class="flex items-center gap-3 md:gap-4">
                        <div
                            class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-purple-500 to-violet-600 md:h-12 md:w-12"
                        >
                            <svg class="h-5 w-5 text-white md:h-6 md:w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xl font-bold text-slate-900 md:text-2xl">Advanced</p>
                            <p class="text-xs text-slate-600 md:text-sm">Content Level</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Domain Overview -->
            <div class="space-y-6">
                <div class="flex items-center justify-between">
                    <h3 class="text-2xl font-bold text-slate-900">Study Domains</h3>
                    <div class="text-sm text-slate-600">Click any domain to explore detailed study materials</div>
                </div>

                <div class="grid grid-cols-1 gap-6 lg:grid-cols-2">
                    <div
                        v-for="(domain, index) in course.domains"
                        :key="domain.id"
                        class="group cursor-pointer rounded-2xl border border-slate-200/60 bg-white/80 p-6 shadow-lg shadow-slate-900/5 backdrop-blur-sm transition-all duration-300 hover:shadow-xl hover:shadow-slate-900/10"
                        @click="scrollToDomain(domain.id)"
                    >
                        <div class="flex items-start gap-4">
                            <div
                                class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-br from-blue-500 to-indigo-600 transition-transform duration-300 group-hover:scale-110"
                            >
                                <span class="text-lg font-bold text-white">{{ index + 1 }}</span>
                            </div>
                            <div class="flex-1">
                                <h4
                                    :class="[
                                        'mb-2 text-lg font-semibold transition-colors duration-300 group-hover:text-blue-600',
                                        isDarkMode ? 'text-white' : 'text-gray-900',
                                    ]"
                                >
                                    {{ domain.name }}
                                </h4>
                                <div :class="['mb-3 flex items-center gap-4 text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                                    <span class="flex items-center gap-1">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                            ></path>
                                        </svg>
                                        {{ domain.lessons?.length || 0 }} lessons
                                    </span>
                                    <span class="flex items-center gap-1">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                                            ></path>
                                        </svg>
                                        {{ getDomainTopicCount(domain) }} topics
                                    </span>
                                </div>

                                <!-- Progress bar -->
                                <div :class="['mb-3 h-2 w-full rounded-full', isDarkMode ? 'bg-gray-700' : 'bg-gray-200']">
                                    <div
                                        class="h-2 rounded-full bg-gradient-to-r from-blue-500 to-indigo-600 transition-all duration-300"
                                        :style="{ width: getRandomProgress() + '%' }"
                                    ></div>
                                </div>

                                <!-- Topics preview -->
                                <div v-if="domain.lessons?.length" class="space-y-1">
                                    <div
                                        v-for="lesson in domain.lessons.slice(0, 2)"
                                        :key="lesson.id"
                                        :class="['text-xs', isDarkMode ? 'text-gray-500' : 'text-gray-500']"
                                    >
                                        {{ lesson.code }} - {{ lesson.topics?.length || 0 }} topics
                                    </div>
                                    <div v-if="domain.lessons.length > 2" :class="['text-xs', isDarkMode ? 'text-gray-600' : 'text-gray-400']">
                                        +{{ domain.lessons.length - 2 }} more lessons...
                                    </div>
                                </div>
                            </div>
                            <div class="opacity-0 transition-opacity duration-300 group-hover:opacity-100">
                                <svg
                                    :class="['h-5 w-5', isDarkMode ? 'text-gray-400' : 'text-gray-400']"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- How to Use -->
            <div
                :class="[
                    'rounded-2xl border p-8',
                    isDarkMode
                        ? 'border-gray-700 bg-gradient-to-r from-gray-800 to-gray-800/70'
                        : 'border-gray-200/60 bg-gradient-to-r from-gray-50 to-blue-50/50',
                ]"
            >
                <div class="max-w-4xl">
                    <h3 :class="['mb-4 text-xl font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">How to Use Study Notes</h3>
                    <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                        <div class="flex items-start gap-3">
                            <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-blue-500">
                                <span class="text-sm font-bold text-white">1</span>
                            </div>
                            <div>
                                <h4 :class="['mb-1 font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Navigate</h4>
                                <p :class="['text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                                    Use the sidebar to browse through domains, lessons, and topics.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-indigo-500">
                                <span class="text-sm font-bold text-white">2</span>
                            </div>
                            <div>
                                <h4 :class="['mb-1 font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Study</h4>
                                <p :class="['text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                                    Read comprehensive notes with examples and key points.
                                </p>
                            </div>
                        </div>
                        <div class="flex items-start gap-3">
                            <div class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-lg bg-purple-500">
                                <span class="text-sm font-bold text-white">3</span>
                            </div>
                            <div>
                                <h4 :class="['mb-1 font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Practice</h4>
                                <p :class="['text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                                    Test your knowledge with interactive quiz questions.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>

<script setup>
import LearnLayout from '@/layouts/LearnLayout.vue';
import { inject, ref } from 'vue';

const props = defineProps({
    course: Object,
    product: Object,
});

const isDarkMode = inject('isDarkMode', ref(false));

function getTotalTopics() {
    if (!props.course?.domains) return 0;
    return props.course.domains.reduce((total, domain) => {
        return (
            total +
            (domain.lessons?.reduce((lessonTotal, lesson) => {
                return lessonTotal + (lesson.topics?.length || 0);
            }, 0) || 0)
        );
    }, 0);
}

function getDomainTopicCount(domain) {
    if (!domain.lessons) return 0;
    return domain.lessons.reduce((total, lesson) => {
        return total + (lesson.topics?.length || 0);
    }, 0);
}

function getAvailableNotes() {
    return getTotalTopics(); // For now, assume all topics have notes
}

function getEstimatedTime() {
    const topics = getTotalTopics();
    const hoursPerTopic = 0.5; // 30 minutes per topic
    const totalHours = Math.round(topics * hoursPerTopic);
    return `${totalHours}h`;
}

function getRandomProgress() {
    // Generate a realistic progress between 20-80%
    return Math.floor(Math.random() * 60) + 20;
}

function scrollToDomain(domainId) {
    // Find the domain element in the sidebar and scroll to it
    const sidebarElement = document.querySelector('aside nav');
    const domainElement = document.querySelector(`[data-domain-id="${domainId}"]`);

    if (domainElement && sidebarElement) {
        // Scroll the sidebar to show the domain
        domainElement.scrollIntoView({
            behavior: 'smooth',
            block: 'center',
            inline: 'nearest',
        });

        // Add a subtle highlight effect
        domainElement.classList.add('ring-2', 'ring-blue-300', 'ring-opacity-75');
        setTimeout(() => {
            domainElement.classList.remove('ring-2', 'ring-blue-300', 'ring-opacity-75');
        }, 2000);
    }
}
</script>
