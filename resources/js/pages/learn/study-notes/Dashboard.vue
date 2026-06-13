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
            <p class="text-gray-600 dark:text-gray-400 mt-2">Track your progress and keep going</p>
        </div>

        <!-- Stats Grid -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
            <!-- Total Topics -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Total Topics</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ stats.totalTopics }}</p>
                    </div>
                    <div class="p-3 bg-blue-100 dark:bg-blue-900/30 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Completed -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Completed</p>
                        <p class="text-2xl font-bold text-green-600 dark:text-green-400 mt-1">{{ stats.completedTopics }}</p>
                    </div>
                    <div class="p-3 bg-green-100 dark:bg-green-900/30 rounded-lg">
                        <svg class="w-6 h-6 text-green-600 dark:text-green-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- In Progress -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">In Progress</p>
                        <p class="text-2xl font-bold text-yellow-600 dark:text-yellow-400 mt-1">{{ stats.inProgressTopics }}</p>
                    </div>
                    <div class="p-3 bg-yellow-100 dark:bg-yellow-900/30 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600 dark:text-yellow-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Average Score -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm font-medium text-gray-600 dark:text-gray-400">Average Score</p>
                        <p class="text-2xl font-bold text-purple-600 dark:text-purple-400 mt-1">{{ stats.averageScore }}%</p>
                    </div>
                    <div class="p-3 bg-purple-100 dark:bg-purple-900/30 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600 dark:text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Bar -->
        <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6 mb-8">
            <div class="flex items-center justify-between mb-2">
                <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Overall Progress</h3>
                <span class="text-sm font-medium text-gray-600 dark:text-gray-400">{{ stats.completionPercentage }}%</span>
            </div>
            <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-3">
                <div 
                    class="bg-blue-600 dark:bg-blue-500 h-3 rounded-full transition-all duration-500"
                    :style="`width: ${stats.completionPercentage}%`"
                ></div>
            </div>
            <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">
                {{ stats.completedTopics }} of {{ stats.totalTopics }} topics completed
            </p>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Next Lesson Card (2/3 width on large screens) -->
            <div class="lg:col-span-2">
                <div v-if="nextTopic" class="bg-gradient-to-r from-blue-600 to-blue-700 dark:from-blue-700 dark:to-blue-800 rounded-lg shadow-lg p-8 text-white">
                    <div class="flex items-start justify-between">
                        <div class="flex-1">
                            <h2 class="text-2xl font-bold mb-2">Next Lesson</h2>
                            <div class="space-y-2 mb-6">
                                <p class="text-blue-100">
                                    <span class="font-medium">Domain {{ nextTopic.domain?.number }}:</span> {{ nextTopic.domain?.name }}
                                </p>
                                <p class="text-blue-100">
                                    <span class="font-medium">Lesson {{ nextTopic.lesson?.number }}:</span> {{ nextTopic.lesson?.code }}
                                </p>
                                <p class="text-xl">
                                    <span class="font-semibold">Topic:</span> {{ nextTopic.code }}
                                </p>
                            </div>
                            <Link
                                :href="route('learn.study-notes.show.topic', { product: product.slug, topic: nextTopic.id })"
                                class="inline-flex items-center px-6 py-3 bg-white text-blue-600 font-medium rounded-lg hover:bg-blue-50 transition-colors"
                            >
                                Start Now
                                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                            </Link>
                        </div>
                        <div class="ml-6">
                            <svg class="w-24 h-24 text-blue-400 opacity-50" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 2L2 7v10c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V7l-10-5z"/>
                            </svg>
                        </div>
                    </div>
                </div>

                <!-- No more topics message -->
                <div v-else class="bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 rounded-lg p-8">
                    <div class="flex items-center">
                        <svg class="w-12 h-12 text-green-600 dark:text-green-400 mr-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                        </svg>
                        <div>
                            <h3 class="text-lg font-semibold text-green-900 dark:text-green-100">All Topics Visited!</h3>
                            <p class="text-green-700 dark:text-green-300 mt-1">
                                Great job! You've visited all topics. Review your scores below to identify areas for improvement.
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity (1/3 width on large screens) -->
            <div class="lg:col-span-1">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Recent Activity</h3>
                    
                    <div v-if="recentActivity.length > 0" class="space-y-4">
                        <div v-for="activity in recentActivity" :key="activity.id" class="border-l-4 pl-4" 
                             :class="activity.passed ? 'border-green-500' : activity.quiz_attempted ? 'border-red-500' : 'border-yellow-500'">
                            <Link
                                :href="route('learn.study-notes.show', { product: product.slug, studyNote: activity.id })"
                                class="block hover:bg-gray-50 dark:hover:bg-gray-700 -ml-4 pl-4 pr-2 py-2 rounded transition-colors"
                            >
                                <p class="font-medium text-gray-900 dark:text-white text-sm">{{ activity.topic.code }}</p>
                                <div class="flex items-center justify-between mt-1">
                                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ activity.viewed_at }}</p>
                                    <div v-if="activity.quiz_attempted" class="flex items-center">
                                        <span :class="[
                                            'text-xs font-medium',
                                            activity.passed ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400'
                                        ]">
                                            {{ activity.score_percent }}%
                                        </span>
                                    </div>
                                </div>
                            </Link>
                        </div>
                    </div>
                    
                    <div v-else class="text-center py-8">
                        <svg class="w-12 h-12 mx-auto text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <p class="text-sm text-gray-600 dark:text-gray-400">No activity yet</p>
                        <p class="text-xs text-gray-500 dark:text-gray-500 mt-1">Start studying to see your progress here</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- All Topics Section -->
        <div class="mt-12">
            <h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">All Study Topics</h2>
            
            <!-- Search and filters -->
            <div class="flex items-center gap-3 mb-6">
                <input
                    v-model="searchQuery"
                    type="search"
                    placeholder="Search topics..."
                    aria-label="Search topics"
                    class="px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg text-sm w-64 focus:outline-none focus:ring-2 focus:ring-blue-500"
                />
                <select
                    v-model="selectedLevel"
                    aria-label="Filter by status"
                    class="px-3 py-2 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
                    <option value="">All Levels</option>
                    <option value="Beginner">Beginner</option>
                    <option value="Intermediate">Intermediate</option>
                    <option value="Expert">Expert</option>
                </select>
            </div>

            <!-- Topics Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="note in filteredStudyNotes"
                    :key="note.id"
                    class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-200 dark:border-gray-700 hover:shadow-md transition-all duration-200 overflow-hidden group"
                >
                    <div class="p-6">
                        <!-- Progress indicator -->
                        <div class="flex items-center justify-between mb-3">
                            <span :class="[
                                'px-2 py-1 rounded-full text-xs font-medium',
                                note.user_progress?.passed ? 'bg-green-100 dark:bg-green-900/30 text-green-800 dark:text-green-300' :
                                note.user_progress?.quiz_attempted ? 'bg-red-100 dark:bg-red-900/30 text-red-800 dark:text-red-300' :
                                note.user_progress ? 'bg-yellow-100 dark:bg-yellow-900/30 text-yellow-800 dark:text-yellow-300' :
                                'bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-300'
                            ]">
                                {{ note.user_progress?.passed ? 'Completed' :
                                   note.user_progress?.quiz_attempted ? 'Failed' :
                                   note.user_progress ? 'In Progress' : 'Not Started' }}
                            </span>
                            <span v-if="note.user_progress?.score_percent" class="text-sm font-medium text-gray-600 dark:text-gray-400">
                                {{ note.user_progress.score_percent }}%
                            </span>
                        </div>

                        <!-- Title -->
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                            {{ note.topic.code }}
                        </h3>

                        <!-- Domain & Topic info -->
                        <div class="text-sm text-gray-600 dark:text-gray-400 mb-4">
                            <span v-if="note.topic.domain" class="font-medium">Domain {{ note.topic.domain.id }}: {{ note.topic.domain.name }}</span>
                        </div>

                        <!-- Action button -->
                        <Link
                            :href="route('learn.study-notes.show', { product: product.slug, studyNote: note.id })"
                            class="inline-flex items-center justify-center w-full px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors"
                        >
                            {{ note.user_progress ? 'Continue' : 'Start' }}
                            <svg class="w-4 h-4 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                            </svg>
                        </Link>
                    </div>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>

<script setup>
import { ref, computed } from "vue";
import { Link } from "@inertiajs/vue3";
import LearnLayout from '@/layouts/LearnLayout.vue';

const props = defineProps({
    course: Object,
    product: Object,
    stats: Object,
    nextTopic: Object,
    recentActivity: Array,
    studyNotes: Object,
});

// Search and filter state
const searchQuery = ref("");
const selectedLevel = ref("");

// Computed filtered study notes
const filteredStudyNotes = computed(() => {
    let filtered = props.studyNotes.data;

    if (searchQuery.value) {
        const query = searchQuery.value.toLowerCase();
        filtered = filtered.filter(note =>
            note.topic.name.toLowerCase().includes(query) ||
            note.topic.code.toLowerCase().includes(query) ||
            (note.topic.domain?.name.toLowerCase().includes(query))
        );
    }

    if (selectedLevel.value) {
        filtered = filtered.filter(note => note.level === selectedLevel.value);
    }

    return filtered;
});
</script>

<style>
.dark .bg-gradient-to-r {
    background-image: linear-gradient(to right, var(--tw-gradient-stops));
}
</style>