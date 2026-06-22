<template>
    <div class="min-h-screen bg-[#F2F2F7] dark:bg-slate-950">
        <!-- Header -->
        <div class="relative bg-white border-b border-gray-200 shadow-sm dark:bg-slate-900 dark:border-slate-700">
            <div class="absolute inset-0 bg-gray-50/30 dark:bg-slate-800/30"></div>
            <div class="relative px-6 py-4">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3">
                            <div class="flex items-center justify-center w-10 h-10 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-xl shadow-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-slate-400">
                                    <Link :href="route('learn.domains.index', product.slug)" class="hover:underline">Domain Tests</Link>
                                    <span class="mx-1">›</span>
                                    <Link :href="route('learn.domains.test.show', [product.slug, domain.slug])" class="hover:underline">{{ domain.name }}</Link>
                                </p>
                                <h1 class="text-xl lg:text-2xl font-bold text-gray-900 dark:text-slate-100">
                                    Domain {{ domain.number }}: {{ domain.name }}
                                </h1>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button
                            @click="toggleTheme(false)"
                            class="inline-flex items-center justify-center w-10 h-10 bg-white hover:bg-gray-50 border border-gray-300 rounded-lg shadow-sm transition-all duration-200 text-gray-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:border-slate-600 dark:text-slate-200"
                            aria-label="Toggle dark mode"
                        >
                            <svg v-if="isDarkMode" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364l-1.414-1.414M7.05 7.05 5.636 5.636m12.728 0-1.414 1.414M7.05 16.95l-1.414 1.414M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                            </svg>
                            <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                            </svg>
                        </button>
                        <Timer
                            ref="timer"
                            widthClass="w-36"
                            :initialElapsed="assessment.elapsed_seconds ?? 0"
                            :showLabels="true"
                            class="bg-white rounded-lg px-4 py-2 border border-gray-300 shadow-sm dark:bg-slate-800 dark:border-slate-600"
                        />
                    </div>
                </div>
            </div>
        </div>

        <!-- Progress Section -->
        <div class="px-6 py-4 bg-[#F2F2F7] border-b border-gray-200 dark:bg-slate-900 dark:border-slate-700">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex items-center space-x-3">
                    <div class="flex items-center justify-center w-8 h-8 bg-indigo-100 dark:bg-indigo-900/40 rounded-full">
                        <span class="text-sm font-bold text-indigo-600 dark:text-indigo-400">{{ currentIndex + 1 }}</span>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-gray-900 dark:text-slate-100">Question {{ currentIndex + 1 }} of {{ questions.length }}</p>
                        <p class="text-sm text-gray-600 dark:text-slate-300">{{ answeredCount }} answered</p>
                    </div>
                </div>

                <div class="flex-1 max-w-md">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-sm font-semibold text-gray-700 dark:text-slate-200">Progress</span>
                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-bold bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300">
                            {{ progressPercent }}%
                        </span>
                    </div>
                    <div class="w-full h-2 rounded-full overflow-hidden bg-gray-200 dark:bg-slate-700">
                        <div
                            class="h-full rounded-full transition-all duration-500 ease-out bg-[#007AFF] dark:bg-blue-400"
                            :style="{ width: progressPercent + '%' }"
                        ></div>
                    </div>
                    <p class="mt-1.5 text-[11px] text-gray-500 dark:text-slate-400">{{ answeredCount }} / {{ questions.length }} answered</p>
                </div>

                <!-- Pause Button -->
                <button
                    @click="pauseTest"
                    class="flex items-center space-x-2 px-4 py-2 bg-white hover:bg-gray-50 border border-gray-300 rounded-lg shadow-sm hover:shadow-md transition-all duration-200 text-gray-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:border-slate-600 dark:text-slate-200 dark:hover:text-white"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 9v6m4-6v6m7-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="hidden sm:inline font-medium">Pause</span>
                </button>
            </div>
        </div>

        <!-- Mobile navigator toggle — only after reaching end -->
        <div v-if="hasReachedEnd" class="w-full flex px-6 py-3">
            <button
                @click="showPaletteDrawer = true"
                class="inline-flex items-center px-4 py-2 rounded-lg font-medium transition-colors duration-200 bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 dark:bg-slate-700 dark:hover:bg-slate-600 dark:text-slate-100 lg:hidden"
            >
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                Questions
            </button>
        </div>

        <!-- Main Content -->
        <div class="flex-1 px-4 py-4">
            <div class="max-w-7xl mx-auto">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-4">
                    <!-- Question Card -->
                    <div :class="hasReachedEnd ? 'lg:col-span-9' : 'lg:col-span-12'" class="space-y-4">
                        <div v-if="currentQuestion" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden dark:bg-slate-900 dark:border-slate-700">
                            <div class="p-8">
                                <div class="flex items-center justify-between mb-6">
                                    <span class="text-sm font-medium px-3 py-1 rounded-full bg-indigo-50 text-indigo-600 dark:bg-indigo-900/40 dark:text-indigo-400">
                                        Question {{ currentIndex + 1 }} of {{ questions.length }}
                                    </span>
                                    <span v-if="currentQuestion.expected_selection_count > 1" class="text-xs px-2 py-1 rounded bg-yellow-50 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-400">
                                        Select {{ currentQuestion.expected_selection_count }} answers
                                    </span>
                                </div>
                                <component
                                    :is="questionComponent(currentQuestion)"
                                    :question="currentQuestion"
                                    :answer="{ question_id: currentQuestion.id, selected_options: localAnswers[currentQuestion.id] || [] }"
                                    :is-dark="isDarkMode"
                                    @selected="onSelected"
                                />
                            </div>
                        </div>
                    </div>

                    <!-- Question Navigator Sidebar — only after reaching end -->
                    <aside v-if="hasReachedEnd" class="hidden lg:flex lg:col-span-3 justify-end">
                        <div class="sticky top-24 w-full max-w-[17rem] bg-white rounded-2xl shadow-lg border border-gray-200 p-3.5 dark:bg-slate-900 dark:border-slate-700">
                            <h3 class="text-base font-bold text-gray-900 dark:text-slate-100">Question Navigator</h3>
                            <p class="mt-1 text-xs text-gray-500 dark:text-slate-400">Click any question to jump to it.</p>
                            <div class="mt-3 flex flex-wrap gap-2 text-[11px]">
                                <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Answered
                                </span>
                                <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-gray-200 text-gray-700 dark:bg-slate-700 dark:text-slate-200">
                                    <span class="w-2 h-2 rounded-full bg-gray-500"></span> Unanswered
                                </span>
                            </div>
                            <div class="mt-3.5 grid grid-cols-5 gap-1.5">
                                <button
                                    v-for="(q, idx) in questions"
                                    :key="q.id"
                                    @click="navigateTo(idx)"
                                    class="w-9 h-9 rounded-full text-[11px] font-bold border transition-all duration-150"
                                    :class="paletteItemClass(idx, q.id)"
                                    :aria-label="`Question ${idx + 1}, ${localAnswers[q.id]?.length ? 'answered' : 'unanswered'}`"
                                >
                                    {{ idx + 1 }}
                                </button>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>

        <!-- Mobile Navigator Drawer -->
        <div
            v-if="showPaletteDrawer"
            class="fixed inset-0 z-[70] lg:hidden"
            role="dialog"
            aria-modal="true"
        >
            <div class="absolute inset-0 bg-black/50" @click="showPaletteDrawer = false"></div>
            <div class="absolute right-0 top-0 h-full w-80 max-w-[88vw] bg-white border-l border-gray-200 shadow-2xl p-4 dark:bg-slate-900 dark:border-slate-700">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-bold text-gray-900 dark:text-slate-100">Question Navigator</h3>
                    <button
                        @click="showPaletteDrawer = false"
                        class="inline-flex items-center justify-center w-8 h-8 rounded-md bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <p class="mt-1 text-xs text-gray-500 dark:text-slate-400">Tap a question to navigate.</p>
                <div class="mt-3 flex flex-wrap gap-2 text-[11px]">
                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Answered
                    </span>
                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-gray-200 text-gray-700 dark:bg-slate-700 dark:text-slate-200">
                        <span class="w-2 h-2 rounded-full bg-gray-500"></span> Unanswered
                    </span>
                </div>
                <div class="mt-4 grid grid-cols-5 gap-1.5">
                    <button
                        v-for="(q, idx) in questions"
                        :key="q.id"
                        @click="navigateTo(idx); showPaletteDrawer = false"
                        class="w-9 h-9 rounded-full text-[11px] font-bold border transition-all duration-150"
                        :class="paletteItemClass(idx, q.id)"
                    >
                        {{ idx + 1 }}
                    </button>
                </div>
            </div>
        </div>

        <!-- Fixed Footer -->
        <div class="fixed bottom-0 left-0 right-0 bg-white border-t border-gray-200 shadow-lg z-50 dark:bg-slate-900 dark:border-slate-700">
            <div class="px-6 py-4">
                <div class="max-w-4xl mx-auto flex items-center justify-between gap-4">
                    <button
                        @click="navigateBack"
                        :disabled="currentIndex === 0"
                        :class="[
                            'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg',
                            currentIndex === 0
                                ? 'bg-gray-100 text-gray-400 cursor-not-allowed shadow-none'
                                : 'bg-gray-200 hover:bg-gray-300 text-gray-800'
                        ]"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        <span>Back</span>
                    </button>

                    <div class="hidden sm:flex items-center space-x-2 text-sm text-gray-600 dark:text-slate-300">
                        <span>{{ currentIndex + 1 }} of {{ questions.length }}</span>
                        <div class="w-2 h-2 bg-gray-300 rounded-full dark:bg-slate-600"></div>
                        <span>{{ answeredCount }} answered</span>
                    </div>

                    <button
                        v-if="currentIndex < questions.length - 1"
                        @click="navigateNext"
                        :disabled="!currentQuestionAnswered"
                        :class="[
                            'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg',
                            currentQuestionAnswered
                                ? 'bg-[#007AFF] hover:bg-[#006AE0] text-white'
                                : 'bg-gray-100 text-gray-400 cursor-not-allowed shadow-none'
                        ]"
                    >
                        <span>Next</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    <button
                        v-else
                        @click="confirmSubmit"
                        :disabled="submitting"
                        :class="[
                            'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg',
                            submitting
                                ? 'bg-gray-100 text-gray-400 cursor-not-allowed shadow-none'
                                : allAnswered
                                    ? 'bg-[#34C759] hover:bg-[#2AAC4C] text-white'
                                    : 'bg-[#FF9500] hover:bg-[#E68600] text-white'
                        ]"
                    >
                        <span v-if="submitting">Submitting...</span>
                        <span v-else-if="allAnswered">End Test ✓</span>
                        <span v-else>End Test ({{ unansweredCount }} unanswered)</span>
                        <svg v-if="!submitting" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div class="h-24"></div>

        <!-- Pause Confirmation Modal -->
        <div v-if="showPauseConfirm" class="fixed inset-0 z-[80] flex items-center justify-center bg-black/60 px-4">
            <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl dark:border-slate-700 dark:bg-slate-900">
                <h3 class="text-xl font-bold text-gray-900 dark:text-slate-100">Pause Test?</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-slate-300">
                    Your answers are saved. You can continue this test later.
                </p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button
                        @click="showPauseConfirm = false"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        Continue Test
                    </button>
                    <button
                        @click="confirmPause"
                        class="inline-flex items-center justify-center rounded-lg bg-gray-800 hover:bg-gray-700 px-4 py-2.5 text-sm font-semibold text-white"
                    >
                        Yes, Pause
                    </button>
                </div>
            </div>
        </div>

        <!-- Submit Confirmation Modal -->
        <div v-if="showConfirm" class="fixed inset-0 z-[80] flex items-center justify-center bg-black/60 px-4">
            <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl dark:border-slate-700 dark:bg-slate-900">
                <h3 class="text-xl font-bold text-gray-900 dark:text-slate-100">End Domain Test?</h3>
                <p v-if="allAnswered" class="mt-2 text-sm text-gray-600 dark:text-slate-300">
                    You've answered all {{ questions.length }} questions. Ready to submit?
                </p>
                <p v-else class="mt-2 text-sm text-yellow-700 dark:text-yellow-400">
                    You have {{ unansweredCount }} unanswered question(s). These will be marked incorrect. Submit anyway?
                </p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button
                        @click="showConfirm = false"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        Continue Test
                    </button>
                    <button
                        @click="doSubmit"
                        :disabled="submitting"
                        class="inline-flex items-center justify-center rounded-lg bg-[#007AFF] hover:bg-[#006AE0] px-4 py-2.5 text-sm font-semibold text-white disabled:opacity-60"
                    >
                        {{ submitting ? 'Submitting...' : 'Submit' }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script>
import axios from 'axios'
import { Head, Link, router } from '@inertiajs/vue3'
import { useTheme } from '@/composables/useTheme'
import Timer from '@/components/QuizTimer.vue'
import Type1 from '@/components/quiz-types/Type1.vue'
import Type2 from '@/components/quiz-types/Type2.vue'
import Type3 from '@/components/quiz-types/Type3.vue'
import Type4 from '@/components/quiz-types/Type4.vue'
import Type5 from '@/components/quiz-types/Type5.vue'

export default {
    components: { Head, Link, Timer, Type1, Type2, Type3, Type4, Type5 },
    setup() {
        const { isDark, toggleTheme, initializeTheme } = useTheme()
        initializeTheme()
        return { isDarkMode: isDark, toggleTheme }
    },
    props: {
        product: Object,
        course: Object,
        domain: Object,
        assessment: Object,
        questions: Array,
        savedAnswers: { type: Object, default: () => ({}) },
    },
    data() {
        const localAnswers = { ...this.savedAnswers }
        const firstUnanswered = this.questions.findIndex(q => !(localAnswers[q.id]?.length > 0))
        const resumeIndex = firstUnanswered === -1 ? this.questions.length - 1 : firstUnanswered
        const hasReachedEnd = resumeIndex === this.questions.length - 1
        return {
            currentIndex: resumeIndex,
            localAnswers,
            hasReachedEnd,
            submitting: false,
            showConfirm: false,
            showPauseConfirm: false,
            showPaletteDrawer: false,
        }
    },
    computed: {
        currentQuestion() {
            return this.questions[this.currentIndex] || null
        },
        answeredCount() {
            return Object.values(this.localAnswers).filter(v => v?.length > 0).length
        },
        progressPercent() {
            return this.questions.length > 0 ? Math.round((this.answeredCount / this.questions.length) * 100) : 0
        },
        allAnswered() {
            return this.answeredCount === this.questions.length
        },
        unansweredCount() {
            return this.questions.length - this.answeredCount
        },
        currentQuestionAnswered() {
            return (this.localAnswers[this.currentQuestion?.id] || []).length > 0
        },
    },
    watch: {
        currentIndex(val) {
            if (val === this.questions.length - 1) {
                this.hasReachedEnd = true
            }
        },
    },
    methods: {
        questionComponent(question) {
            return `Type${question?.type?.id || question?.type_id || 1}`
        },
        paletteItemClass(idx, questionId) {
            const isAnswered = (this.localAnswers[questionId] || []).length > 0
            const isCurrent = this.currentIndex === idx
            const ring = isCurrent ? 'ring-2 ring-offset-2 ring-indigo-500 dark:ring-indigo-400 dark:ring-offset-slate-900' : ''
            if (isAnswered) {
                return `border-emerald-300 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 ${ring}`
            }
            return `border-gray-300 bg-gray-100 text-gray-700 hover:bg-gray-200 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700 ${ring}`
        },
        onSelected(selectedOptions) {
            if (!this.currentQuestion) return
            this.localAnswers = { ...this.localAnswers, [this.currentQuestion.id]: selectedOptions }
        },
        async saveCurrentAnswer() {
            if (!this.currentQuestion) return
            const questionId = this.currentQuestion.id
            const selectedOptions = this.localAnswers[questionId] || []
            if (selectedOptions.length === 0) return
            try {
                await axios.post(
                    this.route('learn.domains.test.answer', [this.product.slug, this.domain.slug, this.assessment.id]),
                    {
                        question_id: questionId,
                        selected_options: selectedOptions,
                        question_elapsed_seconds: this.$refs.timer?.questionTimer ?? null,
                    }
                )
            } catch (_) {
                // Silent — submit() sends all answers as a safety net
            }
        },
        navigateNext() {
            this.saveCurrentAnswer()
            this.currentIndex++
            this.$refs.timer?.resetQuestionTimer()
        },
        navigateBack() {
            this.saveCurrentAnswer()
            this.currentIndex--
            this.$refs.timer?.resetQuestionTimer()
        },
        navigateTo(idx) {
            this.saveCurrentAnswer()
            this.currentIndex = idx
            this.$refs.timer?.resetQuestionTimer()
        },
        pauseTest() {
            this.showPauseConfirm = true
        },
        async confirmPause() {
            const elapsed = this.$refs.timer?.totalTimer ?? 0
            try {
                await axios.post(
                    this.route('learn.domains.test.pause', [this.product.slug, this.domain.slug, this.assessment.id]),
                    { elapsed_seconds: elapsed }
                )
            } catch (_) { /* ignore — navigate regardless */ }
            router.get(this.route('learn.domains.test.show', [this.product.slug, this.domain.slug]))
        },
        confirmSubmit() {
            this.showConfirm = true
        },
        async doSubmit() {
            await this.saveCurrentAnswer()
            this.submitting = true
            const answers = this.questions.map(q => ({
                question_id: q.id,
                selected_options: this.localAnswers[q.id] || [],
            }))
            router.post(
                this.route('learn.domains.test.submit', [this.product.slug, this.domain.slug, this.assessment.id]),
                { answers },
                { onFinish: () => { this.submitting = false; this.showConfirm = false } }
            )
        },
    },
}
</script>
