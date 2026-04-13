<template>
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-white border-b border-gray-200 shadow-sm">
            <div class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="flex items-center justify-center w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl shadow-lg">
                            <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-2xl font-bold text-gray-900">Exam Results</h1>
                            <p class="text-sm text-gray-600">{{ product?.course?.name || 'Course' }} - Final Assessment</p>
                        </div>
                    </div>
                    
                    <div class="flex items-center space-x-3">
                        <Link
                            :href="route('exam.review', [product.slug, assessment.id])"
                            class="inline-flex items-center px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition-all duration-200"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            Review Answers
                        </Link>
                        
                        <Link
                            :href="route('exams', [product.slug])"
                            class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 text-white font-medium rounded-lg shadow-sm hover:shadow-md transition-all duration-200"
                        >
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                            </svg>
                            Back to Exams
                        </Link>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Content -->
        <div class="max-w-4xl mx-auto px-6 py-8">
            <!-- Score Card -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-8 py-6 border-b border-gray-200">
                    <h2 class="text-2xl font-bold text-gray-900">Your Score</h2>
                    <p class="text-gray-600 mt-1">Final exam performance summary</p>
                </div>
                
                <div class="p-8">
                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- Main Score -->
                        <div class="lg:col-span-1">
                            <div class="text-center">
                                <div 
                                    class="text-6xl font-bold mb-4"
                                    :class="isPassed ? 'text-green-600' : 'text-red-500'"
                                >
                                    {{ Math.round(assessment.score_percentage || 0) }}%
                                </div>
                                <div class="text-lg font-semibold mb-2" :class="isPassed ? 'text-green-600' : 'text-red-500'">
                                    {{ isPassed ? 'PASSED' : 'FAILED' }}
                                </div>
                                <div class="text-sm text-gray-600">
                                    Pass Score: {{ passingScore }}%
                                </div>
                            </div>
                        </div>

                        <!-- Performance Metrics -->
                        <div class="lg:col-span-2">
                            <div class="grid grid-cols-2 gap-6">
                                <!-- Questions Answered -->
                                <div class="bg-blue-50 rounded-xl p-6 text-center">
                                    <div class="text-3xl font-bold text-blue-600 mb-2">
                                        {{ correctAnswers }} / {{ totalQuestions }}
                                    </div>
                                    <div class="text-sm font-medium text-blue-800">Questions Correct</div>
                                </div>

                                <!-- Time Taken -->
                                <div class="bg-purple-50 rounded-xl p-6 text-center">
                                    <div class="text-3xl font-bold text-purple-600 mb-2">
                                        {{ formatTime(assessment.total_duration || 0) }}
                                    </div>
                                    <div class="text-sm font-medium text-purple-800">Total Time</div>
                                </div>

                                <!-- Average Time -->
                                <div class="bg-orange-50 rounded-xl p-6 text-center">
                                    <div class="text-3xl font-bold text-orange-600 mb-2">
                                        {{ formatTime(averageTime) }}
                                    </div>
                                    <div class="text-sm font-medium text-orange-800">Avg per Question</div>
                                </div>

                                <!-- Accuracy -->
                                <div class="bg-green-50 rounded-xl p-6 text-center">
                                    <div class="text-3xl font-bold text-green-600 mb-2">
                                        {{ Math.round(assessment.score_percentage || 0) }}%
                                    </div>
                                    <div class="text-sm font-medium text-green-800">Accuracy Rate</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Performance Breakdown -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden mb-8">
                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-8 py-6 border-b border-gray-200">
                    <h3 class="text-xl font-bold text-gray-900">Performance Breakdown</h3>
                    <p class="text-gray-600 mt-1">Detailed analysis of your exam performance</p>
                </div>
                
                <div class="p-8">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Question Types Performance -->
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-4">By Question Type</h4>
                            <div class="space-y-3">
                                <div v-for="(performance, type) in questionTypePerformance" :key="type" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <span class="font-medium text-gray-700">{{ type }}</span>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm text-gray-600">{{ performance.correct }}/{{ performance.total }}</span>
                                        <span class="text-sm font-semibold" :class="performance.percentage >= 70 ? 'text-green-600' : 'text-red-500'">
                                            {{ Math.round(performance.percentage) }}%
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Difficulty Performance -->
                        <div>
                            <h4 class="font-semibold text-gray-800 mb-4">By Difficulty Level</h4>
                            <div class="space-y-3">
                                <div v-for="(performance, difficulty) in difficultyPerformance" :key="difficulty" class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                    <span class="font-medium text-gray-700">{{ difficulty }}</span>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm text-gray-600">{{ performance.correct }}/{{ performance.total }}</span>
                                        <span class="text-sm font-semibold" :class="performance.percentage >= 70 ? 'text-green-600' : 'text-red-500'">
                                            {{ Math.round(performance.percentage) }}%
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Next Steps -->
            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 px-8 py-6 border-b border-gray-200">
                    <h3 class="text-xl font-bold text-gray-900">Next Steps</h3>
                    <p class="text-gray-600 mt-1">Recommendations based on your performance</p>
                </div>
                
                <div class="p-8">
                    <div v-if="isPassed" class="space-y-4">
                        <div class="flex items-start space-x-3 p-4 bg-green-50 rounded-lg border border-green-200">
                            <svg class="w-6 h-6 text-green-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <h4 class="font-semibold text-green-800">Congratulations!</h4>
                                <p class="text-green-700 mt-1">You have successfully passed the course exam. You can now proceed to receive your certificate.</p>
                            </div>
                        </div>
                        
                        <div class="flex flex-wrap gap-3">
                            <Link
                                :href="route('learn.home', [product.slug])"
                                class="inline-flex items-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                View Certificate
                            </Link>
                        </div>
                    </div>
                    
                    <div v-else class="space-y-4">
                        <div class="flex items-start space-x-3 p-4 bg-red-50 rounded-lg border border-red-200">
                            <svg class="w-6 h-6 text-red-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <div>
                                <h4 class="font-semibold text-red-800">Additional Study Required</h4>
                                <p class="text-red-700 mt-1">You need to score {{ passingScore }}% or higher to pass. Review the course materials and try again.</p>
                            </div>
                        </div>
                        
                        <div class="flex flex-wrap gap-3">
                            <Link
                                :href="route('learn.home', [product.slug])"
                                class="inline-flex items-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-semibold rounded-lg shadow-lg hover:shadow-xl transition-all duration-200"
                            >
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                                </svg>
                                Continue to learn
                            </Link>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';
import { Link } from '@inertiajs/vue3';
import Layout from '@/Layouts/LearnLayout.vue';

defineOptions({
    layout: Layout
});

const props = defineProps({
    product: Object,
    assessment: Object
});

// Computed properties
const totalQuestions = computed(() => props.assessment?.responses?.length || 0);
const correctAnswers = computed(() => 
    props.assessment?.responses?.filter(response => response.is_correct).length || 0
);

const passingScore = computed(() => 
    props.product?.course?.exam_setting?.percentage || 70
);

const isPassed = computed(() => 
    (props.assessment?.score_percentage || 0) >= passingScore.value
);

const averageTime = computed(() => {
    if (totalQuestions.value === 0) return 0;
    return Math.round((props.assessment?.total_duration || 0) / totalQuestions.value);
});

// Performance breakdowns
const questionTypePerformance = computed(() => {
    const performance = {};
    
    props.assessment?.responses?.forEach(response => {
        const type = response.question?.type?.name || 'Unknown';
        if (!performance[type]) {
            performance[type] = { correct: 0, total: 0 };
        }
        performance[type].total++;
        if (response.is_correct) {
            performance[type].correct++;
        }
    });
    
    // Calculate percentages
    Object.keys(performance).forEach(type => {
        const data = performance[type];
        data.percentage = data.total > 0 ? (data.correct / data.total) * 100 : 0;
    });
    
    return performance;
});

const difficultyPerformance = computed(() => {
    const performance = {};
    
    props.assessment?.responses?.forEach(response => {
        const difficulty = response.question?.difficulty?.name || 'Unknown';
        if (!performance[difficulty]) {
            performance[difficulty] = { correct: 0, total: 0 };
        }
        performance[difficulty].total++;
        if (response.is_correct) {
            performance[difficulty].correct++;
        }
    });
    
    // Calculate percentages
    Object.keys(performance).forEach(difficulty => {
        const data = performance[difficulty];
        data.percentage = data.total > 0 ? (data.correct / data.total) * 100 : 0;
    });
    
    return performance;
});

// Helper functions
const formatTime = (seconds) => {
    if (!seconds) return '0:00';
    const minutes = Math.floor(seconds / 60);
    const remainingSeconds = seconds % 60;
    return `${minutes}:${remainingSeconds.toString().padStart(2, '0')}`;
};
</script> 