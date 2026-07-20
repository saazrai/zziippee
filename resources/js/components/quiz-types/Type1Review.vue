<template>
    <div
        :class="[
            'w-full overflow-hidden transition-all duration-300',
            // Small screens: original card styling
            'rounded-3xl border-0 backdrop-blur-md',
            // Large screens: match Question Details styling
            'xl:rounded-2xl xl:border xl:border-gray-200 xl:bg-white xl:shadow-sm xl:dark:border-gray-700 xl:dark:bg-gray-800',
            // Colors for small screens
            isThemeDark ? 'bg-gray-800' : 'bg-white',
        ]"
    >
        <!-- Question Section -->
        <div class="p-3 lg:p-6">
            <div
                class="mb-4 text-base leading-tight font-medium lg:text-lg lg:leading-normal"
                :class="isThemeDark ? 'text-white' : 'text-gray-800'"
                v-html="renderedQuestion"
            ></div>

            <!-- Options with Contextual Justifications -->
            <div class="space-y-3">
                <div
                    v-for="(option, i) in options"
                    :key="i"
                    :class="['relative rounded-lg transition-all duration-200', getOptionContainerClasses(option, i)]"
                >
                    <!-- Option Header -->
                    <div class="flex items-center justify-between p-3">
                        <!-- Option Content -->
                        <div class="mr-3 flex flex-1 items-start space-x-3">
                            <!-- Option Label -->
                            <span
                                :class="[
                                    'hidden h-8 w-8 flex-shrink-0 items-center justify-center rounded-full text-sm font-bold transition-colors lg:inline-flex',
                                    isCorrectOption(i)
                                        ? 'bg-green-500 text-white'
                                        : isSelectedOptionInReview(option) && isIncorrectOption(option)
                                          ? 'bg-red-500 text-white'
                                          : isThemeDark
                                            ? 'bg-gray-500 text-gray-300'
                                            : 'bg-gray-100 text-gray-600',
                                ]"
                                >{{ bullets[i] }}</span
                            >
                            <span
                                class="flex-1 text-base leading-relaxed lg:text-lg"
                                :class="getOptionTextClasses(option, i)"
                                v-html="renderMarkdown(option)"
                            >
                            </span>
                        </div>

                        <!-- Status Indicator -->
                        <div class="flex flex-shrink-0 items-center space-x-2">
                            <!-- Status Indicator -->
                            <div v-if="isCorrectOption(i)" class="flex h-6 w-6 items-center justify-center rounded-full bg-green-500">
                                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div v-else-if="isIncorrectOption(option)" class="flex h-6 w-6 items-center justify-center rounded-full bg-red-500">
                                <svg class="h-4 w-4 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>
                        </div>
                    </div>

                    <!-- Contextual Justification -->
                    <div v-if="shouldShowJustification(i)" class="px-3 pt-2 pb-3">
                        <div class="flex items-start space-x-3">
                            <!-- Subtle Icon Indicator -->
                            <div :class="['mt-0.5 h-4 w-1 flex-shrink-0 rounded-full', isCorrectOption(i) ? 'bg-green-500' : 'bg-blue-500']"></div>

                            <!-- Clean Explanation Text -->
                            <div class="min-w-0 flex-1">
                                <div
                                    v-if="getJustificationForOption(i)"
                                    :class="[
                                        'text-sm leading-relaxed lg:text-base',
                                        isCorrectOption(i)
                                            ? isThemeDark
                                                ? 'text-green-200'
                                                : 'text-green-700'
                                            : isThemeDark
                                              ? 'text-blue-200'
                                              : 'text-blue-700',
                                    ]"
                                    v-html="renderMarkdown(getJustificationForOption(i))"
                                ></div>
                                <div v-else class="text-sm italic" :class="isThemeDark ? 'text-gray-500' : 'text-gray-500'">
                                    No explanation available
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
        question: Object,
        answer: {
            type: Object,
            default: () => ({
                question_id: null,
                selected_options: [],
                duration: 0,
                is_correct: false,
            }),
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
            showDetailedExplanations: false,
            windowWidth: typeof window !== 'undefined' ? window.innerWidth : 1024,
            bullets: ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'],
        };
    },
    computed: {
        isThemeDark() {
            return this.isDark === true;
        },
        options() {
            return this.question?.options || [];
        },
        isMultiChoice() {
            return this.question.type == 2;
        },
        correctOptionIndexes() {
            if (!this.question?.correct_options || this.question.correct_options.length === 0) return [];
            // Check if correct_options contains indexes (numbers) or values (strings)
            if (typeof this.question.correct_options[0] === 'number') {
                // Already contains indexes
                return this.question.correct_options;
            } else {
                // Contains values, need to find indexes
                if (!this.question.options) return [];
                return this.question.correct_options.map((answer) => this.question.options.indexOf(answer));
            }
        },
        renderedQuestion() {
            return renderMarkdown(this.question?.content, this.isThemeDark);
        },
        hasAnyJustifications() {
            return (
                this.question?.justifications &&
                Object.values(this.question.justifications).some((justification) => typeof justification === 'string' && justification.trim() !== '')
            );
        },
        correctAnswers() {
            if (!this.options || !this.correctOptionIndexes || this.correctOptionIndexes.length === 0) return [];

            return this.correctOptionIndexes
                .map((index) => ({
                    index: index,
                    option: this.options[index],
                }))
                .filter((item) => item.option !== undefined && item.option !== null);
        },
        shouldShowExplanations() {
            // Desktop: always show if explanations exist
            // Mobile: show only if parent component says to show them
            if (this.windowWidth >= 1024) {
                return this.hasAnyJustifications;
            } else {
                return this.showExplanations && this.hasAnyJustifications;
            }
        },
    },
    methods: {
        getOptionContainerClasses(option, i) {
            // Simplified container classes for clean mobile design
            if (this.isCorrectOption(i)) {
                return this.isThemeDark ? 'bg-green-500/10 border border-green-500/30' : 'bg-green-50 border border-green-200';
            } else if (this.isSelectedOptionInReview(option) && this.isIncorrectOption(option)) {
                return this.isThemeDark ? 'bg-red-500/10 border border-red-500/30' : 'bg-red-50 border border-red-200';
            } else {
                return this.isThemeDark ? 'bg-gray-700 border border-gray-500' : 'bg-gray-50 border border-gray-200';
            }
        },
        getOptionTextClasses(option, i) {
            // Simplified text classes for better readability
            if (this.isCorrectOption(i)) {
                return this.isThemeDark ? 'text-green-300 font-medium' : 'text-green-700 font-medium';
            } else if (this.isSelectedOptionInReview(option) && this.isIncorrectOption(option)) {
                return this.isThemeDark ? 'text-red-300 font-medium' : 'text-red-700 font-medium';
            } else {
                return this.isThemeDark ? 'text-gray-300' : 'text-gray-700';
            }
        },
        isCorrectOption(index) {
            return this.correctOptionIndexes.includes(index);
        },
        isIncorrectOption(option) {
            if (!this.answer) return false;

            // Get user's answer from either user_answer or selected_options (for review mode)
            const userAnswer = this.answer.user_answer || this.answer.selected_options;
            if (!userAnswer) return false;

            // Normalize user_answer to array for consistent handling
            const selected = Array.isArray(userAnswer) ? userAnswer : [userAnswer];

            if (!this.question?.correct_options) {
                return false;
            }

            // An option is incorrect if the user selected it AND it's not in the correct options
            return selected.includes(option) && !this.question.correct_options.includes(option);
        },
        isSelectedOptionInReview(option) {
            if (!this.answer) return false;

            // Get user's answer from either user_answer or selected_options (for review mode)
            const userAnswer = this.answer.user_answer || this.answer.selected_options;
            if (!userAnswer) return false;

            // Normalize user_answer to array for consistent handling
            const selected = Array.isArray(userAnswer) ? userAnswer : [userAnswer];

            return selected.includes(option);
        },
        renderMarkdown(text) {
            return renderMarkdown(text, this.isThemeDark);
        },
        shouldShowJustification(optionIndex) {
            // Use the global explanation visibility state
            return this.shouldShowExplanations && this.hasJustificationForOption(optionIndex);
        },
        hasJustificationForOption(optionIndex) {
            if (!this.question?.justifications) return false;

            // Check if justifications is an array (indexed by option index)
            if (Array.isArray(this.question.justifications)) {
                const justification = this.question.justifications[optionIndex];
                return justification && typeof justification === 'string' && justification.trim() !== '';
            }

            // Check if justifications is an object (keyed by option index or option text)
            if (typeof this.question.justifications === 'object') {
                // Try by index first
                let justification = this.question.justifications[optionIndex];

                // If not found by index, try by option content
                if (!justification && this.options[optionIndex]) {
                    justification = this.question.justifications[this.options[optionIndex]];
                }

                return justification && typeof justification === 'string' && justification.trim() !== '';
            }

            return false;
        },
        getJustificationForOption(optionIndex) {
            if (!this.question?.justifications) return null;

            // Check if justifications is an array (indexed by option index)
            if (Array.isArray(this.question.justifications)) {
                return this.question.justifications[optionIndex] || null;
            }

            // Check if justifications is an object (keyed by option index or option text)
            if (typeof this.question.justifications === 'object') {
                // Try by index first
                let justification = this.question.justifications[optionIndex];

                // If not found by index, try by option content
                if (!justification && this.options[optionIndex]) {
                    justification = this.question.justifications[this.options[optionIndex]];
                }

                return justification || null;
            }

            return null;
        },
    },
    mounted() {
        // Add window resize listener for responsive behavior
        if (typeof window !== 'undefined') {
            this.handleWindowResize = () => {
                this.windowWidth = window.innerWidth;
            };
            window.addEventListener('resize', this.handleWindowResize);
        }
    },
    beforeUnmount() {
        // Clean up window resize listener
        if (typeof window !== 'undefined' && this.handleWindowResize) {
            window.removeEventListener('resize', this.handleWindowResize);
        }
    },
};
</script>

<style scoped>
.form-check-input:focus {
    outline: none;
    box-shadow: none;
}
.form-check-input:checked {
    background-color: rgb(96 165 250 / var(--tw-bg-opacity, 1)); /* Tailwind blue-400 */
    border-color: #3b82f6; /* Tailwind blue-500 */
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.3); /* ring effect */
}

/* Dark mode styles for markdown content */
:deep(.dark strong) {
    color: white;
    font-weight: 600;
}

:deep(.dark p) {
    color: rgb(209 213 219);
}

:deep(.dark code) {
    background-color: rgb(51 65 85);
    color: rgb(229 231 235);
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
}

:deep(.dark h1, .dark h2, .dark h3, .dark h4, .dark h5, .dark h6) {
    color: white;
}

/* Ensure proper text color inheritance in dark mode */
.dark .text-gray-800 {
    color: white;
}

.dark .text-gray-700 {
    color: rgb(229 231 235);
}

.dark .text-gray-600 {
    color: rgb(209 213 219);
}

/* Radio button customization for dark mode */
.dark input[type='radio'] {
    accent-color: #3b82f6;
}

.dark input[type='checkbox'] {
    accent-color: #3b82f6;
}
</style>
