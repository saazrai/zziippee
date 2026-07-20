<template>
    <LearnLayout>
        <Head title="Domain Tests" />

        <div :class="['min-h-screen px-6 pt-24 pb-6 transition-colors duration-300', isDarkMode ? 'bg-gray-900' : 'bg-gray-50']">
            <!-- Main Content -->
            <div class="mx-auto max-w-6xl">
                <!-- Header -->
                <div
                    :class="[
                        'mb-8 rounded-2xl border p-8 shadow-sm transition-colors duration-300',
                        isDarkMode ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white',
                    ]"
                >
                    <div>
                        <h1 :class="['mb-2 text-3xl font-bold transition-colors duration-300', isDarkMode ? 'text-white' : 'text-gray-900']">
                            Domain Tests
                        </h1>
                        <p :class="['transition-colors duration-300', isDarkMode ? 'text-gray-400' : 'text-gray-600']">
                            Test your knowledge across all domains in {{ course.name }}
                        </p>
                    </div>
                </div>

                <!-- Domain Tests Grid -->
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                    <div
                        v-for="domain in domains"
                        :key="domain.id"
                        :class="[
                            'flex flex-col overflow-hidden rounded-2xl border shadow-sm transition-all duration-200 hover:shadow-md',
                            isDarkMode ? 'border-gray-700 bg-gray-800 hover:border-gray-600' : 'border-gray-200 bg-white',
                        ]"
                    >
                        <!-- Domain Header -->
                        <div
                            :class="['flex-shrink-0 border-b p-6 transition-colors duration-300', isDarkMode ? 'border-gray-700' : 'border-gray-100']"
                        >
                            <div class="mb-4 flex items-start justify-between">
                                <div class="flex items-center space-x-4">
                                    <div
                                        class="flex h-12 w-12 items-center justify-center rounded-xl bg-gradient-to-r from-blue-500 to-purple-500 text-lg font-bold text-white shadow-lg"
                                    >
                                        {{ domain.number }}
                                    </div>
                                    <div>
                                        <h3
                                            :class="[
                                                'mb-1 text-lg font-semibold transition-colors duration-300',
                                                isDarkMode ? 'text-white' : 'text-gray-900',
                                            ]"
                                        >
                                            {{ domain.name }}
                                        </h3>
                                        <p
                                            v-if="domain.description"
                                            :class="['text-sm transition-colors duration-300', isDarkMode ? 'text-gray-400' : 'text-gray-600']"
                                        >
                                            {{ domain.description.length > 60 ? domain.description.substring(0, 60) + '...' : domain.description }}
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Domain Stats -->
                            <div class="grid grid-cols-2 gap-4">
                                <div
                                    :class="[
                                        'rounded-lg p-3 text-center transition-colors duration-300',
                                        isDarkMode ? 'bg-blue-900/30' : 'bg-blue-50',
                                    ]"
                                >
                                    <div
                                        :class="['text-2xl font-bold transition-colors duration-300', isDarkMode ? 'text-blue-400' : 'text-blue-600']"
                                    >
                                        {{ domain.questions_count }}
                                    </div>
                                    <div
                                        :class="[
                                            'text-xs font-medium transition-colors duration-300',
                                            isDarkMode ? 'text-blue-400' : 'text-blue-600',
                                        ]"
                                    >
                                        Questions
                                    </div>
                                </div>
                                <div
                                    :class="[
                                        'rounded-lg p-3 text-center transition-colors duration-300',
                                        isDarkMode ? 'bg-green-900/30' : 'bg-green-50',
                                    ]"
                                >
                                    <div
                                        :class="[
                                            'text-2xl font-bold transition-colors duration-300',
                                            isDarkMode ? 'text-green-400' : 'text-green-600',
                                        ]"
                                    >
                                        {{ domain.lessons.length }}
                                    </div>
                                    <div
                                        :class="[
                                            'text-xs font-medium transition-colors duration-300',
                                            isDarkMode ? 'text-green-400' : 'text-green-600',
                                        ]"
                                    >
                                        Lessons
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Test Status & Actions -->
                        <div class="flex flex-1 flex-col p-6">
                            <div v-if="getLatestAssessment(domain.id)" class="mb-4 flex-shrink-0">
                                <div class="mb-3 flex items-center justify-between">
                                    <span
                                        :class="[
                                            'text-sm font-medium transition-colors duration-300',
                                            isDarkMode ? 'text-gray-300' : 'text-gray-700',
                                        ]"
                                        >Latest Attempt</span
                                    >
                                    <span
                                        :class="[
                                            getStatusBadgeClass(getLatestAssessment(domain.id).status),
                                            'rounded-full px-3 py-1 text-xs font-medium',
                                        ]"
                                    >
                                        {{ getStatusText(getLatestAssessment(domain.id).status) }}
                                    </span>
                                </div>

                                <div v-if="getLatestAssessment(domain.id).status === 'completed'" class="mb-4 space-y-2">
                                    <div class="flex items-center justify-between text-sm">
                                        <span :class="['transition-colors duration-300', isDarkMode ? 'text-gray-400' : 'text-gray-600']"
                                            >Score:</span
                                        >
                                        <span class="font-semibold" :class="getScoreColor(getAssessmentScore(getLatestAssessment(domain.id)))">
                                            {{ getAssessmentScore(getLatestAssessment(domain.id)) }}%
                                        </span>
                                    </div>
                                    <div class="flex items-center justify-between text-sm">
                                        <span :class="['transition-colors duration-300', isDarkMode ? 'text-gray-400' : 'text-gray-600']"
                                            >Correct:</span
                                        >
                                        <span :class="['font-medium transition-colors duration-300', isDarkMode ? 'text-gray-300' : 'text-gray-900']">
                                            {{ getLatestAssessment(domain.id).responses.filter((r) => r.is_correct).length }}/{{
                                                getLatestAssessment(domain.id).responses.length
                                            }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Action Buttons - Push to bottom -->
                            <div class="mt-auto space-y-3">
                                <template v-if="!getLatestAssessment(domain.id)">
                                    <!-- No assessment yet -->
                                    <Link
                                        :href="route('learn.domains.test.show', [product.slug, domain.slug])"
                                        class="inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-3 font-medium text-white transition-colors duration-200 hover:bg-blue-700"
                                    >
                                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
                                            />
                                        </svg>
                                        Start Domain Test
                                    </Link>
                                </template>

                                <template v-else-if="getLatestAssessment(domain.id).status === 'in_progress'">
                                    <!-- In progress assessment -->
                                    <Link
                                        :href="route('learn.domains.test.quiz', [product.slug, domain.slug, getLatestAssessment(domain.id).id])"
                                        class="inline-flex w-full items-center justify-center rounded-lg bg-green-600 px-4 py-3 font-medium text-white transition-colors duration-200 hover:bg-green-700"
                                    >
                                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                            />
                                        </svg>
                                        Continue Test
                                    </Link>
                                    <Link
                                        :href="route('learn.domains.test.show', [product.slug, domain.slug])"
                                        class="inline-flex w-full items-center justify-center rounded-lg border border-gray-300 px-4 py-2 font-medium text-gray-700 transition-colors duration-200 hover:bg-gray-50"
                                    >
                                        View Details
                                    </Link>
                                    <Link
                                        :href="route('learn.domains.test.attempts', [product.slug, domain.slug])"
                                        class="inline-flex w-full items-center justify-center rounded-lg border border-gray-300 px-4 py-2 font-medium text-gray-700 transition-colors duration-200 hover:bg-gray-50"
                                    >
                                        View All Attempts
                                    </Link>
                                </template>

                                <template v-else>
                                    <!-- Completed assessment -->
                                    <Link
                                        :href="route('learn.domains.test.review', [product.slug, domain.slug, getLatestAssessment(domain.id).id])"
                                        class="inline-flex w-full items-center justify-center rounded-lg bg-purple-600 px-4 py-3 font-medium text-white transition-colors duration-200 hover:bg-purple-700"
                                    >
                                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                            />
                                        </svg>
                                        Review Results
                                    </Link>
                                    <Link
                                        :href="route('learn.domains.test.show', [product.slug, domain.slug])"
                                        class="inline-flex w-full items-center justify-center rounded-lg border border-gray-300 px-4 py-2 font-medium text-gray-700 transition-colors duration-200 hover:bg-gray-50"
                                    >
                                        <svg class="mr-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                                            />
                                        </svg>
                                        Retake Test
                                    </Link>
                                    <Link
                                        :href="route('learn.domains.test.attempts', [product.slug, domain.slug])"
                                        class="inline-flex w-full items-center justify-center rounded-lg border border-gray-300 px-4 py-2 font-medium text-gray-700 transition-colors duration-200 hover:bg-gray-50"
                                    >
                                        View All Attempts
                                    </Link>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>

<script>
import { useTheme } from '@/composables/useTheme';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

export default {
    components: {
        Head,
        Link,
        LearnLayout,
    },
    setup() {
        const { isDark: isDarkMode } = useTheme();
        return { isDarkMode };
    },
    props: {
        product: Object,
        course: Object,
        domains: Array,
        latestAssessments: Object,
    },
    methods: {
        getLatestAssessment(domainId) {
            return this.latestAssessments[domainId] || null;
        },
        getStatusText(status) {
            const statusMap = {
                in_progress: 'In Progress',
                completed: 'Completed',
                paused: 'Paused',
            };
            return statusMap[status] || 'Not Started';
        },
        getStatusBadgeClass(status) {
            const classMap = {
                in_progress: 'bg-yellow-100 text-yellow-800',
                completed: 'bg-green-100 text-green-800',
                paused: 'bg-gray-100 text-gray-800',
            };
            return classMap[status] || 'bg-gray-100 text-gray-800';
        },
        getAssessmentScore(assessment) {
            if (!assessment || !assessment.responses || assessment.responses.length === 0) {
                return 0;
            }
            const correct = assessment.responses.filter((r) => r.is_correct).length;
            const total = assessment.responses.length;
            return Math.round((correct / total) * 100);
        },
        getScoreColor(score) {
            if (score >= 80) return 'text-green-600';
            if (score >= 70) return 'text-yellow-600';
            return 'text-red-600';
        },
    },
};
</script>
