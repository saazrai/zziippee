<template>
    <div class="min-h-screen bg-[#f6f6f6] flex flex-col">
        <!-- Navbar -->
        <nav
            class="bg-white shadow px-4 sm:px-8 py-3 sm:py-4 flex items-center justify-between gap-4"
        >
            <div
                class="md:text-base xl:text-xl font-semibold text-gray-700 truncate"
            >
                {{ course.name }}
            </div>
            <Timer
                ref="timer"
                :maxDuration="course.exam_setting.duration * 60"
                :initialElapsed="practice.total_duration"
                @time-up="handleTimeUp"
            />
            <div class="w-full sm:w-auto text-right">
                <button
                    @click="pauseExam(false)"
                    class="w-full sm:w-auto px-4 py-2 bg-gray-300 hover:bg-gray-400 rounded text-gray-800 font-medium mt-2 sm:mt-0"
                >
                    Pause Exam
                </button>
            </div>
        </nav>

        <!-- Progress -->
        <div
            class="bg-white shadow px-4 sm:px-8 py-3 flex items-center justify-between gap-4"
        >
            <div class="text-gray-700 font-semibold text-sm">
                Question {{ currentQuestionIndex + 1 }} / {{ questions.length }}
            </div>
            <div class="flex-grow">
                <div
                    class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden"
                >
                    <div
                        class="bg-blue-400 h-2.5 transition-all duration-300"
                        :style="{ width: `${progress}%` }"
                    ></div>
                </div>
            </div>
        </div>

        <!-- Question -->
        <div
            class="bg-white shadow mx-4 sm:mx-8 my-6 rounded-md flex-1 overflow-hidden"
        >
            <div class="flex flex-col md:flex-row h-full">
                <div class="p-6 sm:p-8 flex-1">
                    <component
                        :is="currentQuestionComponent"
                        :question="question"
                        :answer="answer"
                        @selected="selected"
                    />
                </div>
            </div>
        </div>

        <!-- Footer -->
        <div
            class="bg-white shadow py-4 px-4 sm:px-8 flex flex-col sm:flex-row justify-between gap-4"
        >
            <button
                @click="prevQuestion"
                :disabled="isFirstQuestion"
                :class="[
                    'px-4 py-2 rounded',
                    isFirstQuestion
                        ? 'bg-gray-300'
                        : 'bg-green-500 hover:bg-green-600',
                    'text-white',
                ]"
            >
                Previous
            </button>
            <div
                class="flex flex-col sm:flex-row sm:space-x-2 space-y-2 sm:space-y-0"
            >
                <button
                    v-if="!isLastQuestion"
                    @click="submitAnswer"
                    :disabled="!hasSelection"
                    :class="[
                        'px-4 py-2 rounded',
                        hasSelection
                            ? 'bg-blue-500 hover:bg-blue-600'
                            : 'bg-gray-300',
                        'text-white',
                    ]"
                >
                    Submit
                </button>
                <button
                    v-if="isLastQuestion"
                    @click="submitAndFinish"
                    :disabled="!hasSelection"
                    :class="[
                        'px-4 py-2 rounded',
                        hasSelection
                            ? 'bg-red-500 hover:bg-red-600'
                            : 'bg-gray-300',
                        'text-white',
                    ]"
                >
                    Finish Exam
                </button>
            </div>
        </div>
    </div>
</template>

<script>
import { Link } from "@inertiajs/vue3";
import { showConfirm } from "@/utils/dialog-service";
import Timer from "@/components/QuizTimer.vue";
import Type1 from "@/components/quiz-types/Type1.vue";
import Type2 from "@/components/quiz-types/Type2.vue";
import Type4 from "@/components/quiz-types/Type4.vue";
import Type5 from "@/components/quiz-types/Type5.vue";
import axios from "axios";

export default {
    components: { Link, Timer, Type1, Type2, Type4, Type5 },
    props: {
        course: Object,
        questions: Array,
        product: Object,
        practice: Object,
    },
    data() {
        return {
            currentQuestionIndex: 0,
            selectedOptions: [],
            answers: [],
            answer: this.initialAnswer(),
        };
    },
    computed: {
        question() {
            return this.questions[this.currentQuestionIndex];
        },
        progress() {
            return (
                ((this.currentQuestionIndex + 1) / this.questions.length) * 100
            );
        },
        isFirstQuestion() {
            return this.currentQuestionIndex === 0;
        },
        isLastQuestion() {
            return this.currentQuestionIndex === this.questions.length - 1;
        },
        currentQuestionComponent() {
            return `Type${this.question?.type_id || 1}`;
        },
        hasSelection() {
            // Special handling for Type4 (drag and drop ordering) questions
            if (this.question?.type_id === 4) {
                // For Type4, allow submit when at least one option has been moved to target area
                return (
                    Array.isArray(this.selectedOptions) &&
                    this.selectedOptions.length > 0
                );
            }
            
            // Default handling for other question types
            return Array.isArray(this.selectedOptions)
                ? this.selectedOptions.length > 0
                : !!this.selectedOptions;
        },
    },
    mounted() {
        const sessions = this.practice.sessions || [];

        this.answers = this.questions.map((q) => {
            const session = sessions.find((s) => s.question_id === q.id);
            if (session) {
                return {
                    question_id: q.id,
                    answerable_id: this.practice.practiceable_id,
                    answerable_type: "App\\Models\\Course",
                    selected_options: session.selected_options,
                    duration: session.duration,
                    is_correct: session.is_correct,
                };
            }
            return null;
        });

        const firstUnansweredIndex = this.answers.findIndex((a) => a === null);
        this.currentQuestionIndex =
            firstUnansweredIndex !== -1 ? firstUnansweredIndex : 0;

        this.loadAnswer();
    },
    methods: {
        initialAnswer() {
            return {
                question_id: null,
                answerable_id: null,
                answerable_type: "App\\Models\\Course",
                selected_options: [],
                duration: 0,
                is_correct: false,
            };
        },
        selected(options) {
            this.selectedOptions = options;
        },
        loadAnswer() {
            const question = this.questions[this.currentQuestionIndex];
            const cached = this.answers[this.currentQuestionIndex];
            if (cached) {
                this.answer = { ...cached };
                this.selectedOptions = Array.isArray(cached.selected_options)
                    ? cached.selected_options
                    : [cached.selected_options];
            } else {
                this.resetAnswer(question.id);
            }
        },
        verifyAnswer(correct, selected) {
            const normalize = (val) => {
                if (!val) return [];
                if (typeof val === "string") return [val];
                if (Array.isArray(val)) return val;
                return [];
            };

            const correctArray = normalize(correct).sort();
            const selectedArray = normalize(selected).sort();

            if (correctArray.length !== selectedArray.length) return false;

            return correctArray.every(
                (val, index) => val === selectedArray[index]
            );
        },
        resetAnswer(questionId) {
            this.answer = this.initialAnswer();
            this.answer.question_id = questionId;
            this.answer.answerable_id = this.practice.practiceable_id;
            this.selectedOptions = [];
        },
        prepareAnswer() {
            this.answer.question_id = this.question.id;
            this.answer.answerable_id = this.practice.practiceable_id;
            this.answer.duration = this.$refs.timer?.questionTimer || 0;
            this.answer.selected_options = this.selectedOptions;
            this.answer.is_correct = this.verifyAnswer(
                this.question.correct_options,
                this.selectedOptions
            );
        },
        saveAnswer() {
            const idx = this.currentQuestionIndex;
            this.answers[idx] = { ...this.answer };
        },
        submitAnswer() {
            this.prepareAnswer();
            this.saveAnswer();
            this.nextQuestion();
        },
        submitAndFinish() {
            // ⏸️ Pause all timers before anything else
            if (this.$refs.timer?.pause) {
                this.$refs.timer.pause();
            }

            showConfirm(
                "Are you sure?",
                "Do you want to finish the exam?",
                "Yes, Finish Exam!",
                "Cancel",
            ).then((result) => {
                if (result.isConfirmed) {
                    this.prepareAnswer();
                    this.saveAnswer();
                    this.finalSubmit();
                } else {
                    // ✅ Resume only if user cancels
                    if (this.$refs.timer?.resume) {
                        this.$refs.timer.resume();
                    }
                }
            });
        },
        prevQuestion() {
            if (!this.isFirstQuestion) {
                this.currentQuestionIndex--;
                this.loadAnswer();
            }
        },
        nextQuestion() {
            if (!this.isLastQuestion) {
                this.currentQuestionIndex++;
                this.loadAnswer();
            }
        },
        async finalSubmit() {
            const totalDuration = this.$refs.timer?.totalTimer || 0;

            const filteredAnswers = this.answers.filter((ans) => {
                const selected = ans?.selected_options;
                return Array.isArray(selected)
                    ? selected.length > 0
                    : !!selected;
            });

            try {
                await axios.post(
                    this.route("practice.store", [this.product.slug]),
                    {
                        practiceable_id: this.product.course_id,
                        practiceable_type: "App\\Models\\Course",
                        product_slug: this.product.slug,
                        answers: filteredAnswers,
                        total_duration: totalDuration,
                        practice_id: this.practice.id,
                    }
                );

                this.$inertia.visit(
                    this.route("exam.index", {
                        product: this.product.slug
                    })
                );
            } catch (error) {
                console.error("Error submitting exam:", error);
            }
        },
        handleTimeUp() {
            this.finalSubmit();
        },
        pauseExam(isAuto = false) {
            // ⏸️ Pause all timers before anything else
            if (this.$refs.timer?.pause) {
                this.$refs.timer.pause();
            }

            if (isAuto) {
                this.prepareAnswer();
                this.saveAnswer();
                this.finalSubmit(true);
            } else {
                showConfirm(
                    "Pause Exam?",
                    "You can resume the exam later from the results page.",
                    "Yes, Pause it!",
                    "Continue Exam",
                ).then((result) => {
                    if (result.isConfirmed) {
                        this.prepareAnswer();
                        this.saveAnswer();
                        this.finalSubmit(true);
                    } else {
                        // ✅ Resume only if user cancels
                        if (this.$refs.timer?.resume) {
                            this.$refs.timer.resume();
                        }
                    }
                });
            }
        },
        resumeExam() {
            this.$refs.timer?.resume?.();
        },
    },
};
</script>
