<template>
    <div class="min-h-screen bg-gray-300">
        <!-- Modern Header -->
        <div class="relative bg-white border-b border-gray-200 shadow-sm">
            <div class="absolute inset-0 bg-gray-50/30"></div>
            <div class="relative px-6 py-4">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <!-- Course Info -->
                    <div class="flex-1">
                        <div class="flex items-center space-x-3">
                            <div class="flex items-center justify-center w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl shadow-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-xl lg:text-2xl font-bold text-gray-900">
                                    {{ course?.name || 'Course' }} - Course Exam
                                </h1>
                                <p class="text-sm text-gray-600 mt-1">Interactive Exam Assessment</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Timer -->
                    <div class="flex items-center space-x-4">
                        <Timer
                            ref="timer"
                            :maxDuration="durationLimit"
                            :initialElapsed="initialTimeElapsed"
                            @time-up="handleTimeUp"
                            @tick="handleQuestionTick"
                            class="bg-white rounded-lg px-4 py-2 border border-gray-300 shadow-sm"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Section -->
        <div class="px-6 py-4 bg-gray-200 border-b border-gray-300">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <!-- Question Counter -->
                <div class="flex items-center space-x-3">
                    <div class="flex items-center justify-center w-8 h-8 bg-blue-100 rounded-full">
                        <span class="text-sm font-bold text-blue-600">{{ currentQuestionNum }}</span>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-gray-900">Question {{ currentQuestionNum }} of {{ totalQuestionsCount }}</p>
                        <p class="text-sm text-gray-600">{{ answeredQuestionsCount }} completed</p>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="flex-1 max-w-md">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-700">Progress</span>
                        <span class="text-sm font-bold text-blue-600">{{ Math.round(currentProgress) }}%</span>
                    </div>
                    <div class="relative w-full h-3 bg-gray-200 rounded-full overflow-hidden shadow-inner">
                        <div 
                            class="absolute top-0 left-0 h-full bg-gradient-to-r from-blue-500 to-purple-500 rounded-full transition-all duration-500 ease-out"
                            :style="{ width: `${currentProgress}%` }"
                        ></div>
                        <div class="absolute inset-0 bg-white/20 rounded-full"></div>
                    </div>
                </div>

                <!-- Pause Button -->
                <button
                    @click="pauseExam(false)"
                    class="flex items-center space-x-2 px-4 py-2 bg-white hover:bg-gray-50 border border-gray-300 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 text-gray-700 hover:text-gray-900"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="hidden sm:inline font-medium">Pause</span>
                </button>
            </div>
        </div>

        <!-- Control Buttons -->
        <div class="w-full flex flex-row flex-wrap justify-between items-center gap-3 px-6 py-3">
            <div class="flex gap-3">
                <!-- Previous Question Button (for review) -->
                <button
                    v-if="!isFirstQuestion && !isOnCurrentUnansweredQuestion"
                    @click="prevQuestion"
                    class="inline-flex items-center px-4 py-2 bg-gray-600 hover:bg-gray-700 rounded-lg text-white font-medium transition-colors duration-200 shadow-sm"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                    </svg>
                    Previous
                </button>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 px-4 py-4">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col lg:flex-row gap-4 h-full">
                    
                    <!-- Question Card -->
                    <div class="flex-1 space-y-4">
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                            <div class="p-8">
                                <component
                                    :is="currentQuestionComponent"
                                    :question="currentQuestion"
                                    :answer="answer"
                                    @selected="selected"
                                />
                            </div>
                        </div>
                        
                        <!-- Mobile Question Details Toggle -->
                        <div class="lg:hidden">
                            <button
                                @click="showMetadata = !showMetadata"
                                class="w-full flex items-center justify-between p-4 bg-white rounded-2xl border border-gray-200 shadow-lg hover:shadow-xl transition-all duration-200"
                            >
                                <span class="flex items-center space-x-2 font-medium text-gray-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>Question Details</span>
                                </span>
                                <svg 
                                    class="w-5 h-5 text-gray-400 transition-transform duration-200"
                                    :class="{ 'rotate-180': showMetadata }"
                                    fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Question Details Sidebar -->
                    <div 
                        class="lg:w-80 space-y-4"
                        :class="{ 'hidden lg:block': !showMetadata, 'block': showMetadata }"
                    >
                        <!-- Question Info Card -->
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                            <h3 class="flex items-center space-x-2 text-lg font-bold text-gray-900 mb-6">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Question Details</span>
                            </h3>
                            
                            <div class="space-y-4">
                                <!-- Type -->
                                <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                                    <span class="font-medium text-gray-700">Type</span>
                                    <span class="text-sm font-semibold text-blue-600 bg-blue-100 px-2 py-1 rounded-full">
                                        {{ currentQuestion?.type?.name || 'Unknown' }}
                                    </span>
                                </div>
                                
                                <!-- Difficulty -->
                                <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                                    <span class="font-medium text-gray-700">Difficulty</span>
                                    <span class="text-sm font-semibold text-orange-600 bg-orange-100 px-2 py-1 rounded-full">
                                        {{ currentQuestion?.difficulty?.name || 'Unknown' }}
                                    </span>
                                </div>
                                
                                <!-- Bloom Level -->
                                <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                                    <span class="font-medium text-gray-700">Bloom Level</span>
                                    <span class="text-sm font-semibold text-purple-600 bg-purple-100 px-2 py-1 rounded-full">
                                        {{ currentQuestion?.bloom?.name || 'Unknown' }}
                                    </span>
                                </div>
                                
                                <!-- Topics -->
                                <div v-if="currentQuestion?.topics && currentQuestion.topics.length > 0" class="space-y-2">
                                    <span class="font-medium text-gray-700">Topics</span>
                                    <div class="flex flex-wrap gap-2">
                                        <span 
                                            v-for="topic in currentQuestion.topics"
                                            :key="topic.id"
                                            class="text-xs font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full"
                                        >
                                            {{ topic.name }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Your Answer Card -->
                        <div v-if="hasValidSelection" class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                            <h3 class="flex items-center space-x-2 text-lg font-bold text-gray-900 mb-4">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Your Answer</span>
                            </h3>
                            
                            <div class="space-y-2">
                                <div v-if="!isMultiChoice" class="p-3 bg-green-50 rounded-lg border border-green-200">
                                    <p class="text-sm font-medium text-green-800">{{ formatSelectedOptions(selectedOptions) }}</p>
                                </div>
                                <div v-else class="space-y-2">
                                    <div 
                                        v-for="option in formatSelectedOptionsArray(selectedOptions)"
                                        :key="option"
                                        class="p-2 bg-green-50 rounded-lg border border-green-200"
                                    >
                                        <p class="text-sm font-medium text-green-800">{{ option }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Answered Questions History (only show if there are any) -->
                        <div v-if="answeredQuestions.length > 0" class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                            <h4 class="text-md font-semibold mb-3 text-gray-800">Answered Questions</h4>
                            <div class="space-y-2 max-h-40 overflow-y-auto">
                                <div v-for="(answered, index) in answeredQuestions" :key="index"
                                    class="flex items-center justify-between p-2 bg-gray-50 rounded cursor-pointer hover:bg-gray-100"
                                    :class="{ 'bg-blue-50 border border-blue-200': currentQuestionIndex === index }"
                                    @click="navigateToAnsweredQuestion(index)">
                                    <span class="text-sm font-medium">Q{{ answered.questionNumber }}</span>
                                    <span class="text-xs px-2 py-1 rounded-full"
                                        :class="answered.submittedAnswerCorrect ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'">
                                        {{ answered.submittedAnswerCorrect ? 'Correct' : 'Incorrect' }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modern Footer Controls -->
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg z-50">
            <div class="px-6 py-4">
                <div class="max-w-4xl mx-auto flex items-center justify-between gap-4">
                    
                    <!-- Previous Button -->
                    <button
                        @click="prevQuestion"
                        :disabled="isFirstQuestion"
                        :class="[
                            'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg',
                            isFirstQuestion
                                ? 'bg-gray-100 text-gray-400 cursor-not-allowed shadow-none'
                                : 'bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white hover:shadow-xl hover:-translate-y-0.5'
                        ]"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span>Previous</span>
                    </button>

                    <!-- Progress Indicator -->
                    <div class="hidden sm:flex items-center space-x-2 text-sm text-gray-600">
                        <span>{{ currentQuestionNum }} of {{ totalQuestionsCount }}</span>
                        <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                        <span>{{ answeredQuestionsCount }} completed</span>
                    </div>

                    <!-- Submit Answer Button -->
                    <button
                        v-if="isOnCurrentUnansweredQuestion"
                        @click="submitAnswer"
                        :disabled="!hasValidSelection"
                        :class="[
                            'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg',
                            !hasValidSelection
                                ? 'bg-gray-100 text-gray-400 cursor-not-allowed shadow-none'
                                : isLastQuestion
                                ? 'bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white hover:shadow-xl hover:-translate-y-0.5'
                                : 'bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white hover:shadow-xl hover:-translate-y-0.5'
                        ]"
                    >
                        <span>{{ isLastQuestion ? 'Finish Exam' : 'Submit Answer' }}</span>
                        <svg v-if="isLastQuestion" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    <!-- End Exam Button (when reviewing) -->
                    <button
                        v-if="!isOnCurrentUnansweredQuestion"
                        @click="endExam"
                        class="flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white hover:shadow-xl hover:-translate-y-0.5"
                    >
                        <span>End Exam</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Add padding to prevent footer overlap -->
        <div class="h-24"></div>
    </div>
</template>

<script>
import { showError, showSuccess, showConfirm, showLoading } from '@/utils/dialogService';
import { Head, Link } from "@inertiajs/vue3";
import Timer from "@/components/QuizTimer.vue";
import Type1 from "@/components/quiz-types/Type1.vue";
import Type2 from "@/components/quiz-types/Type2.vue";
import Type3 from "@/components/quiz-types/Type3.vue";
import Type4 from "@/components/quiz-types/Type4.vue";
import Type5 from "@/components/quiz-types/Type5.vue";
import axios from "axios";

export default {
    components: { Head, Link, Timer, Type1, Type2, Type3, Type4, Type5 },
    props: {
        course: Object,
        question: Object,
        product: Object,
        assessment: Object,
        response: Object,
        progress: {
            type: Number,
            default: 0
        },
        currentQuestionNumber: {
            type: Number,
            default: 1
        },
        totalQuestions: {
            type: Number,
            default: 0
        },
        answeredCount: {
            type: Number,
            default: 0
        },
        initialTimeElapsed: {
            type: Number,
            default: 0
        },
        previouslyAnsweredQuestions: {
            type: Array,
            default: () => []
        },
        durationLimit: {
            type: Number,
            default: 3600
        }
    },
    data() {
        return {
            currentQuestion: this.question, // local state for updates
            currentResponse: this.response, // local state for updates
            selectedOptions: [],
            answer: this.initialAnswer(),
            answers: [], // Initialize answers array
            autoPauseWarningShown: false,
            questionTimeThreshold: 30, // Auto-pause after 30 seconds for testing
            showMetadata: false,
            isDesktop: false,
            // Progress tracking
            currentProgress: this.progress,
            currentQuestionNum: this.currentQuestionNumber,
            totalQuestionsCount: this.totalQuestions,
            answeredQuestionsCount: this.answeredCount,
            // Navigation
            answeredQuestions: [], // Store all answered questions with complete data for navigation
            currentQuestionIndex: 0, // Track current position in answered questions
        };
    },
    computed: {
        currentQuestionComponent() {
            return `Type${this.currentQuestion?.type_id || 1}`;
        },
        hasSelection() {
            // Special handling for Type4 (drag and drop ordering) questions
            if (this.currentQuestion?.type_id === 4) {
                // For Type4, allow submit when at least one option has been moved to target area
                return (
                    Array.isArray(this.selectedOptions) &&
                    this.selectedOptions.length > 0
                );
            }
            
            // Default handling for other question types
            return (
                this.selectedOptions &&
                (Array.isArray(this.selectedOptions)
                    ? this.selectedOptions.length > 0
                    : Object.keys(this.selectedOptions).length > 0)
            );
        },
        isMultiChoice() {
            return (
                Array.isArray(this.currentQuestion?.correct_options) &&
                this.currentQuestion.correct_options.length > 1
            );
        },
        canSubmit() {
            if (this.isMultiChoice) {
                return;
                this.selectedOptions.length ===
                this.currentQuestion.correct_options.length
                    ? true
                    : false;
            }
            return true;
        },
        isFirstQuestion() {
            // Check if we're at the first question (no answered questions yet, or viewing first answered question)
            return this.answeredQuestions.length === 0 || this.currentQuestionIndex <= 0;
        },
        isLastQuestion() {
            // Check if current question number equals total questions
            return this.currentQuestionNum >= this.totalQuestionsCount;
        },
        currentQuestionAnswered() {
            // Check if the current question has been answered (used for highlighting)
            return this.answeredQuestions.some(q => 
                q.question.id === this.currentQuestion?.id && q.isAnswered
            );
        },
        isOnCurrentUnansweredQuestion() {
            // Check if we're currently viewing the unanswered question (not in review mode)
            return this.currentQuestionIndex >= this.answeredQuestions.length;
        },
        hasValidSelection() {
            // Check if there are actual selections to display
            return this.selectedOptions && 
                   ((Array.isArray(this.selectedOptions) && this.selectedOptions.length > 0) ||
                    (typeof this.selectedOptions === 'string' && this.selectedOptions.trim() !== '') ||
                    (typeof this.selectedOptions === 'object' && this.selectedOptions !== null && Object.keys(this.selectedOptions).length > 0));
        },
    },
    methods: {
        checkScreen() {
            this.isDesktop = window.innerWidth >= 1024;
            if (this.isDesktop) this.showMetadata = true;
        },
        initialAnswer() {
            return {
                question_id: this.currentQuestion?.id || null,
                response_id: this.currentResponse?.id || null,
                answerable_id: null,
                answerable_type: "App\\Models\\Course",
                selected_options: [],
                duration: 0,
                is_correct: false,
            };
        },
        selected(options) {
            // Called from Type1.vue and other type components
            this.selectedOptions = options;
        },
        resetAnswer() {
            this.answer = this.initialAnswer();
            this.selectedOptions = [];
        },
        async submitAnswer() {
            // Prepare answer
            const duration = this.$refs.timer?.questionTimer || 0;
            
            console.log('Submitting answer for question:', this.currentQuestion.id, 'with options:', this.selectedOptions);
            
            try {
                const response = await axios.post(
                    this.route("exam.submitAnswer", [
                        this.product.slug,
                        this.assessment.id,
                    ]),
                    {
                        response_id: this.currentResponse.id, // Always send the latest response id
                        question_id: this.currentQuestion.id,
                        selected_options: this.selectedOptions,
                        duration: duration,
                    }
                );
                
                console.log('Submit response received:', response.data);
                
                if (response.data.completed) {
                    this.$inertia.visit(response.data.redirect);
                } else {
                    // Store current question data for navigation history
                    const currentQuestionData = {
                        question: this.currentQuestion,
                        response: this.currentResponse,
                        selectedOptions: this.selectedOptions,
                        duration: duration
                    };
                    
                    // Add to answered questions for navigation
                    this.addToAnsweredQuestions(currentQuestionData);
                    
                    // Store the next question data and automatically proceed
                    if (response.data.question && response.data.response) {
                        this.currentQuestion = response.data.question;
                        this.currentResponse = response.data.response;
                        this.currentProgress = response.data.progress;
                        this.currentQuestionNum = response.data.currentQuestionNumber;
                        this.totalQuestionsCount = response.data.totalQuestions;
                        this.answeredQuestionsCount = response.data.answeredCount;
                        
                        // Reset selection state for next question
                        this.selectedOptions = [];
                        this.answer = this.initialAnswer();
                        
                        // Reset auto-pause warning state for new question
                        this.autoPauseWarningShown = false;
                        this.questionTimeThreshold = 30; // Reset to 30 seconds
                        
                        // Reset question timer for the new question
                        if (this.$refs.timer?.resetQuestionTimer) {
                            this.$refs.timer.resetQuestionTimer();
                        }
                        
                        console.log('Moved to next question:', this.currentQuestion.id, 'Question number:', this.currentQuestionNum);
                    } else {
                        console.error('No next question data in response:', response.data);
                    }
                }
            } catch (error) {
                console.error("Error submitting answer:", error);
                
                // Resume timer since submission failed
                if (this.$refs.timer?.resume) {
                    this.$refs.timer.resume();
                }
                
                showError('Error', 'Failed to submit your answer. Please try again.');
            }
        },
        pauseExam(isAuto = false) {
            // ⏸️ Pause all timers before anything else
            if (this.$refs.timer?.pause) {
                this.$refs.timer.pause();
            }
            if (isAuto === true) {
                // Silent autopause
                this.prepareAnswer();
                this.saveAnswer();
                this.finalSubmit(true);
            } else {
                // Manual pause with SweetAlert confirmation
                showConfirm(
                    "Pause Exam?",
                    "You can resume the exam later from the results page.",
                    "Yes, Pause it!",
                    "Continue Exam",
                    {
                        allowOutsideClick: false,
                        allowEscapeKey: false
                    }
                ).then((result) => {
                    if (result.isConfirmed) {
                        this.prepareAnswer();
                        this.saveAnswer();
                        this.finalSubmit();
                    } else {
                        // Resume the timer if the user cancels manual pause
                        if (this.$refs.timer?.resume) {
                            this.$refs.timer.resume();
                        }
                    }
                });
            }
        },
        prepareAnswer() {
            this.answer = {
                question_id: this.currentQuestion.id,
                response_id: this.currentResponse.id,
                duration: this.$refs.timer.questionTimer,
                selected_options: this.selectedOptions,
                is_correct: false
            };
        },
        saveAnswer() {
            const index = this.answers.findIndex(
                (ans) => ans.question_id === this.answer.question_id
            );
            if (index !== -1) {
                this.answers[index] = {
                    ...this.answers[index],
                    ...this.answer,
                };
            } else {
                this.answers.push({ ...this.answer });
            }
        },
        async finalSubmit(isAuto = false) {
            try {
                const response = await axios.post(
                    this.route("exam.pause", [
                        this.product.slug,
                        this.assessment.id,
                    ]),
                    {
                        answers: this.answers,
                        is_auto: isAuto,
                        total_time: this.$refs.timer?.totalTimer || 0
                    }
                );
                
                if (response.data.status === 'paused') {
                    this.$inertia.visit(
                        this.route("exams", {
                            product: this.product.slug,
                        })
                    );
                }
            } catch (error) {
                console.error("Error pausing exam:", error);
                showError('Error', 'Failed to pause the exam. Please try again.');
            }
        },
        autoPauseDueToInactivity() {
            const secondsLeft = 5;
            let paused = false;
            const countdownInterval = null;

            // Pause timer immediately
            this.$refs.timer.pause();

            // Note: This auto-pause with countdown requires custom implementation
            // For now, using a simple confirm dialog
            showConfirm(
                "Paused due to Inactivity",
                `You were inactive for too long. The exam will be paused.`,
                "Pause Exam Now",
                "Continue",
                {
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }
            ).then((result) => {
                if (result.isConfirmed || !result.isConfirmed) {
                    // Always pause on inactivity
                    paused = true;
                    this.pauseExam(true);
                }
            });
        },
        autoPauseExam() {
            this.prepareAnswer();
            this.saveAnswer();
            this.finalSubmit(); // Will redirect to results page
        },
        handleQuestionTick(questionTime, totalTime) {
            // Check for 30-second threshold on current question
            if (questionTime >= this.questionTimeThreshold && !this.autoPauseWarningShown) {
                this.autoPauseWarningShown = true;
                this.showAutoPauseWarning();
            }
        },
        showAutoPauseWarning() {
            const secondsLeft = 5;
            const countdownInterval = null;
            
            // Pause timer immediately
            if (this.$refs.timer?.pause) {
                this.$refs.timer.pause();
            }
            
            // Note: This auto-pause with countdown requires custom implementation
            // For now, using a simple confirm dialog
            showConfirm(
                'Time on Question Exceeded',
                `You've spent over ${this.questionTimeThreshold} seconds on this question. Would you like to continue?`,
                'Continue Quiz',
                'Pause Immediately',
                {
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }
            ).then((result) => {
                if (result.isConfirmed) {
                    // Reset warning flag and increase threshold for this question
                    this.autoPauseWarningShown = false;
                    this.questionTimeThreshold = this.questionTimeThreshold * 2; // Double the threshold
                    if (this.$refs.timer?.resume) {
                        this.$refs.timer.resume();
                    }
                } else {
                    this.pauseQuiz(true);
                }
            });
        },
        async submitAndFinish() {
            // ⏸️ Pause all timers before anything else
            if (this.$refs.timer?.pause) {
                this.$refs.timer.pause();
            }

            try {
                // First submit the current answer if user has made a selection
                if (this.hasSelection) {
                    const submitResponse = await axios.post(
                        this.route("exam.submitAnswer", [
                            this.product.slug,
                            this.assessment.id,
                        ]),
                        {
                            response_id: this.currentResponse.id,
                            question_id: this.currentQuestion.id,
                            selected_options: this.selectedOptions,
                            duration: this.$refs.timer?.questionTimer || 0,
                        }
                    );
                    
                    // If the last answer submission completes the exam, redirect immediately
                    if (submitResponse.data.completed) {
                        this.$inertia.visit(submitResponse.data.redirect);
                        return;
                    }
                }

                // Then call the endExam endpoint to mark assessment as completed
                const response = await axios.post(
                    this.route("exam.end", [
                        this.product.slug,
                        this.assessment.id,
                    ]),
                    {
                        total_time: this.$refs.timer?.totalTimer || 0
                    }
                );

                if (response.data.completed) {
                    this.$inertia.visit(response.data.redirect);
                }
            } catch (error) {
                console.error("Error ending exam:", error);
                showError('Error', 'Failed to end the exam. Please try again.');
                // Resume timer if there was an error
                if (this.$refs.timer?.resume) {
                    this.$refs.timer.resume();
                }
            }
        },
        handleTimeUp() {
            this.submitAndFinish();
        },
        navigateToAnsweredQuestion(index) {
            // Navigate to a specific answered question for review
            if (index >= 0 && index < this.answeredQuestions.length) {
                this.currentQuestionIndex = index;
                const answeredQuestionData = this.answeredQuestions[index];
                
                if (answeredQuestionData) {
                    // Load the answered question data
                    this.currentQuestion = answeredQuestionData.question;
                    this.currentResponse = answeredQuestionData.response;
                    this.selectedOptions = answeredQuestionData.selectedOptions;
                    
                    // Pause timer when viewing previous questions
                    if (this.$refs.timer?.pause) {
                        this.$refs.timer.pause();
                    }
                    
                    // Update progress display for the selected question
                    this.currentQuestionNum = answeredQuestionData.questionNumber;
                    this.currentProgress = answeredQuestionData.progress;
                    
                    console.log('Navigated to answered question:', this.currentQuestion.id);
                }
            }
        },
        // Simple navigation - not used in current flow since we auto-advance
        // This could be used for future navigation features
        nextQuestion() {
            console.log('nextQuestion called - auto-advance is handling question progression');
        },
        prevQuestion() {
            // Navigate to previous answered question if available
            if (this.currentQuestionIndex > 0) {
                this.currentQuestionIndex--;
                const prevQuestionData = this.answeredQuestions[this.currentQuestionIndex];
                
                if (prevQuestionData) {
                    // Load previous question data
                    this.currentQuestion = prevQuestionData.question;
                    this.currentResponse = prevQuestionData.response;
                    this.selectedOptions = prevQuestionData.selectedOptions;
                    
                    // Pause timer when viewing previous questions
                    if (this.$refs.timer?.pause) {
                        this.$refs.timer.pause();
                    }
                    
                    // Update progress display for previous question
                    this.currentQuestionNum = this.currentQuestionIndex + 1;
                    
                    console.log('Navigated to previous question:', this.currentQuestion.id);
                }
            }
        },
        endExam() {
            // Call submitAndFinish when ending exam from review mode
            this.submitAndFinish();
        },
        formatSelectedOptions(options) {
            if (Array.isArray(options)) {
                return options.join(', ');
            } else if (typeof options === 'object') {
                return Object.values(options).join(', ');
            }
            return options;
        },
        formatSelectedOptionsArray(options) {
            if (Array.isArray(options)) {
                return options;
            } else if (typeof options === 'object') {
                return Object.values(options);
            }
            return [];
        },
        addToAnsweredQuestions(questionData) {
            // Store question data for navigation history
            const answeredQuestion = {
                // Question data
                question: { ...questionData.question },
                response: { ...questionData.response },
                
                // User's answer and timing
                selectedOptions: [...questionData.selectedOptions],
                duration: questionData.duration || 0,
                
                // Display data
                questionNumber: this.currentQuestionNum,
                progress: this.currentProgress,
                
                // Metadata
                timestamp: new Date().toISOString(),
                isAnswered: true
            };
            
            this.answeredQuestions.push(answeredQuestion);
        },
    },
    created() {
        this.checkScreen();
        window.addEventListener("resize", this.checkScreen);
        
        // Initialize answeredQuestions with previously answered questions when resuming
        if (this.previouslyAnsweredQuestions && this.previouslyAnsweredQuestions.length > 0) {
            this.answeredQuestions = [...this.previouslyAnsweredQuestions];
        }
    },
    beforeUnmount() {
        window.removeEventListener("resize", this.checkScreen);
    },
};
</script>

<style scoped>
/* Custom styles if needed */
</style>
