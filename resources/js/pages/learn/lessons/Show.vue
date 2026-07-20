<template>
    <div class="min-h-screen bg-gradient-to-br from-slate-50 to-blue-50">
        <!-- Hero Section -->
        <div class="relative mb-8 overflow-hidden rounded-2xl bg-white shadow-xl">
            <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-purple-600 opacity-5"></div>
            <div class="relative px-8 py-12">
                <div class="max-w-4xl">
                    <!-- Breadcrumb -->
                    <nav class="mb-6 flex items-center space-x-2 text-sm text-gray-600">
                        <Link :href="route('lessons', { product: product.slug })" class="flex items-center transition-colors hover:text-blue-600">
                            <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                            </svg>
                            Quiz Modules
                        </Link>
                        <span class="text-gray-400">/</span>
                        <span class="font-medium text-gray-900">{{ lesson?.name || '' }}</span>
                    </nav>

                    <div class="flex items-center justify-between">
                        <div class="mb-4 flex items-center">
                            <div
                                class="mr-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-r from-blue-500 to-purple-500 shadow-lg"
                            >
                                <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                    ></path>
                                </svg>
                            </div>
                            <div>
                                <h1 class="mb-2 text-4xl font-bold text-gray-900">{{ lesson?.name || '' }}</h1>
                                <div class="flex items-center space-x-4 text-lg text-gray-600">
                                    <span class="flex items-center">
                                        <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                        {{ total_questions }} questions
                                    </span>
                                    <span v-if="assessments?.length" class="flex items-center">
                                        <svg class="mr-2 h-5 w-5" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M5 13l4 4L19 7" />
                                        </svg>
                                        {{ assessments.length }} attempt{{ assessments.length !== 1 ? 's' : '' }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-4">
                            <button
                                @click="startQuiz"
                                class="inline-flex transform items-center rounded-xl border border-transparent bg-gradient-to-r from-green-500 to-green-600 px-8 py-4 text-lg font-medium text-white shadow-lg transition-all duration-200 hover:-translate-y-1 hover:from-green-600 hover:to-green-700 hover:shadow-xl focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:outline-none"
                            >
                                <svg class="mr-2 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a2 2 0 011.414.586l.828.828a2 2 0 002.828 0l.828-.828a2 2 0 011.414-.586H18M7 9a2 2 0 012-2h6a2 2 0 012 2v10a2 2 0 01-2-2V9z"
                                    />
                                </svg>
                                Start Quiz
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <template v-if="assessments?.length">
            <!-- Main Content Grid -->
            <div class="mb-8 grid grid-cols-1 gap-8 lg:grid-cols-3">
                <!-- Left Column: Progress & Score -->
                <div class="space-y-8 lg:col-span-2">
                    <!-- Overall Progress Card -->
                    <div class="rounded-2xl bg-white p-8 shadow-lg">
                        <div class="mb-6 flex items-center justify-between">
                            <h2 class="text-2xl font-bold text-gray-900">Latest Attempt Progress</h2>
                            <div class="text-sm text-gray-500">
                                {{ new Date(selectedAssessment?.updated_at).toLocaleDateString() }}
                            </div>
                        </div>

                        <!-- Progress Visualization -->
                        <div class="mb-8 flex items-center">
                            <div class="relative mr-8 h-32 w-32">
                                <svg class="h-32 w-32 -rotate-90 transform" viewBox="0 0 100 100">
                                    <circle cx="50" cy="50" r="45" stroke="#e5e7eb" stroke-width="8" fill="transparent" />
                                    <circle
                                        cx="50"
                                        cy="50"
                                        r="45"
                                        :stroke="getProgressColor(summary.progressPercentage)"
                                        stroke-width="8"
                                        fill="transparent"
                                        :stroke-dasharray="`${(summary.progressPercentage * 282.74) / 100} 282.74`"
                                        stroke-linecap="round"
                                        class="transition-all duration-1000"
                                    />
                                </svg>
                                <div class="absolute inset-0 flex items-center justify-center">
                                    <div class="text-center">
                                        <div class="text-2xl font-bold text-gray-900">{{ summary.progressPercentage }}%</div>
                                        <div class="text-sm text-gray-600">Complete</div>
                                    </div>
                                </div>
                            </div>

                            <div class="flex-1">
                                <div class="grid grid-cols-2 gap-6">
                                    <div class="rounded-xl bg-gray-50 p-4 text-center">
                                        <div class="text-3xl font-bold text-blue-600">{{ attempted }}</div>
                                        <div class="text-sm text-gray-600">Answered</div>
                                    </div>
                                    <div class="rounded-xl bg-gray-50 p-4 text-center">
                                        <div class="text-3xl font-bold text-gray-600">{{ total_questions }}</div>
                                        <div class="text-sm text-gray-600">Total</div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Progress Bar -->
                        <div class="mb-6">
                            <div class="mb-2 flex justify-between text-sm text-gray-600">
                                <span>Question Progress</span>
                                <span>{{ attempted }} of {{ total_questions }} questions</span>
                            </div>
                            <div class="h-4 w-full rounded-full bg-gray-200">
                                <div
                                    class="h-4 rounded-full transition-all duration-1000"
                                    :class="getProgressColorClass(summary.progressPercentage)"
                                    :style="`width: ${summary.progressPercentage}%`"
                                ></div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex space-x-4">
                            <Link
                                v-if="hasPendingQuestions"
                                method="post"
                                :href="resumeUrl"
                                class="inline-flex flex-1 items-center justify-center rounded-xl border border-transparent bg-gradient-to-r from-green-500 to-green-600 px-6 py-3 text-base font-medium text-white shadow-md transition-all duration-200 hover:from-green-600 hover:to-green-700 hover:shadow-lg focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:outline-none"
                            >
                                <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a2 2 0 011.414.586l.828.828a2 2 0 002.828 0l.828-.828a2 2 0 011.414-.586H18M7 9a2 2 0 012-2h6a2 2 0 012 2v10a2 2 0 01-2-2V9z"
                                    />
                                </svg>
                                Resume Quiz
                            </Link>

                            <Link
                                v-if="attempted > 0"
                                :href="route('assessment.review', [product.slug, lesson.slug, selectedAssessment.id])"
                                class="inline-flex flex-1 items-center justify-center rounded-xl border border-gray-300 bg-white px-6 py-3 text-base font-medium text-gray-700 shadow-md transition-all duration-200 hover:bg-gray-50 hover:shadow-lg focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                            >
                                <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                </svg>
                                Review Quiz
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Score Card -->
                <div class="space-y-8">
                    <!-- Score Card -->
                    <div class="rounded-2xl bg-white p-8 shadow-lg">
                        <h3 class="mb-6 text-xl font-bold text-gray-900">Performance Score</h3>

                        <!-- Large Score Display -->
                        <div class="mb-8 text-center">
                            <div
                                class="mb-2 text-6xl font-bold"
                                :class="
                                    summary.score_percentage >= (product?.course?.exam_setting?.percentage ?? 70) ? 'text-green-500' : 'text-red-500'
                                "
                            >
                                {{ summary.score_percentage }}%
                            </div>
                            <div class="text-lg text-gray-600">Accuracy</div>
                            <div
                                class="mt-2 inline-flex items-center rounded-full px-3 py-1 text-sm font-medium"
                                :class="
                                    summary.score_percentage >= (product?.course?.exam_setting?.percentage ?? 70)
                                        ? 'bg-green-100 text-green-800'
                                        : 'bg-red-100 text-red-800'
                                "
                            >
                                {{ summary.score_percentage >= (product?.course?.exam_setting?.percentage ?? 70) ? 'Passing' : 'Needs Improvement' }}
                            </div>
                        </div>

                        <!-- Score Details -->
                        <div class="space-y-4">
                            <div class="flex items-center justify-between rounded-lg bg-gray-50 p-3">
                                <span class="text-sm font-medium text-gray-700">Exam Date</span>
                                <span class="text-sm text-gray-900">{{ new Date(selectedAssessment?.updated_at).toLocaleString() }}</span>
                            </div>
                            <div class="flex items-center justify-between rounded-lg bg-gray-50 p-3">
                                <span class="text-sm font-medium text-gray-700">Total Duration</span>
                                <span class="text-sm text-gray-900">{{ formatTime(summary.duration_seconds) }}</span>
                            </div>
                            <div class="flex items-center justify-between rounded-lg bg-gray-50 p-3">
                                <span class="text-sm font-medium text-gray-700">Avg. Answer Time</span>
                                <span class="text-sm text-gray-900">{{ formatTime(summary.average_response_time) }}</span>
                            </div>
                            <div class="flex items-center justify-between rounded-lg bg-green-50 p-3">
                                <span class="text-sm font-medium text-green-700">Avg. Correct Time</span>
                                <span class="text-sm text-green-900">{{ formatTime(summary.average_correct_time) }}</span>
                            </div>
                            <div class="flex items-center justify-between rounded-lg bg-red-50 p-3">
                                <span class="text-sm font-medium text-red-700">Avg. Incorrect Time</span>
                                <span class="text-sm text-red-900">{{ formatTime(summary.average_incorrect_time) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Previous Attempts Section -->
            <div class="overflow-hidden rounded-2xl bg-white shadow-lg">
                <div class="border-b border-gray-200 px-8 py-6">
                    <h2 class="text-2xl font-bold text-gray-900">Previous Attempts</h2>
                    <p class="mt-1 text-gray-600">Track your progress over time</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-8 py-4 text-left text-sm font-semibold tracking-wider text-gray-700 uppercase">Date & Time</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold tracking-wider text-gray-700 uppercase">Status</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold tracking-wider text-gray-700 uppercase">Questions</th>
                                <th class="px-6 py-4 text-left text-sm font-semibold tracking-wider text-gray-700 uppercase">Score</th>
                                <th class="hidden px-6 py-4 text-left text-sm font-semibold tracking-wider text-gray-700 uppercase md:table-cell">
                                    Duration
                                </th>
                                <th class="hidden px-6 py-4 text-left text-sm font-semibold tracking-wider text-gray-700 uppercase lg:table-cell">
                                    Avg. Time
                                </th>
                                <th class="px-6 py-4 text-center text-sm font-semibold tracking-wider text-gray-700 uppercase">Action</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                            <tr
                                v-for="(item, index) in assessments"
                                :key="item.id"
                                @click="selectAssessment(item)"
                                class="cursor-pointer transition-all duration-200"
                                :class="[
                                    item.id === selectedAssessment.id
                                        ? 'border-l-4 border-blue-500 bg-blue-50 shadow-md'
                                        : 'hover:bg-gray-50 hover:shadow-sm',
                                ]"
                            >
                                <td class="px-8 py-6">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ new Date(item.updated_at).toLocaleDateString() }}
                                    </div>
                                    <div class="text-sm text-gray-500">
                                        {{ new Date(item.updated_at).toLocaleTimeString() }}
                                    </div>
                                </td>
                                <td class="px-6 py-6">
                                    <div class="flex items-center">
                                        <div class="mr-3 h-2 w-2 flex-shrink-0 rounded-full" :class="getStatusColor(item.status)"></div>
                                        <span
                                            class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium capitalize"
                                            :class="getStatusBadgeClass(item.status)"
                                        >
                                            {{ item.status }}
                                        </span>
                                    </div>
                                </td>
                                <td class="px-6 py-6">
                                    <div class="text-sm font-medium text-gray-900">{{ item.responses?.length || 0 }} / {{ total_questions }}</div>
                                    <div class="text-sm text-gray-500">
                                        {{ Math.round(((item.responses?.length || 0) / total_questions) * 100) }}% complete
                                    </div>
                                </td>
                                <td class="px-6 py-6">
                                    <div
                                        class="text-sm font-bold"
                                        :class="
                                            item.score_percentage >= (product?.course?.exam_setting?.percentage ?? 70)
                                                ? 'text-green-600'
                                                : 'text-red-600'
                                        "
                                    >
                                        {{ item.score_percentage }}%
                                    </div>
                                </td>
                                <td class="hidden px-6 py-6 md:table-cell">
                                    <div class="text-sm text-gray-900">{{ formatTime(item.duration_seconds) }}</div>
                                </td>
                                <td class="hidden px-6 py-6 lg:table-cell">
                                    <div class="text-sm text-gray-900">{{ formatTime(item.average_response_time) }}</div>
                                </td>
                                <td class="px-6 py-6 text-center" @click.stop>
                                    <div class="flex items-center justify-center space-x-2">
                                        <Link
                                            v-if="item.status === 'completed'"
                                            :href="route('assessment.review', [product.slug, lesson.slug, item.id])"
                                            class="inline-flex items-center rounded-lg border border-transparent bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-blue-700 hover:shadow-md focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
                                        >
                                            <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                                            </svg>
                                            Review
                                        </Link>
                                        <Link
                                            v-else-if="item.status === 'in_progress' || item.status === 'paused'"
                                            method="post"
                                            :href="
                                                route('assessment.start', {
                                                    product: product.slug,
                                                    lesson: lesson.slug,
                                                    assessment: item.id,
                                                })
                                            "
                                            class="inline-flex items-center rounded-lg border border-transparent bg-green-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition-colors hover:bg-green-700 hover:shadow-md focus:ring-2 focus:ring-green-500 focus:ring-offset-2 focus:outline-none"
                                        >
                                            <svg class="mr-1 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path
                                                    stroke-linecap="round"
                                                    stroke-linejoin="round"
                                                    stroke-width="2"
                                                    d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a2 2 0 011.414.586l.828.828a2 2 0 002.828 0l.828-.828a2 2 0 011.414-.586H18M7 9a2 2 0 012-2h6a2 2 0 012 2v10a2 2 0 01-2-2V9z"
                                                />
                                            </svg>
                                            Resume
                                        </Link>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        <!-- No Attempts State -->
        <div v-else class="rounded-2xl bg-white p-12 text-center shadow-lg">
            <div class="mx-auto mb-6 flex h-24 w-24 items-center justify-center rounded-full bg-gray-100">
                <svg class="h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                    ></path>
                </svg>
            </div>
            <h3 class="mb-4 text-2xl font-bold text-gray-900">Ready to Start?</h3>
            <p class="mx-auto mb-8 max-w-md text-gray-600">
                You haven't attempted this quiz yet. Click the button below to begin your first practice session.
            </p>
            <button
                @click="startQuiz"
                class="inline-flex transform items-center rounded-xl border border-transparent bg-gradient-to-r from-blue-500 to-blue-600 px-8 py-4 text-lg font-medium text-white shadow-lg transition-all duration-200 hover:-translate-y-1 hover:from-blue-600 hover:to-blue-700 hover:shadow-xl focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 focus:outline-none"
            >
                <svg class="mr-2 h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a2 2 0 011.414.586l.828.828a2 2 0 002.828 0l.828-.828a2 2 0 011.414-.586H18M7 9a2 2 0 012-2h6a2 2 0 012 2v10a2 2 0 01-2-2V9z"
                    />
                </svg>
                Start Your First Quiz
            </button>
        </div>
    </div>
</template>

<script setup>
import Layout from '@/layouts/LearnLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import { computed, defineProps, ref } from 'vue';

defineOptions({ layout: Layout });

const props = defineProps({
    lesson: Object,
    assessment: Object,
    product: Object,
    average_correct_time: Number,
    average_incorrect_time: Number,
    total_questions: Number,
    assessments: Array,
});

const selectedAssessment = ref(
    props.assessments.length ? [...props.assessments].sort((a, b) => new Date(b.updated_at) - new Date(a.updated_at))[0] : null,
);
const attempted = computed(() => selectedAssessment.value?.responses?.length || 0);

const summary = computed(() => {
    const attemptedCount = attempted.value;
    const totalDuration = selectedAssessment.value?.duration_seconds || 0;
    const averageAnswerTime = selectedAssessment.value?.average_response_time || 0;
    const passPercentage = props.product?.course?.exam_setting?.percentage ?? 70;

    return {
        progressPercentage: props.total_questions ? Math.round((attemptedCount / props.total_questions) * 100) : 0,
        progressBarColor:
            Math.round((attemptedCount / props.total_questions) * 100) === 100
                ? 'bg-green-500'
                : Math.round((attemptedCount / props.total_questions) * 100) > 50
                  ? 'bg-blue-500'
                  : 'bg-yellow-400',
        score_percentage: selectedAssessment.value?.score_percentage || 0,
        scoreColor: (selectedAssessment.value?.score_percentage || 0) >= passPercentage ? 'text-green-600' : 'text-red-600',
        duration_seconds: totalDuration,
        average_response_time: averageAnswerTime,
        average_correct_time: props.average_correct_time,
        average_incorrect_time: props.average_incorrect_time,
    };
});

const hasPendingQuestions = computed(() => selectedAssessment.value?.status !== 'completed');

const resumeUrl = computed(() => {
    if (!selectedAssessment.value) return '#';

    return route('assessment.start', {
        product: props.product.slug,
        lesson: props.lesson.slug,
        assessment: selectedAssessment.value.id,
    });
});

// Styling helper functions
const getProgressColor = (percentage) => {
    if (percentage >= 80) return '#10b981'; // green
    if (percentage >= 60) return '#f59e0b'; // yellow
    if (percentage >= 40) return '#f97316'; // orange
    return '#ef4444'; // red
};

const getProgressColorClass = (percentage) => {
    if (percentage >= 80) return 'bg-gradient-to-r from-green-400 to-green-600';
    if (percentage >= 60) return 'bg-gradient-to-r from-yellow-400 to-yellow-600';
    if (percentage >= 40) return 'bg-gradient-to-r from-orange-400 to-orange-600';
    return 'bg-gradient-to-r from-red-400 to-red-600';
};

const getStatusColor = (status) => {
    switch (status) {
        case 'completed':
            return 'bg-green-400';
        case 'in_progress':
            return 'bg-blue-400';
        case 'paused':
            return 'bg-yellow-400';
        default:
            return 'bg-gray-400';
    }
};

const getStatusBadgeClass = (status) => {
    switch (status) {
        case 'completed':
            return 'bg-green-100 text-green-800';
        case 'in_progress':
            return 'bg-blue-100 text-blue-800';
        case 'paused':
            return 'bg-yellow-100 text-yellow-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};

function formatTime(seconds) {
    const min = Math.floor(seconds / 60);
    const sec = Math.round(seconds % 60);
    return `${min > 0 ? `${min} min ` : ''}${sec} sec${sec !== 1 ? 's' : ''}`;
}

async function startQuiz() {
    try {
        await router.post(route('assessment.start', [props.product.slug, props.lesson.slug]));
    } catch (error) {
        console.error('Error starting assessment:', error);
    }
}

function selectAssessment(item) {
    selectedAssessment.value = item;
}
</script>
