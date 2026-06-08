<template>
    <LearnLayout>
        <Head :title="`${objective.number}: ${objective.name} Quiz`" />

        <div class="pt-24 px-6 pb-6 min-h-screen">
            <div class="max-w-6xl mx-auto">
                <!-- Header -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-8 mb-8">
                    <div class="flex items-center space-x-2 text-sm text-gray-500 mb-3">
                        <Link :href="route('learn.objectives.index', product.slug)" class="hover:text-gray-700">Objective Quizzes</Link>
                        <span>›</span>
                        <span class="text-gray-400">{{ domain.name }}</span>
                        <span>›</span>
                        <span class="text-gray-900">{{ objective.number }}</span>
                    </div>
                    <h1 class="text-3xl font-bold text-gray-900 mb-2">{{ objective.name }}</h1>
                    <p class="text-sm text-gray-500">Objective {{ objective.number }} · {{ domain.name }}</p>
                </div>

                <!-- Main Content Grid -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <!-- Overview -->
                    <div class="lg:col-span-2 space-y-6">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-xl font-semibold text-gray-900 mb-6">Quiz Overview</h2>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                                <div class="text-center p-4 bg-blue-50 rounded-xl">
                                    <div class="text-3xl font-bold text-blue-600">{{ totalQuestions }}</div>
                                    <div class="text-sm text-blue-600 font-medium">Total Questions</div>
                                </div>
                                <div class="text-center p-4 bg-green-50 rounded-xl">
                                    <div class="text-3xl font-bold text-green-600">{{ completedAssessments }}</div>
                                    <div class="text-sm text-green-600 font-medium">Attempts</div>
                                </div>
                                <div class="text-center p-4 bg-purple-50 rounded-xl">
                                    <div class="text-3xl font-bold text-purple-600">{{ bestScore }}%</div>
                                    <div class="text-sm text-purple-600 font-medium">Best Score</div>
                                </div>
                            </div>

                            <div class="prose prose-sm text-gray-600">
                                <p>This quiz covers all questions tagged to this specific objective. Great for targeted practice.</p>
                                <ul class="mt-4">
                                    <li>All {{ totalQuestions }} questions for this objective</li>
                                    <li>Questions are presented in random order</li>
                                    <li>You can pause and resume the quiz</li>
                                    <li>Review your answers after completion</li>
                                </ul>
                            </div>
                        </div>

                        <!-- Current Status -->
                        <div v-if="assessment" class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                            <h2 class="text-xl font-semibold text-gray-900 mb-6">Current Quiz Status</h2>

                            <div class="flex items-center justify-between mb-4">
                                <span class="text-sm font-medium text-gray-700">Status</span>
                                <span :class="getStatusBadgeClass(assessment.status)" class="px-3 py-1 text-sm font-medium rounded-full">
                                    {{ getStatusText(assessment.status) }}
                                </span>
                            </div>

                            <div v-if="assessment.status === 'completed'" class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Score:</span>
                                    <span class="font-semibold text-lg" :class="getScoreColor(bestScore)">{{ bestScore }}%</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Questions Answered:</span>
                                    <span class="font-medium">{{ assessment.responses ? assessment.responses.length : 0 }}/{{ totalQuestions }}</span>
                                </div>
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Correct Answers:</span>
                                    <span class="font-medium text-green-600">
                                        {{ assessment.responses ? assessment.responses.filter(r => r.is_correct).length : 0 }}
                                    </span>
                                </div>
                            </div>

                            <div v-else-if="assessment.status === 'in_progress'" class="space-y-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">Progress:</span>
                                    <span class="font-medium">{{ assessment.responses ? assessment.responses.length : 0 }}/{{ totalQuestions }} questions</span>
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2">
                                    <div class="bg-blue-600 h-2 rounded-full" :style="{ width: getProgressPct() + '%' }"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Panel -->
                    <div class="space-y-6">
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                            <h3 class="text-lg font-semibold text-gray-900 mb-4">Take Quiz</h3>
                            <div class="space-y-4">
                                <template v-if="!assessment">
                                    <p class="text-sm text-gray-600 mb-4">Ready to test your knowledge of this objective?</p>
                                    <form @submit.prevent="startQuiz">
                                        <button type="submit"
                                                :disabled="totalQuestions === 0"
                                                class="w-full inline-flex items-center justify-center px-6 py-3 bg-blue-600 hover:bg-blue-700 text-white font-medium rounded-lg transition-colors duration-200 disabled:opacity-50 disabled:cursor-not-allowed">
                                            {{ totalQuestions === 0 ? 'No Questions Available' : 'Start Quiz' }}
                                        </button>
                                    </form>
                                </template>

                                <template v-else-if="assessment.status === 'in_progress'">
                                    <p class="text-sm text-gray-600 mb-4">You have a quiz in progress. Continue where you left off.</p>
                                    <Link :href="route('learn.objectives.test.quiz', [product.slug, objective.slug, assessment.id])"
                                          class="w-full inline-flex items-center justify-center px-6 py-3 bg-green-600 hover:bg-green-700 text-white font-medium rounded-lg transition-colors duration-200">
                                        Continue Quiz
                                    </Link>
                                </template>

                                <template v-else>
                                    <p class="text-sm text-gray-600 mb-4">You've completed this quiz. Review your results or take it again.</p>
                                    <div class="space-y-3">
                                        <Link :href="route('learn.objectives.test.review', [product.slug, objective.slug, assessment.id])"
                                              class="w-full inline-flex items-center justify-center px-6 py-3 bg-purple-600 hover:bg-purple-700 text-white font-medium rounded-lg transition-colors duration-200">
                                            Review Results
                                        </Link>
                                        <form @submit.prevent="startQuiz">
                                            <button type="submit" class="w-full inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 hover:bg-gray-50 font-medium rounded-lg transition-colors duration-200">
                                                Retake Quiz
                                            </button>
                                        </form>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="bg-blue-50 rounded-2xl border border-blue-200 p-6">
                            <h3 class="text-lg font-semibold text-blue-900 mb-3">Tips</h3>
                            <ul class="text-sm text-blue-800 space-y-2">
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 mr-2 mt-0.5 text-blue-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Focused practice on a single objective
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 mr-2 mt-0.5 text-blue-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Pause and resume anytime
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-4 h-4 mr-2 mt-0.5 text-blue-600 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    Review explanations after completion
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
import { Head, Link } from '@inertiajs/vue3'
import LearnLayout from '@/layouts/LearnLayout.vue'

export default {
    components: { Head, Link, LearnLayout },
    props: {
        product: Object,
        course: Object,
        domain: Object,
        objective: Object,
        assessment: Object,
        totalQuestions: Number,
        completedAssessments: Number,
        bestScore: Number,
    },
    methods: {
        startQuiz() {
            this.$inertia.post(this.route('learn.objectives.test.start', [this.product.slug, this.objective.slug]))
        },
        getStatusText(status) {
            return { in_progress: 'In Progress', completed: 'Completed', paused: 'Paused' }[status] || 'Not Started'
        },
        getStatusBadgeClass(status) {
            return {
                in_progress: 'bg-yellow-100 text-yellow-800',
                completed: 'bg-green-100 text-green-800',
                paused: 'bg-gray-100 text-gray-800',
            }[status] || 'bg-gray-100 text-gray-800'
        },
        getScoreColor(score) {
            if (score >= 80) return 'text-green-600'
            if (score >= 70) return 'text-yellow-600'
            return 'text-red-600'
        },
        getProgressPct() {
            if (!this.assessment || !this.assessment.responses || this.totalQuestions === 0) return 0
            return Math.round((this.assessment.responses.length / this.totalQuestions) * 100)
        },
    },
}
</script>
