<template>
    <div
        :class="[
            'w-full font-medium transition-all duration-300',
            // Small screens: original card styling
            'rounded-2xl shadow-xl backdrop-blur-md',
            // Large screens: match Question Details styling
            'xl:rounded-2xl xl:border xl:border-gray-200/30 xl:bg-white/90 xl:p-6 xl:pt-0 xl:shadow-xl xl:backdrop-blur-xl xl:dark:border-gray-700/30 xl:dark:bg-gray-800/90',
            // Colors for small screens
            isThemeDark ? 'bg-slate-800' : 'bg-white',
        ]"
    >
        <div :class="['rounded-2xl border xl:border-0', isThemeDark ? 'border-slate-700' : 'border-gray-200']">
            <div class="xl:p-0">
                <h4 class="mb-10 text-lg font-bold xl:px-0" :class="isThemeDark ? 'text-white' : 'text-gray-800'">
                    <div v-html="renderedQuestion"></div>
                </h4>
                <div class="question-options grid grid-cols-1 gap-4 sm:grid-cols-2 xl:px-0">
                    <div class="mb-8">
                        <h3 class="text-md mb-2 font-semibold" :class="isThemeDark ? 'text-white' : 'text-gray-800'">ITEMS</h3>
                        <div
                            v-for="(option, index) in question.options"
                            :key="index"
                            :class="[
                                'my-2 flex h-[82px] cursor-default items-center rounded-xl border p-4 text-lg shadow-xs transition-all duration-200 sm:h-[82px]',
                                isThemeDark ? 'border-slate-600 bg-slate-700/40 text-white' : 'border-gray-200 bg-gray-200 text-gray-900',
                            ]"
                        >
                            {{ option }}
                        </div>
                    </div>
                    <div class="mb-8">
                        <h3 class="text-md mb-2 font-semibold" :class="isThemeDark ? 'text-white' : 'text-gray-800'">YOUR ANSWERS</h3>
                        <div
                            v-for="(option, index) in getUserAnswers()"
                            :key="index"
                            class="option my-2 flex h-[82px] items-center rounded-xl p-4 text-lg shadow-xs transition-all duration-200 sm:h-[82px]"
                            :class="getAnswerItemClasses(index)"
                        >
                            <span
                                class="flex-1"
                                :class="
                                    isUserAnswerCorrect(option)
                                        ? isThemeDark
                                            ? 'text-green-300'
                                            : 'text-green-700'
                                        : isThemeDark
                                          ? 'text-red-300'
                                          : 'text-red-700'
                                "
                                >{{ option }}</span
                            >
                            <span class="ml-auto">
                                <span
                                    v-if="isUserAnswerCorrect(option)"
                                    class="text-xl font-bold"
                                    :class="isThemeDark ? 'text-green-400' : 'text-green-600'"
                                    >✓</span
                                >
                                <span v-else class="text-xl font-bold" :class="isThemeDark ? 'text-red-400' : 'text-red-600'">✗</span>
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- Answer Review Section -->
        <div
            :class="[
                'border-t',
                answer.is_correct
                    ? this.isThemeDark
                        ? 'border-green-500/30 bg-green-500/5'
                        : 'border-green-300 bg-green-100'
                    : this.isThemeDark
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

                <!-- Result Message -->
                <div class="mb-6"></div>

                <!-- Correct Answer -->
                <div class="lg:mx-auto lg:max-w-[50%]">
                    <h4 class="mb-3 text-lg font-semibold" :class="isThemeDark ? 'text-white' : 'text-gray-900'">Correct Answer:</h4>
                    <div class="space-y-3">
                        <div
                            v-for="(option, index) in question.correct_options"
                            :key="index"
                            :class="[
                                'rounded-xl p-4 transition-all',
                                isThemeDark ? 'border border-green-500/50 bg-green-500/20' : 'border border-green-500 bg-green-50',
                            ]"
                        >
                            <div class="flex items-center">
                                <span class="text-lg font-medium" :class="isThemeDark ? 'text-white' : 'text-gray-900'">
                                    {{ option }}
                                </span>
                                <svg
                                    class="ml-2 inline-block h-5 w-5"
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
        isThemeDark() {
            return this.isDark === true;
        },
    },
    methods: {
        getUserAnswers() {
            // Get user's selected answers
            if (this.answer && this.answer.selected_options) {
                return Array.isArray(this.answer.selected_options) ? this.answer.selected_options : [];
            }
            return [];
        },
        isCorrectOption(index) {
            // For Type 3 (Drag & Drop Fill-in-blanks), check if the user's answer
            // exists in the correct options array (order doesn't matter for individual items)
            const userAnswers = this.getUserAnswers();
            const userAnswer = userAnswers[index];

            if (!userAnswer || !this.question?.correct_options) {
                return false;
            }

            // Check if this specific answer is in the correct options
            return this.question.correct_options.includes(userAnswer);
        },
        isUserAnswerCorrect(userAnswer) {
            if (!userAnswer || !this.question?.correct_options) {
                return false;
            }
            return this.question.correct_options.includes(userAnswer);
        },
        getAnswerItemClasses(index) {
            const userAnswers = this.getUserAnswers();
            const userAnswer = userAnswers[index];

            if (this.isUserAnswerCorrect(userAnswer)) {
                return this.isThemeDark ? 'border bg-green-500/10 border-green-500/50' : 'border bg-green-100 border-green-500';
            } else {
                return this.isThemeDark ? 'border bg-red-500/10 border-red-500/50' : 'border bg-red-100 border-red-500';
            }
        },
        getAnswerItemStyle() {
            // Return empty string - we'll use classes instead
            return '';
        },
    },
};
</script>
