<template>
    <div class="min-h-screen bg-gray-300">
        <!-- Modern Header -->
        <div class="relative bg-white border-b border-gray-200 shadow-sm">
            <div class="absolute inset-0 bg-gray-50/30"></div>
            <div class="relative px-6 py-4">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <!-- Review Info -->
                    <div class="flex-1">
                        <div class="flex items-center space-x-3">
                            <div class="flex items-center justify-center w-10 h-10 bg-gradient-to-r from-green-500 to-emerald-500 rounded-xl shadow-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <h1 class="text-xl lg:text-2xl font-bold text-gray-900">
                                    Review: {{ lesson.name }}
                                </h1>
                                <p class="text-sm text-gray-600 mt-1">Detailed Answer Review & Analysis</p>
                            </div>
                        </div>
                    </div>
                    
                    <!-- End Review Button -->
                    <Link
                        :href="route('lessons.show', { product: product.slug, lesson: lesson.slug })"
                        class="flex items-center space-x-2 px-6 py-3 bg-gradient-to-r from-red-500 to-red-600 hover:from-red-600 hover:to-red-700 text-white rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 font-semibold"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        <span>End Review</span>
                    </Link>
                </div>
            </div>
        </div>

        <!-- Progress Section -->
        <div class="px-6 py-4 bg-gray-200 border-b border-gray-300">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <!-- Question Counter -->
                <div class="flex items-center space-x-3">
                    <div class="flex items-center justify-center w-8 h-8 bg-blue-100 rounded-full">
                        <span class="text-sm font-bold text-blue-600">{{ currentQuestionIndex + 1 }}</span>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-gray-900">Question {{ currentQuestionIndex + 1 }} of {{ responses.length }}</p>
                        <p class="text-sm text-gray-600">Review Mode</p>
                    </div>
                </div>

                <!-- Progress Bar -->
                <div class="flex-1 max-w-md">
                    <div class="flex items-center justify-between mb-2">
                        <span class="text-sm font-medium text-gray-700">Progress</span>
                        <span class="text-sm font-bold text-blue-600">{{ Math.round(progress) }}%</span>
                    </div>
                    <div class="relative w-full h-3 bg-gray-200 rounded-full overflow-hidden shadow-inner">
                        <div 
                            class="absolute top-0 left-0 h-full bg-gradient-to-r from-green-500 to-emerald-500 rounded-full transition-all duration-500 ease-out"
                            :style="{ width: `${progress}%` }"
                        ></div>
                        <div class="absolute inset-0 bg-white/20 rounded-full"></div>
                    </div>
                </div>

                <!-- Result Indicator -->
                <div class="flex items-center space-x-2">
                    <div 
                        class="flex items-center justify-center w-6 h-6 rounded-full"
                        :class="currentResponse?.is_correct ? 'bg-green-100' : 'bg-red-100'"
                    >
                        <svg v-if="currentResponse?.is_correct" class="w-4 h-4 text-green-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                        </svg>
                        <svg v-else class="w-4 h-4 text-red-600" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <span 
                        class="text-sm font-semibold"
                        :class="currentResponse?.is_correct ? 'text-green-600' : 'text-red-600'"
                    >
                        {{ currentResponse?.is_correct ? 'Correct' : 'Incorrect' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Main Content Area -->
        <div class="flex-1 px-4 py-4">
            <div class="max-w-6xl mx-auto">
                <div class="flex flex-col lg:flex-row gap-4">
                    
                    <!-- Question & Explanation Column -->
                    <div class="flex-1 space-y-4">
                        <!-- Question Card -->
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                            <div class="p-8">
                                <component
                                    :is="currentQuestionComponent"
                                    :question="currentQuestionData"
                                    :answer="currentResponse"
                                    :is-dark="isDarkMode"
                                    v-if="currentQuestionData"
                                />
                                <div
                                    v-else
                                    class="flex flex-col items-center justify-center h-48 text-gray-500"
                                >
                                    <svg class="w-12 h-12 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <p class="text-lg font-medium">Loading question...</p>
                                </div>
                            </div>
                        </div>

                        <!-- Explanation Card -->
                        <div v-if="currentQuestionData?.explanation" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
                            <div class="bg-gradient-to-r from-blue-50 to-indigo-50 px-8 py-4 border-b border-gray-200/50">
                                <h3 class="flex items-center space-x-2 text-lg font-bold text-gray-900">
                                    <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"/>
                                    </svg>
                                    <span>Answer Explanation</span>
                                </h3>
                            </div>
                            <div class="p-8">
                                <div class="prose prose-lg max-w-none text-gray-700 leading-relaxed">
                                    <div v-html="renderMarkdown(currentQuestionData.explanation)"></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Details Sidebar -->
                    <div class="lg:w-80 space-y-4">
                        <!-- Question Info Card -->
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                            <h3 class="flex items-center space-x-2 text-lg font-bold text-gray-900 mb-6">
                                <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Question Info</span>
                            </h3>
                            
                            <div class="space-y-4">
                                <!-- Type -->
                                <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                                    <span class="font-medium text-gray-700">Type</span>
                                    <span class="text-sm font-semibold text-blue-600 bg-blue-100 px-2 py-1 rounded-full">
                                        {{ currentQuestionData?.type?.name ?? "Unknown" }}
                                    </span>
                                </div>
                                
                                <!-- Difficulty -->
                                <div class="flex items-center justify-between p-3 bg-orange-50 rounded-lg">
                                    <span class="font-medium text-gray-700">Difficulty</span>
                                    <span class="text-sm font-semibold text-orange-600 bg-orange-100 px-2 py-1 rounded-full">
                                        {{ currentQuestionData?.difficulty?.name ?? "Unknown" }}
                                    </span>
                                </div>
                                
                                <!-- Bloom Level -->
                                <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                                    <span class="font-medium text-gray-700">Bloom Level</span>
                                    <span class="text-sm font-semibold text-purple-600 bg-purple-100 px-2 py-1 rounded-full">
                                        {{ currentQuestionData?.bloom?.name ?? "Unknown" }}
                                    </span>
                                </div>
                                
                                <!-- Topics -->
                                <div v-if="currentQuestionData?.topics && currentQuestionData.topics.length > 0" class="space-y-2">
                                    <span class="font-medium text-gray-700">Topics</span>
                                    <div class="flex flex-wrap gap-2">
                                        <span 
                                            v-for="topic in currentQuestionData.topics"
                                            :key="topic.id"
                                            class="text-xs font-medium text-green-600 bg-green-100 px-2 py-1 rounded-full"
                                        >
                                            {{ topic.name }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Your Response Card -->
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                            <h3 class="flex items-center space-x-2 text-lg font-bold text-gray-900 mb-6">
                                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                <span>Your Response</span>
                            </h3>
                            
                            <div class="space-y-4">
                                <!-- Answer -->
                                <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="font-medium text-gray-700">Answer</span>
                                        <div 
                                            class="flex items-center space-x-1 px-2 py-1 rounded-full text-xs font-semibold"
                                            :class="currentResponse?.is_correct ? 'bg-green-100 text-green-700' : 'bg-red-100 text-red-700'"
                                        >
                                            <svg v-if="currentResponse?.is_correct" class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                            </svg>
                                            <svg v-else class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                                <path fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                            </svg>
                                            <span>{{ currentResponse?.is_correct ? 'Correct' : 'Incorrect' }}</span>
                                        </div>
                                    </div>
                                    <p class="text-gray-900 font-medium">{{ formatAnswer(currentResponse?.selected_options) }}</p>
                                </div>
                                
                                <!-- Time Taken -->
                                <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                                    <span class="font-medium text-gray-700">Time Taken</span>
                                    <span class="text-sm font-semibold text-blue-600 bg-blue-100 px-2 py-1 rounded-full">
                                        {{ formatTime(currentResponse?.duration) }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Correct Answer Card -->
                        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 p-6">
                            <h3 class="flex items-center space-x-2 text-lg font-bold text-gray-900 mb-4">
                                <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <span>Correct Answer</span>
                            </h3>
                            
                            <div class="p-4 bg-green-50 rounded-lg border border-green-200">
                                <p class="text-green-900 font-medium">{{ formatAnswer(currentQuestionData?.correct_options) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Modern Footer Controls -->
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg z-50">
            <div class="px-6 py-4">
                <div class="max-w-4xl mx-auto flex items-center justify-between gap-4">
                    
                    <!-- Previous Button -->
                    <button
                        @click="previousQuestion"
                        :disabled="currentQuestionIndex === 0"
                        :class="[
                            'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg',
                            currentQuestionIndex === 0
                                ? 'bg-gray-100 text-gray-400 cursor-not-allowed shadow-none'
                                : 'bg-gradient-to-r from-gray-600 to-gray-700 hover:from-gray-700 hover:to-gray-800 text-white hover:shadow-xl hover:-translate-y-0.5'
                        ]"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span>Previous Question</span>
                    </button>

                    <!-- Progress Indicator -->
                    <div class="hidden sm:flex items-center space-x-2 text-sm text-gray-600">
                        <span>{{ currentQuestionIndex + 1 }} of {{ responses.length }}</span>
                        <div class="w-2 h-2 bg-gray-300 rounded-full"></div>
                        <span 
                            class="font-medium"
                            :class="currentResponse?.is_correct ? 'text-green-600' : 'text-red-600'"
                        >
                            {{ currentResponse?.is_correct ? 'Correct' : 'Incorrect' }}
                        </span>
                    </div>

                    <!-- Next/End Review Button -->
                    <button
                        v-if="isLastQuestion"
                        @click="endReview"
                        class="flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 text-white hover:shadow-xl hover:-translate-y-0.5"
                    >
                        <span>End Review</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </button>
                    <button
                        v-else
                        @click="nextQuestion"
                        class="flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white hover:shadow-xl hover:-translate-y-0.5"
                    >
                        <span>Next Question</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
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
import { Link } from "@inertiajs/vue3";
import Type1Review from "@/components/quiz-types/Type1Review.vue";
import Type2Review from "@/components/quiz-types/Type2Review.vue";
import Type3Review from "@/components/quiz-types/Type3Review.vue";
import Type4Review from "@/components/quiz-types/Type4Review.vue";
import Type5Review from "@/components/quiz-types/Type5Review.vue";
import { marked } from "marked";
import { useTheme } from "@/composables/useTheme";

export default {
    components: { Link, Type1Review, Type2Review, Type3Review, Type4Review, Type5Review },
    setup() {
        const { isDark } = useTheme();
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
            if (!this.responses[this.currentQuestionIndex]?.question)
                return null;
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
                route("lessons.show", {
                    product: this.product.slug,
                    lesson: this.lesson.slug,
                })
            );
        },
        formatAnswer(answer) {
            if (!answer) return "N/A";
            return Array.isArray(answer) ? answer.join(", ") : answer;
        },
        formatTime(seconds) {
            if (!seconds) return "N/A";
            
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
            if (!text) return "";
            return marked(text);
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