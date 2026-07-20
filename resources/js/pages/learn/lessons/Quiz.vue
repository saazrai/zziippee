<template>
    <div class="min-h-screen bg-[#F2F2F7]">
        <!-- Modern Header -->
        <div class="relative border-b border-gray-200 bg-white shadow-sm">
            <div class="absolute inset-0 bg-gray-50/30"></div>
            <div class="relative px-6 py-4">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                    <!-- Lesson Info -->
                    <div class="flex-1">
                        <div class="flex items-center space-x-3">
                            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-r from-blue-500 to-purple-500 shadow-lg">
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
                                    />
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-xl font-bold text-gray-900 lg:text-2xl">
                                    <span class="hidden sm:inline">Lesson</span> {{ lesson.number }}: {{ lesson.name }}
                                </h1>
                                <p class="mt-1 text-sm text-gray-600">Interactive Quiz Assessment</p>
                            </div>
                        </div>
                    </div>

                    <!-- Timer -->
                    <div class="flex items-center space-x-4">
                        <Timer
                            ref="timer"
                            :isReview="isReview"
                            @question-tick="handleQuestionTick"
                            :initialElapsed="initialTimeElapsed"
                            class="rounded-lg border border-gray-300 bg-white px-4 py-2 shadow-sm"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Section -->
        <div class="border-b border-gray-200 bg-[#F2F2F7] px-6 py-4">
            <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
                <!-- Question Counter -->
                <div class="flex items-center space-x-3">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100">
                        <span class="text-sm font-bold text-blue-600">{{ currentQuestionNum }}</span>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-gray-900">Question {{ currentQuestionNum }} of {{ totalQuestionsCount }}</p>
                        <p class="text-sm text-gray-600">{{ answeredQuestionsCount }} completed</p>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="max-w-md flex-1">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700">Progress</span>
                        <span class="text-sm font-bold text-blue-600">{{ Math.round(currentProgress) }}%</span>
                    </div>
                    <div class="h-2 w-full overflow-hidden rounded-full bg-gray-200">
                        <div
                            class="h-full rounded-full bg-[#007AFF] transition-all duration-500 ease-out"
                            :style="{ width: `${currentProgress}%` }"
                        ></div>
                    </div>
                </div>

                <!-- Pause Button -->
                <button
                    @click="pauseQuiz"
                    class="flex items-center space-x-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-gray-700 shadow-sm transition-all duration-200 hover:bg-gray-50 hover:text-gray-900 hover:shadow-md"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span class="hidden font-medium sm:inline">Pause</span>
                </button>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 px-4 py-4">
            <div class="mx-auto max-w-6xl">
                <div class="flex h-full flex-col gap-4 lg:flex-row">
                    <!-- Question Card -->
                    <div class="flex-1 space-y-4">
                        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-lg">
                            <div class="p-8">
                                <component
                                    :is="currentQuestionComponent"
                                    :question="currentQuestion"
                                    :answer="answer"
                                    :is-dark="isDarkMode"
                                    @selected="selected"
                                />
                            </div>
                        </div>

                        <!-- Mobile Question Details Toggle -->
                        <div class="lg:hidden">
                            <button
                                @click="showMetadata = !showMetadata"
                                class="flex w-full items-center justify-between rounded-2xl border border-gray-200 bg-white p-4 shadow-lg transition-all duration-200 hover:shadow-xl"
                            >
                                <span class="flex items-center space-x-2 font-medium text-gray-700">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                        />
                                    </svg>
                                    <span>Question Details</span>
                                </span>
                                <svg
                                    class="h-5 w-5 text-gray-400 transition-transform duration-200"
                                    :class="{ 'rotate-180': showMetadata }"
                                    fill="none"
                                    stroke="currentColor"
                                    viewBox="0 0 24 24"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Question Details Sidebar -->
                    <div class="space-y-4 lg:w-80" :class="{ 'hidden lg:block': !showMetadata, block: showMetadata }">
                        <!-- Question Info Card -->
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-lg">
                            <h3 class="mb-6 flex items-center space-x-2 text-lg font-bold text-gray-900">
                                <svg class="h-5 w-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                                <span>Question Details</span>
                            </h3>

                            <div class="space-y-4">
                                <!-- Type -->
                                <div class="flex items-center justify-between rounded-lg bg-blue-50 p-3">
                                    <span class="font-medium text-gray-700">Type</span>
                                    <span class="rounded-full bg-blue-100 px-2 py-1 text-sm font-semibold text-blue-600">
                                        {{ currentQuestion.type?.name || 'Unknown' }}
                                    </span>
                                </div>

                                <!-- Difficulty -->
                                <div class="flex items-center justify-between rounded-lg bg-orange-50 p-3">
                                    <span class="font-medium text-gray-700">Difficulty</span>
                                    <span class="rounded-full bg-orange-100 px-2 py-1 text-sm font-semibold text-orange-600">
                                        {{ currentQuestion.difficulty?.name || 'Unknown' }}
                                    </span>
                                </div>

                                <!-- Bloom Level -->
                                <div class="flex items-center justify-between rounded-lg bg-purple-50 p-3">
                                    <span class="font-medium text-gray-700">Bloom Level</span>
                                    <span class="rounded-full bg-purple-100 px-2 py-1 text-sm font-semibold text-purple-600">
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
                                            class="rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-600"
                                        >
                                            {{ topic.name }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Your Answer Card -->
                        <div v-if="hasValidSelection" class="rounded-2xl border border-gray-200 bg-white p-6 shadow-lg">
                            <h3 class="mb-4 flex items-center space-x-2 text-lg font-bold text-gray-900">
                                <svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                                <span>Your Answer</span>
                            </h3>

                            <div class="space-y-2">
                                <div v-if="!isMultiChoice" class="rounded-lg border border-green-200 bg-green-50 p-3">
                                    <p class="text-sm font-medium text-green-800">{{ formatSelectedOptions(selectedOptions) }}</p>
                                </div>
                                <div v-else class="space-y-2">
                                    <div
                                        v-for="option in formatSelectedOptionsArray(selectedOptions)"
                                        :key="option"
                                        class="rounded-lg border border-green-200 bg-green-50 p-2"
                                    >
                                        <p class="text-sm font-medium text-green-800">{{ option }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modern Footer Controls -->
        <div class="fixed right-0 bottom-0 left-0 z-50 border-t border-gray-200 bg-white shadow-lg">
            <div class="px-6 py-4">
                <div class="mx-auto flex max-w-4xl items-center justify-between gap-4">
                    <!-- Previous Button -->
                    <button
                        @click="prevQuestion"
                        :disabled="isFirstQuestion"
                        :class="[
                            'flex items-center space-x-2 rounded-xl px-6 py-3 font-semibold shadow-lg transition-all duration-200',
                            isFirstQuestion
                                ? 'cursor-not-allowed bg-gray-100 text-gray-400 shadow-none'
                                : 'bg-gray-200 text-gray-800 hover:bg-gray-300',
                        ]"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Previous</span>
                    </button>

                    <!-- Progress Indicator -->
                    <div class="hidden items-center space-x-2 text-sm text-gray-600 sm:flex">
                        <span>{{ currentQuestionNum }} of {{ totalQuestionsCount }}</span>
                        <div class="h-2 w-2 rounded-full bg-gray-300"></div>
                        <span>{{ answeredQuestionsCount }} completed</span>
                    </div>

                    <!-- Next/Submit Button -->
                    <button
                        v-if="isLastQuestion"
                        @click="submitAndFinish"
                        :disabled="!hasSelection"
                        :class="[
                            'flex items-center space-x-2 rounded-xl px-6 py-3 font-semibold shadow-lg transition-all duration-200',
                            !hasSelection ? 'cursor-not-allowed bg-gray-100 text-gray-400 shadow-none' : 'bg-[#34C759] text-white hover:bg-[#2AAC4C]',
                        ]"
                    >
                        <span>Finish Quiz</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </button>
                    <button
                        v-else
                        @click="submitAnswer"
                        :disabled="!hasSelection"
                        :class="[
                            'flex items-center space-x-2 rounded-xl px-6 py-3 font-semibold shadow-lg transition-all duration-200',
                            !hasSelection ? 'cursor-not-allowed bg-gray-100 text-gray-400 shadow-none' : 'bg-[#007AFF] text-white hover:bg-[#006AE0]',
                        ]"
                    >
                        <span>Submit</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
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
import Timer from '@/components/QuizTimer.vue';
import Type1 from '@/components/quiz-types/Type1.vue';
import Type2 from '@/components/quiz-types/Type2.vue';
import Type3 from '@/components/quiz-types/Type3.vue';
import Type4 from '@/components/quiz-types/Type4.vue';
import Type5 from '@/components/quiz-types/Type5.vue';
import { useTheme } from '@/composables/useTheme';
import { showConfirm, showError } from '@/utils/dialogService';
import { Head, Link } from '@inertiajs/vue3';
import axios from 'axios';

export default {
    components: { Head, Link, Timer, Type1, Type2, Type3, Type4, Type5 },
    setup() {
        const { isDark, initializeTheme } = useTheme();
        initializeTheme();
        return { isDarkMode: isDark };
    },
    props: {
        lesson: Object,
        question: Object,
        product: Object,
        assessment: Object,
        response: Object,
        progress: {
            type: Number,
            default: 0,
        },
        currentQuestionNumber: {
            type: Number,
            default: 1,
        },
        totalQuestions: {
            type: Number,
            default: 0,
        },
        answeredCount: {
            type: Number,
            default: 0,
        },
        initialTimeElapsed: {
            type: Number,
            default: 0,
        },
        previouslyAnsweredQuestions: {
            type: Array,
            default: () => [],
        },
    },
    data() {
        return {
            currentQuestion: this.question, // local state for updates
            currentResponse: this.response, // local state for updates
            // Store original current question data for restoration
            originalCurrentQuestion: this.question,
            originalCurrentResponse: this.response,
            originalProgress: this.progress,
            originalCurrentQuestionNumber: this.currentQuestionNumber,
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
            nextQuestionData: null,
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
                return Array.isArray(this.selectedOptions) && this.selectedOptions.length > 0;
            }

            // Default handling for other question types
            return (
                this.selectedOptions &&
                (Array.isArray(this.selectedOptions) ? this.selectedOptions.length > 0 : Object.keys(this.selectedOptions).length > 0)
            );
        },
        isMultiChoice() {
            return Array.isArray(this.currentQuestion.correct_options) && this.currentQuestion.correct_options.length > 1;
        },
        canSubmit() {
            if (this.isMultiChoice) {
                return;
                this.selectedOptions.length === this.currentQuestion.correct_options.length ? true : false;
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
            return this.answeredQuestions.some((q) => q.question.id === this.currentQuestion?.id && q.isAnswered);
        },
        isOnCurrentUnansweredQuestion() {
            // Check if we're currently viewing the unanswered question (not in review mode)
            return this.currentQuestionIndex >= this.answeredQuestions.length;
        },
        hasValidSelection() {
            // Check if there are actual selections to display
            return (
                this.selectedOptions &&
                ((Array.isArray(this.selectedOptions) && this.selectedOptions.length > 0) ||
                    (typeof this.selectedOptions === 'string' && this.selectedOptions.trim() !== '') ||
                    (typeof this.selectedOptions === 'object' && this.selectedOptions !== null && Object.keys(this.selectedOptions).length > 0))
            );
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
                answerable_type: 'App\\Models\\Lesson',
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
                const response = await axios.post(this.route('assessment.submitAnswer', [this.product.slug, this.lesson.slug, this.assessment.id]), {
                    response_id: this.currentResponse.id, // Always send the latest response id
                    question_id: this.currentQuestion.id,
                    selected_options: this.selectedOptions,
                    duration: duration,
                });

                console.log('Submit response received:', response.data);

                if (response.data.completed) {
                    this.$inertia.visit(response.data.redirect);
                } else {
                    // Store current question data for navigation history
                    const currentQuestionData = {
                        question: this.currentQuestion,
                        response: this.currentResponse,
                        selectedOptions: this.selectedOptions,
                        duration: duration,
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
                console.error('Error submitting answer:', error);

                // Resume timer since submission failed
                if (this.$refs.timer?.resume) {
                    this.$refs.timer.resume();
                }

                showError('Error', 'Failed to submit your answer. Please try again.');
            }
        },
        pauseQuiz(isAuto = false) {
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
                showConfirm('Pause Quiz?', 'You can resume the quiz later from the results page.', 'Yes, Pause it!', 'Continue Quiz', {
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                }).then((result) => {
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
                is_correct: false,
            };
        },
        saveAnswer() {
            const index = this.answers.findIndex((ans) => ans.question_id === this.answer.question_id);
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
                const response = await axios.post(this.route('assessment.pause', [this.product.slug, this.lesson.slug, this.assessment.id]), {
                    answers: this.answers,
                    is_auto: isAuto,
                    total_time: this.$refs.timer?.totalTimer || 0,
                });

                if (response.data.status === 'paused') {
                    this.$inertia.visit(
                        this.route('lessons.show', {
                            product: this.product.slug,
                            lesson: this.lesson.slug,
                        }),
                    );
                }
            } catch (error) {
                console.error('Error pausing quiz:', error);
                showError('Error', 'Failed to pause the quiz. Please try again.');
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
            showConfirm('Paused due to Inactivity', `You were inactive for too long. The quiz will be paused.`, 'Pause Quiz Now', 'Continue', {
                allowOutsideClick: false,
                allowEscapeKey: false,
            }).then((result) => {
                if (result.isConfirmed || !result.isConfirmed) {
                    // Always pause on inactivity
                    paused = true;
                    this.pauseQuiz(true);
                }
            });
        },
        autoPauseQuiz() {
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
                    allowEscapeKey: false,
                },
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
                        this.route('assessment.submitAnswer', [this.product.slug, this.lesson.slug, this.assessment.id]),
                        {
                            response_id: this.currentResponse.id,
                            question_id: this.currentQuestion.id,
                            selected_options: this.selectedOptions,
                            duration: this.$refs.timer?.questionTimer || 0,
                        },
                    );

                    // If the last answer submission completes the quiz, redirect immediately
                    if (submitResponse.data.completed) {
                        this.$inertia.visit(submitResponse.data.redirect);
                        return;
                    }
                }

                // Then call the endQuiz endpoint to mark assessment as completed
                const response = await axios.post(this.route('assessment.end', [this.product.slug, this.lesson.slug, this.assessment.id]), {
                    total_time: this.$refs.timer?.totalTimer || 0,
                });

                if (response.data.completed) {
                    this.$inertia.visit(response.data.redirect);
                }
            } catch (error) {
                console.error('Error ending quiz:', error);
                showError('Error', 'Failed to end the quiz. Please try again.');
                // Resume timer if there was an error
                if (this.$refs.timer?.resume) {
                    this.$refs.timer.resume();
                }
            }
        },
        nextQuestion() {
            // Simple navigation - not used in current flow since we auto-advance
            // This could be used for future navigation features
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
        endQuiz() {
            // Call submitAndFinish when ending quiz from review mode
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
                isAnswered: true,
            };

            this.answeredQuestions.push(answeredQuestion);
        },
    },
    created() {
        this.checkScreen();
        window.addEventListener('resize', this.checkScreen);

        // Initialize answeredQuestions with previously answered questions when resuming
        if (this.previouslyAnsweredQuestions && this.previouslyAnsweredQuestions.length > 0) {
            this.answeredQuestions = [...this.previouslyAnsweredQuestions];
        }
    },
    beforeUnmount() {
        window.removeEventListener('resize', this.checkScreen);
    },
};
</script>

<style scoped>
/* Custom styles if needed */
</style>
