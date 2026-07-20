<template>
    <LearnLayout
        :course="course"
        :product="product"
        :page-title="course?.name || 'Lessons'"
        :back-url="route('learn.product', product.slug)"
        back-text="Back to course home"
        :show-blocks-sidebar="false"
        content-class="max-w-7xl mx-auto w-full"
    >
        <div
            :class="
                isDarkMode ? 'min-h-screen bg-gradient-to-br from-gray-900 to-gray-800' : 'min-h-screen bg-gradient-to-br from-slate-50 to-blue-50'
            "
        >
            <!-- Hero Section -->
            <div
                :class="
                    isDarkMode
                        ? 'relative mb-8 overflow-hidden rounded-2xl border border-gray-700 bg-gray-800 shadow-xl'
                        : 'relative mb-8 overflow-hidden rounded-2xl bg-white shadow-xl'
                "
            >
                <div class="absolute inset-0 bg-gradient-to-r from-blue-600 to-purple-600 opacity-5"></div>
                <div class="relative px-8 py-12">
                    <div class="max-w-4xl">
                        <div class="mb-4 flex items-center">
                            <div
                                class="mr-6 flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-r from-blue-500 to-purple-500 shadow-lg"
                            >
                                <svg class="h-8 w-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path
                                        stroke-linecap="round"
                                        stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"
                                    ></path>
                                </svg>
                            </div>
                            <div>
                                <h1 :class="isDarkMode ? 'mb-2 text-4xl font-bold text-white' : 'mb-2 text-4xl font-bold text-gray-900'">
                                    {{ course.name }}
                                </h1>
                                <p :class="isDarkMode ? 'text-lg text-gray-300' : 'text-lg text-gray-600'">
                                    {{ course.code }} - Practice Quiz Modules
                                </p>
                            </div>
                        </div>

                        <!-- Overall Progress Stats -->
                        <div class="mt-8 grid grid-cols-1 gap-6 md:grid-cols-4">
                            <div class="rounded-xl bg-gradient-to-r from-green-500 to-emerald-500 p-6 text-white">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-green-100">Total Questions</p>
                                        <p class="text-3xl font-bold">{{ overallStats.totalQuestions }}</p>
                                    </div>
                                    <div class="rounded-lg bg-white/20 p-3">
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-xl bg-gradient-to-r from-blue-500 to-cyan-500 p-6 text-white">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-blue-100">Completed</p>
                                        <p class="text-3xl font-bold">{{ overallStats.totalCompleted }}</p>
                                    </div>
                                    <div class="rounded-lg bg-white/20 p-3">
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M5 13l4 4L19 7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-xl bg-gradient-to-r from-purple-500 to-pink-500 p-6 text-white">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-purple-100">Progress</p>
                                        <p class="text-3xl font-bold">{{ overallStats.overallProgress }}%</p>
                                    </div>
                                    <div class="rounded-lg bg-white/20 p-3">
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path d="M13 10V3L4 14h7v7l9-11h-7z" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <div class="rounded-xl bg-gradient-to-r from-orange-500 to-red-500 p-6 text-white">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <p class="text-sm font-medium text-orange-100">Accuracy</p>
                                        <p class="text-3xl font-bold">{{ overallStats.overallAccuracy }}%</p>
                                    </div>
                                    <div class="rounded-lg bg-white/20 p-3">
                                        <svg class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
                                            <path
                                                d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"
                                            />
                                        </svg>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Domain Cards Grid -->
            <div class="grid grid-cols-1 gap-8">
                <div v-for="domain in filteredDomains" :key="domain.id" class="group">
                    <!-- Domain Header Card -->
                    <div
                        :class="
                            isDarkMode
                                ? 'overflow-hidden rounded-2xl border border-gray-700 bg-gray-800 shadow-lg transition-all duration-300 hover:shadow-xl'
                                : 'overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-lg transition-all duration-300 hover:shadow-xl'
                        "
                    >
                        <div class="p-8">
                            <div
                                class="flex cursor-pointer items-center justify-between"
                                @click="toggleDomain(domain.id)"
                                @keydown.enter.prevent="toggleDomain(domain.id)"
                                @keydown.space.prevent="toggleDomain(domain.id)"
                                role="button"
                                tabindex="0"
                            >
                                <div class="flex items-center space-x-6">
                                    <div
                                        class="flex h-16 w-16 items-center justify-center rounded-xl bg-gradient-to-r from-blue-500 to-purple-500 text-xl font-bold text-white shadow-lg"
                                    >
                                        {{ domain.number }}
                                    </div>
                                    <div>
                                        <h2 :class="isDarkMode ? 'mb-2 text-2xl font-bold text-white' : 'mb-2 text-2xl font-bold text-gray-900'">
                                            {{ domain.name }}
                                        </h2>
                                        <div
                                            :class="
                                                isDarkMode
                                                    ? 'flex items-center space-x-6 text-sm text-gray-300'
                                                    : 'flex items-center space-x-6 text-sm text-gray-600'
                                            "
                                        >
                                            <span class="flex items-center">
                                                <svg class="mr-1 h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                                </svg>
                                                {{ totalQuestions(domain) }} questions
                                            </span>
                                            <span class="flex items-center">
                                                <svg class="mr-1 h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                                    <path d="M5 13l4 4L19 7" />
                                                </svg>
                                                {{ totalCompleted(domain) }} completed
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center space-x-6">
                                    <!-- Progress Circle -->
                                    <div class="relative h-20 w-20">
                                        <svg class="h-20 w-20 -rotate-90 transform" viewBox="0 0 100 100">
                                            <circle
                                                cx="50"
                                                cy="50"
                                                r="45"
                                                :stroke="isDarkMode ? '#374151' : '#e5e7eb'"
                                                stroke-width="8"
                                                fill="transparent"
                                            />
                                            <circle
                                                cx="50"
                                                cy="50"
                                                r="45"
                                                :stroke="getProgressColor(percentCompleted(domain))"
                                                stroke-width="8"
                                                fill="transparent"
                                                :stroke-dasharray="`${(percentCompleted(domain) * 282.74) / 100} 282.74`"
                                                stroke-linecap="round"
                                                class="transition-all duration-500"
                                            />
                                        </svg>
                                        <div class="absolute inset-0 flex items-center justify-center">
                                            <span :class="isDarkMode ? 'text-lg font-bold text-white' : 'text-lg font-bold text-gray-900'"
                                                >{{ percentCompleted(domain) }}%</span
                                            >
                                        </div>
                                    </div>

                                    <!-- Expand Icon -->
                                    <div
                                        class="transform transition-transform duration-300"
                                        :class="expandedDomainIds.includes(domain.id) ? 'rotate-180' : ''"
                                    >
                                        <svg
                                            :class="isDarkMode ? 'h-8 w-8 text-gray-400' : 'h-8 w-8 text-gray-400'"
                                            fill="none"
                                            stroke="currentColor"
                                            viewBox="0 0 24 24"
                                        >
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                                        </svg>
                                    </div>
                                </div>
                            </div>

                            <!-- Progress Bar -->
                            <div class="mt-6">
                                <div
                                    :class="
                                        isDarkMode
                                            ? 'mb-2 flex justify-between text-sm text-gray-300'
                                            : 'mb-2 flex justify-between text-sm text-gray-600'
                                    "
                                >
                                    <span>Overall Progress</span>
                                    <span>{{ percentCorrect(domain) }}% accuracy</span>
                                </div>
                                <div :class="isDarkMode ? 'h-3 w-full rounded-full bg-gray-700' : 'h-3 w-full rounded-full bg-gray-200'">
                                    <div
                                        class="h-3 rounded-full bg-gradient-to-r transition-all duration-500"
                                        :class="getProgressGradient(percentCompleted(domain))"
                                        :style="`width: ${percentCompleted(domain)}%`"
                                    ></div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Lessons Grid (Expanded) -->
                    <div
                        v-show="expandedDomainIds.includes(domain.id)"
                        class="animate-in slide-in-from-top mt-6 grid grid-cols-1 gap-6 duration-300 md:grid-cols-2 lg:grid-cols-3"
                    >
                        <div
                            v-for="lesson in domain.lessons"
                            :key="lesson.id"
                            :class="
                                isDarkMode
                                    ? 'group rounded-xl border border-gray-700 bg-gray-800 shadow-md transition-all duration-300 hover:border-blue-500 hover:shadow-lg'
                                    : 'group rounded-xl border border-gray-100 bg-white shadow-md transition-all duration-300 hover:border-blue-200 hover:shadow-lg'
                            "
                        >
                            <div class="p-6">
                                <!-- Lesson Header -->
                                <div class="mb-4 flex items-start justify-between">
                                    <div class="flex-1">
                                        <div class="mb-2 flex items-center">
                                            <span
                                                class="mr-3 inline-flex items-center rounded-full bg-blue-100 px-3 py-1 text-xs font-medium text-blue-800"
                                            >
                                                {{ domain.number }}.{{ lesson.number }}
                                            </span>
                                            <div class="flex items-center" :class="getLessonStatusClass(lesson)">
                                                <svg class="mr-1 h-4 w-4" fill="currentColor" viewBox="0 0 24 24">
                                                    <path v-if="isFullyCompleted(lesson)" d="M5 13l4 4L19 7" />
                                                    <path v-else-if="isLessonStarted(lesson)" d="M13 10V3L4 14h7v7l9-11h-7z" />
                                                    <circle v-else cx="12" cy="12" r="10" />
                                                </svg>
                                                <span class="text-xs font-medium">
                                                    {{ getLessonStatusText(lesson) }}
                                                </span>
                                            </div>
                                        </div>
                                        <h3
                                            :class="
                                                isDarkMode
                                                    ? 'text-lg font-semibold text-white transition-colors group-hover:text-blue-400'
                                                    : 'text-lg font-semibold text-gray-900 transition-colors group-hover:text-blue-600'
                                            "
                                        >
                                            {{ lesson.code }}
                                        </h3>
                                    </div>
                                </div>

                                <!-- Lesson Stats -->
                                <div class="mb-6 grid grid-cols-2 gap-4">
                                    <div :class="isDarkMode ? 'rounded-lg bg-gray-700 p-3 text-center' : 'rounded-lg bg-gray-50 p-3 text-center'">
                                        <p :class="isDarkMode ? 'text-2xl font-bold text-white' : 'text-2xl font-bold text-gray-900'">
                                            {{ lesson.questions_count }}
                                        </p>
                                        <p :class="isDarkMode ? 'text-xs text-gray-300' : 'text-xs text-gray-600'">Questions</p>
                                    </div>
                                    <div :class="isDarkMode ? 'rounded-lg bg-gray-700 p-3 text-center' : 'rounded-lg bg-gray-50 p-3 text-center'">
                                        <p class="text-2xl font-bold" :class="getAccuracyColorClass(lessonCorrectPercentage(lesson))">
                                            {{ lessonCorrectPercentage(lesson) }}%
                                        </p>
                                        <p :class="isDarkMode ? 'text-xs text-gray-300' : 'text-xs text-gray-600'">Accuracy</p>
                                    </div>
                                </div>

                                <!-- Progress Bar -->
                                <div class="mb-6">
                                    <div
                                        :class="
                                            isDarkMode
                                                ? 'mb-2 flex justify-between text-sm text-gray-300'
                                                : 'mb-2 flex justify-between text-sm text-gray-600'
                                        "
                                    >
                                        <span>Progress</span>
                                        <span>{{ completedCount(lesson) }}/{{ lesson.questions_count }}</span>
                                    </div>
                                    <div :class="isDarkMode ? 'h-2 w-full rounded-full bg-gray-700' : 'h-2 w-full rounded-full bg-gray-200'">
                                        <div
                                            class="h-2 rounded-full transition-all duration-500"
                                            :class="getProgressColorClass(lessonCompletionPercentage(lesson))"
                                            :style="`width: ${lessonCompletionPercentage(lesson)}%`"
                                        ></div>
                                    </div>
                                </div>

                                <!-- Action Button -->
                                <Link
                                    :href="getLessonUrl(lesson)"
                                    class="inline-flex w-full transform items-center justify-center rounded-xl border border-transparent px-6 py-3 text-base font-medium text-white shadow-md transition-all duration-200 hover:-translate-y-0.5 hover:shadow-lg focus:ring-2 focus:ring-offset-2 focus:outline-none"
                                    :class="getLessonButtonClass(lesson)"
                                >
                                    <svg class="mr-2 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            v-if="isFullyCompleted(lesson)"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M9 5l7 7-7 7"
                                        />
                                        <path
                                            v-else-if="isLessonStarted(lesson)"
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a2 2 0 011.414.586l.828.828a2 2 0 002.828 0l.828-.828a2 2 0 011.414-.586H18M7 9a2 2 0 012-2h6a2 2 0 012 2v10a2 2 0 01-2 2H9a2 2 0 01-2-2V9z"
                                        />
                                        <path
                                            v-else
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="2"
                                            d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1.586a2 2 0 011.414.586l.828.828a2 2 0 002.828 0l.828-.828a2 2 0 011.414-.586H18M7 9a2 2 0 012-2h6a2 2 0 012 2v10a2 2 0 01-2 2H9a2 2 0 01-2-2V9z"
                                        />
                                    </svg>
                                    {{ getLessonButtonText(lesson) }}
                                </Link>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>

<script setup>
import { useTheme } from '@/composables/useTheme';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { Link } from '@inertiajs/vue3';
import { computed, ref } from 'vue';

const { isDark } = useTheme();
const isDarkMode = isDark;

const props = defineProps({
    product: Object,
    course: Object,
    latestAssessments: Object,
});

const expandedDomainIds = ref([]);

const filteredDomains = computed(() => {
    const domains = props.course?.domains || [];
    return domains.filter((d) => d.lessons?.length > 0);
});

const toggleDomain = (id) => {
    if (expandedDomainIds.value.includes(id)) {
        expandedDomainIds.value = expandedDomainIds.value.filter((i) => i !== id);
    } else {
        expandedDomainIds.value.push(id);
    }
};

// Utility functions
const getAssessment = (lesson) => props.latestAssessments[lesson.id] || null;

const completedCount = (lesson) => {
    const assessment = getAssessment(lesson);
    return assessment ? assessment.responses.length : 0;
};

const correctCount = (lesson) => {
    const assessment = getAssessment(lesson);
    return assessment ? assessment.responses.filter((s) => s.is_correct).length : 0;
};

const lessonCompletionPercentage = (lesson) => {
    return lesson.questions_count > 0 ? Math.round((completedCount(lesson) / lesson.questions_count) * 100) : 0;
};

const lessonCorrectPercentage = (lesson) => {
    const completed = completedCount(lesson);
    return completed > 0 ? Math.round((correctCount(lesson) / completed) * 100) : 0;
};

const isLessonStarted = (lesson) => completedCount(lesson) > 0;
const isFullyCompleted = (lesson) => completedCount(lesson) === lesson.questions_count && lesson.questions_count > 0;

// Domain aggregates
const totalQuestions = (domain) => domain.lessons.reduce((sum, l) => sum + l.questions_count, 0);

const totalCompleted = (domain) => domain.lessons.reduce((sum, l) => sum + completedCount(l), 0);

const percentCompleted = (domain) => {
    const questions = totalQuestions(domain);
    return questions ? Math.round((totalCompleted(domain) / questions) * 100) : 0;
};

const percentCorrect = (domain) => {
    const completed = totalCompleted(domain);
    const correct = domain.lessons.reduce((sum, l) => sum + correctCount(l), 0);
    return completed ? Math.round((correct / completed) * 100) : 0;
};

// Overall statistics
const overallStats = computed(() => {
    const domains = props.course?.domains || [];
    const allTotalQuestions = domains.reduce((sum, domain) => sum + totalQuestions(domain), 0);
    const allTotalCompleted = domains.reduce((sum, domain) => sum + totalCompleted(domain), 0);
    const allTotalCorrect = domains.reduce((sum, domain) => {
        return sum + domain.lessons.reduce((lessonSum, lesson) => lessonSum + correctCount(lesson), 0);
    }, 0);

    return {
        totalQuestions: allTotalQuestions,
        totalCompleted: allTotalCompleted,
        overallProgress: allTotalQuestions > 0 ? Math.round((allTotalCompleted / allTotalQuestions) * 100) : 0,
        overallAccuracy: allTotalCompleted > 0 ? Math.round((allTotalCorrect / allTotalCompleted) * 100) : 0,
    };
});

// Styling helper functions
const getProgressColor = (percentage) => {
    if (percentage >= 80) return '#10b981'; // green
    if (percentage >= 60) return '#f59e0b'; // yellow
    if (percentage >= 40) return '#f97316'; // orange
    return '#ef4444'; // red
};

const getProgressGradient = (percentage) => {
    if (percentage >= 80) return 'from-green-400 to-green-600';
    if (percentage >= 60) return 'from-yellow-400 to-yellow-600';
    if (percentage >= 40) return 'from-orange-400 to-orange-600';
    return 'from-red-400 to-red-600';
};

const getProgressColorClass = (percentage) => {
    if (percentage >= 80) return 'bg-gradient-to-r from-green-400 to-green-600';
    if (percentage >= 60) return 'bg-gradient-to-r from-yellow-400 to-yellow-600';
    if (percentage >= 40) return 'bg-gradient-to-r from-orange-400 to-orange-600';
    return 'bg-gradient-to-r from-red-400 to-red-600';
};

const getAccuracyColorClass = (percentage) => {
    if (percentage >= 80) return 'text-green-600';
    if (percentage >= 60) return 'text-yellow-600';
    if (percentage >= 40) return 'text-orange-600';
    return 'text-red-600';
};

const getLessonStatusClass = (lesson) => {
    if (isFullyCompleted(lesson)) return 'text-green-600';
    if (isLessonStarted(lesson)) return 'text-blue-600';
    return 'text-gray-400';
};

const getLessonStatusText = (lesson) => {
    if (isFullyCompleted(lesson)) return 'Complete';
    if (isLessonStarted(lesson)) return 'In Progress';
    return 'Not Started';
};

const getLessonButtonClass = (lesson) => {
    if (isFullyCompleted(lesson)) return 'bg-gradient-to-r from-green-500 to-green-600 hover:from-green-600 hover:to-green-700 focus:ring-green-500';
    if (isLessonStarted(lesson)) return 'bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 focus:ring-blue-500';
    return 'bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 focus:ring-gray-500';
};

const getLessonButtonText = (lesson) => {
    if (isFullyCompleted(lesson)) return 'Review';
    if (isLessonStarted(lesson)) return 'Continue';
    return 'Start Quiz';
};

const getLessonUrl = (lesson) => {
    // For now, always go to the quiz page
    // In the future, we can check if there's an existing assessment to review
    return route('learn.lessons.quiz.show', {
        product: props.product.slug,
        lesson: lesson.slug,
    });
};
</script>

<style scoped>
@keyframes slide-in-from-top {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.animate-in {
    animation: slide-in-from-top 0.3s ease-out;
}

.slide-in-from-top {
    animation-name: slide-in-from-top;
}
</style>
