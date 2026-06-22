<template>
    <div :class="['space-y-6', isDarkMode ? 'bg-gray-900' : '']">
        <!-- Journey Status Banner (if applicable) -->
        <div v-if="journeyStatus && journeyStatus.has_study_plan" :class="[
            'rounded-xl p-6 text-white mb-6',
            isDarkMode 
                ? 'bg-gradient-to-r from-green-600 to-blue-700' 
                : 'bg-gradient-to-r from-green-500 to-blue-600'
        ]">
            <div class="flex items-center">
                <svg class="w-8 h-8 mr-4" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                </svg>
                <div>
                    <h2 class="text-xl font-bold mb-1">🎉 Your personalized path to learn is ready!</h2>
                    <p :class="[isDarkMode ? 'text-green-200' : 'text-green-100']">
                        Based on your initial assessment and preferences, your adaptive study plan has been created.
                        <Link :href="route('learn.study-plan.index', product.slug)" class="underline font-medium ml-2 hover:text-white">
                            View Study Plan →
                        </Link>
                    </p>
                </div>
            </div>
        </div>

        <!-- Course Header -->
        <div :class="[
            'rounded-xl p-6 text-white',
            isDarkMode 
                ? 'bg-gradient-to-r from-blue-700 to-purple-800' 
                : 'bg-gradient-to-r from-blue-600 to-purple-700'
        ]">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <h1 class="text-2xl lg:text-3xl font-bold mb-2">
                        {{ product.course.name }}
                    </h1>
                    <p class="text-blue-100 mb-4 lg:mb-0">
                        {{ product.course.code }} • 
                        {{ progressData.courseInfo.total_domains }} Domains • 
                        {{ progressData.courseInfo.total_lessons }} Lessons • 
                        {{ progressData.courseInfo.total_questions }} Questions
                    </p>
                </div>
                <div class="flex flex-col lg:items-end">
                    <div class="text-3xl font-bold mb-1">{{ progressPercentage.toFixed(0) }}%</div>
                    <div class="text-blue-100">Overall Progress</div>
                </div>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            <div :class="[
                'rounded-lg p-4 shadow-sm border',
                isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white'
            ]">
                <div class="flex items-center">
                    <div :class="[
                        'p-2 rounded-lg',
                        isDarkMode ? 'bg-green-900' : 'bg-green-100'
                    ]">
                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p :class="[
                            'text-sm',
                            isDarkMode ? 'text-gray-400' : 'text-gray-600'
                        ]">Completed</p>
                        <p :class="[
                            'text-lg font-semibold',
                            isDarkMode ? 'text-white' : 'text-gray-900'
                        ]">{{ attempted }} / {{ total }}</p>
                    </div>
                </div>
            </div>

            <div :class="[
                'rounded-lg p-4 shadow-sm border',
                isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white'
            ]">
                <div class="flex items-center">
                    <div :class="[
                        'p-2 rounded-lg',
                        isDarkMode ? 'bg-blue-900' : 'bg-blue-100'
                    ]">
                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p :class="[
                            'text-sm',
                            isDarkMode ? 'text-gray-400' : 'text-gray-600'
                        ]">Avg Score</p>
                        <p :class="[
                            'text-lg font-semibold',
                            isDarkMode ? 'text-white' : 'text-gray-900'
                        ]">{{ progressData.performanceStats.average_score }}%</p>
                    </div>
                </div>
            </div>

            <div :class="[
                'rounded-lg p-4 shadow-sm border',
                isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white'
            ]">
                <div class="flex items-center">
                    <div :class="[
                        'p-2 rounded-lg',
                        isDarkMode ? 'bg-purple-900' : 'bg-purple-100'
                    ]">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p :class="[
                            'text-sm',
                            isDarkMode ? 'text-gray-400' : 'text-gray-600'
                        ]">Study Time</p>
                        <p :class="[
                            'text-lg font-semibold',
                            isDarkMode ? 'text-white' : 'text-gray-900'
                        ]">{{ formatStudyTime(progressData.performanceStats.total_time_spent) }}</p>
                    </div>
                </div>
            </div>

            <div :class="[
                'rounded-lg p-4 shadow-sm border',
                isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white'
            ]">
                <div class="flex items-center">
                    <div :class="[
                        'p-2 rounded-lg',
                        isDarkMode ? 'bg-orange-900' : 'bg-orange-100'
                    ]">
                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 18.657A8 8 0 716.343 7.343S7 9 9 10c0-2 .5-5 2.986-7C14 5 16.09 5.777 17.656 7.343A7.975 7.975 0 0120 13a7.975 7.975 0 01-2.343 5.657z"></path>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p :class="[
                            'text-sm',
                            isDarkMode ? 'text-gray-400' : 'text-gray-600'
                        ]">Study Streak</p>
                        <p :class="[
                            'text-lg font-semibold',
                            isDarkMode ? 'text-white' : 'text-gray-900'
                        ]">{{ progressData.studyPattern.current_streak }} days</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Progress Details -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- Overall Progress Bar -->
                <div :class="[
                    'rounded-xl shadow-sm border p-6',
                    isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white'
                ]">
                    <h3 :class="[
                        'text-lg font-semibold mb-4',
                        isDarkMode ? 'text-white' : 'text-gray-900'
                    ]">Study Practice Progress</h3>
                    <div class="flex items-center space-x-4 mb-4">
                        <span :class="[
                            'text-3xl font-bold',
                            isDarkMode ? 'text-white' : 'text-gray-800'
                        ]">{{ progressPercentage.toFixed(0) }}%</span>
                        <div :class="[
                            'relative flex-1 h-6 rounded-full overflow-hidden',
                            isDarkMode ? 'bg-gray-700' : 'bg-gray-200'
                        ]">
                            <div
                                :class="progressBarColor"
                                class="h-full rounded-full transition-all duration-500"
                                :style="{ width: `${progressPercentage}%` }"
                            ></div>
                            <div :class="[
                                'absolute inset-0 flex items-center justify-center text-sm font-medium',
                                isDarkMode ? 'text-gray-300' : 'text-gray-700'
                            ]">
                                {{ attempted }} out of {{ total }} questions answered
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Domain Progress -->
                <div :class="[
                    'rounded-xl shadow-sm border p-6',
                    isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white'
                ]">
                    <h3 :class="[
                        'text-lg font-semibold mb-4',
                        isDarkMode ? 'text-white' : 'text-gray-900'
                    ]">Domain Progress</h3>
                    <div class="space-y-4">
                        <div v-for="domain in progressData.domainProgress" :key="domain.domain.id" :class="[
                            'border rounded-lg p-4',
                            isDarkMode ? 'border-gray-600' : 'border-gray-200'
                        ]">
                            <div class="flex items-center justify-between mb-3">
                                <div>
                                    <h4 :class="[
                                        'font-medium',
                                        isDarkMode ? 'text-white' : 'text-gray-900'
                                    ]">{{ domain.domain.name }}</h4>
                                    <p :class="[
                                        'text-sm',
                                        isDarkMode ? 'text-gray-400' : 'text-gray-600'
                                    ]">
                                        {{ domain.completed_lessons }} / {{ domain.total_lessons }} lessons completed
                                    </p>
                                </div>
                                <div class="text-right">
                                    <div class="text-lg font-semibold" :class="getScoreColor(domain.average_score)">
                                        {{ Math.round(domain.average_score) }}%
                                    </div>
                                    <div :class="[
                                        'text-xs',
                                        isDarkMode ? 'text-gray-500' : 'text-gray-500'
                                    ]">Avg Score</div>
                                </div>
                            </div>
                            
                            <!-- Progress Bar -->
                            <div class="flex items-center space-x-3 mb-3">
                                <div :class="[
                                    'flex-1 rounded-full h-2',
                                    isDarkMode ? 'bg-gray-700' : 'bg-gray-200'
                                ]">
                                    <div 
                                        class="h-2 rounded-full transition-all duration-300"
                                        :class="getProgressColor(domain.progress_percent)"
                                        :style="{ width: domain.progress_percent + '%' }"
                                    ></div>
                                </div>
                                <span :class="[
                                    'text-sm font-medium',
                                    isDarkMode ? 'text-gray-300' : 'text-gray-700'
                                ]">{{ Math.round(domain.progress_percent) }}%</span>
                            </div>

                            <!-- Questions Progress -->
                            <div class="flex justify-between text-xs text-gray-500">
                                <span>{{ domain.attempted_questions }} / {{ domain.total_questions }} questions</span>
                                <button 
                                    @click="toggleDomainDetails(domain.domain.id)"
                                    class="text-blue-600 hover:text-blue-800"
                                >
                                    {{ expandedDomains.includes(domain.domain.id) ? 'Hide' : 'Show' }} Details
                                </button>
                            </div>

                            <!-- Lesson Details (Expandable) -->
                            <div v-if="expandedDomains.includes(domain.domain.id)" class="mt-4 space-y-2">
                                <div :class="[
                                    'text-sm font-medium mb-2',
                                    isDarkMode ? 'text-gray-300' : 'text-gray-700'
                                ]">Lessons:</div>
                                <div v-for="lesson in domain.lessons" :key="lesson.lesson.id" 
                                     :class="[
                                         'flex items-center justify-between py-2 px-3 rounded',
                                         isDarkMode ? 'bg-gray-700' : 'bg-gray-50'
                                     ]">
                                    <div class="flex items-center space-x-2">
                                        <div 
                                            :class="lesson.is_completed ? 'bg-green-500' : 'bg-gray-300'"
                                            class="w-2 h-2 rounded-full"
                                        ></div>
                                        <span :class="[
                                            'text-sm',
                                            isDarkMode ? 'text-gray-300' : 'text-gray-900'
                                        ]">{{ lesson.lesson.code }}</span>
                                    </div>
                                    <div class="flex items-center space-x-2 text-xs text-gray-500">
                                        <span v-if="lesson.score !== null">{{ Math.round(lesson.score) }}%</span>
                                        <span>{{ lesson.attempts }} attempts</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Exam Progress -->
                <div :class="[
                    'rounded-xl shadow-sm border p-6',
                    isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white'
                ]">
                    <h3 :class="[
                        'text-lg font-semibold mb-4',
                        isDarkMode ? 'text-white' : 'text-gray-900'
                    ]">Course Exam Progress</h3>
                    <div v-if="progressData.courseExamProgress.attempts > 0" class="space-y-4">
                        <div class="flex items-center justify-between">
                            <div>
                                <p :class="[
                                    'font-medium',
                                    isDarkMode ? 'text-white' : 'text-gray-900'
                                ]">Best Score: 
                                    <span :class="getScoreColor(progressData.courseExamProgress.best_score)" class="text-xl font-bold">
                                        {{ Math.round(progressData.courseExamProgress.best_score) }}%
                                    </span>
                                </p>
                                <p :class="[
                                    'text-sm',
                                    isDarkMode ? 'text-gray-400' : 'text-gray-600'
                                ]">{{ progressData.courseExamProgress.attempts }} attempts</p>
                            </div>
                            <div v-if="progressData.courseExamProgress.is_passed" class="flex items-center text-green-600">
                                <svg class="w-5 h-5 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                                </svg>
                                Passed
                            </div>
                        </div>
                        
                        <div v-if="progressData.courseExamProgress.last_attempt" :class="[
                            'rounded-lg p-3',
                            isDarkMode ? 'bg-gray-700' : 'bg-gray-50'
                        ]">
                            <p :class="[
                                'text-sm mb-1',
                                isDarkMode ? 'text-gray-400' : 'text-gray-600'
                            ]">Last Attempt:</p>
                            <div class="flex justify-between text-sm">
                                <span :class="[
                                    isDarkMode ? 'text-gray-300' : 'text-gray-900'
                                ]">Score: {{ Math.round(progressData.courseExamProgress.last_attempt.score) }}%</span>
                                <span :class="[
                                    isDarkMode ? 'text-gray-300' : 'text-gray-900'
                                ]">{{ formatDate(progressData.courseExamProgress.last_attempt.date) }}</span>
                            </div>
                        </div>
                    </div>
                    <div v-else class="text-center py-8">
                        <svg :class="[
                            'mx-auto h-12 w-12 mb-4',
                            isDarkMode ? 'text-gray-500' : 'text-gray-400'
                        ]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        <p :class="[
                            'mb-4',
                            isDarkMode ? 'text-gray-400' : 'text-gray-500'
                        ]">No exam attempts yet</p>
                        <Link :href="route('exams', product.slug)" class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                            Take Practice Exam
                        </Link>
                    </div>
                </div>

            </div>

            <!-- Right Column - Activity & Recommendations -->
            <div class="space-y-6">
                
                <!-- Recommendations -->
                <div :class="[
                    'rounded-xl shadow-sm border p-6',
                    isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white'
                ]" v-if="progressData.recommendations.length > 0">
                    <h3 :class="[
                        'text-lg font-semibold mb-4',
                        isDarkMode ? 'text-white' : 'text-gray-900'
                    ]">Recommendations</h3>
                    <div class="space-y-3">
                        <div v-for="rec in progressData.recommendations" :key="rec.title" 
                             class="p-3 rounded-lg" :class="getRecommendationStyle(rec.priority)">
                            <div class="flex items-start space-x-2">
                                <div class="flex-shrink-0 w-2 h-2 rounded-full mt-2" :class="getPriorityColor(rec.priority)"></div>
                                <div class="flex-1">
                                    <h4 :class="[
                                        'font-medium text-sm',
                                        isDarkMode ? 'text-gray-200' : 'text-gray-900'
                                    ]">{{ rec.title }}</h4>
                                    <p :class="[
                                        'text-xs mt-1',
                                        isDarkMode ? 'text-gray-400' : 'text-gray-600'
                                    ]">{{ rec.description }}</p>
                                    <button class="text-xs text-blue-600 hover:text-blue-800 mt-2 font-medium">
                                        {{ rec.action }}
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div :class="[
                    'rounded-xl shadow-sm border p-6',
                    isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white'
                ]">
                    <h3 :class="[
                        'text-lg font-semibold mb-4',
                        isDarkMode ? 'text-white' : 'text-gray-900'
                    ]">Recent Activity</h3>
                    <div class="space-y-3" v-if="progressData.recentActivity.length > 0">
                        <div v-for="activity in progressData.recentActivity.slice(0, 5)" :key="activity.id" 
                             :class="[
                                 'flex items-center space-x-3 p-3 rounded-lg',
                                 isDarkMode ? 'bg-gray-700' : 'bg-gray-50'
                             ]">
                            <div class="flex-shrink-0">
                                <div class="w-2 h-2 rounded-full" :class="activity.type === 'Course Exam' ? 'bg-purple-500' : 'bg-blue-500'"></div>
                            </div>
                            <div class="flex-1 min-w-0">
                                <p :class="[
                                    'text-sm font-medium truncate',
                                    isDarkMode ? 'text-white' : 'text-gray-900'
                                ]">{{ activity.name }}</p>
                                <div class="flex items-center space-x-2 text-xs text-gray-500">
                                    <span>{{ activity.type }}</span>
                                    <span v-if="activity.score">• {{ Math.round(activity.score) }}%</span>
                                    <span>• {{ formatDate(activity.completed_at) }}</span>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div v-else :class="[
                        'text-center py-4 text-sm',
                        isDarkMode ? 'text-gray-400' : 'text-gray-500'
                    ]">
                        No recent activity
                    </div>
                </div>

                <!-- Study Pattern -->
                <div :class="[
                    'rounded-xl shadow-sm border p-6',
                    isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white'
                ]">
                    <h3 :class="[
                        'text-lg font-semibold mb-4',
                        isDarkMode ? 'text-white' : 'text-gray-900'
                    ]">Study Pattern</h3>
                    <div class="space-y-4">
                        <div>
                            <div class="flex justify-between text-sm mb-2">
                                <span :class="[
                                    isDarkMode ? 'text-gray-400' : 'text-gray-600'
                                ]">Current Streak</span>
                                <span :class="[
                                    'font-semibold',
                                    isDarkMode ? 'text-white' : 'text-gray-900'
                                ]">{{ progressData.studyPattern.current_streak }} days</span>
                            </div>
                            <div class="flex justify-between text-sm mb-2">
                                <span :class="[
                                    isDarkMode ? 'text-gray-400' : 'text-gray-600'
                                ]">Avg Session</span>
                                <span :class="[
                                    'font-semibold',
                                    isDarkMode ? 'text-white' : 'text-gray-900'
                                ]">{{ formatStudyTime(progressData.studyPattern.average_session_time) }}</span>
                            </div>
                        </div>
                        
                        <div v-if="progressData.studyPattern.weekly_activity.length > 0">
                            <p :class="[
                                'text-sm mb-2',
                                isDarkMode ? 'text-gray-400' : 'text-gray-600'
                            ]">This Week:</p>
                            <div class="space-y-1">
                                <div v-for="day in progressData.studyPattern.weekly_activity" :key="day.date" 
                                     class="flex items-center justify-between text-xs">
                                    <span :class="[
                                        isDarkMode ? 'text-gray-400' : 'text-gray-600'
                                    ]">{{ formatDate(day.date) }}</span>
                                    <div class="flex items-center space-x-2">
                                        <span class="text-blue-600">{{ day.assessments }} tests</span>
                                        <span class="text-green-600">{{ formatStudyTime(day.total_time) }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Info -->
                <div :class="[
                    'rounded-xl shadow-sm border p-6',
                    isDarkMode ? 'bg-gray-800 border-gray-700' : 'bg-white'
                ]">
                    <h3 :class="[
                        'text-lg font-semibold mb-4',
                        isDarkMode ? 'text-white' : 'text-gray-900'
                    ]">Course Info</h3>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span :class="[
                                isDarkMode ? 'text-gray-400' : 'text-gray-600'
                            ]">Pass Percentage:</span>
                            <span :class="[
                                'font-semibold',
                                isDarkMode ? 'text-white' : 'text-gray-900'
                            ]">{{ progressData.courseInfo.pass_percentage }}%</span>
                        </div>
                        <div class="flex justify-between">
                            <span :class="[
                                isDarkMode ? 'text-gray-400' : 'text-gray-600'
                            ]">Exam Duration:</span>
                            <span :class="[
                                'font-semibold',
                                isDarkMode ? 'text-white' : 'text-gray-900'
                            ]">{{ progressData.courseInfo.exam_duration }} min</span>
                        </div>
                        <div class="flex justify-between">
                            <span :class="[
                                isDarkMode ? 'text-gray-400' : 'text-gray-600'
                            ]">Exam Questions:</span>
                            <span :class="[
                                'font-semibold',
                                isDarkMode ? 'text-white' : 'text-gray-900'
                            ]">{{ progressData.courseInfo.exam_length }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span :class="[
                                isDarkMode ? 'text-gray-400' : 'text-gray-600'
                            ]">Total Domains:</span>
                            <span :class="[
                                'font-semibold',
                                isDarkMode ? 'text-white' : 'text-gray-900'
                            ]">{{ progressData.courseInfo.total_domains }}</span>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</template>

<script setup>
import Layout from "@/layouts/LearnLayout.vue";
import { computed, ref } from "vue";
import { usePage, Link } from "@inertiajs/vue3";
import { useTheme } from '@/composables/useTheme'

defineOptions({ layout: Layout });

// Use theme composable for dark mode support
const { isDark: isDarkMode } = useTheme()

const page = usePage();
const product = page.props.product;
const progressData = page.props.progressData;
const journeyStatus = page.props.journeyStatus || null;
const attempted = progressData.studyProgress?.attempted || 0;
const total = progressData.studyProgress?.total || 1;

const expandedDomains = ref([]);

const progressPercentage = computed(() => {
    return total > 0 ? (attempted / total) * 100 : 0;
});

const progressBarColor = computed(() => {
    const p = progressPercentage.value;
    if (p === 100) return "bg-green-500";
    if (p > 50) return "bg-blue-500";
    return "bg-yellow-400";
});

const toggleDomainDetails = (domainId) => {
    const index = expandedDomains.value.indexOf(domainId);
    if (index > -1) {
        expandedDomains.value.splice(index, 1);
    } else {
        expandedDomains.value.push(domainId);
    }
};

const getScoreColor = (score) => {
    if (score >= 80) return "text-green-600";
    if (score >= 60) return "text-yellow-600";
    return "text-red-600";
};

const getProgressColor = (percent) => {
    if (percent >= 80) return "bg-green-500";
    if (percent >= 50) return "bg-blue-500";
    return "bg-yellow-500";
};

const getRecommendationStyle = (priority) => {
    if (isDarkMode.value) {
        switch (priority) {
            case 'high': return "bg-red-900 border border-red-700";
            case 'medium': return "bg-yellow-900 border border-yellow-700";
            default: return "bg-blue-900 border border-blue-700";
        }
    } else {
        switch (priority) {
            case 'high': return "bg-red-50 border border-red-200";
            case 'medium': return "bg-yellow-50 border border-yellow-200";
            default: return "bg-blue-50 border border-blue-200";
        }
    }
};

const getPriorityColor = (priority) => {
    switch (priority) {
        case 'high': return "bg-red-500";
        case 'medium': return "bg-yellow-500";
        default: return "bg-blue-500";
    }
};

const formatStudyTime = (seconds) => {
    if (!seconds) return "0m";
    const hours = Math.floor(seconds / 3600);
    const minutes = Math.floor((seconds % 3600) / 60);
    
    if (hours > 0) {
        return `${hours}h ${minutes}m`;
    }
    return `${minutes}m`;
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        month: 'short',
        day: 'numeric'
    });
};
</script>

<style scoped>
/* Add any custom styles here */
</style> 