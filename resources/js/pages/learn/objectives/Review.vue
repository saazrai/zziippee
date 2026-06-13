<template>
    <LearnLayout>
        <Head :title="`Review: ${objective.number} ${objective.name}`" />

        <div :class="['pt-24 px-6 pb-6 min-h-screen transition-colors duration-300', isDarkMode ? 'bg-gray-900' : 'bg-gray-50']">
            <div class="max-w-4xl mx-auto">
                <!-- Header / Score Card -->
                <div :class="['rounded-2xl border p-8 mb-8 transition-colors duration-300', isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200']">
                    <div class="flex items-center space-x-2 text-sm mb-4">
                        <Link :href="route('learn.objectives.index', product.slug)" :class="['hover:underline', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Objective Quizzes</Link>
                        <span :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'">›</span>
                        <Link :href="route('learn.objectives.test.show', [product.slug, objective.slug])" :class="['hover:underline', isDarkMode ? 'text-gray-400' : 'text-gray-500']">{{ objective.number }}</Link>
                        <span :class="isDarkMode ? 'text-gray-600' : 'text-gray-400'">›</span>
                        <span :class="isDarkMode ? 'text-gray-300' : 'text-gray-700'">Review</span>
                    </div>

                    <h1 :class="['text-3xl font-bold mb-1', isDarkMode ? 'text-white' : 'text-gray-900']">
                        {{ objective.number }}: {{ objective.name }}
                    </h1>
                    <p :class="['text-sm mb-6', isDarkMode ? 'text-gray-400' : 'text-gray-500']">{{ domain.name }}</p>

                    <!-- Score Summary -->
                    <div class="grid grid-cols-3 gap-6 mb-6">
                        <div :class="['text-center p-5 rounded-xl', isDarkMode ? 'bg-gray-700' : 'bg-gray-50']">
                            <div :class="['text-4xl font-bold mb-1', scoreColor]">{{ assessment.score }}%</div>
                            <div :class="['text-sm font-medium', isDarkMode ? 'text-gray-400' : 'text-gray-600']">Score</div>
                        </div>
                        <div :class="['text-center p-5 rounded-xl', isDarkMode ? 'bg-green-900/30' : 'bg-green-50']">
                            <div :class="['text-4xl font-bold mb-1', isDarkMode ? 'text-green-400' : 'text-green-600']">{{ assessment.correct_answers }}</div>
                            <div :class="['text-sm font-medium', isDarkMode ? 'text-green-500' : 'text-green-600']">Correct</div>
                        </div>
                        <div :class="['text-center p-5 rounded-xl', isDarkMode ? 'bg-red-900/30' : 'bg-red-50']">
                            <div :class="['text-4xl font-bold mb-1', isDarkMode ? 'text-red-400' : 'text-red-600']">{{ assessment.total_questions - assessment.correct_answers }}</div>
                            <div :class="['text-sm font-medium', isDarkMode ? 'text-red-500' : 'text-red-600']">Incorrect</div>
                        </div>
                    </div>

                    <!-- Pass/Fail Banner -->
                    <div :class="['flex items-center justify-between p-4 rounded-xl', passed ? (isDarkMode ? 'bg-green-900/40 border border-green-700' : 'bg-green-50 border border-green-200') : (isDarkMode ? 'bg-red-900/40 border border-red-700' : 'bg-red-50 border border-red-200')]">
                        <div class="flex items-center space-x-3">
                            <span class="text-2xl">{{ passed ? '🎉' : '📚' }}</span>
                            <div>
                                <p :class="['font-semibold', passed ? (isDarkMode ? 'text-green-400' : 'text-green-700') : (isDarkMode ? 'text-red-400' : 'text-red-700')]">
                                    {{ passed ? 'Great work!' : 'Keep studying!' }}
                                </p>
                                <p :class="['text-sm', passed ? (isDarkMode ? 'text-green-500' : 'text-green-600') : (isDarkMode ? 'text-red-500' : 'text-red-600')]">
                                    {{ passed ? 'You scored above 70% on this objective.' : 'Review the questions below and study the explanations.' }}
                                </p>
                            </div>
                        </div>
                        <Link :href="route('learn.objectives.test.start', [product.slug, objective.slug])"
                              method="post"
                              as="button"
                              class="px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium rounded-lg transition-colors duration-200">
                            Retake Quiz
                        </Link>
                    </div>
                </div>

                <!-- Filter Tabs -->
                <div class="flex space-x-2 mb-6">
                    <button v-for="tab in tabs" :key="tab.key" @click="activeTab = tab.key"
                        :class="['px-4 py-2 text-sm font-medium rounded-lg transition-colors duration-200',
                            activeTab === tab.key
                                ? 'bg-blue-600 text-white'
                                : (isDarkMode ? 'bg-gray-800 border border-gray-700 text-gray-300 hover:bg-gray-700' : 'bg-white border border-gray-200 text-gray-600 hover:bg-gray-50')]">
                        {{ tab.label }} ({{ tab.count }})
                    </button>
                </div>

                <!-- Questions List -->
                <div class="space-y-4">
                    <div v-for="(q, idx) in filteredQuestions" :key="q.id"
                         :class="['rounded-2xl border overflow-hidden transition-colors duration-300', isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white border-gray-200']">

                        <!-- Question Header -->
                        <div :class="['p-5 border-b cursor-pointer flex items-start justify-between', isDarkMode ? 'border-gray-700' : 'border-gray-100']"
                             @click="toggleExpand(q.id)">
                            <div class="flex items-start space-x-3 flex-1 min-w-0">
                                <span :class="['flex-shrink-0 w-7 h-7 rounded-full flex items-center justify-center text-xs font-bold', q.is_correct ? (isDarkMode ? 'bg-green-800 text-green-300' : 'bg-green-100 text-green-700') : (isDarkMode ? 'bg-red-800 text-red-300' : 'bg-red-100 text-red-700')]">
                                    {{ q.is_correct ? '✓' : '✗' }}
                                </span>
                                <div class="flex-1 min-w-0">
                                    <p :class="['text-sm font-medium mb-1', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Question {{ getOriginalIndex(q) + 1 }}</p>
                                    <p :class="['leading-relaxed line-clamp-2', isDarkMode ? 'text-gray-200' : 'text-gray-800']">{{ q.content }}</p>
                                </div>
                            </div>
                            <svg :class="['flex-shrink-0 w-5 h-5 ml-3 transition-transform duration-200', expandedIds.includes(q.id) ? 'rotate-180' : '', isDarkMode ? 'text-gray-500' : 'text-gray-400']"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </div>

                        <!-- Expanded Details -->
                        <div v-if="expandedIds.includes(q.id)" class="p-5">
                            <div class="space-y-2 mb-5">
                                <div v-for="(optionText, optIdx) in q.options" :key="optIdx"
                                     :class="[
                                        'flex items-start space-x-3 p-3 rounded-lg',
                                        q.correct_options.includes(optionText) ? (isDarkMode ? 'bg-green-900/30 border border-green-700/50' : 'bg-green-50 border border-green-200') :
                                        q.selected_options.includes(optionText) ? (isDarkMode ? 'bg-red-900/30 border border-red-700/50' : 'bg-red-50 border border-red-200') :
                                        (isDarkMode ? 'border border-gray-700' : 'border border-gray-100')
                                     ]">
                                    <div :class="[
                                        'flex-shrink-0 w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold',
                                        q.correct_options.includes(optionText) ? (isDarkMode ? 'bg-green-700 text-green-200' : 'bg-green-500 text-white') :
                                        q.selected_options.includes(optionText) ? (isDarkMode ? 'bg-red-700 text-red-200' : 'bg-red-500 text-white') :
                                        (isDarkMode ? 'bg-gray-700 text-gray-400' : 'bg-gray-200 text-gray-600')
                                    ]">{{ optionLabel(optIdx) }}</div>
                                    <div class="flex-1">
                                        <p :class="['text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-700']">{{ optionText }}</p>
                                    </div>
                                    <span v-if="q.correct_options.includes(optionText)" :class="['text-xs font-medium', isDarkMode ? 'text-green-400' : 'text-green-600']">Correct</span>
                                    <span v-else-if="q.selected_options.includes(optionText)" :class="['text-xs font-medium', isDarkMode ? 'text-red-400' : 'text-red-600']">Your answer</span>
                                </div>
                            </div>

                            <!-- Justification -->
                            <div v-if="q.justifications && Object.keys(q.justifications).length > 0" class="mt-4 space-y-2">
                                <p :class="['text-sm font-semibold', isDarkMode ? 'text-gray-300' : 'text-gray-700']">Explanations</p>
                                <template v-for="(text, optionKey) in q.justifications" :key="optionKey">
                                    <div v-if="text"
                                         :class="['p-3 rounded-lg text-sm', isDarkMode ? 'bg-gray-700 text-gray-300' : 'bg-gray-50 text-gray-700']">
                                        <span :class="['font-semibold mr-1', isDarkMode ? 'text-gray-200' : 'text-gray-800']">{{ optionKey }}:</span>{{ text }}
                                    </div>
                                </template>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Back Button -->
                <div class="mt-8 flex justify-center">
                    <Link :href="route('learn.objectives.index', product.slug)"
                          :class="['px-6 py-3 rounded-xl font-medium transition-colors duration-200', isDarkMode ? 'bg-gray-800 border border-gray-700 text-gray-300 hover:bg-gray-700' : 'bg-white border border-gray-200 text-gray-700 hover:bg-gray-50']">
                        Back to Objective Quizzes
                    </Link>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>

<script>
import { Head, Link } from '@inertiajs/vue3'
import LearnLayout from '@/layouts/LearnLayout.vue'
import { useTheme } from '@/composables/useTheme'

export default {
    components: { Head, Link, LearnLayout },
    setup() {
        const { isDarkMode } = useTheme()
        return { isDarkMode }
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
        }
    },
    computed: {
        scoreColor() {
            const s = this.assessment.score
            if (s >= 80) return this.isDarkMode ? 'text-green-400' : 'text-green-600'
            if (s >= 70) return this.isDarkMode ? 'text-yellow-400' : 'text-yellow-600'
            return this.isDarkMode ? 'text-red-400' : 'text-red-600'
        },
        passed() {
            return this.assessment.score >= 70
        },
        tabs() {
            return [
                { key: 'all', label: 'All', count: this.questions.length },
                { key: 'incorrect', label: 'Incorrect', count: this.questions.filter(q => !q.is_correct).length },
                { key: 'correct', label: 'Correct', count: this.questions.filter(q => q.is_correct).length },
            ]
        },
        filteredQuestions() {
            if (this.activeTab === 'incorrect') return this.questions.filter(q => !q.is_correct)
            if (this.activeTab === 'correct') return this.questions.filter(q => q.is_correct)
            return this.questions
        },
    },
    methods: {
        toggleExpand(id) {
            const idx = this.expandedIds.indexOf(id)
            if (idx === -1) {
                this.expandedIds.push(id)
            } else {
                this.expandedIds.splice(idx, 1)
            }
        },
        getOriginalIndex(q) {
            return this.questions.findIndex(orig => orig.id === q.id)
        },
        optionLabel(idx) {
            return typeof idx === 'number' ? String.fromCharCode(65 + idx) : idx
        },
    },
}
</script>
