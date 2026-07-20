<template>
    <LearnLayout>
        <Head :title="`Review: ${domain.name}`" />

        <div :class="['min-h-screen px-6 pt-24 pb-6 transition-colors duration-300', isDarkMode ? 'bg-gray-900' : 'bg-gray-50']">
            <div class="mx-auto max-w-4xl">
                <!-- Header / Score Card -->
                <div
                    :class="[
                        'mb-8 rounded-2xl border p-8 transition-colors duration-300',
                        isDarkMode ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white',
                    ]"
                >
                    <div class="mb-4 flex items-center space-x-2 text-sm">
                        <Link
                            :href="route('learn.domains.index', product.slug)"
                            :class="['hover:underline', isDarkMode ? 'text-gray-400' : 'text-gray-500']"
                            >Domain Tests</Link
                        >
                        <span :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'">›</span>
                        <Link
                            :href="route('learn.domains.test.show', [product.slug, domain.slug])"
                            :class="['hover:underline', isDarkMode ? 'text-gray-400' : 'text-gray-500']"
                            >{{ domain.name }}</Link
                        >
                        <span :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'">›</span>
                        <span :class="isDarkMode ? 'text-gray-300' : 'text-gray-700'">Review</span>
                    </div>

                    <h1 :class="['mb-6 text-3xl font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">
                        Domain {{ domain.number }}: {{ domain.name }}
                    </h1>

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
                            <span v-if="passed" class="text-2xl">🎉</span>
                            <span v-else class="text-2xl">📚</span>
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
                                    {{ passed ? 'You scored above 70% on this domain.' : 'Review the questions below and study the explanations.' }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center gap-2">
                            <Link
                                :href="route('learn.domains.test.attempts', [product.slug, domain.slug])"
                                :class="[
                                    'rounded-lg border px-4 py-2 text-sm font-medium transition-colors duration-200',
                                    isDarkMode ? 'border-gray-600 text-gray-300 hover:bg-gray-700' : 'border-gray-200 text-gray-600 hover:bg-gray-50',
                                ]"
                            >
                                All Attempts
                            </Link>
                            <Link
                                :href="route('learn.domains.test.start', [product.slug, domain.slug])"
                                method="post"
                                as="button"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition-colors duration-200 hover:bg-blue-700"
                            >
                                Retake Test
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
                        :href="route('learn.domains.index', product.slug)"
                        :class="[
                            'rounded-xl px-6 py-3 font-medium transition-colors duration-200',
                            isDarkMode
                                ? 'border border-gray-700 bg-gray-800 text-gray-300 hover:bg-gray-700'
                                : 'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50',
                        ]"
                    >
                        Back to All Domains
                    </Link>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>

<script>
import { useTheme } from '@/composables/useTheme';
import LearnLayout from '@/layouts/LearnLayout.vue';
import { Head, Link } from '@inertiajs/vue3';

export default {
    components: { Head, Link, LearnLayout },
    setup() {
        const { isDark: isDarkMode } = useTheme();
        return { isDarkMode };
    },
    props: {
        product: Object,
        course: Object,
        domain: Object,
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
