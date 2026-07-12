<script setup lang="ts">
import { Head, Link, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/layouts/AdminLayout.vue';
import ScanStatusModal from '@/Components/Inventory/ScanStatusModal.vue';
import axios from 'axios';
import { ref } from 'vue';

interface CourseItem {
    id: number;
    name: string;
    code: string;
    slug: string;
    spreadsheet_id: string;
    is_active: boolean;
    status: string;
    last_course_scan_at: string | null;
    last_worksheet_scan_at: string | null;
    last_stats_scan_at: string | null;
    progress: number;
    vendor: {
        id: number;
        name: string;
        code: string;
    } | null;
    catalog_course: {
        id: number;
        name: string;
    } | null;
}

const props = defineProps<{
    courses: {
        data: CourseItem[];
        current_page: number;
        last_page: number;
        total: number;
    };
    filters: {
        search?: string;
        vendor_id?: string;
        status?: string;
    };
}>();

const refreshingCourseId = ref<number | null>(null);
const activeScanId = ref<number | null>(null);
const showScanModal = ref(false);
let activeCourse: CourseItem | null = null;

async function refreshCourse(course: CourseItem) {
    if (refreshingCourseId.value !== null) return;
    refreshingCourseId.value = course.id;
    activeCourse = course;
    try {
        const response = await axios.post(route('admin.inventory.courses.refresh', course.id));
        activeScanId.value = response.data.scanId;
        showScanModal.value = true;
    } catch (e) {
        console.error('Failed to dispatch course scan:', e);
    } finally {
        refreshingCourseId.value = null;
    }
}

function handleScanModalClose() {
    showScanModal.value = false;
    activeScanId.value = null;
}

function handleScanCompleted() {
    router.reload({ only: ['courses'] });
}

function handleScanRetry() {
    if (activeCourse) {
        refreshCourse(activeCourse);
    }
}
</script>

<template>
    <Head title="Courses Management Plane" />

    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Inventory Courses</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Discovered certification courses and Google Sheets inventory progress
                    </p>
                </div>
            </div>

            <!-- Courses Table Card -->
            <div class="admin-panel bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden p-6">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Vendor</th>
                                <th class="py-3 px-4">Course</th>
                                <th class="py-3 px-4">Spreadsheet ID</th>
                                <th class="py-3 px-4">Production Progress</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                            <tr v-for="course in courses.data" :key="course.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="py-3 px-4 font-medium text-gray-900 dark:text-white">
                                    {{ course.vendor?.name || '—' }}
                                </td>
                                <td class="py-3 px-4">
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ course.name }}</div>
                                    <div class="text-xs text-gray-400 font-mono">{{ course.code }}</div>
                                </td>
                                <td class="py-3 px-4 font-mono text-xs text-gray-500 truncate max-w-xs">
                                    {{ course.spreadsheet_id }}
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex items-center gap-3">
                                        <div class="w-24 bg-gray-200 dark:bg-gray-700 rounded-full h-2 overflow-hidden">
                                            <div
                                                class="bg-indigo-600 h-2 rounded-full transition-all duration-300"
                                                :style="{ width: `${course.progress}%` }"
                                            />
                                        </div>
                                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">{{ course.progress }}%</span>
                                    </div>
                                </td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-0.5 rounded-full text-xs font-medium bg-indigo-100 text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300">
                                        {{ course.status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-right space-x-2">
                                    <Link
                                        :href="route('admin.inventory.courses.show', course.id)"
                                        class="inline-flex items-center px-3 py-1.5 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 text-xs font-medium rounded-lg transition"
                                    >
                                        View Detail
                                    </Link>
                                    <button
                                        @click="refreshCourse(course)"
                                        :disabled="refreshingCourseId === course.id"
                                        class="inline-flex items-center px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white text-xs font-medium rounded-lg transition"
                                    >
                                        <span v-if="refreshingCourseId === course.id" class="animate-spin mr-1">↻</span>
                                        Refresh
                                    </button>
                                </td>
                            </tr>
                            <tr v-if="courses.data.length === 0">
                                <td colspan="6" class="py-8 text-center text-gray-400">No inventory courses discovered.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <ScanStatusModal
                :show="showScanModal"
                :scan-id="activeScanId"
                title="Course Worksheet Scan"
                @close="handleScanModalClose"
                @completed="handleScanCompleted"
                @retry="handleScanRetry"
            />
        </div>
    </AdminLayout>
</template>
