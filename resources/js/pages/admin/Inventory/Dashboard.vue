<script setup lang="ts">
import { Head, router } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/layouts/AdminLayout.vue';
import ScanStatusModal from '@/Components/Inventory/ScanStatusModal.vue';
import axios from 'axios';
import { ref } from 'vue';

interface Metrics {
    courses_count: number;
    production_ready_count: number;
    needs_attention_count: number;
    needs_regeneration_count: number;
    needs_validation_count: number;
    needs_mapping_count: number;
    last_inventory_scan_at: string | null;
    last_course_scan_at: string | null;
    agents_online_count: number;
    pending_tasks_count: number;
}

interface Scan {
    id: number;
    level: string;
    status: string;
    started_at: string | null;
    finished_at: string | null;
    course?: {
        name: string;
        code: string;
        vendor?: {
            name: string;
        };
    };
}

const props = defineProps<{
    metrics: Metrics;
    recent_scans: Scan[];
}>();

const refreshing = ref(false);
const activeScanId = ref<number | null>(null);
const showScanModal = ref(false);

async function refreshInventory() {
    if (refreshing.value) return;
    refreshing.value = true;
    try {
        const response = await axios.post(route('admin.inventory.refresh'));
        activeScanId.value = response.data.scanId;
        showScanModal.value = true;
    } catch (e) {
        console.error('Failed to start inventory scan:', e);
    } finally {
        refreshing.value = false;
    }
}

function handleScanModalClose() {
    showScanModal.value = false;
    activeScanId.value = null;
}

function handleScanCompleted() {
    router.reload({ only: ['metrics', 'recent_scans'] });
}

function handleScanRetry() {
    refreshInventory();
}
</script>

<template>
    <Head title="Inventory Management - Management Plane" />

    <AdminLayout>
        <div class="space-y-6">
            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Course Inventory & Management Plane</h1>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                        Operational state synchronized from Google Drive Level 1/2 discovery
                    </p>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        @click="refreshInventory"
                        :disabled="refreshing"
                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white text-sm font-medium rounded-lg transition shadow-sm flex items-center gap-2"
                    >
                        <span v-if="refreshing" class="animate-spin">↻</span>
                        Refresh Inventory
                    </button>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="admin-panel p-5 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <p class="text-xs font-medium text-gray-500 dark:text-gray-400 uppercase tracking-wider">Active Courses</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ metrics.courses_count }}</p>
                    <p class="text-xs text-gray-400 mt-1">Managed inventory courses</p>
                </div>

                <div class="admin-panel p-5 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <p class="text-xs font-medium text-emerald-600 dark:text-emerald-400 uppercase tracking-wider">Production Ready</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ metrics.production_ready_count }}</p>
                    <p class="text-xs text-gray-400 mt-1">Questions ready for export</p>
                </div>

                <div class="admin-panel p-5 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <p class="text-xs font-medium text-amber-600 dark:text-amber-400 uppercase tracking-wider">Needs Attention</p>
                    <p class="text-3xl font-bold text-gray-900 dark:text-white mt-2">{{ metrics.needs_attention_count }}</p>
                    <p class="text-xs text-gray-400 mt-1">
                        Regen: {{ metrics.needs_regeneration_count }} · Valid: {{ metrics.needs_validation_count }}
                    </p>
                </div>

                <div class="admin-panel p-5 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                    <p class="text-xs font-medium text-indigo-600 dark:text-indigo-400 uppercase tracking-wider">Last Scan</p>
                    <p class="text-lg font-semibold text-gray-900 dark:text-white mt-2 truncate">
                        {{ metrics.last_inventory_scan_at || 'Never' }}
                    </p>
                    <p class="text-xs text-gray-400 mt-1">Inventory Drive scan timestamp</p>
                </div>
            </div>

            <!-- Recent Scans Table -->
            <div class="admin-panel bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Recent Discovery & Scans</h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Scan ID</th>
                                <th class="py-3 px-4">Level</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Course / Vendor</th>
                                <th class="py-3 px-4">Started At</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                            <tr v-for="scan in recent_scans" :key="scan.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="py-3 px-4 font-mono text-xs text-gray-600 dark:text-gray-300">#{{ scan.id }}</td>
                                <td class="py-3 px-4 capitalize">{{ scan.level }}</td>
                                <td class="py-3 px-4">
                                    <span
                                        class="px-2 py-0.5 rounded-full text-xs font-medium"
                                        :class="{
                                            'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300': scan.status === 'completed',
                                            'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300': scan.status === 'running' || scan.status === 'queued',
                                            'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300': scan.status === 'failed',
                                        }"
                                    >
                                        {{ scan.status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <span v-if="scan.course">
                                        {{ scan.course.vendor?.name }} — {{ scan.course.name }}
                                    </span>
                                    <span v-else class="text-gray-400">—</span>
                                </td>
                                <td class="py-3 px-4 text-gray-500 text-xs">{{ scan.started_at || '—' }}</td>
                            </tr>
                            <tr v-if="recent_scans.length === 0">
                                <td colspan="5" class="py-6 text-center text-gray-400">No scans recorded yet.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <ScanStatusModal
                :show="showScanModal"
                :scan-id="activeScanId"
                title="Inventory Discovery Scan"
                @close="handleScanModalClose"
                @completed="handleScanCompleted"
                @retry="handleScanRetry"
            />
        </div>
    </AdminLayout>
</template>
