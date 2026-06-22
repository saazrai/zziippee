<template>
    <div class="min-h-screen bg-[#F2F2F7] dark:bg-slate-950">
        <!-- Header -->
        <div class="relative bg-white border-b border-gray-200 shadow-sm dark:bg-slate-900 dark:border-slate-700">
            <div class="absolute inset-0 bg-gray-50/30 dark:bg-slate-800/30"></div>
            <div class="relative px-6 py-4">
                <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
                    <div class="flex-1">
                        <div class="flex items-center space-x-3">
                            <div class="flex items-center justify-center w-10 h-10 bg-gradient-to-r from-teal-500 to-blue-500 rounded-xl shadow-lg">
                                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500 dark:text-slate-400">
                                    <Link :href="route('learn.objectives.index', product.slug)" class="hover:underline">Practice Quizzes</Link>
                                    <span class="mx-1">›</span>
                                    <Link :href="route('learn.objectives.test.show', [product.slug, objective.slug])" class="hover:underline">{{ objective.number }}</Link>
                                </p>
                                <h1 class="text-xl lg:text-2xl font-bold text-gray-900 dark:text-slate-100">
                                    {{ objective.number }}: {{ objective.name }}
                                </h1>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center space-x-4">
                        <button
                            @click="toggleTheme(false)"
                            class="inline-flex items-center justify-center w-10 h-10 bg-white hover:bg-gray-50 border border-gray-300 rounded-lg shadow-sm transition-all duration-200 text-gray-700 dark:bg-slate-800 dark:hover:bg-slate-700 dark:border-slate-600 dark:text-slate-200"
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
                            :isReview="phase === 'reviewing'"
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
                    <div class="flex items-center justify-center w-8 h-8 bg-teal-100 dark:bg-teal-900/40 rounded-full">
                        <span class="text-sm font-bold text-teal-600 dark:text-teal-400">{{ answeredCount + (isAdaptive ? 1 : 0) }}</span>
                    </div>
                    <div>
                        <p class="text-lg font-semibold text-gray-900 dark:text-slate-100">
                            <template v-if="isAdaptive">
                                Question {{ answeredCount + 1 }}
                                <span class="text-base font-normal text-gray-500 dark:text-slate-400"> of ~{{ estimatedTotal }}</span>
                            </template>
                            <template v-else>
                                Question {{ currentIndex + 1 }} of {{ questions.length }}
                            </template>
                        </p>
                        <p v-if="isAdaptive" class="text-sm text-gray-600 dark:text-slate-300">Adaptive — adjusting to your level</p>
                        <p v-else class="text-sm text-gray-600 dark:text-slate-300">{{ answeredCount }} answered</p>
                    </div>
                </div>

                <div class="flex-1 max-w-md">
                    <div class="flex items-center justify-between mb-2.5">
                        <span class="text-sm font-semibold text-gray-700 dark:text-slate-200">Progress</span>
                        <span class="inline-flex items-center rounded-full px-2 py-0.5 text-xs font-bold bg-teal-100 text-teal-700 dark:bg-teal-900/40 dark:text-teal-300">
                            {{ progressPercent }}%
                        </span>
                    </div>
                    <div class="w-full h-2 rounded-full overflow-hidden bg-gray-200 dark:bg-slate-700">
                        <div
                            class="h-full rounded-full transition-all duration-500 ease-out bg-[#007AFF] dark:bg-blue-400"
                            :style="{ width: progressPercent + '%' }"
                        ></div>
                    </div>
                    <p v-if="isAdaptive" class="mt-1.5 text-[11px] text-gray-500 dark:text-slate-400">{{ answeredCount }} answered · ~{{ estimatedTotal }} estimated</p>
                    <p v-else class="mt-1.5 text-[11px] text-gray-500 dark:text-slate-400">{{ answeredCount }} / {{ questions.length }} answered</p>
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

        <!-- Mobile navigator toggle (linear only) -->
        <div v-if="!isAdaptive && answeredCount > 0" class="w-full flex px-6 py-3">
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

                    <!-- Question / Review Card -->
                    <div :class="(!isAdaptive && answeredCount > 0) ? 'lg:col-span-9' : 'lg:col-span-12'" class="space-y-4">

                        <!-- Adaptive: mastery completion banner -->
                        <div
                            v-if="isAdaptive && adaptiveDone && adaptiveMastery"
                            class="flex items-center px-6 py-5 rounded-2xl bg-gradient-to-r from-teal-50 to-blue-50 border border-teal-200 dark:from-teal-900/30 dark:to-blue-900/30 dark:border-teal-700"
                        >
                            <div class="flex items-center justify-center w-12 h-12 rounded-full bg-teal-500 mr-4 flex-shrink-0">
                                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="font-bold text-teal-900 dark:text-teal-200 text-lg">Assessment complete!</p>
                                <p class="text-teal-700 dark:text-teal-300 text-sm">
                                    Proficiency level: <strong>{{ adaptiveMastery.label }}</strong> — redirecting to results…
                                </p>
                            </div>
                        </div>

                        <!-- Result Banner (reviewing phase) -->
                        <div
                            v-if="phase === 'reviewing' && currentQuestion && !adaptiveDone"
                            :class="[
                                'flex items-center px-6 py-4 rounded-2xl font-semibold text-lg shadow-sm',
                                currentQuestionCorrect
                                    ? 'bg-green-50 border border-green-200 text-green-800 dark:bg-green-900/30 dark:border-green-600/60 dark:text-green-300'
                                    : 'bg-red-50 border border-red-200 text-red-800 dark:bg-red-900/30 dark:border-red-600/60 dark:text-red-300'
                            ]"
                        >
                            <span class="flex items-center justify-center w-8 h-8 rounded-full mr-4 text-white text-base font-bold flex-shrink-0"
                                  :class="currentQuestionCorrect ? 'bg-green-500' : 'bg-red-500'">
                                {{ currentQuestionCorrect ? '✓' : '✗' }}
                            </span>
                            <span>{{ currentQuestionCorrect ? 'Correct!' : 'Incorrect — review the explanation below.' }}</span>
                        </div>

                        <div v-if="currentQuestion && !adaptiveDone" class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden dark:bg-slate-900 dark:border-slate-700">
                            <div class="p-8">
                                <div class="flex items-center justify-between mb-6">
                                    <span class="text-sm font-medium px-3 py-1 rounded-full bg-gray-100 text-gray-600 dark:bg-teal-900/40 dark:text-teal-400">
                                        <template v-if="isAdaptive">Question {{ answeredCount + 1 }}</template>
                                        <template v-else>Question {{ currentIndex + 1 }} of {{ questions.length }}</template>
                                    </span>
                                    <div class="flex items-center gap-2">
                                        <!-- Difficulty badge shown after answering (adaptive only) -->
                                        <span
                                            v-if="isAdaptive && phase === 'reviewing' && currentQuestion.difficulty_id"
                                            class="text-xs px-2 py-1 rounded-full font-semibold bg-indigo-100 text-indigo-700 dark:bg-indigo-900/40 dark:text-indigo-300"
                                        >
                                            {{ difficultyLabel(currentQuestion.difficulty_id) }}
                                        </span>
                                        <span v-if="phase === 'answering' && currentQuestion.expected_selection_count > 1"
                                              class="text-xs px-2 py-1 rounded bg-yellow-50 text-yellow-700 dark:bg-yellow-900/40 dark:text-yellow-400">
                                            Select {{ currentQuestion.expected_selection_count }} answers
                                        </span>
                                        <span v-else-if="phase === 'reviewing'"
                                              :class="['text-xs px-3 py-1 rounded-full font-semibold',
                                                  currentQuestionCorrect
                                                      ? 'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400'
                                                      : 'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-400']">
                                            {{ currentQuestionCorrect ? '✓ Correct' : '✗ Incorrect' }}
                                        </span>
                                    </div>
                                </div>

                                <!-- Answering mode -->
                                <component
                                    v-if="phase === 'answering'"
                                    :is="questionComponent(currentQuestion)"
                                    :key="'q-' + currentQuestion.id"
                                    :question="currentQuestion"
                                    :answer="{ question_id: currentQuestion.id, selected_options: localAnswers[currentQuestion.id] || [] }"
                                    :is-dark="isDarkMode"
                                    @selected="onSelected"
                                />

                                <!-- Reviewing mode -->
                                <component
                                    v-else
                                    :is="reviewComponent(currentQuestionEnriched)"
                                    :key="'r-' + currentQuestionEnriched.id"
                                    :question="currentQuestionEnriched"
                                    :answer="{ question_id: currentQuestion.id, selected_options: localAnswers[currentQuestion.id] || [] }"
                                    :is-dark="isDarkMode"
                                    :show-explanations="true"
                                />
                            </div>
                        </div>

                        <!-- Save Error -->
                        <div v-if="saveError" class="flex items-center gap-3 px-5 py-4 rounded-xl bg-red-50 border border-red-200 text-red-700 dark:bg-red-900/30 dark:border-red-700 dark:text-red-300">
                            <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                            </svg>
                            <span class="flex-1 text-sm font-medium">{{ saveError }}</span>
                            <button @click="onSubmitAnswer" class="text-sm font-semibold underline hover:no-underline whitespace-nowrap">Retry</button>
                        </div>
                    </div>

                    <!-- Question Navigator Sidebar (linear only) -->
                    <aside v-if="!isAdaptive && answeredCount > 0" class="hidden lg:flex lg:col-span-3 justify-end">
                        <div class="sticky top-24 w-full max-w-[17rem] bg-white rounded-2xl shadow-lg border border-gray-200 p-3.5 dark:bg-slate-900 dark:border-slate-700">
                            <h3 class="text-base font-bold text-gray-900 dark:text-slate-100">Question Navigator</h3>
                            <p class="mt-1 text-xs text-gray-500 dark:text-slate-400">Click an answered question to review it.</p>
                            <div class="mt-3 flex flex-wrap gap-2 text-[11px]">
                                <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                                    <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Correct
                                </span>
                                <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300">
                                    <span class="w-2 h-2 rounded-full bg-red-500"></span> Incorrect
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
                                    :disabled="!submittedIdsMap[q.id]"
                                    :aria-label="`Question ${idx + 1}`"
                                >
                                    {{ idx + 1 }}
                                </button>
                            </div>
                        </div>
                    </aside>
                </div>
            </div>
        </div>

        <!-- Mobile Navigator Drawer (linear only) -->
        <div
            v-if="!isAdaptive && showPaletteDrawer"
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
                <p class="mt-1 text-xs text-gray-500 dark:text-slate-400">Tap an answered question to review it.</p>
                <div class="mt-3 flex flex-wrap gap-2 text-[11px]">
                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-emerald-100 text-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300">
                        <span class="w-2 h-2 rounded-full bg-emerald-500"></span> Correct
                    </span>
                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-red-100 text-red-700 dark:bg-red-900/30 dark:text-red-300">
                        <span class="w-2 h-2 rounded-full bg-red-500"></span> Incorrect
                    </span>
                    <span class="inline-flex items-center gap-1 rounded-full px-2 py-1 bg-gray-200 text-gray-700 dark:bg-slate-700 dark:text-slate-200">
                        <span class="w-2 h-2 rounded-full bg-gray-500"></span> Unanswered
                    </span>
                </div>
                <div class="mt-4 grid grid-cols-5 gap-1.5">
                    <button
                        v-for="(q, idx) in questions"
                        :key="q.id"
                        @click="navigateTo(idx)"
                        class="w-9 h-9 rounded-full text-[11px] font-bold border transition-all duration-150"
                        :class="paletteItemClass(idx, q.id)"
                        :disabled="!submittedIdsMap[q.id]"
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

                    <!-- Back (linear only) -->
                    <button
                        v-if="!isAdaptive"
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

                    <!-- Spacer for adaptive mode (replaces Back) -->
                    <div v-else class="w-24"></div>

                    <div class="hidden sm:flex items-center space-x-2 text-sm text-gray-600 dark:text-slate-300">
                        <template v-if="isAdaptive">
                            <span>{{ answeredCount }} answered</span>
                        </template>
                        <template v-else>
                            <span>{{ currentIndex + 1 }} of {{ questions.length }}</span>
                            <div class="w-2 h-2 bg-gray-300 rounded-full dark:bg-slate-600"></div>
                            <span>{{ answeredCount }} answered</span>
                        </template>
                    </div>

                    <!-- Submit Answer (answering phase) -->
                    <button
                        v-if="phase === 'answering'"
                        @click="onSubmitAnswer"
                        :disabled="!currentQuestionAnswered || savingAnswer"
                        :class="[
                            'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg',
                            (!currentQuestionAnswered || savingAnswer)
                                ? 'bg-gray-100 text-gray-400 cursor-not-allowed shadow-none'
                                : 'bg-[#007AFF] hover:bg-[#006AE0] text-white'
                        ]"
                    >
                        <span>{{ savingAnswer ? 'Checking...' : 'Submit Answer' }}</span>
                        <svg v-if="savingAnswer" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"/>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"/>
                        </svg>
                        <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </button>

                    <!-- Adaptive: View Results (done) -->
                    <button
                        v-else-if="isAdaptive && adaptiveDone"
                        @click="goToResults"
                        class="flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold bg-[#34C759] hover:bg-[#2AAC4C] text-white transition-all duration-200"
                    >
                        <span>View Results</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    <!-- Adaptive: Next Question (reviewing, not done) -->
                    <button
                        v-else-if="isAdaptive && phase === 'reviewing' && pendingNextQuestion"
                        @click="loadNextAdaptiveQuestion"
                        class="flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold bg-[#007AFF] hover:bg-[#006AE0] text-white transition-all duration-200"
                    >
                        <span>Next Question</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    <!-- Linear: Next Question (reviewing, not last) -->
                    <button
                        v-else-if="!isAdaptive && currentIndex < questions.length - 1"
                        @click="navigateNext"
                        class="flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold bg-[#007AFF] hover:bg-[#006AE0] text-white transition-all duration-200"
                    >
                        <span>Next Question</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                    </button>

                    <!-- Linear: Finish Quiz (reviewing, last question) -->
                    <button
                        v-else-if="!isAdaptive"
                        @click="doSubmit"
                        :disabled="submitting"
                        :class="[
                            'flex items-center space-x-2 px-6 py-3 rounded-xl font-semibold transition-all duration-200 shadow-lg',
                            submitting
                                ? 'bg-gray-100 text-gray-400 cursor-not-allowed shadow-none'
                                : 'bg-[#34C759] hover:bg-[#2AAC4C] text-white'
                        ]"
                    >
                        <span>{{ submitting ? 'Finishing...' : 'Finish Quiz' }}</span>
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
                <h3 class="text-xl font-bold text-gray-900 dark:text-slate-100">Pause Quiz?</h3>
                <p class="mt-2 text-sm text-gray-600 dark:text-slate-300">
                    Your answers are saved. You can continue this quiz later.
                </p>
                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <button
                        @click="showPauseConfirm = false"
                        class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50 dark:border-slate-600 dark:bg-slate-800 dark:text-slate-200 dark:hover:bg-slate-700"
                    >
                        Continue Quiz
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
import Type6 from '@/components/quiz-types/Type6.vue'
import Type7 from '@/components/quiz-types/Type7.vue'
import Type1Review from '@/components/quiz-types/Type1Review.vue'
import Type2Review from '@/components/quiz-types/Type2Review.vue'
import Type3Review from '@/components/quiz-types/Type3Review.vue'
import Type4Review from '@/components/quiz-types/Type4Review.vue'
import Type5Review from '@/components/quiz-types/Type5Review.vue'
import Type6Review from '@/components/quiz-types/Type6Review.vue'
import Type7Review from '@/components/quiz-types/Type7Review.vue'

const DIFFICULTY_LABELS = { 1: 'Very Easy', 2: 'Easy', 3: 'Medium', 4: 'Hard', 5: 'Very Hard' }

export default {
    components: {
        Head, Link, Timer,
        Type1, Type2, Type3, Type4, Type5, Type6, Type7,
        Type1Review, Type2Review, Type3Review, Type4Review, Type5Review, Type6Review, Type7Review,
    },
    setup() {
        const { isDark, toggleTheme, initializeTheme } = useTheme()
        initializeTheme()
        return { isDarkMode: isDark, toggleTheme }
    },
    props: {
        product: Object,
        course: Object,
        domain: Object,
        objective: Object,
        assessment: Object,
        // Linear mode
        questions: { type: Array, default: () => [] },
        savedAnswers: { type: Object, default: () => ({}) },
        // Adaptive mode (optional)
        question: { type: Object, default: null },
        adaptiveProgress: { type: Object, default: null },
    },
    data() {
        const isAdaptive = !!this.adaptiveProgress

        // Adaptive state
        const adaptiveData = isAdaptive ? {
            currentAdaptiveQuestion: this.question,
            adaptiveAnsweredCount: this.adaptiveProgress?.answered ?? 0,
            estimatedTotal: this.adaptiveProgress?.estimatedTotal ?? 10,
            adaptiveDone: false,
            adaptiveMastery: null,
            adaptiveRedirectUrl: null,
            pendingNextQuestion: null,
            pendingNextProgress: null,
        } : {
            currentAdaptiveQuestion: null,
            adaptiveAnsweredCount: 0,
            estimatedTotal: 10,
            adaptiveDone: false,
            adaptiveMastery: null,
            adaptiveRedirectUrl: null,
            pendingNextQuestion: null,
            pendingNextProgress: null,
        }

        // Linear state
        const localAnswers = { ...this.savedAnswers }
        const submittedIdsMap = {}
        Object.keys(localAnswers).forEach(id => {
            if ((localAnswers[id] || []).length > 0) {
                submittedIdsMap[Number(id)] = true
            }
        })

        // Seed revealedAnswers from questions that already have correct_options (resumed session)
        const revealedAnswers = {}
        this.questions.forEach(q => {
            if (submittedIdsMap[q.id] && q.correct_options !== undefined) {
                revealedAnswers[q.id] = {
                    is_correct: q.is_correct ?? false,
                    correct_options: q.correct_options ?? [],
                    justifications: q.justifications ?? {},
                }
            }
        })


        const firstUnansweredIdx = this.questions.findIndex(q => !submittedIdsMap[q.id])
        const resumeIndex = firstUnansweredIdx === -1 ? Math.max(0, this.questions.length - 1) : firstUnansweredIdx
        const resumePhase = firstUnansweredIdx === -1 ? 'reviewing' : 'answering'

        return {
            isAdaptive,
            ...adaptiveData,
            // Linear
            currentIndex: resumeIndex,
            phase: isAdaptive ? 'answering' : resumePhase,
            localAnswers,
            submittedIdsMap,
            revealedAnswers,
            savingAnswer: false,
            saveError: null,
            submitting: false,
            showPauseConfirm: false,
            showPaletteDrawer: false,
        }
    },
    computed: {
        currentQuestion() {
            if (this.isAdaptive) return this.currentAdaptiveQuestion
            return this.questions[this.currentIndex] || null
        },
        answeredCount() {
            if (this.isAdaptive) return this.adaptiveAnsweredCount
            return Object.values(this.submittedIdsMap).filter(Boolean).length
        },
        progressPercent() {
            if (this.isAdaptive) {
                return this.estimatedTotal > 0
                    ? Math.min(100, Math.round((this.adaptiveAnsweredCount / this.estimatedTotal) * 100))
                    : 0
            }
            return this.questions.length > 0
                ? Math.round((this.answeredCount / this.questions.length) * 100)
                : 0
        },
        currentQuestionAnswered() {
            return (this.localAnswers[this.currentQuestion?.id] || []).length > 0
        },
        currentQuestionCorrect() {
            if (!this.currentQuestion) return false
            return this.isQuestionCorrect(this.currentQuestion.id)
        },
        currentQuestionEnriched() {
            if (!this.currentQuestion) return null
            const revealed = this.revealedAnswers[this.currentQuestion.id]
            if (!revealed) return this.currentQuestion
            return { ...this.currentQuestion, ...revealed }
        },
    },
    methods: {
        difficultyLabel(id) {
            return DIFFICULTY_LABELS[id] ?? 'Medium'
        },
        questionComponent(question) {
            return `Type${question?.type?.id || 1}`
        },
        reviewComponent(question) {
            return `Type${question?.type?.id || 1}Review`
        },
        isQuestionCorrect(questionId) {
            return this.revealedAnswers[questionId]?.is_correct ?? false
        },
        paletteItemClass(idx, questionId) {
            const isSubmitted = !!this.submittedIdsMap[questionId]
            const isCurrent = this.currentIndex === idx
            const ring = isCurrent ? 'ring-2 ring-offset-2 ring-teal-500 dark:ring-teal-400 dark:ring-offset-slate-900' : ''

            if (!isSubmitted) {
                return `border-gray-300 bg-gray-100 text-gray-400 cursor-not-allowed dark:border-slate-600 dark:bg-slate-800 dark:text-slate-500 ${ring}`
            }

            if (this.isQuestionCorrect(questionId)) {
                return `border-emerald-300 bg-emerald-50 text-emerald-700 hover:bg-emerald-100 dark:border-emerald-700 dark:bg-emerald-900/30 dark:text-emerald-300 ${ring}`
            }

            return `border-red-300 bg-red-50 text-red-700 hover:bg-red-100 dark:border-red-700 dark:bg-red-900/30 dark:text-red-300 ${ring}`
        },
        onSelected(selectedOptions) {
            if (!this.currentQuestion) return
            this.localAnswers = { ...this.localAnswers, [this.currentQuestion.id]: selectedOptions }
        },
        async onSubmitAnswer() {
            if (!this.currentQuestion || this.savingAnswer) return
            const questionId = this.currentQuestion.id
            const selectedOptions = this.localAnswers[questionId] || []
            if (selectedOptions.length === 0) return

            this.savingAnswer = true
            this.saveError = null
            try {
                const { data } = await axios.post(
                    this.route('learn.objectives.test.answer', [this.product.slug, this.objective.slug, this.assessment.id]),
                    {
                        question_id: questionId,
                        selected_options: selectedOptions,
                        question_elapsed_seconds: this.$refs.timer?.questionTimer ?? null,
                    }
                )
                this.revealedAnswers = {
                    ...this.revealedAnswers,
                    [questionId]: {
                        is_correct: data.is_correct,
                        correct_options: data.correct_options ?? [],
                        justifications: data.justifications ?? {},
                    },
                }
                this.submittedIdsMap = { ...this.submittedIdsMap, [questionId]: true }
                this.phase = 'reviewing'

                if (this.isAdaptive) {
                    if (data.is_done) {
                        this.adaptiveDone = true
                        this.adaptiveMastery = data.mastery
                        this.adaptiveRedirectUrl = data.redirect
                        this.adaptiveAnsweredCount++
                        // Auto-redirect after a short delay
                        setTimeout(() => this.goToResults(), 3000)
                    } else {
                        this.pendingNextQuestion = data.next_question
                        this.pendingNextProgress = data.adaptive_progress
                        this.adaptiveAnsweredCount++
                        if (this.pendingNextProgress) {
                            this.estimatedTotal = this.pendingNextProgress.estimatedTotal
                        }
                    }
                }
            } catch (_) {
                this.saveError = 'Could not save your answer. Please check your connection and try again.'
            } finally {
                this.savingAnswer = false
            }
        },
        loadNextAdaptiveQuestion() {
            if (!this.pendingNextQuestion) return
            this.currentAdaptiveQuestion = this.pendingNextQuestion
            this.pendingNextQuestion = null
            this.pendingNextProgress = null
            this.localAnswers = {}
            this.phase = 'answering'
            this.saveError = null
            this.$refs.timer?.resetQuestionTimer()
        },
        goToResults() {
            if (this.adaptiveRedirectUrl) {
                router.get(this.adaptiveRedirectUrl)
            }
        },
        navigateNext() {
            if (this.currentIndex >= this.questions.length - 1) return
            this.currentIndex++
            const nextQuestion = this.questions[this.currentIndex]
            this.phase = this.submittedIdsMap[nextQuestion.id] ? 'reviewing' : 'answering'
            this.saveError = null
            this.$refs.timer?.resetQuestionTimer()
        },
        navigateBack() {
            if (this.currentIndex === 0) return
            this.currentIndex--
            this.phase = 'reviewing'
            this.saveError = null
            this.$refs.timer?.resetQuestionTimer()
        },
        navigateTo(idx) {
            if (!this.submittedIdsMap[this.questions[idx].id]) return
            this.currentIndex = idx
            this.phase = 'reviewing'
            this.saveError = null
            this.showPaletteDrawer = false
            this.$refs.timer?.resetQuestionTimer()
        },
        pauseTest() {
            this.showPauseConfirm = true
        },
        async confirmPause() {
            const elapsed = this.$refs.timer?.totalTimer ?? 0
            try {
                await axios.post(
                    this.route('learn.objectives.test.pause', [this.product.slug, this.objective.slug, this.assessment.id]),
                    { elapsed_seconds: elapsed }
                )
            } catch (_) { /* ignore — navigate regardless */ }
            router.get(this.route('learn.objectives.test.show', [this.product.slug, this.objective.slug]))
        },
        doSubmit() {
            this.submitting = true
            const answers = this.questions.map(q => ({
                question_id: q.id,
                selected_options: this.localAnswers[q.id] || [],
            }))
            router.post(
                this.route('learn.objectives.test.submit', [this.product.slug, this.objective.slug, this.assessment.id]),
                { answers },
                { onFinish: () => { this.submitting = false } }
            )
        },
    },
}
</script>
