<template>
    <div>
        <nav class="fixed top-0 left-0 w-full bg-white shadow-md z-10">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex justify-between h-16 items-center">
                    <h1 class="text-xl font-bold text-gray-800">
                        {{ product.name }} - Review
                    </h1>

                    <Link
                        :href="route('exam.index', { product: product.slug })"
                        class="text-sm px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded font-semibold"
                    >
                        End Review
                    </Link>
                </div>
            </div>
        </nav>

        <div class="pt-20 pb-16">
            <div class="p-12 w-full flex flex-col">
                <div class="question w-full text-base" v-if="question">
                    <div class="mb-4">
                        Question {{ currentIndex + 1 }} / {{ questions.length }}
                    </div>
                    <component
                        :is="`Type${question.type_id}`"
                        :question="question"
                        :answer="answer"
                    />
                </div>
            </div>

            <div
                class="fixed bottom-0 w-full bg-white bg-opacity-50 backdrop-blur-lg p-4 border-t border-gray-300 shadow"
            >
                <div
                    class="container mx-auto flex justify-between items-center max-w-screen-xl"
                >
                    <!-- Previous -->
                    <button
                        class="text-white py-2 px-4 rounded"
                        :class="
                            currentIndex === 0
                                ? 'bg-gray-300 cursor-not-allowed'
                                : 'bg-green-500 hover:bg-green-600'
                        "
                        :disabled="currentIndex === 0"
                        @click="prev"
                    >
                        Previous
                    </button>

                    <!-- Next or Finish -->
                    <div>
                        <button
                            v-if="currentIndex < questions.length - 1"
                            class="text-white py-2 px-4 rounded bg-green-500 hover:bg-green-600"
                            @click="next"
                        >
                            Next
                        </button>
                        <button
                            v-else
                            class="text-white py-2 px-4 rounded bg-blue-500 hover:bg-blue-600"
                            @click="finishReview"
                        >
                            Finish
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import Type1 from "@/components/quiz-types/Type1.vue";
import Type2 from "@/components/quiz-types/Type2.vue";
import Type3 from "@/components/quiz-types/Type3.vue";
import Type4 from "@/components/quiz-types/Type4.vue";
import Type5 from "@/components/quiz-types/Type5.vue";
import { usePage, Link } from "@inertiajs/vue3";

export default {
    components: {
        Link,
        Type1,
        Type2,
        Type4,
        Type5,
    },
    props: {
        questions: Array,
        answers: Array,
        product: Object,
        lesson: Object,
    },
    data() {
        return {
            currentIndex: 0,
        };
    },
    computed: {
        question() {
            return this.questions[this.currentIndex];
        },
        answer() {
            return (
                this.answers.find(
                    (ans) => ans.question_id === this.question?.id
                ) || {}
            );
        },
    },
    methods: {
        prev() {
            if (this.currentIndex > 0) this.currentIndex--;
        },
        next() {
            if (this.currentIndex < this.questions.length - 1)
                this.currentIndex++;
        },
        finishReview() {
            this.$inertia.visit(
                this.route("exam.index", {
                    product: this.product.slug,
                })
            );
        },
    },
};
</script>
