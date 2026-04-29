<template>
    <div class="min-h-screen bg-gray-300 dark:bg-gray-900">
        <div class="relative bg-white dark:bg-gray-800 border-b border-gray-200 dark:border-gray-700 shadow-sm">
            <div class="relative px-6 py-4 flex items-center justify-between">
                <div>
                    <h1 class="text-xl lg:text-2xl font-bold text-gray-900 dark:text-gray-100">Exam Review</h1>
                    <p class="text-sm text-gray-600 dark:text-gray-400 mt-1">Use arrow keys to navigate questions</p>
                </div>
                <Link
                    :href="route('learn.exams.results', [product.slug, assessment.id])"
                    class="flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white rounded-xl shadow-lg transition-all duration-200 font-semibold"
                >
                    <span>End Review</span>
                </Link>
            </div>
        </div>

        <div class="px-6 py-4 bg-gray-200 dark:bg-gray-800 border-b border-gray-300 dark:border-gray-700 flex items-center justify-between">
            <p class="text-lg font-semibold text-gray-900 dark:text-gray-100">
                Question {{ currentQuestionIndex + 1 }} of {{ responses.length }}
            </p>
            <p class="text-sm text-gray-600 dark:text-gray-400">Review Mode</p>
        </div>

        <div class="px-3 sm:px-4 py-3 sm:py-4">
            <div class="max-w-6xl mx-auto">
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg border border-gray-200 dark:border-gray-700 p-4 sm:p-6">
                    <div class="px-2 sm:px-4 md:px-6 py-2 sm:py-3">
                        <component
                            :is="currentQuestionComponent"
                            v-if="currentQuestionData"
                            :question="currentQuestionData"
                            :answer="currentResponse"
                            :show-explanations="true"
                            :is-dark="isDarkMode"
                        />
                    </div>
                </div>
            </div>
        </div>

        <div class="fixed bottom-0 left-0 right-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 shadow-lg z-50">
            <div class="px-4 sm:px-6 py-3">
                <div class="max-w-4xl mx-auto flex items-center justify-between gap-4">
                    <button
                        @click="previousQuestion"
                        :disabled="currentQuestionIndex === 0"
                        :class="[
                            'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg',
                            currentQuestionIndex === 0
                                ? 'bg-gray-100 text-gray-400 cursor-not-allowed shadow-none'
                                : 'bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white'
                        ]"
                    >
                        <span>Prev</span>
                    </button>

                    <div class="hidden sm:flex items-center space-x-2 text-sm text-gray-600 dark:text-gray-400">
                        <span>{{ currentQuestionIndex + 1 }} of {{ responses.length }}</span>
                    </div>

                    <button
                        v-if="!isLastQuestion"
                        @click="nextQuestion"
                        class="flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white"
                    >
                        <span>Next</span>
                    </button>
                    <Link
                        v-else
                        :href="route('learn.exams.results', [product.slug, assessment.id])"
                        class="flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white"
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
import { Link } from '@inertiajs/vue3';
import LearnLayout from '@/layouts/LearnLayout.vue';
import Type1Review from '@/components/quiz-types/Type1Review.vue';
import Type2Review from '@/components/quiz-types/Type2Review.vue';
import Type3Review from '@/components/quiz-types/Type3Review.vue';
import Type4Review from '@/components/quiz-types/Type4Review.vue';
import Type5Review from '@/components/quiz-types/Type5Review.vue';
import Type6Review from '@/components/quiz-types/Type6Review.vue';
import Type7Review from '@/components/quiz-types/Type7Review.vue';

export default {
    components: { Link, Type1Review, Type2Review, Type3Review, Type4Review, Type5Review, Type6Review, Type7Review },
    layout: LearnLayout,
    props: {
        product: Object,
        assessment: Object,
    },
    data() {
        return { currentQuestionIndex: 0, isDarkMode: false };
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
        this.isDarkMode = document.documentElement.classList.contains('dark');
        window.addEventListener('keydown', this.onKeydown);
    },
    beforeUnmount() {
        window.removeEventListener('keydown', this.onKeydown);
    },
};
</script>

