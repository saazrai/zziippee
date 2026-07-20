<script setup lang="ts">
import ScanStatusModal from '@/Components/Inventory/ScanStatusModal.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, Link, router } from '@inertiajs/vue3';
import axios from 'axios';
import { ref } from 'vue';
import { route } from 'ziggy-js';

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
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Inventory Courses</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Discovered certification courses and Google Sheets inventory progress</p>
                </div>
            </div>

            <!-- Courses Table Card -->
            <div class="admin-panel overflow-hidden rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-gray-200 text-xs font-medium tracking-wider text-gray-500 uppercase dark:border-gray-700">
                                <th class="px-4 py-3">Vendor</th>
                                <th class="px-4 py-3">Course</th>
                                <th class="px-4 py-3">Spreadsheet ID</th>
                                <th class="px-4 py-3">Production Progress</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm dark:divide-gray-700">
                            <tr v-for="course in courses.data" :key="course.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="px-4 py-3 font-medium text-gray-900 dark:text-white">
                                    {{ course.vendor?.name || '—' }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="font-semibold text-gray-900 dark:text-white">{{ course.name }}</div>
                                    <div class="font-mono text-xs text-gray-400">{{ course.code }}</div>
                                </td>
                                <td class="max-w-xs truncate px-4 py-3 font-mono text-xs text-gray-500">
                                    {{ course.spreadsheet_id }}
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-3">
                                        <div class="h-2 w-24 overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                            <div
                                                class="h-2 rounded-full bg-indigo-600 transition-all duration-300"
                                                :style="{ width: `${course.progress}%` }"
                                            />
                                        </div>
                                        <span class="text-xs font-semibold text-gray-700 dark:text-gray-300">{{ course.progress }}%</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3">
                                    <span
                                        class="rounded-full bg-indigo-100 px-2 py-0.5 text-xs font-medium text-indigo-800 dark:bg-indigo-900/40 dark:text-indigo-300"
                                    >
                                        {{ course.status }}
                                    </span>
                                </td>
                                <td class="space-x-2 px-4 py-3 text-right">
                                    <Link
                                        :href="route('admin.inventory.courses.show', course.id)"
                                        class="inline-flex items-center rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-800 transition hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                                    >
                                        View Detail
                                    </Link>
                                    <button
                                        @click="refreshCourse(course)"
                                        :disabled="refreshingCourseId === course.id"
                                        class="inline-flex items-center rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-medium text-white transition hover:bg-indigo-700 disabled:opacity-50"
                                    >
                                        <span v-if="refreshingCourseId === course.id" class="mr-1 animate-spin">↻</span>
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
