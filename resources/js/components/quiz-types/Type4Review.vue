<template>
    <div
        :class="[
            'w-full overflow-hidden transition-all duration-300',
            // Small screens: original card styling
            'rounded-2xl border shadow-xl backdrop-blur-md',
            // Large screens: match Question Details styling
            'xl:rounded-2xl xl:border xl:border-gray-200/30 xl:bg-white/90 xl:shadow-xl xl:backdrop-blur-xl xl:dark:border-gray-700/30 xl:dark:bg-gray-800/90',
            // Colors for small screens
            isThemeDark ? 'border-gray-500 bg-gray-700' : 'border-gray-200 bg-white',
        ]"
    >
        <!-- Question Section -->
        <div class="xl:p-0">
            <div class="mb-8 text-lg font-medium" :class="isThemeDark ? 'text-white' : 'text-gray-800'" v-html="renderedQuestion"></div>

            <!-- Your Answer Order -->
            <div class="space-y-4 lg:mx-auto lg:max-w-[50%]">
                <h3 class="mb-4 text-lg font-semibold" :class="isThemeDark ? 'text-white' : 'text-gray-800'">YOUR ANSWERS</h3>
                <div class="space-y-3">
                    <div
                        v-for="(option, i) in getUserAnswers()"
                        :key="i"
                        class="relative rounded-xl transition-all duration-200"
                        :class="getAnswerItemClasses(i)"
                    >
                        <div class="flex items-center p-4">
                            <!-- Number -->
                            <div class="mr-4">
                                <div
                                    :class="[
                                        'flex h-8 w-8 items-center justify-center rounded-full text-sm font-bold',
                                        isCorrectOption(i)
                                            ? isThemeDark
                                                ? 'bg-green-500/20 text-green-400'
                                                : 'bg-green-500/20 text-green-600'
                                            : isThemeDark
                                              ? 'bg-red-500/20 text-red-400'
                                              : 'bg-red-500/20 text-red-600',
                                    ]"
                                >
                                    {{ i + 1 }}
                                </div>
                            </div>

                            <!-- Option Content -->
                            <span
                                class="flex-1 text-lg font-medium"
                                :class="
                                    isCorrectOption(i)
                                        ? isThemeDark
                                            ? 'text-green-300'
                                            : 'text-green-700'
                                        : isThemeDark
                                          ? 'text-red-300'
                                          : 'text-red-700'
                                "
                            >
                                {{ option }}
                            </span>

                            <!-- Result Indicator -->
                            <div class="ml-4">
                                <div
                                    v-if="isCorrectOption(i)"
                                    :class="[
                                        'flex h-8 w-8 items-center justify-center rounded-full',
                                        isThemeDark ? 'bg-green-500/20 text-green-400' : 'bg-green-500/20 text-green-600',
                                    ]"
                                >
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <div
                                    v-else
                                    :class="[
                                        'flex h-8 w-8 items-center justify-center rounded-full',
                                        isThemeDark ? 'bg-red-500/20 text-red-400' : 'bg-red-500/20 text-red-600',
                                    ]"
                                >
                                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Answer Explanations Section -->
        <div
            :class="[
                'border-t',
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

                <!-- Result Message -->

                <!-- Correct Order -->
                <div class="lg:mx-auto lg:max-w-[50%]">
                    <h4 class="mb-3 text-lg font-semibold" :class="isThemeDark ? 'text-white' : 'text-gray-900'">Correct Order:</h4>
                    <div class="space-y-3">
                        <div
                            v-for="(option, index) in question.correct_options"
                            :key="index"
                            :class="[
                                'rounded-xl p-4 transition-all',
                                isThemeDark ? 'border border-green-500/50 bg-green-500/20' : 'border border-green-500 bg-green-50',
                            ]"
                        >
                            <div class="flex">
                                <span class="mr-3 text-lg font-bold" :class="isThemeDark ? 'text-white' : 'text-black'"> {{ index + 1 }}. </span>
                                <div class="flex-1">
                                    <div class="mb-2 text-lg font-medium" :class="isThemeDark ? 'text-white' : 'text-gray-900'">
                                        {{ option }}
                                    </div>
                                    <div
                                        v-if="shouldShowExplanations && question.justifications && question.justifications[index]"
                                        class="text-lg"
                                        :class="isThemeDark ? 'text-green-200' : 'text-green-800'"
                                        v-html="question.justifications[index]"
                                    ></div>
                                </div>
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
        showExplanations: {
            type: Boolean,
            default: false,
        },
    },
    data() {
        return {
            windowWidth: typeof window !== 'undefined' ? window.innerWidth : 1024,
        };
    },
    computed: {
        renderedQuestion() {
            return renderMarkdown(this.question?.content, this.isThemeDark);
        },
        isThemeDark(): boolean {
            return this.isDark === true;
        },
        hasAnyExplanations() {
            return this.question?.justifications && this.question.justifications.some((j) => j);
        },
        shouldShowExplanations() {
            // Desktop: always show if explanations exist
            // Mobile: show only if parent component says to show them
            if (this.windowWidth >= 1024) {
                return this.hasAnyExplanations;
            } else {
                return this.showExplanations && this.hasAnyExplanations;
            }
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
        isCorrectOption(index: number) {
            // Check if the user's answer at this index matches the correct answer
            const userAnswers = this.getUserAnswers();
            return userAnswers[index] === this.question?.correct_options?.[index];
        },
        getAnswerItemClasses(index: number) {
            const isDarkMode = this.isThemeDark;
            const isCorrect = this.isCorrectOption(index);

            if (isDarkMode) {
                return isCorrect ? 'border bg-green-500/10 border-green-500/50' : 'border bg-red-500/10 border-red-500/50';
            } else {
                return isCorrect ? 'border bg-green-50 border-green-500' : 'border bg-red-50 border-red-500';
            }
        },
        updateWindowWidth() {
            this.windowWidth = window.innerWidth;
        },
    },
    mounted() {
        if (typeof window !== 'undefined') {
            window.addEventListener('resize', this.updateWindowWidth);
        }
    },
    beforeUnmount() {
        if (typeof window !== 'undefined') {
            window.removeEventListener('resize', this.updateWindowWidth);
        }
    },
};
</script>
