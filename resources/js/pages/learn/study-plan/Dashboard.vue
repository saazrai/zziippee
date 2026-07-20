<template>
    <Head :title="`Study Plan - ${course.name}`" />

    <Layout>
        <div :class="['min-h-screen w-full p-6', isDarkMode ? 'bg-gray-900' : 'bg-gray-50']">
            <!-- Header -->
            <div class="mb-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 :class="['text-2xl font-bold', isDarkMode ? 'text-white' : 'text-gray-900']">{{ studyPlan.name }}</h1>
                        <p :class="[isDarkMode ? 'text-gray-300' : 'text-gray-600']">{{ course.name }}</p>
                    </div>
                    <div class="flex space-x-3">
                        <!-- Adaptation Available Alert -->
                        <button
                            v-if="adaptationAvailable"
                            @click="triggerAdaptation"
                            class="rounded-lg bg-yellow-500 px-4 py-2 text-white transition-colors hover:bg-yellow-600"
                        >
                            🔄 Adapt Plan
                        </button>
                    </div>
                </div>
            </div>

            <!-- Main Grid -->
            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3">
                <!-- Left Column: Today's Schedule & Quick Actions -->
                <div class="space-y-6 lg:col-span-2">
                    <!-- Progress Overview -->
                    <div :class="['rounded-xl border p-6 shadow-sm', isDarkMode ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                        <h2 :class="['mb-4 text-lg font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Progress Overview</h2>
                        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-blue-600">{{ insights.current_performance.success_rate * 100 }}%</div>
                                <div :class="['text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-600']">Success Rate</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600">{{ insights.current_performance.consistency_score * 100 }}%</div>
                                <div :class="['text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-600']">Consistency</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-purple-600">
                                    {{ Math.round(insights.current_performance.average_session_length) }}m
                                </div>
                                <div :class="['text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-600']">Avg Session</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-orange-600">{{ studyPlan.daily_goal_minutes }}m</div>
                                <div :class="['text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-600']">Daily Goal</div>
                            </div>
                        </div>
                    </div>

                    <!-- Today's Schedule -->
                    <div :class="['rounded-xl border p-6 shadow-sm', isDarkMode ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                        <div class="mb-4 flex items-center justify-between">
                            <h2 :class="['text-lg font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Today's Study Plan</h2>
                            <div :class="['text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-500']">
                                {{ formatDate(todaySchedule.date) }}
                            </div>
                        </div>

                        <div
                            v-if="todaySchedule.motivational_message"
                            :class="[
                                'mb-4 rounded-lg border p-4',
                                isDarkMode
                                    ? 'border-blue-800/50 bg-gradient-to-r from-blue-900/20 to-purple-900/20'
                                    : 'border-blue-200 bg-gradient-to-r from-blue-50 to-purple-50',
                            ]"
                        >
                            <p :class="['font-medium', isDarkMode ? 'text-blue-300' : 'text-blue-800']">{{ todaySchedule.motivational_message }}</p>
                        </div>

                        <div
                            :class="[
                                'min-h-[120px] rounded-lg border-2 p-3 transition-colors',
                                isDarkMode
                                    ? dragOverDate === todaySchedule.date
                                        ? 'border-blue-400 bg-blue-900/20'
                                        : 'border-transparent'
                                    : dragOverDate === todaySchedule.date
                                      ? 'border-blue-400 bg-blue-50'
                                      : 'border-transparent',
                            ]"
                            @drop="handleDrop($event, todaySchedule.date)"
                            @dragover.prevent="dragOverDate = todaySchedule.date"
                            @dragleave="dragOverDate = null"
                        >
                            <div v-if="todaySchedule.sessions.length > 0" class="space-y-3">
                                <div
                                    v-for="(session, index) in todaySchedule.sessions"
                                    :key="index"
                                    :class="[
                                        'rounded-lg border p-4 transition-all',
                                        isDarkMode ? 'border-gray-700 hover:bg-gray-700/50' : 'border-gray-200 hover:bg-gray-50',
                                        'cursor-move hover:shadow-md',
                                        draggingTask?.id === session.task_id ? 'opacity-50' : '',
                                    ]"
                                    :draggable="true"
                                    @dragstart="
                                        handleDragStart($event, {
                                            id: session.task_id,
                                            scheduled_date: todaySchedule.date,
                                            description: session.content_focus,
                                            status: 'pending',
                                        })
                                    "
                                    @dragend="handleDragEnd"
                                >
                                    <div class="flex items-center justify-between">
                                        <div class="flex-1">
                                            <div class="flex items-center space-x-3">
                                                <div :class="['text-gray-400', isDarkMode ? 'text-gray-500' : '']">
                                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path
                                                            stroke-linecap="round"
                                                            stroke-linejoin="round"
                                                            stroke-width="2"
                                                            d="M4 6h16M4 12h16m-7 6h7"
                                                        ></path>
                                                    </svg>
                                                </div>
                                                <div class="h-3 w-3 rounded-full" :class="getSessionTypeColor(session.type)"></div>
                                                <h3 :class="['font-medium', isDarkMode ? 'text-white' : 'text-gray-900']">
                                                    {{ formatSessionType(session.type) }}
                                                </h3>
                                                <span class="rounded-full px-2 py-1 text-xs" :class="getPriorityColor(session.priority)">
                                                    {{ session.priority }}
                                                </span>
                                            </div>
                                            <p :class="['mt-1 text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-600']">
                                                {{ session.content_focus }}
                                            </p>
                                            <div
                                                :class="['mt-2 flex items-center space-x-4 text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-500']"
                                            >
                                                <span>🕐 {{ session.duration_minutes }} minutes</span>
                                                <span>📊 Level {{ session.difficulty_level }}/5</span>
                                                <span>❓ ~{{ session.estimated_questions }} questions</span>
                                            </div>
                                        </div>
                                        <button
                                            @click="startSession(session)"
                                            class="rounded-lg bg-blue-600 px-4 py-2 text-white transition-colors hover:bg-blue-700"
                                        >
                                            Start
                                        </button>
                                    </div>
                                </div>
                            </div>
                            <div v-else :class="['py-12 text-center', isDarkMode ? 'text-gray-500' : 'text-gray-400']">
                                <p>No tasks scheduled for today</p>
                                <p class="mt-1 text-sm">Drag tasks here from other days</p>
                            </div>
                        </div>

                        <div
                            v-if="
                                todaySchedule.sessions.length === 0 &&
                                (!studyPlan.tasks ||
                                    studyPlan.tasks.filter((t) => t.scheduled_date === todaySchedule.date && t.status === 'completed').length > 0)
                            "
                            :class="['py-8 text-center', isDarkMode ? 'text-gray-400' : 'text-gray-500']"
                        >
                            <div class="mb-2 text-4xl">🎉</div>
                            <p>Great job! You've completed today's study goals.</p>
                            <button
                                @click="generateExtraSession"
                                class="mt-3 rounded-lg bg-green-600 px-4 py-2 text-white transition-colors hover:bg-green-700"
                            >
                                Generate Extra Session
                            </button>
                        </div>
                    </div>

                    <!-- Weekly Overview -->
                    <div :class="['rounded-xl border p-6 shadow-sm', isDarkMode ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                        <div class="mb-4 flex items-center justify-between">
                            <div>
                                <h2 :class="['text-lg font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">This Week's Schedule</h2>
                                <p :class="['mt-1 text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Drag and drop tasks to reschedule</p>
                            </div>
                            <button @click="goToAllTasks" class="rounded-lg bg-blue-600 px-4 py-2 text-white hover:bg-blue-700">
                                View All Tasks
                            </button>
                        </div>
                        <div
                            v-if="!studyPlan.tasks || studyPlan.tasks.length === 0"
                            :class="['my-8 text-center', isDarkMode ? 'text-gray-400' : 'text-gray-600']"
                        >
                            <button @click="generateTasks" class="rounded-lg bg-blue-600 px-6 py-2 text-white hover:bg-blue-700">
                                Generate Study Plan Tasks
                            </button>
                        </div>
                        <div class="mb-4 grid grid-cols-7 gap-2">
                            <div
                                v-for="day in weeklySchedule.daily_schedules"
                                :key="day.date"
                                :class="[
                                    'rounded-lg p-2 text-center transition-all',
                                    dragOverDate === day.date ? (isDarkMode ? 'scale-105 bg-blue-900/30' : 'scale-105 bg-blue-100') : '',
                                ]"
                                @drop="handleDrop($event, day.date)"
                                @dragover.prevent="dragOverDate = day.date"
                                @dragleave="dragOverDate = null"
                            >
                                <div
                                    class="mx-auto flex h-8 w-8 cursor-pointer items-center justify-center rounded-full text-sm font-medium transition-transform"
                                    :class="getDayStatusColor(day)"
                                    @click="selectDay(day.date)"
                                >
                                    {{ day.task_count }}
                                </div>
                                <div :class="['mb-1 text-xs', isDarkMode ? 'text-gray-400' : 'text-gray-500']">{{ formatDayOfWeek(day.date) }}</div>
                                <div :class="['mb-1 text-xs', isDarkMode ? 'text-gray-500' : 'text-gray-400']">
                                    {{ new Date(day.date).getDate() }}
                                </div>
                                <div :class="['mt-1 text-xs', isDarkMode ? 'text-gray-500' : 'text-gray-400']">{{ day.total_planned_minutes }}m</div>
                            </div>
                        </div>

                        <!-- Date picker for jumping to any date -->
                        <div class="mt-4 mb-4 flex items-center gap-3">
                            <label :class="['text-sm font-medium', isDarkMode ? 'text-gray-300' : 'text-gray-700']">Jump to date:</label>
                            <input
                                type="date"
                                :value="selectedDay"
                                @change="selectDay($event.target.value)"
                                :class="[
                                    'rounded-lg border px-3 py-1 text-sm',
                                    isDarkMode ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-300 bg-white text-gray-900',
                                ]"
                            />
                            <button
                                @click="selectDay(new Date().toISOString().slice(0, 10))"
                                :class="[
                                    'rounded-lg px-3 py-1 text-sm',
                                    isDarkMode ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-gray-200 text-gray-700 hover:bg-gray-300',
                                ]"
                            >
                                Today
                            </button>
                        </div>

                        <!-- Show tasks for selected day below the schedule -->
                        <div v-if="selectedDay">
                            <h3 :class="['mt-4 text-lg font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">
                                Tasks for {{ formatDate(selectedDay) }}
                            </h3>
                            <div
                                :class="[
                                    'mt-2 min-h-[100px] rounded-lg border-2 border-dashed p-2 transition-colors',
                                    isDarkMode
                                        ? dragOverDate === selectedDay
                                            ? 'border-blue-400 bg-blue-900/20'
                                            : 'border-gray-700'
                                        : dragOverDate === selectedDay
                                          ? 'border-blue-400 bg-blue-50'
                                          : 'border-gray-300',
                                ]"
                                @drop="handleDrop($event, selectedDay)"
                                @dragover.prevent="dragOverDate = selectedDay"
                                @dragleave="dragOverDate = null"
                            >
                                <div
                                    v-if="tasksForSelectedDay.length === 0"
                                    :class="['py-8 text-center', isDarkMode ? 'text-gray-500' : 'text-gray-400']"
                                >
                                    <svg class="mx-auto mb-3 h-12 w-12 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path
                                            stroke-linecap="round"
                                            stroke-linejoin="round"
                                            stroke-width="1.5"
                                            d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"
                                        ></path>
                                    </svg>
                                    <p>No tasks scheduled for this day</p>
                                    <p class="mt-1 text-sm">Drag tasks here to reschedule</p>
                                </div>
                                <div v-else class="space-y-2">
                                    <div
                                        v-for="task in tasksForSelectedDay"
                                        :key="task.id"
                                        :class="[
                                            'flex items-center justify-between rounded-lg border p-3 transition-all',
                                            isDarkMode ? 'border-gray-700' : 'border-gray-200',
                                            task.status === 'pending' ? 'cursor-move hover:shadow-md' : '',
                                            draggingTask?.id === task.id ? 'opacity-50' : '',
                                        ]"
                                        :draggable="task.status === 'pending'"
                                        @dragstart="handleDragStart($event, task)"
                                        @dragend="handleDragEnd"
                                    >
                                        <div class="flex items-center space-x-3">
                                            <div v-if="task.status === 'pending'" :class="['text-gray-400', isDarkMode ? 'text-gray-500' : '']">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path
                                                        stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        stroke-width="2"
                                                        d="M4 6h16M4 12h16m-7 6h7"
                                                    ></path>
                                                </svg>
                                            </div>
                                            <div>
                                                <div :class="['font-medium', isDarkMode ? 'text-white' : 'text-gray-900']">
                                                    {{ task.description }}
                                                </div>
                                                <div :class="['text-xs', isDarkMode ? 'text-gray-400' : 'text-gray-500']">{{ task.status }}</div>
                                            </div>
                                        </div>
                                        <button
                                            v-if="task.status === 'pending'"
                                            @click="startTask(task)"
                                            class="rounded bg-blue-600 px-3 py-1 text-white hover:bg-blue-700"
                                        >
                                            Start
                                        </button>
                                        <span
                                            v-else-if="task.status === 'completed'"
                                            :class="['font-bold', isDarkMode ? 'text-green-400' : 'text-green-600']"
                                            >Completed</span
                                        >
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Insights & Milestones -->
                <div class="space-y-6">
                    <!-- Performance Insights -->
                    <div :class="['rounded-xl border p-6 shadow-sm', isDarkMode ? 'border-gray-700 bg-gray-800' : 'border-gray-200 bg-white']">
                        <h2 :class="['mb-4 text-lg font-semibold', isDarkMode ? 'text-white' : 'text-gray-900']">Performance Insights</h2>

                        <!-- Strengths -->
                        <div class="mb-4">
                            <h3 class="mb-2 font-medium text-green-600">🎯 Strengths</h3>
                            <ul v-if="insights.strengths.length > 0" class="space-y-1">
                                <li
                                    v-for="strength in insights.strengths"
                                    :key="strength"
                                    :class="['text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-600']"
                                >
                                    • {{ strength }}
                                </li>
                            </ul>
                            <p v-else :class="['text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-500']">
                                Keep practicing to identify your strengths!
                            </p>
                        </div>

                        <!-- Improvement Areas -->
                        <div class="mb-4">
                            <h3 class="mb-2 font-medium text-orange-600">📈 Focus Areas</h3>
                            <ul v-if="insights.improvement_areas.length > 0" class="space-y-1">
                                <li
                                    v-for="area in insights.improvement_areas"
                                    :key="area"
                                    :class="['text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-600']"
                                >
                                    • {{ area }}
                                </li>
                            </ul>
                            <p v-else :class="['text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Great progress across all areas!</p>
                        </div>

                        <!-- Recommendations -->
                        <div>
                            <h3 class="mb-2 font-medium text-blue-600">💡 Recommendations</h3>
                            <ul v-if="insights.recommendations.length > 0" class="space-y-1">
                                <li
                                    v-for="rec in insights.recommendations"
                                    :key="rec"
                                    :class="['text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-600']"
                                >
                                    • {{ rec }}
                                </li>
                            </ul>
                            <p v-else :class="['text-sm', isDarkMode ? 'text-gray-400' : 'text-gray-500']">You're on the right track!</p>
                        </div>
                    </div>

                    <!-- Study Streak -->
                    <div
                        :class="[
                            'rounded-xl border p-6',
                            isDarkMode
                                ? 'border-orange-800/50 bg-gradient-to-br from-orange-900/20 to-red-900/20'
                                : 'border-orange-200 bg-gradient-to-br from-orange-50 to-red-50',
                        ]"
                    >
                        <div class="text-center">
                            <div class="mb-2 text-3xl">🔥</div>
                            <div :class="['mb-1 text-2xl font-bold', isDarkMode ? 'text-orange-400' : 'text-orange-600']">
                                {{ insights.current_performance.study_streak || 0 }} days
                            </div>
                            <div :class="['text-sm', isDarkMode ? 'text-gray-300' : 'text-gray-600']">Study Streak</div>
                            <p :class="['mt-2 text-xs', isDarkMode ? 'text-gray-400' : 'text-gray-500']">Keep it up!</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </Layout>
</template>

<script setup>
import { useTheme } from '@/composables/useTheme';
import Layout from '@/layouts/LearnLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';

// Use theme composable for proper dark mode support
const { isDark: isDarkMode } = useTheme();

const props = defineProps({
    product: Object,
    course: Object,
    studyPlan: Object,
    insights: Object,
    weeklySchedule: Object,
    todaySchedule: Object,
    adaptationAvailable: Boolean,
});

const selectedDay = ref(null);
const draggingTask = ref(null);
const dragOverDate = ref(null);

const startSession = (session) => {
    if (session.lesson_ids && session.lesson_ids.length > 0) {
        // Navigate to the first lesson
        const firstLessonId = session.lesson_ids[0];
        window.location.href = route('lessons.show', {
            product: props.product.slug,
            lesson: firstLessonId,
        });
    }
};

const triggerAdaptation = () => {
    router.post(
        route('learn.study-plan.adapt', { product: props.product.slug }),
        {},
        {
            preserveState: true,
            onSuccess: () => {
                router.reload();
            },
        },
    );
};

const generateExtraSession = () => {
    // For now, navigate to practice or course exam
    router.visit(route('exams', { product: props.product.slug }));
};

// Utility functions
const formatDate = (dateStr) => {
    return new Date(dateStr).toLocaleDateString('en-US', {
        weekday: 'long',
        month: 'short',
        day: 'numeric',
    });
};

const formatDayOfWeek = (dateStr) => {
    return new Date(dateStr).toLocaleDateString('en-US', { weekday: 'short' });
};

const formatSessionType = (type) => {
    const types = {
        practice: 'Practice Session',
        review: 'Review Session',
        exam_prep: 'Exam Preparation',
        diagnostic: 'Diagnostic Test',
    };
    return types[type] || type;
};

const getSessionTypeColor = (type) => {
    const colors = {
        practice: 'bg-blue-500',
        review: 'bg-green-500',
        exam_prep: 'bg-purple-500',
        diagnostic: 'bg-orange-500',
    };
    return colors[type] || 'bg-gray-500';
};

const getPriorityColor = (priority) => {
    if (isDarkMode.value) {
        const darkColors = {
            high: 'bg-red-900/50 text-red-300',
            medium: 'bg-yellow-900/50 text-yellow-300',
            low: 'bg-green-900/50 text-green-300',
        };
        return darkColors[priority] || 'bg-gray-800 text-gray-300';
    }
    const colors = {
        high: 'bg-red-100 text-red-800',
        medium: 'bg-yellow-100 text-yellow-800',
        low: 'bg-green-100 text-green-800',
    };
    return colors[priority] || 'bg-gray-100 text-gray-800';
};

const getDayStatusColor = (day) => {
    if (isDarkMode.value) {
        if (day.is_today) return 'ring-2 ring-blue-500 bg-blue-900/50 text-blue-300';
        if (day.status === 'completed') return 'bg-green-900/50 text-green-400';
        if (day.status === 'missed') return 'bg-red-900/50 text-red-400';
        if (day.status === 'pending') return 'bg-blue-900/50 text-blue-400';
        if (day.status === 'scheduled') return 'bg-blue-900/20 text-blue-500';
        if (day.status === 'no_tasks') return 'bg-gray-800 text-gray-500';
        if (day.status === 'delayed') return 'bg-red-900/50 text-red-400';
        return 'bg-gray-800 text-gray-500';
    }
    if (day.is_today) return 'ring-2 ring-blue-500 bg-blue-100 text-blue-800';
    if (day.status === 'completed') return 'bg-green-100 text-green-700';
    if (day.status === 'missed') return 'bg-red-100 text-red-700';
    if (day.status === 'pending') return 'bg-blue-100 text-blue-700';
    if (day.status === 'scheduled') return 'bg-blue-50 text-blue-400';
    if (day.status === 'no_tasks') return 'bg-gray-100 text-gray-400';
    if (day.status === 'delayed') return 'bg-red-100 text-red-700';
    return 'bg-gray-100 text-gray-400';
};

const selectDay = (date) => {
    selectedDay.value = date;
};

const tasksForSelectedDay = computed(() => {
    if (!selectedDay.value) return [];
    return props.studyPlan.tasks.filter((task) => task.scheduled_date === selectedDay.value);
});

const startTask = (task) => {
    router.post(
        route('learn.study-plan.start-task', { product: props.product.slug }),
        { task_id: task.id },
        {
            onSuccess: () => {
                router.reload();
            },
        },
    );
};

const goToAllTasks = () => {
    router.visit(route('learn.study-plan.tasks', { product: props.product.slug }));
};

const generateTasks = () => {
    router.post(
        route('learn.study-plan.generate-tasks', { product: props.product.slug }),
        {},
        {
            onSuccess: () => {
                router.reload();
            },
        },
    );
};

const handleDragStart = (event, task) => {
    draggingTask.value = task;
    event.dataTransfer.effectAllowed = 'move';
    event.dataTransfer.setData('text/plain', JSON.stringify(task));
};

const handleDragEnd = () => {
    draggingTask.value = null;
    dragOverDate.value = null;
};

const handleDrop = (event, targetDate) => {
    event.preventDefault();
    dragOverDate.value = null;

    const taskData = JSON.parse(event.dataTransfer.getData('text/plain'));

    if (!taskData || taskData.scheduled_date === targetDate) {
        return;
    }

    // Use Inertia router.post without async/await
    router.post(
        route('learn.study-plan.reschedule-task', { product: props.product.slug }),
        {
            task_id: taskData.id,
            new_date: targetDate,
        },
        {
            preserveScroll: true,
            onSuccess: () => {
                // The page will automatically update with the new data
            },
            onError: (errors) => {
                console.error('Failed to reschedule task:', errors);
                if (errors.task_id) {
                    alert(errors.task_id);
                } else if (errors.new_date) {
                    alert(errors.new_date);
                } else {
                    alert('Failed to reschedule task. Please try again.');
                }
            },
        },
    );
};

onMounted(() => {
    // Auto-select today by default
    const today = new Date().toISOString().slice(0, 10);
    selectDay(today);
});
</script>

<style scoped>
/* Improve drag cursor appearance */
[draggable='true'] {
    cursor: move;
}

[draggable='true']:active {
    cursor: grabbing;
}

/* Smooth transitions for drag feedback */
.transition-all {
    transition: all 0.2s ease;
}
</style>
