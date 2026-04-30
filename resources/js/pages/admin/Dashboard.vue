<script setup lang="ts">
import { Head } from '@inertiajs/vue3';
import AdminLayout from '@/layouts/AdminLayout.vue';

interface Stats {
    total_users: number;
    active_users: number;
    new_users_today: number;
    new_users_week: number;
    total_enrollments: number;
    active_enrollments: number;
    enrollments_week: number;
    total_courses: number;
    total_vendors: number;
}

interface ExamStats {
    total_attempts: number;
    completed_attempts: number;
    average_score: number;
    pass_rate: number;
    average_duration_seconds: number;
}

interface DomainWeakness {
    id: number;
    name: string;
    total: number;
    correct: number;
    accuracy: number;
}

interface RecentAttempt {
    id: number;
    user_name: string | null;
    product_name: string | null;
    score: number;
    duration_seconds: number;
    completed_at: string | null;
}

defineProps<{
    stats: Stats;
    examStats: ExamStats;
    examDomainWeaknesses: DomainWeakness[];
    recentExamAttempts: RecentAttempt[];
}>();

const formatDuration = (seconds: number) => {
    const total = Math.max(0, Number(seconds || 0));
    const h = Math.floor(total / 3600);
    const m = Math.floor((total % 3600) / 60);
    const s = total % 60;
    if (h > 0) return `${h}h ${m}m`;
    return `${m}m ${s}s`;
};
</script>

<template>
    <Head title="Admin Dashboard" />
    <AdminLayout>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-8">
            <div>
                <h1 class="text-3xl font-semibold text-gray-900 dark:text-white">Dashboard</h1>
                <p class="mt-2 text-sm text-gray-700 dark:text-gray-300">Operational and exam-cohort analytics.</p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                <div class="admin-panel p-5">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Total Users</p>
                    <p class="text-2xl font-semibold text-gray-900 dark:text-white mt-1">{{ stats.total_users }}</p>
                </div>
                <div class="admin-panel p-5">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Active Users</p>
                    <p class="text-2xl font-semibold text-gray-900 dark:text-white mt-1">{{ stats.active_users }}</p>
                </div>
                <div class="admin-panel p-5">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Total Enrollments</p>
                    <p class="text-2xl font-semibold text-gray-900 dark:text-white mt-1">{{ stats.total_enrollments }}</p>
                </div>
                <div class="admin-panel p-5">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Active Enrollments</p>
                    <p class="text-2xl font-semibold text-gray-900 dark:text-white mt-1">{{ stats.active_enrollments }}</p>
                </div>
                <div class="admin-panel p-5">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Live Courses</p>
                    <p class="text-2xl font-semibold text-gray-900 dark:text-white mt-1">{{ stats.total_courses }}</p>
                </div>
            </div>

            <div class="admin-panel p-6">
                <h2 class="text-xl font-semibold text-gray-900 dark:text-white mb-4">Exam Cohort Metrics</h2>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
                    <div class="rounded-xl p-4 bg-gray-50 dark:bg-gray-900/60 border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Total Attempts</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ examStats.total_attempts }}</p>
                    </div>
                    <div class="rounded-xl p-4 bg-gray-50 dark:bg-gray-900/60 border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Completed</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ examStats.completed_attempts }}</p>
                    </div>
                    <div class="rounded-xl p-4 bg-gray-50 dark:bg-gray-900/60 border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Average Score</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ examStats.average_score }}%</p>
                    </div>
                    <div class="rounded-xl p-4 bg-gray-50 dark:bg-gray-900/60 border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Pass Rate</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ examStats.pass_rate }}%</p>
                    </div>
                    <div class="rounded-xl p-4 bg-gray-50 dark:bg-gray-900/60 border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Avg Duration</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-white">{{ formatDuration(examStats.average_duration_seconds) }}</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <div class="admin-panel p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Top Domain Weaknesses (Cohort)</h3>
                    <div v-if="examDomainWeaknesses.length === 0" class="text-sm text-gray-500 dark:text-gray-400">
                        No exam performance data yet.
                    </div>
                    <div v-else class="space-y-3">
                        <div v-for="item in examDomainWeaknesses" :key="item.id" class="text-sm">
                            <div class="flex items-center justify-between mb-1">
                                <span class="text-gray-700 dark:text-gray-200">{{ item.name }}</span>
                                <span class="font-semibold text-red-600 dark:text-red-300">{{ item.accuracy }}%</span>
                            </div>
                            <div class="h-2 rounded-full bg-gray-200 dark:bg-gray-700 overflow-hidden">
                                <div class="h-2 rounded-full bg-red-500" :style="{ width: `${item.accuracy}%` }"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="admin-panel p-6">
                    <h3 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Recent Exam Attempts</h3>
                    <div v-if="recentExamAttempts.length === 0" class="text-sm text-gray-500 dark:text-gray-400">
                        No recent completed attempts.
                    </div>
                    <div v-else class="space-y-3">
                        <div
                            v-for="attempt in recentExamAttempts"
                            :key="attempt.id"
                            class="flex items-center justify-between border-b border-gray-100 dark:border-gray-700 pb-2"
                        >
                            <div>
                                <p class="text-sm font-medium text-gray-900 dark:text-white">{{ attempt.user_name || 'Unknown user' }}</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ attempt.product_name || 'Unknown product' }}</p>
                            </div>
                            <div class="text-right">
                                <p class="text-sm font-semibold text-gray-900 dark:text-white">{{ attempt.score }}%</p>
                                <p class="text-xs text-gray-500 dark:text-gray-400">{{ formatDuration(attempt.duration_seconds) }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>
