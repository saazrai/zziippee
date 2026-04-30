<template>
    <LearnLayout
        :course="course"
        :product="product"
        page-title="Practice exams"
        :back-url="route('learn.product', product.slug)"
        back-text="Back to course home"
        :show-blocks-sidebar="false"
        content-class="max-w-6xl mx-auto w-full px-4 sm:px-6 py-6"
    >
        <Head title="Practice Exams" />

        <div :class="isDarkMode ? 'min-h-screen bg-gray-900' : 'min-h-screen bg-gray-100 dark:bg-gray-950'">
            <!-- Main Content -->
            <div class="max-w-6xl mx-auto">
                <!-- Header -->
                <div :class="isDarkMode ? 'bg-gray-800 rounded-2xl shadow-sm border border-gray-700 p-8 mb-8' : 'bg-white rounded-2xl shadow-sm border border-gray-200 p-8 mb-8'">
                    <div>
                        <h1 :class="isDarkMode ? 'text-3xl font-bold text-white mb-2' : 'text-3xl font-bold text-gray-900 mb-2'">Practice Exams</h1>
                        <p :class="isDarkMode ? 'text-gray-300' : 'text-gray-600'">Test your knowledge with full-length practice exams</p>
                    </div>
                </div>

                <!-- Exam Info Card -->
                <div v-if="examSettings" :class="isDarkMode ? 'bg-gray-800 rounded-2xl shadow-sm border border-gray-700 p-8 mb-8' : 'bg-white rounded-2xl shadow-sm border border-gray-200 p-8 mb-8'">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <div>
                            <h2 :class="isDarkMode ? 'text-2xl font-bold text-white mb-4' : 'text-2xl font-bold text-gray-900 mb-4'">{{ examSettings.examType?.name || 'Practice Exam' }}</h2>
                            <p :class="isDarkMode ? 'text-gray-300 mb-6' : 'text-gray-600 mb-6'">{{ examSettings.description || 'Prepare for your certification with this comprehensive practice exam.' }}</p>
                            
                            <div class="space-y-3">
                                <div :class="isDarkMode ? 'flex items-center text-gray-300' : 'flex items-center text-gray-700'">
                                    <svg :class="isDarkMode ? 'w-5 h-5 mr-3 text-gray-500' : 'w-5 h-5 mr-3 text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                    </svg>
                                    <span>{{ examSettings.questionCount || 0 }} Questions</span>
                                </div>
                                
                                <div :class="isDarkMode ? 'flex items-center text-gray-300' : 'flex items-center text-gray-700'">
                                    <svg :class="isDarkMode ? 'w-5 h-5 mr-3 text-gray-500' : 'w-5 h-5 mr-3 text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>{{ examSettings.durationForHumans || examSettings.duration + ' Minutes' }}</span>
                                </div>
                                
                                <div :class="isDarkMode ? 'flex items-center text-gray-300' : 'flex items-center text-gray-700'">
                                    <svg :class="isDarkMode ? 'w-5 h-5 mr-3 text-gray-500' : 'w-5 h-5 mr-3 text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    <span>{{ examSettings.passingScore || 70 }}% Passing Score</span>
                                </div>
                                
                                <div :class="isDarkMode ? 'flex items-center text-gray-300' : 'flex items-center text-gray-700'">
                                    <svg :class="isDarkMode ? 'w-5 h-5 mr-3 text-gray-500' : 'w-5 h-5 mr-3 text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                                    </svg>
                                    <span>{{ examSettings.hasUnlimitedAttempts ? 'Unlimited' : examSettings.maxAttempts }} Attempts{{ !examSettings.hasUnlimitedAttempts ? ' (' + examSettings.attemptCount + ' used)' : '' }}</span>
                                </div>
                            </div>
                            
                                        <!-- Cooldown Warning -->
                            <div v-if="examSettings.cooldownEndsAt && !canTakeExam" :class="isDarkMode ? 'mt-6 p-4 bg-yellow-900/20 border border-yellow-700 rounded-lg' : 'mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg'">
                                <div class="flex">
                                    <svg class="w-5 h-5 text-yellow-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7-4a1 1 0 11-2 0 1 1 0 012 0zM9 9a1 1 0 000 2v3a1 1 0 001 1h1a1 1 0 100-2v-3a1 1 0 00-1-1H9z" clip-rule="evenodd"/>
                                    </svg>
                                    <p :class="isDarkMode ? 'text-sm text-yellow-300' : 'text-sm text-yellow-800'">
                                        You must wait {{ timeUntilCooldownEnds }} before taking another exam.
                                    </p>
                                </div>
                            </div>
                            
                            <!-- Max Attempts Warning -->
                            <div v-else-if="!examSettings.hasUnlimitedAttempts && examSettings.attemptCount >= examSettings.maxAttempts" :class="isDarkMode ? 'mt-6 p-4 bg-red-900/20 border border-red-700 rounded-lg' : 'mt-6 p-4 bg-red-50 border border-red-200 rounded-lg'">
                                <div class="flex">
                                    <svg class="w-5 h-5 text-red-400 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    <p :class="isDarkMode ? 'text-sm text-red-300' : 'text-sm text-red-800'">
                                        You have used all {{ examSettings.maxAttempts }} attempts for this exam.
                                    </p>
                                </div>
                            </div>
                            
                            <button @click="startExam" 
                                    :disabled="!examSettings.canTakeExam"
                                    :class="examSettings.canTakeExam ? 'bg-blue-600 hover:bg-blue-700' : 'bg-gray-400 cursor-not-allowed'"
                                    class="mt-8 w-full inline-flex items-center justify-center px-6 py-3 text-white font-medium rounded-lg transition-colors duration-200">
                                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                {{ examSettings.canTakeExam ? (examSettings.hasInProgressAttempt ? 'Resume Exam' : 'Start Exam') : 'Exam Unavailable' }}
                            </button>
                        </div>
                        
                        <div>
                            <h3 :class="isDarkMode ? 'text-lg font-semibold text-white mb-4' : 'text-lg font-semibold text-gray-900 mb-4'">Exam Guidelines</h3>
                            <ul :class="isDarkMode ? 'space-y-3 text-gray-300' : 'space-y-3 text-gray-600'">
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>{{ examPolicy.allow_skip ? 'Skipping unanswered questions is allowed' : 'Skipping unanswered questions is not allowed' }}</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>{{ examPolicy.allow_backtrack ? 'Backtracking between questions is enabled' : 'Backtracking is disabled for this exam type' }}</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>All questions are multiple choice with one correct answer</span>
                                </li>
                                <li v-if="examSettings.randomizeQuestions" class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Questions are presented in random order</span>
                                </li>
                                <li v-if="examSettings.randomizeAnswers" class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Answer choices are shuffled for each question</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>You can flag questions for review and return to them later</span>
                                </li>
                                <li class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>The exam timer will pause if you close the browser</span>
                                </li>
                                <li v-if="examSettings.showResults" class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Results are shown immediately after completion</span>
                                </li>
                                <li v-if="examSettings.showCorrectAnswers" class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>Correct answers and explanations provided after exam</span>
                                </li>
                                <li v-if="examSettings.allowReview" class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-green-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>You can review your answers after submission</span>
                                </li>
                                <li v-if="examSettings.cooldownMinutes > 0" class="flex items-start">
                                    <svg class="w-5 h-5 mr-2 text-yellow-500 flex-shrink-0 mt-0.5" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    <span>{{ examSettings.cooldownMinutes }} minute wait between attempts</span>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Overall Progress Across Attempts -->
                <div
                    v-if="historicalSummary && historicalSummary.hasPrevious"
                    :class="isDarkMode ? 'bg-gray-800 rounded-2xl shadow-sm border border-gray-700 p-8 mb-8' : 'bg-white rounded-2xl shadow-sm border border-gray-200 p-8 mb-8'"
                >
                    <div class="flex items-center justify-between mb-6">
                        <h3 :class="isDarkMode ? 'text-xl font-bold text-white' : 'text-xl font-bold text-gray-900'">
                            Overall Progress Across Attempts
                        </h3>
                        <span :class="isDarkMode ? 'text-xs px-2 py-1 rounded-full bg-indigo-900/40 text-indigo-300' : 'text-xs px-2 py-1 rounded-full bg-indigo-100 text-indigo-700'">
                            {{ historicalSummary.attempts }} completed attempts
                        </span>
                    </div>

                    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
                        <div :class="isDarkMode ? 'rounded-xl p-4 bg-gray-900/60 border border-gray-700' : 'rounded-xl p-4 bg-gray-50 border border-gray-100'">
                            <p :class="isDarkMode ? 'text-xs text-gray-400' : 'text-xs text-gray-500'">Latest score</p>
                            <p :class="isDarkMode ? 'text-2xl font-bold text-white' : 'text-2xl font-bold text-gray-900'">{{ historicalSummary.latestScore }}%</p>
                        </div>
                        <div :class="isDarkMode ? 'rounded-xl p-4 bg-gray-900/60 border border-gray-700' : 'rounded-xl p-4 bg-gray-50 border border-gray-100'">
                            <p :class="isDarkMode ? 'text-xs text-gray-400' : 'text-xs text-gray-500'">Average score</p>
                            <p :class="isDarkMode ? 'text-2xl font-bold text-white' : 'text-2xl font-bold text-gray-900'">{{ historicalSummary.averageScore }}%</p>
                        </div>
                        <div :class="isDarkMode ? 'rounded-xl p-4 bg-gray-900/60 border border-gray-700' : 'rounded-xl p-4 bg-gray-50 border border-gray-100'">
                            <p :class="isDarkMode ? 'text-xs text-gray-400' : 'text-xs text-gray-500'">Best score</p>
                            <p :class="isDarkMode ? 'text-2xl font-bold text-white' : 'text-2xl font-bold text-gray-900'">{{ historicalSummary.bestScore }}%</p>
                        </div>
                        <div :class="isDarkMode ? 'rounded-xl p-4 bg-gray-900/60 border border-gray-700' : 'rounded-xl p-4 bg-gray-50 border border-gray-100'">
                            <p :class="isDarkMode ? 'text-xs text-gray-400' : 'text-xs text-gray-500'">Trend (last 3 vs first 3)</p>
                            <p
                                class="text-2xl font-bold"
                                :class="historicalSummary.scoreImprovement >= 0 ? 'text-green-600' : 'text-red-600'"
                            >
                                {{ historicalSummary.scoreImprovement >= 0 ? '+' : '' }}{{ historicalSummary.scoreImprovement }}%
                            </p>
                        </div>
                    </div>

                    <div v-if="historicalSummary.recommendations && historicalSummary.recommendations.length > 0"
                         :class="isDarkMode ? 'rounded-xl border border-amber-800 bg-amber-900/20 p-4' : 'rounded-xl border border-amber-200 bg-amber-50 p-4'">
                        <h4 :class="isDarkMode ? 'text-sm font-semibold text-amber-300 mb-2' : 'text-sm font-semibold text-amber-800 mb-2'">Actionable next steps</h4>
                        <ul :class="isDarkMode ? 'space-y-1 text-sm text-amber-200' : 'space-y-1 text-sm text-amber-900'">
                            <li v-for="(tip, idx) in historicalSummary.recommendations" :key="`index-tip-${idx}`">- {{ tip }}</li>
                        </ul>
                    </div>
                </div>

                <!-- Previous Attempts -->
                <div v-if="userExams && userExams.length > 0" :class="isDarkMode ? 'bg-gray-800 rounded-2xl shadow-sm border border-gray-700 p-8' : 'bg-white rounded-2xl shadow-sm border border-gray-200 p-8'">
                    <h3 :class="isDarkMode ? 'text-xl font-bold text-white mb-6' : 'text-xl font-bold text-gray-900 mb-6'">Previous Attempts</h3>
                    
                    <div class="space-y-4">
                        <div v-for="exam in userExams" :key="exam.id" 
                             :class="isDarkMode ? 'border border-gray-700 rounded-lg p-4 hover:bg-gray-700 transition-colors' : 'border border-gray-200 rounded-lg p-4 hover:bg-gray-50 transition-colors'">
                            <div class="flex items-center justify-between">
                                <div>
                                    <div class="flex items-center space-x-4">
                                        <span :class="isDarkMode ? 'text-sm text-gray-400' : 'text-sm text-gray-500'">{{ formatDate(exam.created_at) }}</span>
                                        <span :class="getScoreBadgeClass(exam.score)"
                                              class="px-2 py-1 text-xs font-medium rounded-full">
                                            {{ exam.score }}%
                                        </span>
                                        <span v-if="exam.status === 'completed'" :class="isDarkMode ? 'text-sm text-gray-300' : 'text-sm text-gray-600'">
                                            {{ exam.correct_answers }}/{{ exam.total_questions }} correct
                                        </span>
                                    </div>
                                    <p :class="isDarkMode ? 'text-sm text-gray-400 mt-1' : 'text-sm text-gray-500 mt-1'">
                                        Duration: {{ formatDuration(exam.duration) }}
                                    </p>
                                </div>
                                
                                <Link v-if="exam.status === 'completed'" 
                                      :href="examResultsUrl(exam.id)"
                                      :class="isDarkMode ? 'inline-flex items-center px-4 py-2 border border-gray-600 text-sm font-medium rounded-md text-gray-300 bg-gray-800 hover:bg-gray-700' : 'inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50'">
                                    View Results
                                </Link>
                                <button
                                    v-else-if="exam.can_resume"
                                    @click="resumeExam(exam.id)"
                                    :class="isDarkMode ? 'inline-flex items-center px-4 py-2 border border-blue-700 text-sm font-medium rounded-md text-blue-300 bg-blue-900/30 hover:bg-blue-900/50' : 'inline-flex items-center px-4 py-2 border border-blue-300 text-sm font-medium rounded-md text-blue-700 bg-blue-50 hover:bg-blue-100'"
                                >
                                    Resume
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- No Exam Settings -->
                <div v-else-if="!examSettings" :class="isDarkMode ? 'bg-gray-800 rounded-2xl shadow-sm border border-gray-700 p-8' : 'bg-white rounded-2xl shadow-sm border border-gray-200 p-8'">
                    <div class="text-center">
                        <svg :class="isDarkMode ? 'mx-auto h-12 w-12 text-gray-500' : 'mx-auto h-12 w-12 text-gray-400'" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                        </svg>
                        <h3 :class="isDarkMode ? 'mt-2 text-sm font-medium text-white' : 'mt-2 text-sm font-medium text-gray-900'">No exams available</h3>
                        <p :class="isDarkMode ? 'mt-1 text-sm text-gray-400' : 'mt-1 text-sm text-gray-500'">Practice exams will be available soon for this product.</p>
                    </div>
                </div>
            </div>
        </div>
    </LearnLayout>
</template>

<script>
import { Head, Link } from '@inertiajs/vue3'
import LearnLayout from '@/layouts/LearnLayout.vue'
import { useTheme } from '@/composables/useTheme'
import { route } from 'ziggy-js'

export default {
    components: {
        Head,
        Link,
        LearnLayout,
    },
    props: {
        product: Object,
        course: Object,
        examSettings: Object,
        historicalSummary: Object,
        userExams: Array
    },
    setup() {
        const { isDark } = useTheme()
        return { isDarkMode: isDark }
    },
    computed: {
        canTakeExam() {
            return this.examSettings?.canTakeExam || false;
        },
        timeUntilCooldownEnds() {
            if (!this.examSettings?.cooldownEndsAt) return '';
            
            const endTime = new Date(this.examSettings.cooldownEndsAt);
            const now = new Date();
            const diff = endTime - now;
            
            if (diff <= 0) return '';
            
            const hours = Math.floor(diff / (1000 * 60 * 60));
            const minutes = Math.floor((diff % (1000 * 60 * 60)) / (1000 * 60));
            
            if (hours > 0) {
                return `${hours} hour${hours > 1 ? 's' : ''} ${minutes} minute${minutes > 1 ? 's' : ''}`;
            }
            return `${minutes} minute${minutes > 1 ? 's' : ''}`;
        },
        examPolicy() {
            return {
                allow_skip: false,
                allow_backtrack: false,
                ...(this.examSettings?.policy || {}),
            };
        }
    },
    methods: {
        examResultsUrl(examId) {
            return route('learn.exams.results', [this.product.slug, examId]);
        },
        startExam() {
            if (!this.canTakeExam) return;
            this.$inertia.post(route('learn.exams.start', [this.product.slug, this.examSettings.id]));
        },
        resumeExam(assessmentId) {
            this.$inertia.post(route('learn.exams.resume', [this.product.slug, assessmentId]));
        },
        formatDate(date) {
            return new Date(date).toLocaleDateString('en-US', {
                year: 'numeric',
                month: 'short',
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            });
        },
        formatDuration(seconds) {
            const hours = Math.floor(seconds / 3600);
            const minutes = Math.floor((seconds % 3600) / 60);
            const secs = seconds % 60;
            
            if (hours > 0) {
                return `${hours}h ${minutes}m`;
            } else {
                return `${minutes}m ${secs}s`;
            }
        },
        getScoreBadgeClass(score) {
            const isDark = this.isDarkMode;
            if (score >= 80) return isDark ? 'bg-green-900/30 text-green-300 border border-green-700' : 'bg-green-100 text-green-800';
            if (score >= 70) return isDark ? 'bg-yellow-900/30 text-yellow-300 border border-yellow-700' : 'bg-yellow-100 text-yellow-800';
            return isDark ? 'bg-red-900/30 text-red-300 border border-red-700' : 'bg-red-100 text-red-800';
        }
    }
}
</script>