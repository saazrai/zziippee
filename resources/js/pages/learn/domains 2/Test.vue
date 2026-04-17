<template>
    <LearnLayout>
        <div class="pt-24 px-6 pb-6 min-h-screen bg-gray-50">
            <!-- Main Content -->
            <div class="max-w-7xl mx-auto">
                <!-- Modern Header -->
                <div class="relative bg-white border border-gray-200 shadow-sm rounded-2xl mb-6">
                    <div class="absolute inset-0 bg-gray-50/30 rounded-2xl"></div>
                    <div class="relative px-6 py-4">
                        <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                            <!-- Domain Info -->
                            <div class="flex-1">
                                <div class="flex items-center space-x-3">
                                    <div class="flex items-center justify-center w-10 h-10 bg-gradient-to-r from-blue-500 to-purple-500 rounded-xl shadow-lg">
                                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h1 class="text-xl lg:text-2xl font-bold text-gray-900">
                                            Domain {{ domain.number }}: {{ domain.name }}
                                        </h1>
                                        <p class="text-sm text-gray-600 mt-1">Domain Test Assessment</p>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Timer -->
                            <div class="flex items-center space-x-4">
                                <Timer 
                                    ref="timer" 
                                    :initialTimeElapsed="initialTimeElapsed"
                                    @tick="handleQuestionTick"
                                />
                                <button @click="showMetadata = !showMetadata" 
                                        class="lg:hidden p-2 rounded-lg bg-gray-100 hover:bg-gray-200 transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </button>
                            </div>
                        </div>
                        
                        <!-- Progress Bar -->
                        <div class="mt-4">
                            <div class="flex items-center justify-between text-sm text-gray-600 mb-2">
                                <span>Question {{ currentQuestionNum }} of {{ totalQuestionsCount }}</span>
                                <span>{{ currentProgress }}% Complete</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2">
                                <div class="bg-gradient-to-r from-blue-500 to-purple-500 h-2 rounded-full transition-all duration-300" 
                                     :style="{ width: currentProgress + '%' }"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content -->
                <div class="flex flex-col lg:flex-row gap-6">
                    <!-- Question Panel -->
                    <div class="flex-1">
                        <div class="max-w-4xl">
                            <!-- Question Card -->
                            <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                                <!-- Question Header -->
                                <div class="bg-gradient-to-r from-gray-50 to-gray-100 px-6 py-4 border-b border-gray-200">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center space-x-3">
                                            <div class="flex items-center justify-center w-8 h-8 bg-blue-100 rounded-full">
                                                <span class="text-sm font-semibold text-blue-600">{{ currentQuestionNum }}</span>
                                            </div>
                                            <h2 class="text-lg font-semibold text-gray-900">Question {{ currentQuestionNum }}</h2>
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <span class="text-xs px-2 py-1 bg-blue-100 text-blue-800 rounded-full font-medium">
                                                {{ currentQuestion?.type?.name || 'Multiple Choice' }}
                                            </span>
                                            <span class="text-xs px-2 py-1 bg-green-100 text-green-800 rounded-full font-medium">
                                                {{ currentQuestion?.difficulty?.name || 'Medium' }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- Question Content -->
                                <div class="p-6">
                                    <component 
                                        :is="currentQuestionComponent" 
                                        :question="currentQuestion"
                                        :response="currentResponse"
                                        @selected="selected"
                                        :key="currentQuestion?.id"
                                    />
                                </div>
                            </div>

                            <!-- Navigation Controls -->
                            <div class="mt-6 flex flex-col sm:flex-row items-center justify-between gap-4">
                                <!-- Previous Question Button -->
                                <button
                                    @click="prevQuestion"
                                    :disabled="isFirstQuestion"
                                    :class="[
                                        'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200',
                                        isFirstQuestion
                                            ? 'bg-gray-100 text-gray-400 cursor-not-allowed'
                                            : 'bg-white border border-gray-300 text-gray-700 hover:bg-gray-50 shadow-sm hover:shadow-md'
                                    ]"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                                    </svg>
                                    <span>Previous</span>
                                </button>

                                <!-- Submit/Next Button -->
                                <div class="flex items-center space-x-3">
                                    <button
                                        v-if="!isLastQuestion"
                                        @click="submitAnswer"
                                        :disabled="!hasSelection"
                                        :class="[
                                            'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg',
                                            !hasSelection
                                                ? 'bg-gray-100 text-gray-400 cursor-not-allowed shadow-none'
                                                : 'bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white hover:shadow-xl hover:-translate-y-0.5'
                                        ]"
                                    >
                                        <span>Submit & Next</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                        </svg>
                                    </button>

                                    <button
                                        v-if="isLastQuestion"
                                        @click="submitAndFinish"
                                        :disabled="!hasSelection"
                                        :class="[
                                            'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg',
                                            !hasSelection
                                                ? 'bg-gray-100 text-gray-400 cursor-not-allowed shadow-none'
                                                : 'bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white hover:shadow-xl hover:-translate-y-0.5'
                                        ]"
                                    >
                                        <span>Finish Test</span>
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </button>
                                </div>

                                <!-- End Test Button -->
                                <button
                                    @click="endTest"
                                    class="flex items-center space-x-2 px-4 py-2 text-sm text-gray-600 hover:text-gray-800 transition-colors"
                                >
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                    <span>End Test</span>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Metadata Sidebar -->
                    <div :class="[
                        'lg:w-80 bg-white border border-gray-200 rounded-2xl transition-all duration-300',
                        showMetadata || isDesktop ? 'block' : 'hidden'
                    ]">
                        <div class="p-6 space-y-6">
                            <!-- Question Metadata -->
                            <div class="space-y-4">
                                <h3 class="text-lg font-semibold text-gray-900">Question Details</h3>
                                
                                <!-- Difficulty -->
                                <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                                    <span class="font-medium text-gray-700">Difficulty</span>
                                    <span class="text-sm font-semibold text-green-600 bg-green-100 px-2 py-1 rounded-full">
                                        {{ currentQuestion.difficulty?.name || 'Unknown' }}
                                    </span>
                                </div>
                                
                                <!-- Bloom Level -->
                                <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                                    <span class="font-medium text-gray-700">Bloom Level</span>
                                    <span class="text-sm font-semibold text-purple-600 bg-purple-100 px-2 py-1 rounded-full">
                                        {{ currentQuestion.bloom?.level || 'Unknown' }}
                                    </span>
                                </div>
                                
                                <!-- Topics -->
                                <div v-if="currentQuestion.topics && currentQuestion.topics.length > 0" class="space-y-2">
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

                            <!-- Your Answer Card -->
                            <div v-if="hasValidSelection" class="space-y-3">
                                <h4 class="font-medium text-gray-700">Your Answer</h4>
                                <div class="p-3 bg-blue-50 rounded-lg border border-blue-200">
                                    <div class="text-sm text-blue-800">
                                        <div v-if="Array.isArray(selectedOptions)">
                                            <span v-for="(option, index) in selectedOptions" :key="index" class="block">
                                                {{ option }}
                                            </span>
                                        </div>
                                        <div v-else>
                                            {{ selectedOptions }}
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Progress Summary -->
                            <div class="space-y-3">
                                <h4 class="font-medium text-gray-700">Progress Summary</h4>
                                <div class="space-y-2 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Answered:</span>
                                        <span class="font-medium">{{ answeredQuestionsCount }}/{{ totalQuestionsCount }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Remaining:</span>
                                        <span class="font-medium">{{ totalQuestionsCount - answeredQuestionsCount }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-600">Progress:</span>
                                        <span class="font-medium">{{ currentProgress }}%</span>
                                    </div>
                                </div>
                            </div>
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
import Timer from '@/components/QuizTimer.vue'
import Type1 from '@/components/quiz-types/Type1.vue'
import Type2 from '@/components/quiz-types/Type2.vue'
import Type3 from '@/components/quiz-types/Type3.vue'
import Type4 from '@/components/quiz-types/Type4.vue'
import Type5 from '@/components/quiz-types/Type5.vue'

export default {
    components: { Head, Link, LearnLayout, Timer, Type1, Type2, Type3, Type4, Type5 },
    props: {
        domain: Object,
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
    },
    data() {
        return {
            currentQuestion: this.question,
            currentResponse: this.response,
            selectedOptions: [],
            answer: this.initialAnswer(),
            answers: [],
            autoPauseWarningShown: false,
            showMetadata: false,
            isDesktop: false,
            // Progress tracking
            currentProgress: this.progress,
            currentQuestionNum: this.currentQuestionNumber,
            totalQuestionsCount: this.totalQuestions,
            answeredQuestionsCount: this.answeredCount,
            nextQuestionData: null,
            answeredQuestions: [],
            currentQuestionIndex: 0,
        };
    },
    computed: {
        currentQuestionComponent() {
            return `Type${this.currentQuestion?.type_id || 1}`;
        },
        hasSelection() {
            // Special handling for Type4 (drag and drop ordering) questions
            if (this.currentQuestion?.type_id === 4) {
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
                Array.isArray(this.currentQuestion.correct_options) &&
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
            return this.answeredQuestions.length === 0 || this.currentQuestionIndex <= 0;
        },
        isLastQuestion() {
            return this.currentQuestionNum >= this.totalQuestionsCount;
        },
        currentQuestionAnswered() {
            return this.answeredQuestions.some(q => 
                q.question.id === this.currentQuestion?.id && q.isAnswered
            );
        },
        isOnCurrentUnansweredQuestion() {
            return this.currentQuestionIndex >= this.answeredQuestions.length;
        },
        hasValidSelection() {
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
                answerable_type: "App\\Models\\Domain",
                selected_options: [],
                duration: 0,
                is_correct: false,
            };
        },
        selected(options) {
            this.selectedOptions = options;
        },
        resetAnswer() {
            this.answer = this.initialAnswer();
            this.selectedOptions = [];
        },
        async submitAnswer() {
            const duration = this.$refs.timer?.questionTimer || 0;
            
            console.log('Submitting answer for question:', this.currentQuestion.id, 'with options:', this.selectedOptions);
            
            try {
                const response = await axios.post(
                    this.route("learn.domains.test.submitAnswer", [
                        this.product.slug,
                        this.domain.slug,
                        this.assessment.id,
                    ]),
                    {
                        response_id: this.currentResponse.id,
                        question_id: this.currentQuestion.id,
                        selected_options: this.selectedOptions,
                        duration: duration,
                    }
                );
                
                console.log('Submit response received:', response.data);
                
                if (response.data.completed) {
                    this.$inertia.visit(response.data.redirect);
                    return;
                }
                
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
                    
                    // Reset question timer for the new question
                    if (this.$refs.timer?.resetQuestionTimer) {
                        this.$refs.timer.resetQuestionTimer();
                    }
                    
                    console.log('Moved to next question:', this.currentQuestion.id, 'Question number:', this.currentQuestionNum);
                } else {
                    console.error('No next question data in response:', response.data);
                }
            } catch (error) {
                console.error('Error submitting answer:', error);
            }
        },
        addToAnsweredQuestions(questionData) {
            // Add the question data to our answered questions array for navigation
            this.answeredQuestions.push({
                ...questionData,
                isAnswered: true,
                questionNumber: this.currentQuestionNum,
                progress: this.currentProgress
            });
            
            // Update current question index to point to the latest answered question
            this.currentQuestionIndex = this.answeredQuestions.length;
        },
        handleQuestionTick(seconds) {
            if (seconds === 3000 && !this.autoPauseWarningShown) {
                this.autoPauseDueToInactivity();
            }
        },
        async submitAndFinish() {
            // Pause all timers before anything else
            if (this.$refs.timer?.pause) {
                this.$refs.timer.pause();
            }

            try {
                // First submit the current answer if user has made a selection
                if (this.hasSelection) {
                    const submitResponse = await axios.post(
                        this.route("learn.domains.test.submitAnswer", [
                            this.product.slug,
                            this.domain.slug,
                            this.assessment.id,
                        ]),
                        {
                            response_id: this.currentResponse.id,
                            question_id: this.currentQuestion.id,
                            selected_options: this.selectedOptions,
                            duration: this.$refs.timer?.questionTimer || 0,
                        }
                    );
                    
                    // If the last answer submission completes the test, redirect immediately
                    if (submitResponse.data.completed) {
                        this.$inertia.visit(submitResponse.data.redirect);
                        return;
                    }
                }

                // Then call the endTest endpoint to mark assessment as completed
                const response = await axios.post(
                    this.route("learn.domains.test.end", [
                        this.product.slug,
                        this.domain.slug,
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
                console.error('Error finishing test:', error);
            }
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
        endTest() {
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
    },
    mounted() {
        this.checkScreen();
        window.addEventListener('resize', this.checkScreen);
        
        // Initialize answered questions from props if available
        if (this.previouslyAnsweredQuestions && this.previouslyAnsweredQuestions.length > 0) {
            this.answeredQuestions = [...this.previouslyAnsweredQuestions];
            this.currentQuestionIndex = this.answeredQuestions.length;
        }
    },
    beforeUnmount() {
        window.removeEventListener('resize', this.checkScreen);
    }
}
</script> 