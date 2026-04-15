<template>
    <div class="min-h-screen bg-gray-300 flex flex-col pb-40">
        <!-- Top Navbar -->
        <div
            class="bg-gray-300 backdrop-blur-md border-b border-white/30 shadow px-4 sm:px-8 py-3 sm:py-4 flex flex-wrap items-center justify-between gap-4"
        >
            <div
                class="w-full flex flex-col lg:flex-row lg:items-center lg:justify-between gap-2"
            >
                <div
                    class="flex-1 min-w-[50%] md:text-base xl:text-2xl font-semibold text-gray-700 truncate"
                >
                    Lesson {{ lesson.number }}: {{ lesson.name }}
                </div>
                <div class="sm:w-auto flex justify-end">
                    <button
                        @click="endReview"
                        class="px-5 py-2 rounded-lg font-semibold backdrop-blur-md bg-[#f87171]/90 hover:bg-[#f87171] border border-white/30 text-white transition transition-transform active:translate-y-[1px] shadow-[0_2px_6px_rgba(0,0,0,0.2)]"
                    >
                        End Review
                    </button>
                </div>
            </div>
        </div>

        <!-- Progress -->
        <div
            class="bg-gray-200 backdrop-blur-md border-b border-white/30 shadow px-4 sm:px-8 py-3 flex flex-wrap sm:flex-nowrap items-center justify-between gap-4"
        >
            <div
                class="md:text-base xl:text-xl font-semibold text-gray-700 truncate"
            >
                Question {{ currentResponseIndex + 1 }} / {{ responses.length }}
            </div>
            <div
                class="hidden sm:block landscape:block portrait:hidden flex-grow sm:w-auto"
            >
                <div
                    class="w-full bg-white border border-white shadow rounded-full h-4 overflow-hidden"
                >
                    <div
                        class="bg-blue-400 h-4 transition-all duration-300"
                        :style="{ width: `${progress}%` }"
                    ></div>
                </div>
            </div>
        </div>

        <!-- Question Display -->
        <div
            class="bg-white mx-2 sm:mx-2 my-2 rounded-md flex-1 overflow-hidden"
        >
            <div class="flex flex-col md:flex-row h-full">
                <div class="flex-1">
                    <div
                        class="flex flex-col lg:flex-row bg-gray-300 p-2 lg:p-4"
                    >
                        <component
                            v-if="question"
                            :is="currentQuestionComponent"
                            :question="question"
                            :isReview="isReview"
                            :answer="answer"
                        />
                        <!-- Question Details Toggle -->
                        <div
                            class="my-4 lg:hidden flex justify-end px-4 shadow-md"
                        >
                            <button
                                @click="showMetadata = !showMetadata"
                                class="bg-white text-gray-800 font-semibold px-4 py-2 border border-gray-300 rounded-full shadow-sm hover:bg-gray-100 transition duration-200"
                                aria-label="Toggle Question Details"
                            >
                                {{
                                    showMetadata
                                        ? "Hide Question Details"
                                        : "Show Question Details"
                                }}
                            </button>
                        </div>

                        <div
                            v-show="showMetadata || isDesktop"
                            class="bg-white backdrop-blur-md rounded-2xl w-full lg:w-2/6 p-6 lg:ml-4"
                        >
                            <div
                                class="mb-3 font-semibold text-lg text-gray-700"
                            >
                                Question Details
                            </div>
                            <div class="mb-2">
                                <span class="font-semibold">Type:</span>
                                {{ question?.type?.name || 'Unknown' }}
                            </div>
                            <div class="mb-2">
                                <span class="font-semibold">Difficulty:</span>
                                {{ question?.difficulty?.name || 'Unknown' }}
                            </div>
                            <div v-if="question?.topics && question.topics.length > 0">
                                <span class="font-semibold">Topics:</span>
                                <ul class="list-disc ml-6 mt-1">
                                    <li
                                        v-for="topic in question.topics"
                                        :key="topic.id"
                                    >
                                        {{ topic.name }}
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Controls -->
        <div
            class="bg-gray-200 backdrop-blur-xl border-t border-white/30 shadow-[inset_0_6px_12px_rgba(0,0,0,0.08),0_-4px_20px_rgba(0,0,0,0.15)] py-4 px-4 fixed bottom-0 left-0 w-full z-50"
        >
            <div class="flex w-full gap-2 md:max-w-xl md:mx-auto">
                <div class="w-1/2">
                    <button
                        @click="prevQuestion"
                        :disabled="isFirstQuestion"
                        :class="[
                            'px-5 py-2.5 rounded-lg font-semibold w-full backdrop-blur-md border border-white/30 text-white transition transition-transform active:translate-y-[1px] shadow-[0_2px_6px_rgba(0,0,0,0.2)]',
                            isFirstQuestion
                                ? 'bg-gray-400 cursor-not-allowed'
                                : 'bg-blue-400 hover:bg-[#007aff]',
                        ]"
                    >
                        Previous
                    </button>
                </div>
                <div class="w-1/2 flex gap-2">
                    <template v-if="isReview">
                        <button
                            v-if="!isLastQuestion"
                            @click="nextQuestion"
                            class="px-5 py-2.5 rounded-lg font-semibold w-full backdrop-blur-md bg-[#007aff]/60 border border-white/30 text-white transition transition-transform active:translate-y-[1px] shadow-[0_2px_6px_rgba(0,0,0,0.2)] hover:bg-[#007aff]/80"
                        >
                            Next
                        </button>
                        <button
                            v-else
                            @click="endReview"
                            class="px-5 py-2.5 rounded-lg font-semibold w-full backdrop-blur-md bg-[#007aff]/60 border border-white/30 text-white transition transition-transform active:translate-y-[1px] shadow-[0_2px_6px_rgba(0,0,0,0.2)] hover:bg-[#007aff]/80"
                        >
                            End Review
                        </button>
                    </template>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import { showError, showSuccess, showConfirm, showLoading } from '@/utils/dialogService';
import { Head, Link } from "@inertiajs/vue3";
import Type1 from "@/components/quiz-types/Type1.vue";
import Type2 from "@/components/quiz-types/Type2.vue";
import Type3 from "@/components/quiz-types/Type3.vue";
import Type4 from "@/components/quiz-types/Type4.vue";
import Type5 from "@/components/quiz-types/Type5.vue";

export default {
    components: { Head, Link, Type1, Type2, Type3, Type4, Type5 },
    props: {
        lesson: Object,
        product: Object,
        assessment: Object,
    },
    data() {
        return {
            selectedOptions: [],
            currentQuestionIndex: 0,
            isReview: true,
            showMetadata: false,
            isDesktop: false,
        };
    },
    computed: {
        responses() {
            return this.assessment?.responses || [];
        },
        currentResponse() {
            return this.responses[this.currentQuestionIndex] || null;
        },
        question() {
            return this.currentResponse?.question || null;
        },
        progress() {
            if (!this.responses.length) return 0;
            return ((this.currentQuestionIndex + 1) / this.responses.length) * 100;
        },
        isFirstQuestion() {
            return this.currentQuestionIndex === 0;
        },
        isLastQuestion() {
            return this.currentQuestionIndex === this.responses.length - 1;
        },
        currentQuestionComponent() {
            if (!this.question) return 'Type1';
            return `Type${this.question.type_id || 1}`;
        },
        answer() {
            return this.currentResponse || {};
        },
    },
    methods: {
        checkScreen() {
            this.isDesktop = window.innerWidth >= 1024;
            if (this.isDesktop) this.showMetadata = true;
        },
        prevQuestion() {
            if (!this.isFirstQuestion) this.currentQuestionIndex--;
        },
        nextQuestion() {
            if (!this.isLastQuestion) this.currentQuestionIndex++;
        },
        endReview() {
            showConfirm(
                "End Review?",
                "Are you sure you want to end the review session?",
                "Yes, End Review",
                "Cancel",
                {
                    allowOutsideClick: false,
                    allowEscapeKey: false
                }
            ).then((result) => {
                if (result.isConfirmed) {
                    this.$inertia.visit(
                        this.route("assessments", {
                            product: this.product.slug,
                            lesson: this.lesson.slug,
                        })
                    );
                }
            });
        },
    },
    created() {
        this.checkScreen();
        window.addEventListener("resize", this.checkScreen);
    },
    beforeUnmount() {
        window.removeEventListener("resize", this.checkScreen);
    },
};
</script>