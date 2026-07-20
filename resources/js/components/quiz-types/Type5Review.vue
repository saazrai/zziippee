<template>
    <!-- Question Panel -->
    <div
        :class="[
            'w-full transition-all duration-300',
            // Small screens: original card styling
            'rounded-2xl border shadow-xl backdrop-blur-md',
            // Large screens: match Question Details styling
            'xl:rounded-2xl xl:border xl:border-gray-200/30 xl:bg-white/90 xl:shadow-xl xl:backdrop-blur-xl xl:dark:border-gray-700/30 xl:dark:bg-gray-800/90',
            // Colors for small screens
            isThemeDark ? 'border-slate-700 bg-slate-800 dark:border-slate-800 dark:bg-slate-900' : 'border-gray-200 bg-white',
        ]"
    >
        <div class="xl:p-0">
            <h4 class="mb-8 text-lg font-bold" :class="isThemeDark ? 'text-white dark:text-white' : 'text-gray-800'">
                <div v-html="renderedQuestion"></div>
            </h4>

            <!-- Your Matches -->
            <div class="mb-8">
                <h3 class="mb-4 text-lg font-semibold" :class="isThemeDark ? 'text-white' : 'text-gray-800'">Your Matches</h3>
                <div class="space-y-3">
                    <div
                        v-for="(element, index) in displayItems"
                        :key="index"
                        :class="[
                            'flex flex-col items-stretch gap-3 rounded-xl p-4 sm:flex-row',
                            isCorrectOption(index)
                                ? isThemeDark
                                    ? 'border border-green-500/50 bg-green-500/10'
                                    : 'border border-green-500 bg-green-50'
                                : isThemeDark
                                  ? 'border border-red-500/50 bg-red-500/10'
                                  : 'border border-red-500 bg-red-50',
                        ]"
                    >
                        <!-- Item -->
                        <div
                            :class="[
                                'flex-1 rounded-lg p-3 text-lg font-medium sm:w-1/3 sm:flex-none',
                                isThemeDark ? 'bg-gray-700 text-white' : 'bg-white text-gray-900',
                            ]"
                        >
                            {{ element }}
                        </div>

                        <!-- Arrow -->
                        <div class="hidden items-center px-2 sm:flex">
                            <svg
                                xmlns="http://www.w3.org/2000/svg"
                                :class="[
                                    'h-6 w-6',
                                    isCorrectOption(index)
                                        ? isThemeDark
                                            ? 'text-green-400'
                                            : 'text-green-600'
                                        : isThemeDark
                                          ? 'text-red-400'
                                          : 'text-red-600',
                                ]"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke="currentColor"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </div>

                        <!-- User's Answer -->
                        <div :class="['flex flex-1 items-center justify-between rounded-lg p-3 text-lg', isThemeDark ? 'bg-gray-700' : 'bg-white']">
                            <span
                                :class="
                                    isCorrectOption(index)
                                        ? isThemeDark
                                            ? 'text-green-300'
                                            : 'text-green-700'
                                        : isThemeDark
                                          ? 'text-red-300'
                                          : 'text-red-700'
                                "
                            >
                                {{ getUserAnswers()[index] || '(No answer)' }}
                            </span>
                            <span>
                                <svg
                                    v-if="isCorrectOption(index)"
                                    class="h-5 w-5"
                                    :class="isThemeDark ? 'text-green-400' : 'text-green-600'"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                </svg>
                                <svg
                                    v-else
                                    class="h-5 w-5"
                                    :class="isThemeDark ? 'text-red-400' : 'text-red-600'"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Answer Review Section -->
        <div
            :class="[
                '-mx-px -mb-px rounded-b-2xl border-t',
                answer.is_correct
                    ? isThemeDark
                        ? 'border-green-500/30 bg-green-500/5'
                        : 'border-green-300 bg-green-100'
                    : isThemeDark
                      ? 'border-red-500/30 bg-red-500/5'
                      : 'border-red-300 bg-red-100',
            ]"
        >
            <div class="p-8">
                <!-- Section Header -->
                <div class="mb-6 flex items-center">
                    <div
                        :class="[
                            'mr-3 flex h-10 w-10 items-center justify-center rounded-xl',
                            answer.is_correct
                                ? isThemeDark
                                    ? 'bg-green-500/20'
                                    : 'bg-green-500/20'
                                : isThemeDark
                                  ? 'bg-red-500/20'
                                  : 'bg-red-500/20',
                        ]"
                    >
                        <svg v-if="answer.is_correct" class="h-6 w-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <svg v-else class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                            />
                        </svg>
                    </div>
                    <h3 class="text-xl font-bold" :class="isThemeDark ? 'text-white' : 'text-gray-900'">Answer Review</h3>
                </div>

                <!-- Correct Matches -->
                <div>
                    <h4 class="mb-3 text-lg font-semibold" :class="isThemeDark ? 'text-white' : 'text-gray-900'">Correct Matches:</h4>
                    <div class="space-y-3">
                        <div
                            v-for="(item, index) in displayItems"
                            :key="index"
                            :class="[
                                'flex flex-col items-stretch gap-3 rounded-xl p-4 sm:flex-row',
                                isThemeDark ? 'border border-green-500/50 bg-green-500/20' : 'border border-green-500 bg-green-50',
                            ]"
                        >
                            <!-- Item -->
                            <div
                                :class="[
                                    'flex-1 rounded-lg p-3 text-lg font-medium sm:w-1/3 sm:flex-none',
                                    isThemeDark ? 'bg-gray-700 text-white' : 'bg-white text-gray-900',
                                ]"
                            >
                                {{ item }}
                            </div>

                            <!-- Arrow -->
                            <div class="hidden items-center px-2 sm:flex">
                                <svg
                                    xmlns="http://www.w3.org/2000/svg"
                                    class="h-6 w-6 text-green-500"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </div>

                            <!-- Correct Definition -->
                            <div
                                :class="[
                                    'flex flex-1 items-center justify-between rounded-lg p-3 text-lg',
                                    isThemeDark ? 'bg-gray-700 text-green-300' : 'bg-white text-green-700',
                                ]"
                            >
                                <span class="font-medium">{{ getCorrectAnswer(item) }}</span>
                                <svg
                                    class="ml-2 h-5 w-5 shrink-0"
                                    :class="isThemeDark ? 'text-green-400' : 'text-green-600'"
                                    fill="none"
                                    viewBox="0 0 24 24"
                                    stroke="currentColor"
                                >
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script lang="ts">
import { renderMarkdown } from '@/utils/markdown';

export default {
    props: {
        question: {
            type: Object,
            required: true,
        },
        answer: {
            type: Object,
            default: () => ({}),
        },
        isDark: {
            type: Boolean,
            default: null,
        },
    },
    computed: {
        renderedQuestion() {
            return renderMarkdown(this.question?.content, this.isThemeDark);
        },
        isThemeDark(): boolean {
            return this.isDark === true;
        },
    },
    data() {
        return {
            displayItems: [] as any[], // Keep items in original order for review
            userAnswers: [] as any[],
        };
    },
    mounted() {
        this.$nextTick(function () {
            this.setupItems();
        });
    },

    methods: {
        setupItems() {
            if (this.question.options && this.question.options.items) {
                // Keep items (left side) in original order for review
                this.displayItems = [...this.question.options.items];
            }
        },
        getUserAnswers(): any[] {
            // Get user's selected answers from either user_answer or selected_options (for review mode)
            if (this.answer) {
                const userAnswer = this.answer.user_answer || this.answer.selected_options;
                if (userAnswer && Array.isArray(userAnswer)) {
                    return userAnswer;
                }
            }
            return [];
        },
        isCorrectOption(index: number) {
            // For Type 5 (Drag & Drop Match), check if the user matched the correct definition to the item
            const userAnswers = this.getUserAnswers();
            const item = this.displayItems[index];
            const userAnswer = userAnswers[index];

            // If correct_options is an object (mapping items to definitions)
            if (
                this.question?.correct_options &&
                typeof this.question.correct_options === 'object' &&
                !Array.isArray(this.question.correct_options)
            ) {
                return userAnswer === this.question.correct_options[item];
            }

            // If correct_options is an array (ordered list)
            return userAnswers[index] === this.question?.correct_options?.[index];
        },
        getAnswerItemClasses(index: number) {
            const isDarkMode = this.isThemeDark;
            const isCorrect = this.isCorrectOption(index);

            if (isDarkMode) {
                return isCorrect ? 'bg-green-500/10 border border-green-500/50' : 'bg-red-500/10 border border-red-500/50';
            } else {
                return isCorrect ? 'bg-green-100 border border-green-500' : 'bg-red-100 border border-red-500';
            }
        },
        getCorrectAnswer(item: any) {
            // Check if correct_options is an object with item as key (primary case)
            if (
                this.question?.correct_options &&
                typeof this.question.correct_options === 'object' &&
                !Array.isArray(this.question.correct_options)
            ) {
                return this.question.correct_options[item] || '';
            }

            // Fallback: For Type 5, correct_options might be ordered array to match displayItems
            const itemIndex = this.displayItems.indexOf(item);
            if (itemIndex !== -1 && this.question?.correct_options?.[itemIndex]) {
                return this.question.correct_options[itemIndex];
            }

            return '';
        },
    },
    watch: {
        question() {
            this.setupItems();
        },
    },
};
</script>
