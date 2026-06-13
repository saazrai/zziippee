<template>
    <div class="space-y-6">
        <!-- Course Title -->
        <div class="bg-white shadow rounded-xl p-6">
            <div class="flex items-center justify-between">
                <h1 class="ml-4 font-bold text-gray-800">
                    <span class="block text-xl sm:hidden">{{ course.code }}</span>
                    <span class="hidden text-xl md:text-2xl sm:block">{{ course.name }}</span>
                </h1>
            </div>
        </div>
        <!-- Exam Info Table -->
        <div class="bg-white backdrop-blur-md border border-white/30 shadow-[0_8px_32px_0_rgba(0,0,0,0.1)] rounded-xl">
            <!--<div
                class="inline-flex mx-8 -mt-8 mb-6 rounded-xl bg-gradient-to-tr from-[#49a3f1] to-[#1A73E8] px-6 shadow-[0_4px_20px_0_rgba(0,0,0,0.14),0_7px_10px_-5px_#7b809a] h-16 items-center w-auto"
            >
                <div class="flex items-center justify-between">
                    <h1 class="ml-4 text-xl font-bold text-white block lg:hidden">
                        {{ course.code }}
                    </h1>
                    <h1 class="ml-4 text-xl font-bold text-white hidden lg:block">
                        {{ course.name }}
                    </h1>
                </div>
            </div>-->
            <div class="p-6">
                <div class="overflow-x-auto">
                <table class="w-full table-auto text-left">
                    <thead class="text-gray-600 font-bold border-b">
                        <tr class="pb-3">
                            <th>Exam Name</th>
                            <th>Exam Length</th>
                            <th>Exam Duration</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody class="text-gray-800 font-medium">
                        <tr>
                            <td class="py-2">{{ course.code }}</td>
                            <td class="py-2">
                                {{ course.exam_setting.length }} questions
                            </td>
                            <td class="py-2">
                                {{ course.exam_setting.duration }} mins
                            </td>
                            <td class="py-2 text-center">
                                <div class="flex justify-center">
                                    <Link
                                        :href="
                                            route('learn.exams.index', {
                                                product: product.slug,
                                            })
                                        "
                                        class="bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white px-6 py-3 rounded-lg text-sm font-semibold shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-105"
                                    >
                                        Go To Exams
                                    </Link>
                                </div>
                            </td>
                        </tr>
                    </tbody>
                </table>
                </div>
            </div>
        </div>

        <template v-if="selectedExam">
            <!-- Progress Bar -->
            <div class="max-w-4xl mx-auto flex items-center gap-4 mb-6">
                <div
                    class="text-3xl font-bold text-gray-700 w-[60px] text-right"
                >
                    {{ summary.answeredPercent }}%
                </div>
                <div
                    class="relative flex-1 h-5 bg-gray-200 rounded-full overflow-hidden shadow"
                >
                    <div
                        class="absolute top-0 left-0 h-full transition-all duration-500"
                        :class="progressBarColor"
                        :style="{ width: `${summary.answeredPercent}%` }"
                    ></div>
                    <div
                        class="absolute inset-0 flex items-center justify-center z-10 text-sm font-medium text-black"
                    >
                        {{ summary.answered }} out of
                        {{ summary.totalQuestions }} questions answered
                    </div>
                </div>
            </div>

            <!-- Summary Card -->
            <div
                class="w-full max-w-4xl mx-auto flex flex-col md:flex-row items-start bg-white p-6 rounded-xl shadow mb-8 gap-4"
            >
                <!-- Score Box -->
                <div
                    class="bg-gray-100 flex flex-col items-center justify-center w-full md:w-1/3 h-40 rounded"
                >
                    <div
                        class="text-5xl font-bold"
                        :class="
                            summary.correctPercent >=
                            (product?.course?.exam_setting?.percentage ?? 70)
                                ? 'text-green-600'
                                : 'text-rose-500'
                        "
                    >
                        {{ summary.correctPercent }}%
                    </div>
                    <div class="text-xl text-gray-600">Correct</div>
                </div>

                <!-- Metadata -->
                <div class="w-full md:w-[70%] text-sm text-gray-800 space-y-3">
                    <div class="flex justify-between">
                        <span class="font-medium w-1/3 text-right"
                            >Exam Date:</span
                        >
                        <span class="w-2/3 text-left font-semibold ml-2">{{
                            formatDate(selectedExam.updated_at)
                        }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium w-1/3 text-right"
                            >Total duration:</span
                        >
                        <span class="w-2/3 text-left font-semibold ml-2">{{
                            formatTime(summary.totalDuration)
                        }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium w-1/3 text-right"
                            >Avg. answer time:</span
                        >
                        <span class="w-2/3 text-left font-semibold ml-2">{{
                            formatTime(summary.average)
                        }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium w-1/3 text-right"
                            >Avg. Correct answer time:</span
                        >
                        <span class="w-2/3 text-left font-semibold ml-2">{{
                            formatTime(summary.avgCorrect)
                        }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="font-medium w-1/3 text-right"
                            >Avg. Incorrect answer time:</span
                        >
                        <span class="w-2/3 text-left font-semibold ml-2">{{
                            formatTime(summary.avgIncorrect)
                        }}</span>
                    </div>
                </div>
            </div>

            <!-- Actions -->
            <div class="flex justify-center gap-4 mt-6">
                <Link
                    v-if="summary.answeredPercent < 100 && resumeAllowed"
                    :href="
                        selectedExam.is_one_by_one
                            ? route('quiz.course', {
                                product: product.slug,
                                assessment: selectedExam.id,
                            })
                            : route('exam.resume', {
                                product: product.slug,
                                assessment: selectedExam.id,
                            })
                    "
                    class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded text-sm font-medium text-center"
                    :method="selectedExam.is_one_by_one ? 'get' : 'post'"
                >
                    Resume Exam
                </Link>
                <Link
                    v-if="summary.answeredPercent > 10"
                    :href="
                        route('exam.review', [product.slug, selectedExam.id])
                    "
                    class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded text-sm font-medium text-center"
                >
                    Review Exam
                </Link>
            </div>

            <!-- Assessment History Table -->
            <div v-if="attempts.length > 0" class="w-full mt-8">
                <div class="bg-white w-full shadow rounded-xl overflow-hidden">
                    <h2 class="text-lg font-semibold px-8 py-4">
                        Previous Attempts
                    </h2>

                    <table
                        class="w-full overflow-hidden divide-y divide-gray-200"
                    >
                        <thead class="uppercase text-xs text-gray-500">
                            <tr>
                                <th class="px-8 py-2 border-b text-left">
                                    Date
                                </th>
                                <th class="px-4 py-2 border-b text-left">
                                    Attempted
                                </th>
                                <th class="px-4 py-2 border-b text-left">
                                    Score
                                </th>
                                <th
                                    class="px-4 py-2 border-b text-left hidden md:table-cell"
                                >
                                    Total Duration
                                </th>
                                <th
                                    class="px-4 py-2 border-b text-left hidden md:table-cell"
                                >
                                    Avg. Answer Time
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr
                                v-for="(item, index) in attempts"
                                :key="item.id"
                                @click="selectExam(item)"
                                :class="[
                                    'cursor-pointer transition rounded-xl text-xs',
                                    selectedExam?.id === item.id
                                        ? 'bg-blue-100 text-gray-800 shadow font-semibold shadow-inner'
                                        : 'hover:bg-gray-50 text-gray-600',
                                ]"
                            >
                                <td class="px-8 py-2 border-b py-3">
                                    {{
                                        new Date(
                                            item.updated_at
                                        ).toLocaleString()
                                    }}
                                </td>
                                <td class="px-4 py-2 border-b">
                                    {{ item.answers?.length || 0 }}
                                </td>
                                <td class="px-4 py-2 border-b">
                                    {{ item.score_percentage }}%
                                </td>
                                <td
                                    class="px-4 py-2 border-b hidden md:table-cell"
                                >
                                    {{ formatTime(item.total_duration) }}
                                </td>
                                <td
                                    class="px-4 py-2 border-b hidden md:table-cell"
                                >
                                    {{ formatTime(item.average_answer_time) }}
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </template>

        <!-- No Previous Attempts -->
        <div v-else class="text-center mt-12 text-gray-600">
            <p class="text-xl font-medium">
                No previous exam attempts yet. Start your first exam above.
            </p>
        </div>
    </div>
</template>

<script>
import { ref, computed } from "vue";
import { usePage, Link } from "@inertiajs/vue3";
import Layout from "@/layouts/LearnLayout.vue";

export default {
    layout: Layout,
    components: { Link },
    setup() {
        const page = usePage();
        const product = page.props.product;
        const course = page.props.course;
        const component = page.props.component;
        const attempts = page.props.examAssessments;

        const selectedExam = ref(
            attempts.length
                ? [...attempts].sort(
                      (a, b) => new Date(b.updated_at) - new Date(a.updated_at)
                  )[0]
                : null
        );

        const selectExam = (exam) => {
            selectedExam.value = exam;
        };

        const summary = computed(() => {
            if (!selectedExam.value) return {};
            const total = selectedExam.value?.answers?.length || 0;
            const correct =
                selectedExam.value?.answers?.filter((s) => s.is_correct)
                    .length || 0;
            const totalDuration = selectedExam.value?.total_duration || 0;
            const totalQuestions =
                selectedExam.value?.length ||
                selectedExam.value?.answers?.length ||
                0;
            const answeredPercent =
                totalQuestions > 0
                    ? Math.round((total / totalQuestions) * 100)
                    : 0;

            return {
                total,
                answered: total,
                totalDuration,
                answeredPercent,
                totalQuestions,
                correctPercent: total ? Math.round((correct / total) * 100) : 0,
                average: total > 0 ? (totalDuration / total).toFixed(0) : 0,
                avgCorrect:
                    correct > 0
                        ? (
                              selectedExam.value.answers
                                  .filter((s) => s.is_correct)
                                  .reduce((sum, s) => sum + s.duration, 0) /
                              correct
                          ).toFixed(0)
                        : "0",
                avgIncorrect:
                    total - correct > 0
                        ? (
                              selectedExam.value.answers
                                  .filter((s) => !s.is_correct)
                                  .reduce((sum, s) => sum + s.duration, 0) /
                              (total - correct)
                          ).toFixed(0)
                        : "0",
            };
        });

        const formatTime = (seconds) => {
            if (!seconds || isNaN(seconds)) return "00:00";

            const h = Math.floor(seconds / 3600);
            const m = Math.floor((seconds % 3600) / 60);
            const s = Math.floor(seconds % 60);

            const mm = String(m).padStart(2, "0");
            const ss = String(s).padStart(2, "0");

            return h > 0 ? `${h}:${mm}:${ss}` : `${mm}:${ss}`;
        };

        const formatDate = (dateStr) => {
            const date = new Date(dateStr);
            return date.toLocaleString("en-US", {
                dateStyle: "medium",
                timeStyle: "short",
            });
        };

        const progressBarColor = computed(() => {
            const p = summary.value.answeredPercent || 0;
            if (p === 100) return "bg-green-500";
            if (p > 50) return "bg-blue-500";
            return "bg-yellow-400";
        });

        // Resume allowed if duration used is less than allowed duration (in seconds)
        const resumeAllowed = computed(() => {
            const durationUsed = selectedExam.value?.total_duration || 0;
            const maxDuration = (course?.exam_setting?.duration || 0) * 60;
            return durationUsed < maxDuration;
        });

        return {
            product,
            course,
            component,
            attempts,
            selectedExam,
            selectExam,
            summary,
            formatTime,
            formatDate,
            progressBarColor,
            resumeAllowed,
        };
    },
};
</script>
