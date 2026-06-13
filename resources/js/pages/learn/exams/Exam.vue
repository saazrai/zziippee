<template>
    <div class="min-h-screen bg-gray-300 dark:bg-slate-950">
        <!-- Modern Header -->
        <div class="relative bg-white border-b border-gray-200 shadow-sm dark:bg-slate-900 dark:border-slate-700">
            <div class="absolute inset-0 bg-gray-50/30 dark:bg-slate-800/30"></div>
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
                                <h1 class="text-xl lg:text-2xl font-bold text-gray-900 dark:text-slate-100">
                                    {{ course?.name || 'Course' }} - Course Exam
                                </h1>
                                <p class="text-sm text-gray-600 mt-1 dark:text-slate-300">Final Course Assessment</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Timer -->
                    <div class="flex items-center space-x-4">
                        <button
                            @click="toggleTheme(false)"
                            class="inline-flex items-center justify-center w-10 h-10 bg-white hover:bg-gray-50 border border-gray-300 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 text-gray-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:border-slate-600 dark:text-slate-200"
                            title="Toggle dark mode"
                            aria-label="Toggle dark mode"
                        >
                            <svg v-if="isDarkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364l-1.414-1.414M7.05 7.05 5.636 5.636m12.728 0-1.414 1.414M7.05 16.95l-1.414 1.414M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                            </svg>
                            <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                        </button>
                        <Timer
                            ref="timer"
                            :maxDuration="durationLimit"
                            :initialElapsed="effectiveInitialElapsed"
                            :initialQuestionElapsed="effectiveInitialQuestionElapsed"
                            :showRemaining="true"
                            widthClass="w-72"
                            @time-up="handleTimeUp"
                            @question-tick="handleQuestionTick"
                            class="bg-white rounded-lg px-4 py-2 border border-gray-300 shadow-sm dark:bg-slate-800 dark:border-slate-600"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Section -->
        <div class="px-6 py-4 bg-gray-200 border-b border-gray-300 dark:bg-slate-900 dark:border-slate-700">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <!-- Question Counter -->
                <div class="flex items-center space-x-3">
                    <div class="flex items-center justify-center w-8 h-8 bg-blue-100 rounded-full">
                        <span class="text-sm font-bold text-blue-600">{{ currentQuestionNum }}</span>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-gray-900 dark:text-slate-100">Question {{ currentQuestionNum }} of {{ totalQuestionsCount }}</p>
                        <p class="text-sm text-gray-600 dark:text-slate-300">{{ answeredQuestionsCount }} completed</p>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="flex-1 max-w-md">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-sm font-semibold text-gray-700 dark:text-slate-200">Progress</span>
                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-bold bg-blue-100 text-blue-700 dark:bg-blue-900/40 dark:text-blue-300">
                            {{ Math.round(currentProgress) }}%
                        </span>
                    </div>
                    <div class="relative w-full h-3.5 rounded-full overflow-hidden bg-gradient-to-r from-slate-200 to-slate-100 dark:from-slate-700 dark:to-slate-800 border border-slate-300/70 dark:border-slate-600/80 shadow-inner">
                        <div 
                            class="absolute top-0 left-0 h-full rounded-full transition-all duration-500 ease-out bg-gradient-to-r from-cyan-500 via-blue-500 to-violet-500"
                            :style="{ width: `${currentProgress}%` }"
                        ></div>
                        <div class="absolute inset-0 rounded-full opacity-70 bg-[linear-gradient(90deg,transparent_0,transparent_14px,rgba(255,255,255,0.22)_14px,rgba(255,255,255,0.22)_15px)]"></div>
                    </div>
                    <p class="mt-1.5 text-[11px] text-gray-500 dark:text-slate-400">
                        {{ answeredQuestionsCount }} / {{ totalQuestionsCount }} answered
                    </p>
                </div>

            </div>
        </div>

        <!-- Control Buttons -->
        <div class="w-full flex flex-row flex-wrap justify-between items-center gap-3 px-6 py-3">
            <div class="flex gap-3">
                <button
                    v-if="showQuestionNavigator && !reviewEnded"
                    @click="showPaletteDrawer = true"
                    class="inline-flex items-center px-4 py-2 rounded-lg font-medium transition-colors duration-200 shadow-sm bg-gray-200 hover:bg-gray-300 text-gray-800 dark:bg-slate-700 dark:hover:bg-slate-600 dark:text-slate-100 lg:hidden"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                    Questions
                </button>
                <button
                    v-if="allowMarkForReview && !reviewEnded"
                    @click="toggleMarkForReview"
                    class="inline-flex items-center px-4 py-2 rounded-lg font-medium transition-colors duration-200 shadow-sm"
                    :class="isMarkedForReview
                        ? 'bg-amber-500 hover:bg-amber-600 text-white'
                        : 'bg-gray-200 hover:bg-gray-300 text-gray-800 dark:bg-slate-700 dark:hover:bg-slate-600 dark:text-slate-100'"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 5v16l7-4 7 4V5a2 2 0 00-2-2H7a2 2 0 00-2 2z"/>
                    </svg>
                    {{ isMarkedForReview ? 'Marked for Review' : 'Mark for Review' }}
                </button>
                <!-- Previous Question Button (for review) -->
                <button
                    v-if="canBacktrack && !isFirstQuestion && !isOnCurrentUnansweredQuestion && !reviewEnded"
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
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 h-full">
                    <div class="lg:col-span-9 flex-1 space-y-4">
                        <div
                            class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden dark:bg-slate-900 dark:border-slate-700"
                            :class="reviewEnded ? 'pointer-events-none opacity-95' : ''"
                        >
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
                    </div>

                    <aside v-if="showQuestionNavigator" class="hidden lg:flex lg:col-span-3 justify-end">
                        <div class="sticky top-24 w-full max-w-[17rem] bg-white rounded-2xl shadow-lg border border-gray-200 p-3.5 dark:bg-slate-900 dark:border-slate-700">
                            <h3 class="text-base font-bold text-gray-900 dark:text-slate-100">Question Navigator</h3>
                            <p class="mt-1 text-xs text-gray-500 dark:text-slate-400">Jump to any answered or current question.</p>
                            <div class="mt-3 flex flex-wrap gap-2 text-[11px]">
                                <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Answered
                                </span>
                                <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">
                                    <span class="w-2 h-2 rounded-full bg-amber-500"></span> Flagged
                                </span>
                                <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-gray-200 text-gray-700 dark:bg-slate-700 dark:text-slate-200">
                                    <span class="w-2 h-2 rounded-full bg-gray-500"></span> Unanswered
                                </span>
                            </div>
                            <div class="mt-3.5 grid grid-cols-5 gap-1.5">
                                <button
                                    v-for="item in paletteQuestionItems"
                                    :key="`palette-question-${item.questionNumber}`"
                                    @click="goToQuestionFromPalette(item)"
                                    :disabled="!item.canNavigate || reviewEnded"
                                    class="w-9 h-9 rounded-full text-[11px] font-bold border transition-all duration-150 disabled:opacity-50 disabled:cursor-not-allowed"
                                    :class="paletteItemClass(item)"
                                    :aria-label="paletteItemAriaLabel(item)"
                                >
                                    {{ item.questionNumber }}
                                </button>
                            </div>
                            <button
                                v-if="showEndReviewButton"
                                @click="endReview"
                                class="mt-5 w-full inline-flex items-center justify-center rounded-lg px-4 py-2.5 font-semibold transition-all duration-200"
                                :class="'bg-gradient-to-r from-amber-500 to-amber-600 text-white hover:from-amber-600 hover:to-amber-700'"
                            >
                                End Review
                            </button>
                        </div>
                    </aside>
                </div>
            </div>
        </div>

        <div
            v-if="showQuestionNavigator && showPaletteDrawer"
            class="fixed inset-0 z-[70] lg:hidden"
            role="dialog"
            aria-modal="true"
        >
            <div class="absolute inset-0 bg-black/50" @click="showPaletteDrawer = false"></div>
            <div class="absolute right-0 top-0 h-full w-80 max-w-[88vw] bg-white border-l border-gray-200 shadow-2xl p-4 dark:bg-slate-900 dark:border-slate-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-gray-900 dark:text-slate-100">Question Navigator</h3>
                    <button
                        @click="showPaletteDrawer = false"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                        aria-label="Close questions drawer"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <p class="mt-1 text-xs text-gray-500 dark:text-slate-400">Tap a question to navigate.</p>
                <div class="mt-3 flex flex-wrap gap-2 text-[11px]">
                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Answered
                    </span>
                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-amber-100 text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">
                        <span class="w-2 h-2 rounded-full bg-amber-500"></span> Flagged
                    </span>
                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-gray-200 text-gray-700 dark:bg-slate-700 dark:text-slate-200">
                        <span class="w-2 h-2 rounded-full bg-gray-500"></span> Unanswered
                    </span>
                </div>
                <div class="mt-4 grid grid-cols-5 gap-1.5">
                    <button
                        v-for="item in paletteQuestionItems"
                        :key="`drawer-question-${item.questionNumber}`"
                        @click="goToQuestionFromPalette(item)"
                        :disabled="!item.canNavigate || reviewEnded"
                        class="w-9 h-9 rounded-full text-[11px] font-bold border transition-all duration-150 disabled:opacity-50 disabled:cursor-not-allowed"
                        :class="paletteItemClass(item)"
                        :aria-label="paletteItemAriaLabel(item)"
                    >
                        {{ item.questionNumber }}
                    </button>
                </div>
                <button
                    v-if="showEndReviewButton"
                    @click="endReview"
                    class="mt-5 w-full inline-flex items-center justify-center rounded-lg px-4 py-2.5 font-semibold transition-all duration-200"
                    :class="'bg-gradient-to-r from-amber-500 to-amber-600 text-white hover:from-amber-600 hover:to-amber-700'"
                >
                    End Review
                </button>
            </div>
        </div>

        <!-- Modern Footer Controls -->
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg z-50 dark:bg-slate-900 dark:border-slate-700">
            <div class="px-6 py-4">
                <div class="max-w-4xl mx-auto flex items-center justify-between gap-4">
                    
                    <!-- Previous Button -->
                    <button
                        v-if="!reviewEnded"
                        @click="prevQuestion"
                        :disabled="!canBacktrack || isFirstQuestion"
                        :class="[
                            'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg',
                            (!canBacktrack || isFirstQuestion)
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
                    <div class="hidden sm:flex items-center space-x-2 text-sm text-gray-600 dark:text-slate-300">
                        <span>{{ currentQuestionNum }} of {{ totalQuestionsCount }}</span>
                        <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                        <span>{{ answeredQuestionsCount }} completed</span>
                    </div>

                    <!-- Submit Answer Button -->
                    <button
                        v-if="shouldShowNextButton"
                        @click="submitAnswer"
                        :disabled="isSubmitDisabled"
                        :class="[
                            'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg',
                            isSubmitDisabled
                                ? 'bg-gray-100 text-gray-400 cursor-not-allowed shadow-none'
                                : 'bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white hover:shadow-xl hover:-translate-y-0.5'
                        ]"
                    >
                        <span>Next</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    <button
                        v-if="shouldShowEndExamButton"
                        @click="endExam"
                        :disabled="isBottomEndExamDisabled"
                        :class="[
                            'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg',
                            isBottomEndExamDisabled
                                ? 'bg-gray-100 text-gray-400 cursor-not-allowed shadow-none'
                                : 'bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white hover:shadow-xl hover:-translate-y-0.5'
                        ]"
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

        <!-- Time Up Modal -->
        <div
            v-if="showTimeUpModal"
            class="fixed inset-0 z-[80] flex items-center justify-center bg-black/60 px-4"
        >
            <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl dark:border-slate-700 dark:bg-slate-900">
                <h3 class="text-xl font-bold text-gray-900 dark:text-slate-100">Exam Ended</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-slate-300">
                    Time is up. Your exam has been submitted automatically.
                </p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row">
                    <button
                        v-if="allowReviewAfterSubmit"
                        @click="goToReview()"
                        class="inline-flex flex-1 items-center justify-center rounded-lg border border-blue-300 bg-blue-50 px-4 py-2.5 text-sm font-semibold text-blue-700 hover:bg-blue-100 dark:border-blue-700 dark:bg-blue-900/30 dark:text-blue-300 dark:hover:bg-blue-900/50"
                    >
                        View Review
                    </button>
                    <button
                        @click="goToReport()"
                        class="inline-flex flex-1 items-center justify-center rounded-lg bg-gradient-to-r from-blue-600 to-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:from-blue-700 hover:to-indigo-700"
                    >
                        View Report
                    </button>
                </div>
            </div>
        </div>

        <div
            v-if="showEndReviewConfirmModal"
            class="fixed inset-0 z-[85] flex items-center justify-center bg-black/60 px-4"
        >
            <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl dark:border-slate-700 dark:bg-slate-900">
                <h3 class="text-xl font-bold text-gray-900 dark:text-slate-100">End Review?</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-slate-300">
                    {{ endReviewWarningMessage }}
                </p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button
                        @click="cancelEndReview"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        Continue Reviewing
                    </button>
                    <button
                        @click="confirmEndReview"
                        class="inline-flex items-center justify-center rounded-lg bg-gradient-to-r from-amber-500 to-amber-600 px-4 py-2.5 text-sm font-semibold text-white hover:from-amber-600 hover:to-amber-700"
                    >
                        End Review
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { showConfirm, showError, showSuccess } from '@/utils/dialogService';
import { Head, Link } from "@inertiajs/vue3";
import Timer from "@/components/QuizTimer.vue";
import Type1 from "@/components/quiz-types/Type1.vue";
import Type2 from "@/components/quiz-types/Type2.vue";
import Type3 from "@/components/quiz-types/Type3.vue";
import Type4 from "@/components/quiz-types/Type4.vue";
import Type5 from "@/components/quiz-types/Type5.vue";
import axios from "axios";
import { useTheme } from "@/composables/useTheme";

export default {
    components: { Head, Link, Timer, Type1, Type2, Type3, Type4, Type5 },
    setup() {
        const { isDark, toggleTheme } = useTheme();
        return { isDarkMode: isDark, toggleTheme };
    },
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
        stateVersion: {
            type: Number,
            default: 0,
        },
        previouslyAnsweredQuestions: {
            type: Array,
            default: () => []
        },
        durationLimit: {
            type: Number,
            default: 3600
        },
        policy: {
            type: Object,
            default: () => ({})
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
            isDesktop: false,
            // Progress tracking
            currentProgress: this.progress,
            currentQuestionNum: this.currentQuestionNumber,
            totalQuestionsCount: this.totalQuestions,
            answeredQuestionsCount: this.answeredCount,
            effectiveInitialElapsed: this.initialTimeElapsed,
            effectiveInitialQuestionElapsed: 0,
            currentStateVersion: this.stateVersion,
            // Navigation
            answeredQuestions: [], // Store all answered questions with complete data for navigation
            currentQuestionIndex: 0, // Track current position in answered questions
            activeQuestionState: null, // Snapshot of current unanswered question when entering review
            isMarkedForReview: false,
            markedQuestionIds: [],
            showTimeUpModal: false,
            timeUpReportRedirect: null,
            showPaletteDrawer: false,
            reviewEnded: false,
            showEndReviewConfirmModal: false,
            endReviewWarningMessage: "",
            reviewReadyGate: false,
            heartbeatIntervalId: null,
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
            return Number(this.currentQuestion?.expected_selection_count || 1) > 1;
        },
        canSubmit() {
            if (this.isMultiChoice) {
                const expected = Number(this.currentQuestion?.expected_selection_count || 1);
                return Array.isArray(this.selectedOptions) && this.selectedOptions.length === expected;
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
        normalizedPolicy() {
            return {
                allow_skip: false,
                allow_backtrack: false,
                allow_review_after_submit: false,
                ...this.policy,
            };
        },
        allowSkip() {
            return this.normalizedPolicy.allow_skip === true;
        },
        canBacktrack() {
            return this.normalizedPolicy.allow_backtrack === true;
        },
        allowReviewAfterSubmit() {
            return this.normalizedPolicy.allow_review_after_submit === true;
        },
        allowMarkForReview() {
            return this.normalizedPolicy.allow_mark_for_review === true;
        },
        allowReviewBeforeSubmit() {
            return this.normalizedPolicy.allow_review_before_submit === true;
        },
        showQuestionNavigator() {
            return this.canBacktrack;
        },
        shouldShowNextButton() {
            if (this.reviewEnded) {
                return false;
            }

            // For review-before-submit exams, keep Next visible on final question.
            if (this.allowReviewBeforeSubmit) {
                if (this.reviewReadyGate) {
                    // In review gate mode, allow Next while reviewing prior questions
                    // so users can update answers and continue through review.
                    return !this.isOnCurrentUnansweredQuestion;
                }
                return this.isOnCurrentUnansweredQuestion || !this.isOnCurrentUnansweredQuestion;
            }

            return (this.isOnCurrentUnansweredQuestion && !this.isLastQuestion) || !this.isOnCurrentUnansweredQuestion;
        },
        shouldShowEndExamButton() {
            if (this.allowReviewBeforeSubmit && this.reviewEnded) {
                return true;
            }

            if (!(this.isOnCurrentUnansweredQuestion && this.isLastQuestion)) {
                return false;
            }

            if (!this.allowReviewBeforeSubmit) {
                return true;
            }

            return this.reviewReadyGate || this.reviewEnded;
        },
        unansweredQuestionCount() {
            return this.paletteQuestionItems.filter((item) => item.isAnswered !== true).length;
        },
        isBottomEndExamDisabled() {
            if (this.allowReviewBeforeSubmit && this.reviewEnded) {
                return false;
            }

            if (!(this.isOnCurrentUnansweredQuestion && this.isLastQuestion)) {
                return true;
            }

            if (this.allowReviewBeforeSubmit) {
                return !this.reviewEnded;
            }

            return !this.canSubmitUnanswered;
        },
        canSubmitUnanswered() {
            return (this.hasValidSelection && this.canSubmit) || this.allowSkip;
        },
        isSubmitDisabled() {
            return !this.canSubmitUnanswered;
        },
        showEndReviewButton() {
            if (!this.allowReviewBeforeSubmit || this.reviewEnded) {
                return false;
            }

            if (this.unansweredQuestionCount === 0) {
                return true;
            }

            return this.isOnCurrentUnansweredQuestion && this.isLastQuestion && this.reviewReadyGate;
        },
        paletteQuestionItems() {
            const items = [];
            const activeState = this.activeQuestionState ?? this.captureCurrentQuestionState();
            const answeredByNumber = new Map();

            this.answeredQuestions.forEach((questionData, index) => {
                if (questionData?.questionNumber) {
                    answeredByNumber.set(questionData.questionNumber, {
                        ...questionData,
                        index,
                    });
                }
            });

            for (let number = 1; number <= this.totalQuestionsCount; number++) {
                const answered = answeredByNumber.get(number);
                if (answered) {
                    items.push({
                        questionNumber: number,
                        index: answered.index,
                        isAnswered: this.hasSelectionValue(answered.selectedOptions),
                        isMarked: Boolean(answered.isFlagged),
                        isCurrent: this.currentQuestionNum === number,
                        source: "answered",
                        canNavigate: this.canBacktrack === true,
                    });
                    continue;
                }

                if (activeState && activeState.questionNumber === number) {
                    items.push({
                        questionNumber: number,
                        index: this.answeredQuestions.length,
                        isAnswered: this.hasSelectionValue(activeState.selectedOptions),
                        isMarked: Boolean(activeState.isFlagged),
                        isCurrent: this.currentQuestionNum === number,
                        source: "current",
                        canNavigate: true,
                    });
                    continue;
                }

                items.push({
                    questionNumber: number,
                    index: -1,
                    isAnswered: false,
                    isMarked: false,
                    isCurrent: false,
                    source: "unseen",
                    canNavigate: false,
                });
            }

            return items;
        },
    },
    methods: {
        hasSelectionValue(value) {
            if (Array.isArray(value)) {
                return value.length > 0;
            }
            if (typeof value === 'string') {
                return value.trim().length > 0;
            }
            if (value && typeof value === 'object') {
                return Object.keys(value).length > 0;
            }
            return false;
        },
        paletteItemClass(item) {
            const activeRing = item.isCurrent ? "ring-2 ring-offset-2 ring-blue-500 dark:ring-blue-400 dark:ring-offset-slate-900" : "";
            if (item.isMarked) {
                return `border-amber-300 bg-amber-50 text-amber-700 hover:bg-amber-100 dark:border-amber-700 dark:bg-amber-900/30 dark:text-amber-300 ${activeRing}`;
            }
            if (item.isAnswered) {
                return `border-emerald-300 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 ${activeRing}`;
            }
            return `border-gray-300 bg-gray-100 text-gray-700 hover:bg-gray-200 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 ${activeRing}`;
        },
        paletteItemAriaLabel(item) {
            const status = item.isMarked ? "flagged" : (item.isAnswered ? "answered" : "unanswered");
            return `Question ${item.questionNumber}, ${status}`;
        },
        goToQuestionFromPalette(item) {
            if (this.reviewEnded) {
                return;
            }
            if (!item.canNavigate) {
                return;
            }
            this.showPaletteDrawer = false;
            if (item.source === "current") {
                this.returnToActiveQuestion();
                return;
            }
            if (item.source === "unseen" || item.index < 0) {
                return;
            }
            this.navigateToAnsweredQuestion(item.index);
        },
        async endReview() {
            this.endReviewWarningMessage = this.unansweredQuestionCount > 0
                ? `You still have ${this.unansweredQuestionCount} unanswered question(s). You will not be able to make further changes after ending review.`
                : "You will not be able to make further changes after ending review.";
            this.showEndReviewConfirmModal = true;
        },
        cancelEndReview() {
            this.showEndReviewConfirmModal = false;
        },
        confirmEndReview() {
            this.showEndReviewConfirmModal = false;
            this.reviewEnded = true;
            this.showPaletteDrawer = false;
            this.reviewReadyGate = true;
        },
        checkScreen() {
            this.isDesktop = window.innerWidth >= 1024;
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
            if (this.reviewEnded) {
                return;
            }
            this.selectedOptions = options;
        },
        resetAnswer() {
            this.answer = this.initialAnswer();
            this.selectedOptions = [];
        },
        timerStorageKey() {
            return `exam_elapsed_${this.product?.id ?? "product"}_${this.assessment?.id ?? "assessment"}`;
        },
        questionTimerStorageKey() {
            return `exam_question_elapsed_${this.product?.id ?? "product"}_${this.assessment?.id ?? "assessment"}_${this.currentQuestion?.id ?? "question"}`;
        },
        hydrateElapsedTime() {
            if (typeof window === "undefined") {
                return;
            }
            const saved = window.localStorage.getItem(this.timerStorageKey());
            const parsed = saved !== null ? Number.parseInt(saved, 10) : 0;
            if (Number.isFinite(parsed) && parsed > this.effectiveInitialElapsed) {
                this.effectiveInitialElapsed = parsed;
            }

            const savedQuestion = window.localStorage.getItem(this.questionTimerStorageKey());
            const parsedQuestion = savedQuestion !== null ? Number.parseInt(savedQuestion, 10) : 0;
            if (Number.isFinite(parsedQuestion) && parsedQuestion >= 0) {
                this.effectiveInitialQuestionElapsed = parsedQuestion;
            }
        },
        persistElapsedTime(totalSeconds, questionSeconds = null) {
            if (typeof window === "undefined") {
                return;
            }
            const value = Number.isFinite(totalSeconds) ? Math.max(0, Math.floor(totalSeconds)) : 0;
            window.localStorage.setItem(this.timerStorageKey(), String(value));
            if (questionSeconds !== null) {
                const questionValue = Number.isFinite(questionSeconds) ? Math.max(0, Math.floor(questionSeconds)) : 0;
                window.localStorage.setItem(this.questionTimerStorageKey(), String(questionValue));
            }
        },
        clearElapsedTime() {
            if (typeof window === "undefined") {
                return;
            }
            window.localStorage.removeItem(this.timerStorageKey());
            window.localStorage.removeItem(this.questionTimerStorageKey());
        },
        clearQuestionElapsedTime() {
            if (typeof window === "undefined") {
                return;
            }
            window.localStorage.removeItem(this.questionTimerStorageKey());
            this.effectiveInitialQuestionElapsed = 0;
        },
        captureCurrentQuestionState() {
            return {
                question: this.currentQuestion,
                response: this.currentResponse,
                selectedOptions: this.cloneSelectedOptions(this.selectedOptions),
                questionNumber: this.currentQuestionNum,
                progress: this.currentProgress,
                isFlagged: this.isMarkedForReview,
            };
        },
        syncMarkedQuestion(questionId, isMarked) {
            if (!questionId) return;
            const marked = this.markedQuestionIds.includes(questionId);
            if (isMarked && !marked) {
                this.markedQuestionIds.push(questionId);
            } else if (!isMarked && marked) {
                this.markedQuestionIds = this.markedQuestionIds.filter((id) => id !== questionId);
            }
        },
        toggleMarkForReview() {
            if (!this.allowMarkForReview || !this.currentQuestion?.id) return;
            this.isMarkedForReview = !this.isMarkedForReview;
            this.syncMarkedQuestion(this.currentQuestion.id, this.isMarkedForReview);

            if (this.isOnCurrentUnansweredQuestion) {
                this.activeQuestionState = {
                    ...this.captureCurrentQuestionState(),
                    isFlagged: this.isMarkedForReview,
                };
                return;
            }

            if (this.currentQuestionIndex >= 0 && this.currentQuestionIndex < this.answeredQuestions.length) {
                this.answeredQuestions[this.currentQuestionIndex] = {
                    ...this.answeredQuestions[this.currentQuestionIndex],
                    isFlagged: this.isMarkedForReview,
                };
            }
        },
        cloneSelectedOptions(options) {
            if (Array.isArray(options)) {
                return [...options];
            }
            if (options && typeof options === "object") {
                return { ...options };
            }
            return options ?? [];
        },
        buildIdempotencyKey(prefix = "exam") {
            const rand = Math.random().toString(36).slice(2, 10);
            return `${prefix}_${Date.now()}_${rand}`;
        },
        loadQuestionState(questionData, index) {
            if (!questionData) {
                return;
            }

            this.currentQuestionIndex = index;
            this.currentQuestion = questionData.question;
            this.currentResponse = questionData.response;
            this.selectedOptions = this.cloneSelectedOptions(questionData.selectedOptions);
            this.answer = {
                ...this.initialAnswer(),
                question_id: questionData.question?.id ?? null,
                response_id: questionData.response?.id ?? null,
                selected_options: this.cloneSelectedOptions(questionData.selectedOptions),
            };
            this.isMarkedForReview = Boolean(questionData.isFlagged);
            this.syncMarkedQuestion(questionData.question?.id, this.isMarkedForReview);

            // Pause timer while reviewing already answered questions.
            if (this.$refs.timer?.pause) {
                this.$refs.timer.pause();
            }

            this.currentQuestionNum = questionData.questionNumber;
            this.currentProgress = questionData.progress;
        },
        returnToActiveQuestion() {
            if (!this.activeQuestionState) {
                return;
            }

            this.currentQuestionIndex = this.answeredQuestions.length;
            this.currentQuestion = this.activeQuestionState.question;
            this.currentResponse = this.activeQuestionState.response;
            this.selectedOptions = this.cloneSelectedOptions(this.activeQuestionState.selectedOptions);
            this.answer = {
                ...this.initialAnswer(),
                question_id: this.activeQuestionState.question?.id ?? null,
                response_id: this.activeQuestionState.response?.id ?? null,
                selected_options: this.cloneSelectedOptions(this.activeQuestionState.selectedOptions),
            };
            this.currentQuestionNum = this.activeQuestionState.questionNumber;
            this.currentProgress = this.activeQuestionState.progress;
            this.isMarkedForReview = Boolean(this.activeQuestionState.isFlagged);
            this.syncMarkedQuestion(this.activeQuestionState.question?.id, this.isMarkedForReview);

            if (this.$refs.timer?.resume) {
                this.$refs.timer.resume();
            }
        },
        goToNextAfterReviewSubmit() {
            const nextIndex = this.currentQuestionIndex + 1;
            if (nextIndex < this.answeredQuestions.length) {
                const nextQuestionData = this.answeredQuestions[nextIndex];
                this.loadQuestionState(nextQuestionData, nextIndex);
                return;
            }

            this.returnToActiveQuestion();
        },
        async submitAnswer() {
            if (!this.isOnCurrentUnansweredQuestion) {
                await this.resubmitReviewedAnswer();
                return;
            }

            // Prepare answer
            const duration = this.$refs.timer?.questionTimer || 0;
            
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
                        state_version: this.currentStateVersion,
                        idempotency_key: this.buildIdempotencyKey("submit"),
                    }
                );
                
                if (response.data.completed) {
                    this.clearElapsedTime();
                    this.$inertia.visit(response.data.redirect);
                } else if (response.data.duplicate) {
                    this.currentStateVersion = response.data.state_version ?? this.currentStateVersion;
                } else if (response.data.review_ready) {
                    const currentQuestionData = {
                        question: this.currentQuestion,
                        response: this.currentResponse,
                        selectedOptions: this.selectedOptions,
                        duration: duration,
                        isFlagged: this.isMarkedForReview,
                    };

                    this.addToAnsweredQuestions(currentQuestionData);
                    this.reviewReadyGate = true;
                    this.currentProgress = response.data.progress ?? 100;
                    this.currentQuestionNum = response.data.currentQuestionNumber ?? this.totalQuestionsCount;
                    this.totalQuestionsCount = response.data.totalQuestions ?? this.totalQuestionsCount;
                    this.answeredQuestionsCount = response.data.answeredCount ?? this.answeredQuestions.length;
                    this.currentStateVersion = response.data.state_version ?? this.currentStateVersion;
                } else {
                    // Store current question data for navigation history
                    const currentQuestionData = {
                        question: this.currentQuestion,
                        response: this.currentResponse,
                        selectedOptions: this.selectedOptions,
                        duration: duration,
                        isFlagged: this.isMarkedForReview,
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
                        this.currentStateVersion = response.data.state_version ?? this.currentStateVersion;
                        this.reviewEnded = false;
                        this.reviewReadyGate = false;
                        
                        // Reset selection state for next question
                        this.selectedOptions = [];
                        this.answer = this.initialAnswer();
                        this.isMarkedForReview = this.markedQuestionIds.includes(this.currentQuestion?.id);
                        this.clearQuestionElapsedTime();
                        
                        // Reset question timer for the new question
                        if (this.$refs.timer?.resetQuestionTimer) {
                            this.$refs.timer.resetQuestionTimer();
                        }
                        
                    } else {
                        showError('Error', 'Failed to load the next question.');
                    }
                }
            } catch (error) {
                if (error?.response?.status === 409 && Number.isInteger(error?.response?.data?.state_version)) {
                    this.currentStateVersion = error.response.data.state_version;
                }
                // Resume timer since submission failed
                if (this.$refs.timer?.resume) {
                    this.$refs.timer.resume();
                }
                
                const message = error?.response?.data?.message || 'Failed to submit your answer. Please try again.';
                showError('Error', message);
            }
        },
        async resubmitReviewedAnswer() {
            try {
                const response = await axios.post(
                    this.route("exam.submitAnswer", [
                        this.product.slug,
                        this.assessment.id,
                    ]),
                    {
                        response_id: this.currentResponse.id,
                        review_index: this.currentQuestionIndex,
                        question_id: this.currentQuestion.id,
                        selected_options: this.selectedOptions,
                        duration: 0,
                        state_version: this.currentStateVersion,
                        idempotency_key: this.buildIdempotencyKey("review"),
                    }
                );
                this.currentStateVersion = response.data.state_version ?? this.currentStateVersion;

                if (this.currentQuestionIndex >= 0 && this.currentQuestionIndex < this.answeredQuestions.length) {
                    this.answeredQuestions[this.currentQuestionIndex] = {
                        ...this.answeredQuestions[this.currentQuestionIndex],
                        selectedOptions: this.cloneSelectedOptions(this.selectedOptions),
                        isFlagged: this.isMarkedForReview,
                    };
                }

                showSuccess('Updated', 'Answer updated successfully.');
                this.goToNextAfterReviewSubmit();
            } catch (error) {
                if (error?.response?.status === 409 && Number.isInteger(error?.response?.data?.state_version)) {
                    this.currentStateVersion = error.response.data.state_version;
                }
                const message = error?.response?.data?.message || 'Failed to update your answer. Please try again.';
                showError('Error', message);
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
                    "Continue Exam"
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
                        total_time: this.$refs.timer?.totalTimer || 0,
                        state_version: this.currentStateVersion,
                        idempotency_key: this.buildIdempotencyKey("pause"),
                    }
                );
                
                if (response.data.status === 'paused') {
                    this.$inertia.visit(
                        this.route("learn.exams.index", {
                            product: this.product.slug,
                        })
                    );
                }
            } catch (error) {
                if (error?.response?.status === 409 && Number.isInteger(error?.response?.data?.state_version)) {
                    this.currentStateVersion = error.response.data.state_version;
                }
                showError('Error', 'Failed to pause the exam. Please try again.');
            }
        },
        autoPauseDueToInactivity() {
            // Pause timer immediately
            this.$refs.timer.pause();

            // Note: This auto-pause with countdown requires custom implementation
            // For now, using a simple confirm dialog
            showConfirm(
                "Paused due to Inactivity",
                `You were inactive for too long. The exam will be paused.`,
                "Pause Exam Now",
                "Continue"
            ).then((result) => {
                if (result.isConfirmed) {
                    this.pauseExam(true);
                    return;
                }
                if (this.$refs.timer?.resume) {
                    this.$refs.timer.resume();
                }
            });
        },
        autoPauseExam() {
            this.prepareAnswer();
            this.saveAnswer();
            this.finalSubmit(); // Will redirect to results page
        },
        handleQuestionTick(seconds, totalSeconds) {
            this.persistElapsedTime(totalSeconds, seconds);
            // Trigger inactivity warning after 5 minutes (300 seconds) of inactivity on current question
            if (seconds === 300 && !this.autoPauseWarningShown) {
                this.autoPauseWarningShown = true;
                this.autoPauseDueToInactivity();
            }
        },
        async sendHeartbeat() {
            if (!this.product?.slug || !this.assessment?.id) {
                return;
            }
            const elapsed = Number(this.$refs.timer?.totalTimer || this.effectiveInitialElapsed || 0);
            try {
                await axios.post(
                    this.route("exam.heartbeat", [this.product.slug, this.assessment.id]),
                    { elapsed }
                );
            } catch (_error) {
                // Heartbeat failures should not interrupt the exam flow.
            }
        },
        startHeartbeat() {
            if (this.heartbeatIntervalId) {
                return;
            }
            this.heartbeatIntervalId = window.setInterval(() => {
                this.sendHeartbeat();
            }, 30000);
        },
        stopHeartbeat() {
            if (!this.heartbeatIntervalId) {
                return;
            }
            window.clearInterval(this.heartbeatIntervalId);
            this.heartbeatIntervalId = null;
        },
        async submitAndFinish(options = {}) {
            const { redirectOnComplete = true } = options;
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
                            state_version: this.currentStateVersion,
                            idempotency_key: this.buildIdempotencyKey("submit-finish"),
                        }
                    );
                    this.currentStateVersion = submitResponse.data.state_version ?? this.currentStateVersion;
                    
                    // If the last answer submission completes the exam, redirect immediately
                    if (submitResponse.data.completed) {
                        this.clearElapsedTime();
                        if (redirectOnComplete) {
                            this.$inertia.visit(submitResponse.data.redirect);
                        }
                        return submitResponse.data.redirect;
                    }
                }

                // Then call the endExam endpoint to mark assessment as completed
                const response = await axios.post(
                    this.route("exam.end", [
                        this.product.slug,
                        this.assessment.id,
                    ]),
                    {
                        total_time: this.$refs.timer?.totalTimer || 0,
                        state_version: this.currentStateVersion,
                        idempotency_key: this.buildIdempotencyKey("end"),
                    }
                );

                if (response.data.completed) {
                    this.clearElapsedTime();
                    if (redirectOnComplete) {
                        this.$inertia.visit(response.data.redirect);
                    }
                    return response.data.redirect;
                }
            } catch (error) {
                if (error?.response?.status === 409 && Number.isInteger(error?.response?.data?.state_version)) {
                    this.currentStateVersion = error.response.data.state_version;
                }
                showError('Error', 'Failed to end the exam. Please try again.');
                // Resume timer if there was an error
                if (this.$refs.timer?.resume) {
                    this.$refs.timer.resume();
                }
            }
            return null;
        },
        async handleTimeUp() {
            const redirect = await this.submitAndFinish({ redirectOnComplete: false });
            this.timeUpReportRedirect = redirect || this.route("learn.exams.results", [
                this.product.slug,
                this.assessment.id,
            ]);
            this.showTimeUpModal = true;
        },
        goToReport() {
            const target = this.timeUpReportRedirect || this.route("learn.exams.results", [
                this.product.slug,
                this.assessment.id,
            ]);
            this.showTimeUpModal = false;
            this.$inertia.visit(target);
        },
        goToReview() {
            const target = this.route("learn.exams.review", [
                this.product.slug,
                this.assessment.id,
            ]);
            this.showTimeUpModal = false;
            this.$inertia.visit(target);
        },
        navigateToAnsweredQuestion(index) {
            // Navigate to a specific answered question for review
            if (index >= 0 && index < this.answeredQuestions.length) {
                const answeredQuestionData = this.answeredQuestions[index];
                this.loadQuestionState(answeredQuestionData, index);
            }
        },
        prevQuestion() {
            if (!this.canBacktrack) {
                return;
            }
            // Navigate to previous answered question if available
            if (this.currentQuestionIndex > 0) {
                // Save active unanswered state before entering review mode.
                if (this.isOnCurrentUnansweredQuestion) {
                    this.activeQuestionState = this.captureCurrentQuestionState();
                }

                const newIndex = this.currentQuestionIndex - 1;
                const prevQuestionData = this.answeredQuestions[newIndex];
                this.loadQuestionState(prevQuestionData, newIndex);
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
                selectedOptions: this.cloneSelectedOptions(questionData.selectedOptions),
                duration: questionData.duration || 0,
                isFlagged: Boolean(questionData.isFlagged),
                
                // Display data
                questionNumber: this.currentQuestionNum,
                progress: this.currentProgress,
                
                // Metadata
                timestamp: new Date().toISOString(),
                isAnswered: true
            };
            
            this.answeredQuestions.push(answeredQuestion);
            // Keep pointer on the active unanswered question after auto-advance.
            // Without this, UI can incorrectly switch to review mode and show "End Exam" too early.
            this.currentQuestionIndex = this.answeredQuestions.length;
        },
    },
    created() {
        this.checkScreen();
        window.addEventListener("resize", this.checkScreen);
        this.hydrateElapsedTime();
        this.activeQuestionState = this.captureCurrentQuestionState();
        
        // Initialize answeredQuestions with previously answered questions when resuming
        if (this.previouslyAnsweredQuestions && this.previouslyAnsweredQuestions.length > 0) {
            this.answeredQuestions = this.previouslyAnsweredQuestions.map((item) => ({
                ...item,
                selectedOptions: this.cloneSelectedOptions(item.selectedOptions),
                isFlagged: Boolean(item.isFlagged),
            }));
            this.markedQuestionIds = this.answeredQuestions
                .filter((item) => item.isFlagged && item.question?.id)
                .map((item) => item.question.id);
            // After refresh/resume, user is on the active unanswered question.
            // Keep index aligned so Previous is enabled when history exists.
            this.currentQuestionIndex = this.answeredQuestions.length;
        }
        this.isMarkedForReview = this.markedQuestionIds.includes(this.currentQuestion?.id);
        this.reviewReadyGate = this.allowReviewBeforeSubmit
            && this.totalQuestionsCount > 0
            && this.answeredQuestions.length >= this.totalQuestionsCount;
        this.startHeartbeat();
    },
    beforeUnmount() {
        this.stopHeartbeat();
        this.persistElapsedTime(
            this.$refs.timer?.totalTimer || this.effectiveInitialElapsed || 0,
            this.$refs.timer?.questionTimer ?? this.effectiveInitialQuestionElapsed ?? 0
        );
        window.removeEventListener("resize", this.checkScreen);
    },
};
</script>

<style scoped>
/* Custom styles if needed */
</style>
