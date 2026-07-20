<template>
    <LearnLayout
        :course="course"
        :product="product"
        page-title="Study Dashboard"
        :back-url="route('learn.product', product.slug)"
        back-text="Back to course home"
        :show-blocks-sidebar="false"
    >
        <!-- Dashboard Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Study Dashboard</h1>
            <p class="mt-2 text-gray-600 dark:text-gray-400">Track your progress and keep going</p>
        </div>

        <!-- Stats Grid -->
        <div class="mb-8 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
            <!-- Total Topics -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Topics</p>
                        <p class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ stats.totalTopics }}</p>
                    </div>
                    <div class="rounded-lg bg-blue-100 p-3 dark:bg-blue-900/30">
                        <svg class="h-6 w-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"
                            />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Completed -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Completed</p>
                        <p class="mt-1 text-2xl font-bold text-green-600 dark:text-green-400">{{ stats.completedTopics }}</p>
                    </div>
                    <div class="rounded-lg bg-green-100 p-3 dark:bg-green-900/30">
                        <svg class="h-6 w-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- In Progress -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">In Progress</p>
                        <p class="mt-1 text-2xl font-bold text-yellow-600 dark:text-yellow-400">{{ stats.inProgressTopics }}</p>
                    </div>
                    <div class="rounded-lg bg-yellow-100 p-3 dark:bg-yellow-900/30">
                        <svg class="h-6 w-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Average Score -->
            <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Average Score</p>
                        <p class="mt-1 text-2xl font-bold text-purple-600 dark:text-purple-400">{{ stats.averageScore }}%</p>
                    </div>
                    <div class="rounded-lg bg-purple-100 p-3 dark:bg-purple-900/30">
                        <svg class="h-6 w-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"
                            />
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="mb-8 rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="mb-2 flex items-center justify-between">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Overall Progress</h3>
                <span class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ stats.completionPercentage }}%</span>
            </div>
            <div class="h-3 w-full rounded-full bg-gray-200 dark:bg-gray-700">
                <div
                    class="h-3 rounded-full bg-blue-600 transition-all duration-500 dark:bg-blue-500"
                    :style="`width: ${stats.completionPercentage}%`"
                ></div>
            </div>
            <p class="mt-2 text-sm text-gray-600 dark:text-gray-400">{{ stats.completedTopics }} of {{ stats.totalTopics }} topics completed</p>
        </div>

        <div class="grid grid-cols-1 gap-8 lg:grid-cols-3">
            <!-- Next Lesson Card (2/3 width on large screens) -->
            <div class="lg:col-span-2">
                <div
                    v-if="nextTopic"
                    class="rounded-lg bg-gradient-to-r from-blue-600 to-blue-700 p-8 text-white shadow-lg dark:from-blue-700 dark:to-blue-800"
                >
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h2 class="mb-2 text-2xl font-bold">Next Lesson</h2>
                            <div class="mb-6 space-y-2">
                                <p class="text-blue-100">
                                    <span class="font-medium">Domain {{ nextTopic.domain?.number }}:</span> {{ nextTopic.domain?.name }}
                                </p>
                                <p class="text-blue-100">
                                    <span class="font-medium">Lesson {{ nextTopic.lesson?.number }}:</span> {{ nextTopic.lesson?.code }}
                                </p>
                                <p class="text-xl"><span class="font-semibold">Topic:</span> {{ nextTopic.code }}</p>
                            </div>
                            <Link
                                :href="route('learn.study-notes.show.topic', { product: product.slug, topic: nextTopic.id })"
                                class="inline-flex items-center rounded-lg bg-white px-6 py-3 font-medium text-blue-600 transition-colors hover:bg-blue-50"
                            >
                                Start Now
                                <svg class="ml-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
                                </svg>
                            </Link>
                        </div>
                        <div class="ml-6">
                            <svg class="h-24 w-24 text-blue-400 opacity-50" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z" />
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- No more topics message -->
                <div v-else class="rounded-lg border border-green-200 bg-green-50 p-8 dark:border-green-800 dark:bg-green-900/20">
                    <div class="flex items-center">
                        <svg class="mr-4 h-12 w-12 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"
                            />
                        </svg>
                        <div>
                            <h3 class="text-lg font-semibold text-green-900 dark:text-green-100">All Topics Visited!</h3>
                            <p class="mt-1 text-green-700 dark:text-green-300">
                                Great job! You've visited all topics. Review your scores below to identify areas for improvement.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity (1/3 width on large screens) -->
            <div class="lg:col-span-1">
                <div class="rounded-lg border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <h3 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Recent Activity</h3>

                    <div v-if="recentActivity.length > 0" class="space-y-4">
                        <div
                            v-for="activity in recentActivity"
                            :key="activity.id"
                            class="border-l-4 pl-4"
                            :class="activity.passed ? 'border-green-500' : activity.quiz_attempted ? 'border-red-500' : 'border-yellow-500'"
                        >
                            <Link
                                :href="route('learn.study-notes.show', { product: product.slug, studyNote: activity.id })"
                                class="-ml-4 block rounded py-2 pr-2 pl-4 transition-colors hover:bg-gray-50 dark:hover:bg-gray-700"
                            >
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ activity.topic.code }}</p>
                                <div class="mt-1 flex items-center justify-between">
                                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ activity.viewed_at }}</p>
                                    <div v-if="activity.quiz_attempted" class="flex items-center">
                                        <span
                                            :class="[
                                                'text-xs font-medium',
                                                activity.passed ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400',
                                            ]"
                                        >
                                            {{ activity.score_percent }}%
                                        </span>
                                    </div>
                                </div>
                            </Link>
                        </div>
                    </div>

                    <div v-else class="py-8 text-center">
                        <svg class="mx-auto mb-3 h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <p class="text-sm text-gray-600 dark:text-gray-400">No activity yet</p>
                        <p class="mt-1 text-xs text-gray-500 dark:text-gray-500">Start studying to see your progress here</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- All Topics Section -->
        <div class="mt-12">
            <h2 class="mb-6 text-2xl font-bold text-gray-900 dark:text-white">All Study Topics</h2>

            <!-- Search and filters -->
            <div class="mb-6 flex items-center gap-3">
                <input
                    v-model="searchQuery"
                    type="search"
                    placeholder="Search topics..."
                    aria-label="Search topics"
                    class="w-64 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                />
                <select
                    v-model="selectedLevel"
                    aria-label="Filter by status"
                    class="rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                >
                    <option value="">All Levels</option>
                    <option value="Beginner">Beginner</option>
                    <option value="Intermediate">Intermediate</option>
                    <option value="Expert">Expert</option>
                </select>
            </div>

            <!-- Topics Grid -->
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                <div
                    v-for="note in filteredStudyNotes"
                    :key="note.id"
                    class="group overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm transition-all duration-200 hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                >
                    <div class="p-6">
                        <!-- Progress indicator -->
                        <div class="mb-3 flex items-center justify-between">
                            <span
                                :class="[
                                    'rounded-full px-2 py-1 text-xs font-medium',
                                    note.user_progress?.passed
                                        ? 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-300'
                                        : note.user_progress?.quiz_attempted
                                          ? 'bg-red-100 text-red-800 dark:bg-red-900/30 dark:text-red-300'
                                          : note.user_progress
                                            ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-300'
                                            : 'bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-300',
                                ]"
                            >
                                {{
                                    note.user_progress?.passed
                                        ? 'Completed'
                                        : note.user_progress?.quiz_attempted
                                          ? 'Failed'
                                          : note.user_progress
                                            ? 'In Progress'
                                            : 'Not Started'
                                }}
                            </span>
                            <span v-if="note.user_progress?.score_percent" class="text-sm font-medium text-gray-600 dark:text-gray-400">
                                {{ note.user_progress.score_percent }}%
                            </span>
                        </div>

                        <!-- Title -->
                        <h3
                            class="mb-2 text-lg font-semibold text-gray-900 transition-colors group-hover:text-blue-600 dark:text-white dark:group-hover:text-blue-400"
                        >
                            {{ note.topic.code }}
                        </h3>

                        <!-- Domain & Topic info -->
                        <div class="mb-4 text-sm text-gray-600 dark:text-gray-400">
                            <span v-if="note.topic.domain" class="font-medium">Domain {{ note.topic.domain.id }}: {{ note.topic.domain.name }}</span>
                        </div>

                        <!-- Action button -->
                        <Link
                            :href="route('learn.study-notes.show', { product: product.slug, studyNote: note.id })"
                            class="inline-flex w-full items-center justify-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700"
                        >
                            {{ note.user_progress ? 'Continue' : 'Start' }}
                            <svg class="ml-2 h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>

<script setup>
import LearnLayout from '@/layouts/LearnLayout.vue';
import { Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const props = defineProps({
    course: Object,
    product: Object,
    stats: Object,
    nextTopic: Object,
    recentActivity: Array,
    studyNotes: Object,
});

// Search and filter state
const searchQuery = ref('');
const selectedLevel = ref('');

// Computed filtered study notes
const filteredStudyNotes = computed(() => {
    let filtered = props.studyNotes.data;

    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        filtered = filtered.filter(
            (note) =>
                note.topic.name.toLowerCase().includes(query) ||
                note.topic.code.toLowerCase().includes(query) ||
                note.topic.domain?.name.toLowerCase().includes(query),
        );
    }

    if (selectedLevel.value) {
        filtered = filtered.filter((note) => note.level === selectedLevel.value);
    }

    return filtered;
});
</script>

<style>
.dark .bg-gradient-to-r {
    background-image: linear-gradient(to right, var(--tw-gradient-stops));
}
</style>
