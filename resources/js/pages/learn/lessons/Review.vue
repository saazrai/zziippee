<template>
    <div class="min-h-screen bg-[#F2F2F7]">
        <!-- Modern Header -->
        <div class="relative border-b border-gray-200 bg-white shadow-sm">
            <div class="absolute inset-0 bg-gray-50/30"></div>
            <div class="relative px-6 py-4">
                <div class="flex flex-col justify-between gap-4 lg:flex-row lg:items-center">
                    <!-- Review Info -->
                    <div class="flex-1">
                        <div class="flex items-center space-x-3">
                            <div
                                class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-r from-green-500 to-emerald-500 shadow-lg"
                            >
                                <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-xl font-bold text-gray-900 lg:text-2xl">Review: {{ lesson.name }}</h1>
                                <p class="mt-1 text-sm text-gray-600">Detailed Answer Review & Analysis</p>
                            </div>
                        </div>
                    </div>

                    <!-- End Review Button -->
                    <Link
                        :href="route('lessons.show', { product: product.slug, lesson: lesson.slug })"
                        class="flex items-center space-x-2 rounded-xl bg-[#FF3B30] px-6 py-3 font-semibold text-white transition-all duration-200 hover:bg-[#E5361C]"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                        <span>End Review</span>
                    </Link>
                </div>
            </div>
        </div>

        <!-- Progress Section -->
        <div class="border-b border-gray-200 bg-[#F2F2F7] px-6 py-4">
            <div class="flex flex-col items-center justify-between gap-4 sm:flex-row">
                <!-- Question Counter -->
                <div class="flex items-center space-x-3">
                    <div class="flex h-8 w-8 items-center justify-center rounded-full bg-blue-100">
                        <span class="text-sm font-bold text-blue-600">{{ currentQuestionIndex + 1 }}</span>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-gray-900">Question {{ currentQuestionIndex + 1 }} of {{ responses.length }}</p>
                        <p class="text-sm text-gray-600">Review Mode</p>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="max-w-md flex-1">
                    <div class="mb-2 flex items-center justify-between">
                        <span class="text-sm font-medium text-gray-700">Progress</span>
                        <span class="text-sm font-bold text-blue-600">{{ Math.round(progress) }}%</span>
                    </div>
                    <div class="h-2 w-full overflow-hidden rounded-full bg-gray-200">
                        <div class="h-full rounded-full bg-[#007AFF] transition-all duration-500 ease-out" :style="{ width: `${progress}%` }"></div>
                    </div>
                </div>

                <!-- Result Indicator -->
                <div class="flex items-center space-x-2">
                    <div
                        class="flex h-6 w-6 items-center justify-center rounded-full"
                        :class="currentResponse?.is_correct ? 'bg-green-100' : 'bg-red-100'"
                    >
                        <svg v-if="currentResponse?.is_correct" class="h-4 w-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                fill-rule="evenodd"
                                d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                clip-rule="evenodd"
                            />
                        </svg>
                        <svg v-else class="h-4 w-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path
                                fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd"
                            />
                        </svg>
                    </div>
                    <span class="text-sm font-semibold" :class="currentResponse?.is_correct ? 'text-green-600' : 'text-red-600'">
                        {{ currentResponse?.is_correct ? 'Correct' : 'Incorrect' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 px-4 py-4">
            <div class="mx-auto max-w-6xl">
                <div class="flex flex-col gap-4 lg:flex-row">
                    <!-- Question & Explanation Column -->
                    <div class="flex-1 space-y-4">
                        <!-- Question Card -->
                        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-lg">
                            <div class="p-8">
                                <component
                                    :is="currentQuestionComponent"
                                    :question="currentQuestionData"
                                    :answer="currentResponse"
                                    :is-dark="isDarkMode"
                                    v-if="currentQuestionData"
                                />
                                <div v-else class="flex h-48 flex-col items-center justify-center text-gray-500">
                                    <svg class="mb-4 h-12 w-12" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"
                                        />
                                    </svg>
                                    <p class="text-lg font-medium">Loading question...</p>
                                </div>
                            </div>
                        </div>

                        <!-- Explanation Card -->
                        <div v-if="currentQuestionData?.explanation" class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-lg">
                            <div class="border-b border-gray-200/50 bg-gradient-to-r from-blue-50 to-indigo-50 px-8 py-4">
                                <h3 class="flex items-center space-x-2 text-lg font-bold text-gray-900">
                                    <svg class="h-5 w-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"
                                        />
                                    </svg>
                                    <span>Answer Explanation</span>
                                </h3>
                            </div>
                            <div class="p-8">
                                <div class="prose prose-lg max-w-none leading-relaxed text-gray-700">
                                    <div v-html="renderMarkdown(currentQuestionData.explanation)"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Details Sidebar -->
                    <div class="space-y-4 lg:w-80">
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
                                <span>Question Info</span>
                            </h3>

                            <div class="space-y-4">
                                <!-- Type -->
                                <div class="flex items-center justify-between rounded-lg bg-blue-50 p-3">
                                    <span class="font-medium text-gray-700">Type</span>
                                    <span class="rounded-full bg-blue-100 px-2 py-1 text-sm font-semibold text-blue-600">
                                        {{ currentQuestionData?.type?.name ?? 'Unknown' }}
                                    </span>
                                </div>

                                <!-- Difficulty -->
                                <div class="flex items-center justify-between rounded-lg bg-orange-50 p-3">
                                    <span class="font-medium text-gray-700">Difficulty</span>
                                    <span class="rounded-full bg-orange-100 px-2 py-1 text-sm font-semibold text-orange-600">
                                        {{ currentQuestionData?.difficulty?.name ?? 'Unknown' }}
                                    </span>
                                </div>

                                <!-- Bloom Level -->
                                <div class="flex items-center justify-between rounded-lg bg-purple-50 p-3">
                                    <span class="font-medium text-gray-700">Bloom Level</span>
                                    <span class="rounded-full bg-purple-100 px-2 py-1 text-sm font-semibold text-purple-600">
                                        {{ currentQuestionData?.bloom?.name ?? 'Unknown' }}
                                    </span>
                                </div>

                                <!-- Topics -->
                                <div v-if="currentQuestionData?.topics && currentQuestionData.topics.length > 0" class="space-y-2">
                                    <span class="font-medium text-gray-700">Topics</span>
                                    <div class="flex flex-wrap gap-2">
                                        <span
                                            v-for="topic in currentQuestionData.topics"
                                            :key="topic.id"
                                            class="rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-600"
                                        >
                                            {{ topic.name }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Your Response Card -->
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-lg">
                            <h3 class="mb-6 flex items-center space-x-2 text-lg font-bold text-gray-900">
                                <svg class="h-5 w-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"
                                    />
                                </svg>
                                <span>Your Response</span>
                            </h3>

                            <div class="space-y-4">
                                <!-- Answer -->
                                <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                                    <div class="mb-2 flex items-center justify-between">
                                        <span class="font-medium text-gray-700">Answer</span>
                                        <div
                                            class="flex items-center space-x-1 rounded-full px-2 py-1 text-xs font-semibold"
                                            :class="currentResponse?.is_correct ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                                        >
                                            <svg v-if="currentResponse?.is_correct" class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z"
                                                    clip-rule="evenodd"
                                                />
                                            </svg>
                                            <svg v-else class="h-3 w-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path
                                                    fill-rule="evenodd"
                                                    d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                                    clip-rule="evenodd"
                                                />
                                            </svg>
                                            <span>{{ currentResponse?.is_correct ? 'Correct' : 'Incorrect' }}</span>
                                        </div>
                                    </div>
                                    <p class="font-medium text-gray-900">{{ formatAnswer(currentResponse?.selected_options) }}</p>
                                </div>

                                <!-- Time Taken -->
                                <div class="flex items-center justify-between rounded-lg bg-blue-50 p-3">
                                    <span class="font-medium text-gray-700">Time Taken</span>
                                    <span class="rounded-full bg-blue-100 px-2 py-1 text-sm font-semibold text-blue-600">
                                        {{ formatTime(currentResponse?.duration) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Correct Answer Card -->
                        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-lg">
                            <h3 class="mb-4 flex items-center space-x-2 text-lg font-bold text-gray-900">
                                <svg class="h-5 w-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"
                                    />
                                </svg>
                                <span>Correct Answer</span>
                            </h3>

                            <div class="rounded-lg border border-green-200 bg-green-50 p-4">
                                <p class="font-medium text-green-900">{{ formatAnswer(currentQuestionData?.correct_options) }}</p>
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
                        @click="previousQuestion"
                        :disabled="currentQuestionIndex === 0"
                        :class="[
                            'flex items-center space-x-2 rounded-xl px-6 py-3 font-semibold shadow-lg transition-all duration-200',
                            currentQuestionIndex === 0
                                ? 'cursor-not-allowed bg-gray-100 text-gray-400 shadow-none'
                                : 'bg-gray-200 text-gray-800 hover:bg-gray-300',
                        ]"
                    >
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
                        </svg>
                        <span>Previous Question</span>
                    </button>

                    <!-- Progress Indicator -->
                    <div class="hidden items-center space-x-2 text-sm text-gray-600 sm:flex">
                        <span>{{ currentQuestionIndex + 1 }} of {{ responses.length }}</span>
                        <div class="h-2 w-2 rounded-full bg-gray-300"></div>
                        <span class="font-medium" :class="currentResponse?.is_correct ? 'text-green-600' : 'text-red-600'">
                            {{ currentResponse?.is_correct ? 'Correct' : 'Incorrect' }}
                        </span>
                    </div>

                    <!-- Next/End Review Button -->
                    <button
                        v-if="isLastQuestion"
                        @click="endReview"
                        class="flex items-center space-x-2 rounded-xl bg-[#34C759] px-6 py-3 font-semibold text-white transition-all duration-200 hover:bg-[#2AAC4C]"
                    >
                        <span>End Review</span>
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </button>
                    <button
                        v-else
                        @click="nextQuestion"
                        class="flex items-center space-x-2 rounded-xl bg-[#007AFF] px-6 py-3 font-semibold text-white transition-all duration-200 hover:bg-[#006AE0]"
                    >
                        <span>Next Question</span>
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
import Type1Review from '@/components/quiz-types/Type1Review.vue';
import Type2Review from '@/components/quiz-types/Type2Review.vue';
import Type3Review from '@/components/quiz-types/Type3Review.vue';
import Type4Review from '@/components/quiz-types/Type4Review.vue';
import Type5Review from '@/components/quiz-types/Type5Review.vue';
import { useTheme } from '@/composables/useTheme';
import { Link } from '@inertiajs/vue3';
import DOMPurify from 'dompurify';
import { marked } from 'marked';

export default {
    components: { Link, Type1Review, Type2Review, Type3Review, Type4Review, Type5Review },
    setup() {
        const { isDark, initializeTheme } = useTheme();
        initializeTheme();
        return { isDarkMode: isDark };
    },
    props: {
        lesson: Object,
        product: Object,
        assessment: Object,
    },
    data() {
        return {
            currentQuestionIndex: 0,
            selectedOptions: [],
        };
    },
    computed: {
        responses() {
            return this.assessment?.responses || [];
        },
        currentQuestionComponent() {
            return `Type${this.currentQuestionData?.type_id || 1}Review`;
        },
        currentQuestionData() {
            if (!this.responses[this.currentQuestionIndex]?.question) return null;
            return this.responses[this.currentQuestionIndex].question;
        },
        currentResponse() {
            return this.responses[this.currentQuestionIndex] || null;
        },
        progress() {
            if (!this.responses.length) return 0;
            return ((this.currentQuestionIndex + 1) / this.responses.length) * 100;
        },
        isLastQuestion() {
            return this.currentQuestionIndex === this.responses.length - 1;
        },
    },
    methods: {
        selected(options) {
            this.selectedOptions = options;
        },
        previousQuestion() {
            if (this.currentQuestionIndex > 0) {
                this.currentQuestionIndex--;
            }
        },
        nextQuestion() {
            if (this.currentQuestionIndex < this.responses.length - 1) {
                this.currentQuestionIndex++;
            }
        },
        endReview() {
            this.$inertia.visit(
                route('lessons.show', {
                    product: this.product.slug,
                    lesson: this.lesson.slug,
                }),
            );
        },
        formatAnswer(answer) {
            if (!answer) return 'N/A';
            return Array.isArray(answer) ? answer.join(', ') : answer;
        },
        formatTime(seconds) {
            if (!seconds) return 'N/A';

            const h = Math.floor(seconds / 3600);
            const m = Math.floor((seconds % 3600) / 60);
            const s = Math.floor(seconds % 60);

            const result = [];

            if (h > 0) {
                result.push(`${h}h`);
            }
            if (m > 0) {
                result.push(`${m}m`);
            }
            if (s > 0 || result.length === 0) {
                result.push(`${s}s`);
            }

            return result.join(' ');
        },
        renderMarkdown(text) {
            if (!text) return '';
            return DOMPurify.sanitize(marked(text));
        },
    },
};
</script>

<style scoped>
.form-check-input:focus {
    outline: none;
    box-shadow: none;
}
.form-check-input:checked {
    background-color: rgb(96 165 250 / var(--tw-bg-opacity, 1));
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.3);
}

/* Update styling for correct option in review mode */
.p-2.mx-5.my-2.rounded-md.min-h-\[3\.125rem\].flex.items-center.font-medium.is-correct-option-review {
    background-color: #dcfce7; /* Tailwind green-100 */
    border-color: #86efac; /* Tailwind green-300 */
}

/* Styling for rendered markdown - adjust as needed */
div >>> strong {
    font-weight: bold;
}
</style>
