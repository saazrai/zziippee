<template>
    <LearnLayout>
        <Head :title="`Review: ${objective.number} ${objective.name}`" />

        <div :class="['flex flex-col gap-6 lg:flex-row', isDarkMode ? 'text-white' : 'text-gray-900']">
            <!-- Left: Product Type Navigation -->
            <ProductTypeNav :product="product" />

            <!-- Right: Main content -->
            <div class="min-w-0 flex-1">
                <!-- Header / Score Card -->
                <div
                    :class="[
                        'mb-8 rounded-2xl border p-8 transition-colors duration-300',
                        isDarkMode ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white',
                    ]"
                >
                    <div class="mb-4 flex items-center space-x-2 text-sm">
                        <Link
                            :href="route('learn.objectives.index', product.slug)"
                            :class="['hover:underline', isDarkMode ? 'text-gray-400' : 'text-gray-500']"
                            >Practice Quizzes</Link
                        >
                        <span :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'">›</span>
                        <Link
                            :href="route('learn.objectives.test.show', [product.slug, objective.slug])"
                            :class="['hover:underline', isDarkMode ? 'text-gray-400' : 'text-gray-500']"
                            >{{ objective.number }}</Link
                        >
                        <span :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'">›</span>
                        <span :class="isDarkMode ? 'text-gray-300' : 'text-gray-700'">Review</span>
                    </div>

                    <h1 :class="['mb-1 text-3xl font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">
                        {{ objective.number }}: {{ objective.name }}
                    </h1>
                    <p :class="['mb-6 text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-500']">{{ domain.name }}</p>

                    <!-- Score Summary -->
                    <div class="mb-6 grid grid-cols-3 gap-6">
                        <div :class="['rounded-xl p-5 text-center', isDarkMode ? 'bg-gray-700' : 'bg-gray-50']">
                            <div :class="['mb-1 text-4xl font-bold', scoreColor]">{{ assessment.score }}%</div>
                            <div :class="['text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-600']">Score</div>
                        </div>
                        <div :class="['rounded-xl p-5 text-center', isDarkMode ? 'bg-green-900/30' : 'bg-green-50']">
                            <div :class="['mb-1 text-4xl font-bold', isDarkMode ? 'text-green-400' : 'text-green-600']">
                                {{ assessment.correct_answers }}
                            </div>
                            <div :class="['text-sm font-medium', isDarkMode ? 'text-green-500' : 'text-green-600']">Correct</div>
                        </div>
                        <div :class="['rounded-xl p-5 text-center', isDarkMode ? 'bg-red-900/30' : 'bg-red-50']">
                            <div :class="['mb-1 text-4xl font-bold', isDarkMode ? 'text-red-400' : 'text-red-600']">
                                {{ assessment.total_questions - assessment.correct_answers }}
                            </div>
                            <div :class="['text-sm font-medium', isDarkMode ? 'text-red-500' : 'text-red-600']">Incorrect</div>
                        </div>
                    </div>

                    <!-- Proficiency Badge (adaptive assessments only, score-derived) -->
                    <div
                        v-if="assessment.proficiency_label"
                        class="mb-6 flex items-center gap-3 rounded-xl border px-5 py-4 transition-colors"
                        :style="proficiencyCardStyleValue"
                    >
                        <div
                            class="flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-full"
                            :style="{ backgroundColor: proficiencyDotStyleValue.backgroundColor }"
                        >
                            <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    stroke-width="2"
                                    d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"
                                />
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-semibold tracking-wide uppercase" :style="proficiencyTextStyleValue">Proficiency Result</p>
                            <p class="text-lg font-bold" :class="isDarkMode ? 'text-white' : 'text-gray-900'">{{ assessment.proficiency_label }}</p>
                        </div>
                        <div class="ml-auto flex gap-1">
                            <span
                                v-for="lvl in 6"
                                :key="lvl"
                                class="h-3 w-3 rounded-full"
                                :class="lvl > assessment.proficiency_level && (isDarkMode ? 'bg-gray-600' : 'bg-gray-200')"
                                :style="lvl <= assessment.proficiency_level ? proficiencyDotStyleValue : {}"
                            ></span>
                        </div>
                    </div>

                    <!-- Difficulty Distribution (adaptive only) -->
                    <div
                        v-if="assessment.difficulty_history && assessment.difficulty_history.length"
                        class="mb-6 rounded-xl bg-gray-50 p-5 dark:bg-gray-700/40"
                    >
                        <p class="mb-3 text-sm font-semibold text-gray-700 dark:text-gray-200">Difficulty Breakdown</p>
                        <div class="flex flex-wrap gap-3">
                            <div
                                v-for="row in difficultyBreakdown"
                                :key="row.level"
                                class="min-w-[6rem] flex-1 rounded-lg border border-gray-200 bg-white px-3 py-2 text-center dark:border-gray-600 dark:bg-gray-800"
                            >
                                <p class="mb-1 text-xs font-semibold text-gray-500 dark:text-gray-400">{{ row.label }}</p>
                                <p class="text-lg font-bold text-gray-900 dark:text-gray-100">{{ row.correct }}/{{ row.total }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ row.pct }}%</p>
                            </div>
                        </div>
                    </div>

                    <!-- Pass/Fail Banner -->
                    <div
                        :class="[
                            'flex items-center justify-between rounded-xl p-4',
                            passed
                                ? isDarkMode
                                    ? 'border border-green-700 bg-green-900/40'
                                    : 'border border-green-200 bg-green-50'
                                : isDarkMode
                                  ? 'border border-red-700 bg-red-900/40'
                                  : 'border border-red-200 bg-red-50',
                        ]"
                    >
                        <div class="flex items-center space-x-3">
                            <span class="text-2xl">{{ passed ? '🎉' : '📚' }}</span>
                            <div>
                                <p
                                    :class="[
                                        'font-semibold',
                                        passed ? (isDarkMode ? 'text-green-400' : 'text-green-700') : isDarkMode ? 'text-red-400' : 'text-red-700',
                                    ]"
                                >
                                    {{ passed ? 'Great work!' : 'Keep studying!' }}
                                </p>
                                <p
                                    :class="[
                                        'text-sm',
                                        passed ? (isDarkMode ? 'text-green-500' : 'text-green-600') : isDarkMode ? 'text-red-500' : 'text-red-600',
                                    ]"
                                >
                                    {{
                                        passed ? 'You scored above 70% on this objective.' : 'Review the questions below and study the explanations.'
                                    }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <Link
                                :href="route('learn.objectives.test.attempts', [product.slug, objective.slug])"
                                :class="[
                                    'rounded-lg border px-4 py-2 text-sm font-medium transition-colors duration-200',
                                    isDarkMode ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-200 text-gray-600 hover:bg-gray-50',
                                ]"
                            >
                                All Attempts
                            </Link>
                            <Link
                                :href="route('learn.objectives.test.start', [product.slug, objective.slug])"
                                method="post"
                                as="button"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors duration-200 hover:bg-blue-700"
                            >
                                Retake Quiz
                            </Link>
                        </div>
                    </div>
                </div>

                <!-- Filter Tabs -->
                <div class="mb-6 flex space-x-2">
                    <button
                        v-for="tab in tabs"
                        :key="tab.key"
                        @click="activeTab = tab.key"
                        :class="[
                            'rounded-lg px-4 py-2 text-sm font-medium transition-colors duration-200',
                            activeTab === tab.key
                                ? 'bg-blue-600 text-white'
                                : isDarkMode
                                  ? 'border border-gray-700 bg-gray-800 text-gray-300 hover:bg-gray-700'
                                  : 'border border-gray-200 bg-white text-gray-600 hover:bg-gray-50',
                        ]"
                    >
                        {{ tab.label }} ({{ tab.count }})
                    </button>
                </div>

                <!-- Questions List -->
                <div class="space-y-4">
                    <div
                        v-for="(q, idx) in filteredQuestions"
                        :key="q.id"
                        :class="[
                            'overflow-hidden rounded-2xl border transition-colors duration-300',
                            isDarkMode ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white',
                        ]"
                    >
                        <!-- Question Header -->
                        <div
                            :class="[
                                'flex cursor-pointer items-start justify-between border-b p-5',
                                isDarkMode ? 'border-gray-700' : 'border-gray-100',
                            ]"
                            @click="toggleExpand(q.id)"
                        >
                            <div class="flex min-w-0 flex-1 items-start space-x-3">
                                <span
                                    :class="[
                                        'flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-full text-xs font-bold',
                                        q.is_correct
                                            ? isDarkMode
                                                ? 'bg-green-800 text-green-300'
                                                : 'bg-green-100 text-green-700'
                                            : isDarkMode
                                              ? 'bg-red-800 text-red-300'
                                              : 'bg-red-100 text-red-700',
                                    ]"
                                >
                                    {{ q.is_correct ? '✓' : '✗' }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <p :class="['mb-1 text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-500']">
                                        Question {{ getOriginalIndex(q) + 1 }}
                                    </p>
                                    <p :class="['line-clamp-2 leading-relaxed', isDarkMode ? 'text-gray-200' : 'text-gray-800']">{{ q.content }}</p>
                                </div>
                            </div>
                            <svg
                                :class="[
                                    'ml-3 h-5 w-5 flex-shrink-0 transition-transform duration-200',
                                    expandedIds.includes(q.id) ? 'rotate-180' : '',
                                    isDarkMode ? 'text-gray-500' : 'text-gray-400',
                                ]"
                                fill="none"
                                stroke="currentColor"
                                viewBox="0 0 24 24"
                            >
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                            </svg>
                        </div>

                        <!-- Expanded Details -->
                        <div v-if="expandedIds.includes(q.id)" class="p-5">
                            <div class="mb-5 space-y-2">
                                <div
                                    v-for="(optionText, optIdx) in q.options"
                                    :key="optIdx"
                                    :class="[
                                        'flex items-start space-x-3 rounded-lg p-3',
                                        q.correct_options.includes(optionText)
                                            ? isDarkMode
                                                ? 'border border-green-700/50 bg-green-900/30'
                                                : 'border border-green-200 bg-green-50'
                                            : q.selected_options.includes(optionText)
                                              ? isDarkMode
                                                  ? 'border border-red-700/50 bg-red-900/30'
                                                  : 'border border-red-200 bg-red-50'
                                              : isDarkMode
                                                ? 'border border-gray-700'
                                                : 'border border-gray-100',
                                    ]"
                                >
                                    <div
                                        :class="[
                                            'flex h-6 w-6 flex-shrink-0 items-center justify-center rounded-full text-xs font-bold',
                                            q.correct_options.includes(optionText)
                                                ? isDarkMode
                                                    ? 'bg-green-700 text-green-200'
                                                    : 'bg-green-500 text-white'
                                                : q.selected_options.includes(optionText)
                                                  ? isDarkMode
                                                      ? 'bg-red-700 text-red-200'
                                                      : 'bg-red-500 text-white'
                                                  : isDarkMode
                                                    ? 'bg-gray-700 text-gray-400'
                                                    : 'bg-gray-200 text-gray-600',
                                        ]"
                                    >
                                        {{ optionLabel(optIdx) }}
                                    </div>
                                    <div class="flex-1">
                                        <p :class="['text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-700']">{{ optionText }}</p>
                                        <p
                                            v-if="q.justifications?.[optIdx]"
                                            :class="[
                                                'mt-1.5 text-xs leading-relaxed',
                                                q.correct_options.includes(optionText)
                                                    ? isDarkMode
                                                        ? 'text-green-300'
                                                        : 'text-green-700'
                                                    : q.selected_options.includes(optionText)
                                                      ? isDarkMode
                                                          ? 'text-blue-300'
                                                          : 'text-blue-600'
                                                      : isDarkMode
                                                        ? 'text-gray-400'
                                                        : 'text-gray-500',
                                            ]"
                                        >
                                            {{ q.justifications[optIdx] }}
                                        </p>
                                    </div>
                                    <span
                                        v-if="q.correct_options.includes(optionText)"
                                        :class="['flex-shrink-0 text-xs font-medium', isDarkMode ? 'text-green-400' : 'text-green-600']"
                                        >Correct</span
                                    >
                                    <span
                                        v-else-if="q.selected_options.includes(optionText)"
                                        :class="['flex-shrink-0 text-xs font-medium', isDarkMode ? 'text-red-400' : 'text-red-600']"
                                        >Your answer</span
                                    >
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Back Button -->
                <div class="mt-8 flex justify-center">
                    <Link
                        :href="route('learn.objectives.index', product.slug)"
                        :class="[
                            'rounded-xl px-6 py-3 font-medium transition-colors duration-200',
                            isDarkMode
                                ? 'border border-gray-700 bg-gray-800 text-gray-300 hover:bg-gray-700'
                                : 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50',
                        ]"
                    >
                        Back to Practice Quizzes
                    </Link>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>

<script>
import ProductTypeNav from '@/components/learn/ProductTypeNav.vue';
import { useTheme } from '@/composables/useTheme';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { proficiencyCardStyle, proficiencyDotStyle, proficiencyTextStyle } from '@/utils/proficiencyColors';
import { Head, Link } from '@inertiajs/vue3';

export default {
    components: { Head, Link, LearnLayout, ProductTypeNav },
    setup() {
        const { isDark: isDarkMode } = useTheme();
        return { isDarkMode };
    },
    props: {
        product: Object,
        course: Object,
        domain: Object,
        objective: Object,
        assessment: Object,
        questions: Array,
    },
    data() {
        return {
            activeTab: 'all',
            expandedIds: [],
        };
    },
    computed: {
        scoreColor() {
            const s = this.assessment.score;
            if (s >= 80) return this.isDarkMode ? 'text-green-400' : 'text-green-600';
            if (s >= 70) return this.isDarkMode ? 'text-yellow-400' : 'text-yellow-600';
            return this.isDarkMode ? 'text-red-400' : 'text-red-600';
        },
        passed() {
            return this.assessment.score >= 70;
        },
        proficiencyTextStyleValue() {
            return proficiencyTextStyle(this.assessment.proficiency_color, this.isDarkMode);
        },
        proficiencyDotStyleValue() {
            return proficiencyDotStyle(this.assessment.proficiency_color, this.isDarkMode);
        },
        proficiencyCardStyleValue() {
            return proficiencyCardStyle(this.assessment.proficiency_color, this.isDarkMode);
        },
        tabs() {
            return [
                { key: 'all', label: 'All', count: this.questions.length },
                { key: 'incorrect', label: 'Incorrect', count: this.questions.filter((q) => !q.is_correct).length },
                { key: 'correct', label: 'Correct', count: this.questions.filter((q) => q.is_correct).length },
            ];
        },
        filteredQuestions() {
            if (this.activeTab === 'incorrect') return this.questions.filter((q) => !q.is_correct);
            if (this.activeTab === 'correct') return this.questions.filter((q) => q.is_correct);
            return this.questions;
        },
        difficultyBreakdown() {
            const labels = { 1: 'Very Easy', 2: 'Easy', 3: 'Medium', 4: 'Hard', 5: 'Very Hard' };
            const diffs = this.assessment.difficulty_history ?? [];
            const results = this.assessment.result_history ?? [];
            const byLevel = {};
            for (let i = 0; i < diffs.length; i++) {
                const d = diffs[i];
                if (!byLevel[d]) byLevel[d] = { total: 0, correct: 0 };
                byLevel[d].total++;
                if (results[i]) byLevel[d].correct++;
            }
            return Object.entries(byLevel)
                .sort(([a], [b]) => Number(a) - Number(b))
                .map(([level, { total, correct }]) => ({
                    level: Number(level),
                    label: labels[level] ?? `Level ${level}`,
                    total,
                    correct,
                    pct: total > 0 ? Math.round((correct / total) * 100) : 0,
                }));
        },
    },
    methods: {
        toggleExpand(id) {
            const idx = this.expandedIds.indexOf(id);
            if (idx === -1) {
                this.expandedIds.push(id);
            } else {
                this.expandedIds.splice(idx, 1);
            }
        },
        getOriginalIndex(q) {
            return this.questions.findIndex((orig) => orig.id === q.id);
        },
        optionLabel(idx) {
            return typeof idx === 'number' ? String.fromCharCode(65 + idx) : idx;
        },
    },
};
</script>
