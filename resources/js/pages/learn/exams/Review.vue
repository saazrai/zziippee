<template>
    <div class="min-h-screen bg-gray-100 dark:bg-gray-900">
        <div class="relative border-b border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
            <div class="relative flex items-center justify-between px-6 py-4">
                <div>
                    <h1 class="text-xl font-bold text-gray-900 lg:text-2xl dark:text-gray-100">Exam Review</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Use arrow keys to navigate questions</p>
                </div>
                <Link
                    :href="route('learn.exams.results', [product.slug, assessment.id])"
                    class="flex items-center space-x-2 rounded-xl bg-gradient-to-r from-red-500 to-red-600 px-6 py-3 font-semibold text-white shadow-lg transition-all duration-200 hover:from-red-600 hover:to-red-700"
                >
                    <span>End Review</span>
                </Link>
            </div>
        </div>

        <div class="flex items-center justify-between border-b border-gray-200 bg-white px-6 py-3 dark:border-gray-700 dark:bg-gray-800">
            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">Question {{ currentQuestionIndex + 1 }} of {{ responses.length }}</p>
            <p class="text-sm text-gray-500 dark:text-gray-400">Review Mode</p>
        </div>

        <div class="px-4 py-6 sm:px-6">
            <div class="mx-auto max-w-4xl">
                <div class="rounded-2xl border border-gray-200 bg-white p-2 shadow-sm sm:p-3 dark:border-gray-700 dark:bg-gray-800">
                    <component
                        :is="currentQuestionComponent"
                        v-if="currentQuestionData"
                        :question="currentQuestionData"
                        :answer="currentResponse"
                        :show-explanations="true"
                        :is-dark="isDarkMode"
                        class="p-4 sm:p-6"
                    />
                </div>
            </div>
        </div>

        <div class="fixed right-0 bottom-0 left-0 z-50 border-t border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800">
            <div class="px-4 py-3 sm:px-6">
                <div class="mx-auto flex max-w-4xl items-center justify-between gap-4">
                    <button
                        @click="previousQuestion"
                        :disabled="currentQuestionIndex === 0"
                        :class="[
                            'flex items-center space-x-2 rounded-xl px-6 py-3 font-semibold shadow-lg transition-all duration-200',
                            currentQuestionIndex === 0
                                ? 'cursor-not-allowed bg-gray-100 text-gray-400 shadow-none dark:bg-gray-700 dark:text-gray-500'
                                : 'bg-gradient-to-r from-gray-600 to-gray-700 text-white hover:from-gray-700 hover:to-gray-800',
                        ]"
                    >
                        <span>Prev</span>
                    </button>

                    <div class="hidden items-center space-x-2 text-sm text-gray-500 sm:flex dark:text-gray-400">
                        <span>{{ currentQuestionIndex + 1 }} of {{ responses.length }}</span>
                    </div>

                    <button
                        v-if="!isLastQuestion"
                        @click="nextQuestion"
                        class="flex items-center space-x-2 rounded-xl bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-3 font-semibold text-white shadow-lg transition-all duration-200 hover:from-blue-600 hover:to-blue-700"
                    >
                        <span>Next</span>
                    </button>
                    <Link
                        v-else
                        :href="route('learn.exams.results', [product.slug, assessment.id])"
                        class="flex items-center space-x-2 rounded-xl bg-gradient-to-r from-green-500 to-green-600 px-6 py-3 font-semibold text-white shadow-lg transition-all duration-200 hover:from-green-600 hover:to-green-700"
                    >
                        <span>Finish</span>
                    </Link>
                </div>
            </div>
        </div>
        <div class="h-24"></div>
    </div>
</template>

<script>
import Type1Review from '@/components/quiz-types/Type1Review.vue';
import Type2Review from '@/components/quiz-types/Type2Review.vue';
import Type3Review from '@/components/quiz-types/Type3Review.vue';
import Type4Review from '@/components/quiz-types/Type4Review.vue';
import Type5Review from '@/components/quiz-types/Type5Review.vue';
import Type6Review from '@/components/quiz-types/Type6Review.vue';
import Type7Review from '@/components/quiz-types/Type7Review.vue';
import { useTheme } from '@/composables/useTheme';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { Link } from '@inertiajs/vue3';

export default {
    components: { Link, Type1Review, Type2Review, Type3Review, Type4Review, Type5Review, Type6Review, Type7Review },
    layout: LearnLayout,
    setup() {
        const { isDark } = useTheme();
        return { isDarkMode: isDark };
    },
    props: {
        product: Object,
        assessment: Object,
    },
    data() {
        return { currentQuestionIndex: 0 };
    },
    computed: {
        responses() {
            return this.assessment?.responses || [];
        },
        currentResponse() {
            return this.responses[this.currentQuestionIndex] || null;
        },
        currentQuestionData() {
            return this.currentResponse?.question || null;
        },
        currentQuestionComponent() {
            return `Type${this.currentQuestionData?.type_id || 1}Review`;
        },
        isLastQuestion() {
            return this.currentQuestionIndex >= this.responses.length - 1;
        },
    },
    methods: {
        previousQuestion() {
            if (this.currentQuestionIndex > 0) this.currentQuestionIndex--;
        },
        nextQuestion() {
            if (!this.isLastQuestion) this.currentQuestionIndex++;
        },
        onKeydown(event) {
            if (event.key === 'ArrowLeft') this.previousQuestion();
            if (event.key === 'ArrowRight') this.nextQuestion();
        },
    },
    mounted() {
        window.addEventListener('keydown', this.onKeydown);
    },
    beforeUnmount() {
        window.removeEventListener('keydown', this.onKeydown);
    },
};
</script>
