<template>
    <LearnLayout>
        <Head :title="`Domain ${domain.number}: ${domain.name} Test`" />

        <div class="min-h-screen px-6 pt-24 pb-6">
            <!-- Main Content -->
            <div class="mx-auto max-w-6xl">
                <!-- Header -->
                <div class="mb-8 rounded-2xl border border-gray-200 bg-white p-8 shadow-sm">
                    <div>
                        <div class="mb-3 flex items-center space-x-2 text-sm text-gray-500">
                            <Link :href="route('learn.domains.index', product.slug)" class="hover:text-gray-700">Domain Tests</Link>
                            <span>›</span>
                            <span class="text-gray-900">{{ domain.name }}</span>
                        </div>
                        <h1 class="mb-2 text-3xl font-bold text-gray-900">{{ domain.name }}</h1>
                        <p class="text-gray-600" v-if="domain.description">{{ domain.description }}</p>
                    </div>
                </div>

                <!-- Main Content Grid -->
                <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
                    <!-- Test Overview -->
                    <div class="space-y-6 lg:col-span-2">
                        <!-- Test Information Card -->
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                            <h2 class="mb-6 text-xl font-semibold text-gray-900">Test Overview</h2>

                            <div class="mb-6 grid grid-cols-1 gap-6 md:grid-cols-3">
                                <div class="rounded-xl bg-blue-50 p-4 text-center">
                                    <div class="text-3xl font-bold text-blue-600">{{ totalQuestions }}</div>
                                    <div class="text-sm font-medium text-blue-600">Total Questions</div>
                                </div>
                                <div class="rounded-xl bg-green-50 p-4 text-center">
                                    <div class="text-3xl font-bold text-green-600">{{ completedAssessments }}</div>
                                    <div class="text-sm font-medium text-green-600">Attempts</div>
                                </div>
                                <div class="rounded-xl bg-purple-50 p-4 text-center">
                                    <div class="text-3xl font-bold text-purple-600">{{ averageScore }}%</div>
                                    <div class="text-sm font-medium text-purple-600">Best Score</div>
                                </div>
                            </div>

                            <div class="prose prose-sm text-gray-600">
                                <p>
                                    This domain test covers all questions from the lessons within this domain. You'll be tested on your comprehensive
                                    understanding of the topics covered.
                                </p>
                                <ul class="mt-4">
                                    <li>All {{ totalQuestions }} questions from this domain</li>
                                    <li>Questions are presented in random order</li>
                                    <li>You can pause and resume the test</li>
                                    <li>Review your answers after completion</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Current Test Status -->
                        <div v-if="assessment" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                            <h2 class="mb-6 text-xl font-semibold text-gray-900">Current Test Status</h2>

                            <div class="mb-4 flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">Status</span>
                                <span :class="getStatusBadgeClass(assessment.status)" class="rounded-full px-3 py-1 text-sm font-medium">
                                    {{ getStatusText(assessment.status) }}
                                </span>
                            </div>

                            <div v-if="assessment.status === 'completed'" class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Score:</span>
                                    <span class="text-lg font-semibold" :class="getScoreColor(averageScore)"> {{ averageScore }}% </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Questions Answered:</span>
                                    <span class="font-medium">
                                        {{ assessment.responses ? assessment.responses.length : 0 }}/{{ totalQuestions }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Correct Answers:</span>
                                    <span class="font-medium text-green-600">
                                        {{ assessment.responses ? assessment.responses.filter((r) => r.is_correct).length : 0 }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Time Spent:</span>
                                    <span class="font-medium">
                                        {{ formatDuration(assessment.total_duration || 0) }}
                                    </span>
                                </div>
                            </div>

                            <div v-else-if="assessment.status === 'in_progress'" class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Progress:</span>
                                    <span class="font-medium">
                                        {{ assessment.responses ? assessment.responses.length : 0 }}/{{ totalQuestions }} questions
                                    </span>
                                </div>
                                <div class="h-2 w-full rounded-full bg-gray-200">
                                    <div class="h-2 rounded-full bg-blue-600" :style="{ width: getProgressPercentage() + '%' }"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Panel -->
                    <div class="space-y-6">
                        <!-- Primary Action Card -->
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-sm">
                            <h3 class="mb-4 text-lg font-semibold text-gray-900">Take Test</h3>

                            <div class="space-y-4">
                                <template v-if="!assessment">
                                    <!-- No assessment yet -->
                                    <p class="mb-4 text-sm text-gray-600">
                                        Ready to test your knowledge of this domain? Click below to start your test.
                                    </p>
                                    <form @submit.prevent="startTest" class="space-y-4">
                                        <button
                                            type="submit"
                                            :disabled="totalQuestions === 0"
                                            class="inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-6 py-3 font-medium text-white transition-colors duration-200 hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-50 disabled:hover:bg-blue-600"
                                        >
                                            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
                                                />
                                            </svg>
                                            {{ totalQuestions === 0 ? 'No Questions Available' : 'Start Domain Test' }}
                                        </button>
                                    </form>
                                </template>

                                <template v-else-if="assessment.status === 'in_progress'">
                                    <!-- In progress assessment -->
                                    <p class="mb-4 text-sm text-gray-600">You have a test in progress. Continue where you left off.</p>
                                    <Link
                                        :href="route('learn.domains.test.quiz', [product.slug, domain.slug, assessment.id])"
                                        class="inline-flex w-full items-center justify-center rounded-lg bg-green-600 px-6 py-3 font-medium text-white transition-colors duration-200 hover:bg-green-700"
                                    >
                                        <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                                stroke-width="2"
                                                d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                            />
                                        </svg>
                                        Continue Test
                                    </Link>
                                </template>

                                <template v-else>
                                    <!-- Completed assessment -->
                                    <p class="mb-4 text-sm text-gray-600">You've completed this domain test. Review your results or take it again.</p>
                                    <div class="space-y-3">
                                        <Link
                                            :href="route('learn.domains.test.review', [product.slug, domain.slug, assessment.id])"
                                            class="inline-flex w-full items-center justify-center rounded-lg bg-purple-600 px-6 py-3 font-medium text-white transition-colors duration-200 hover:bg-purple-700"
                                        >
                                            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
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
                                            :href="route('learn.domains.test.attempts', [product.slug, domain.slug])"
                                            class="inline-flex w-full items-center justify-center rounded-lg border border-gray-300 px-6 py-3 font-medium text-gray-700 transition-colors duration-200 hover:bg-gray-50"
                                        >
                                            <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                                />
                                            </svg>
                                            View All Attempts
                                        </Link>
                                        <form @submit.prevent="retakeTest" class="w-full">
                                            <button
                                                type="submit"
                                                class="inline-flex w-full items-center justify-center rounded-lg border border-gray-300 px-6 py-3 font-medium text-gray-700 transition-colors duration-200 hover:bg-gray-50"
                                            >
                                                <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"
                                                    />
                                                </svg>
                                                Retake Test
                                            </button>
                                        </form>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <!-- Test Tips -->
                        <div class="rounded-2xl border border-blue-200 bg-blue-50 p-6">
                            <h3 class="mb-3 text-lg font-semibold text-blue-900">Test Tips</h3>
                            <ul class="space-y-2 text-sm text-blue-800">
                                <li class="flex items-start">
                                    <svg class="mt-0.5 mr-2 h-4 w-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    Read each question carefully
                                </li>
                                <li class="flex items-start">
                                    <svg class="mt-0.5 mr-2 h-4 w-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    You can pause and resume anytime
                                </li>
                                <li class="flex items-start">
                                    <svg class="mt-0.5 mr-2 h-4 w-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    Review explanations after completion
                                </li>
                                <li class="flex items-start">
                                    <svg class="mt-0.5 mr-2 h-4 w-4 text-blue-600" fill="currentColor" viewBox="0 0 20 20">
                                        <path
                                            fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd"
                                        />
                                    </svg>
                                    Take your time - there's no time limit
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>

<script>
import LearnLayout from '@/layouts/LearnLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

export default {
    components: {
        Head,
        Link,
        LearnLayout,
    },
    props: {
        product: Object,
        course: Object,
        domain: Object,
        assessment: Object,
        totalQuestions: Number,
        completedAssessments: Number,
        averageScore: Number,
    },
    methods: {
        startTest() {
            this.$inertia.post(this.route('learn.domains.test.start', [this.product.slug, this.domain.slug]));
        },
        retakeTest() {
            this.$inertia.post(this.route('learn.domains.test.start', [this.product.slug, this.domain.slug]));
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
        getScoreColor(score) {
            if (score >= 80) return 'text-green-600';
            if (score >= 70) return 'text-yellow-600';
            return 'text-red-600';
        },
        getProgressPercentage() {
            if (!this.assessment || !this.assessment.responses || this.totalQuestions === 0) {
                return 0;
            }
            return Math.round((this.assessment.responses.length / this.totalQuestions) * 100);
        },
        formatDuration(seconds) {
            const hours = Math.floor(seconds / 3600);
            const minutes = Math.floor((seconds % 3600) / 60);
            const secs = seconds % 60;

            if (hours > 0) {
                return `${hours}h ${minutes}m ${secs}s`;
            } else if (minutes > 0) {
                return `${minutes}m ${secs}s`;
            } else {
                return `${secs}s`;
            }
        },
    },
};
</script>
