<script setup lang="ts">
import ScanStatusModal from '@/components/Inventory/ScanStatusModal.vue';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import axios from 'axios';
import { ref } from 'vue';
import { route } from 'ziggy-js';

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
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Course Inventory & Management Plane</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Operational state synchronized from Google Drive Level 1/2 discovery</p>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        @click="refreshInventory"
                        :disabled="refreshing"
                        class="flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700 disabled:opacity-50"
                    >
                        <span v-if="refreshing" class="animate-spin">↻</span>
                        Refresh Inventory
                    </button>
                </div>
            </div>

            <!-- KPI Cards -->
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:grid-cols-4">
                <div class="admin-panel rounded-xl border border-gray-100 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">Active Courses</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ metrics.courses_count }}</p>
                    <p class="mt-1 text-xs text-gray-400">Managed inventory courses</p>
                </div>

                <div class="admin-panel rounded-xl border border-gray-100 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-xs font-medium tracking-wider text-emerald-600 uppercase dark:text-emerald-400">Production Ready</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ metrics.production_ready_count }}</p>
                    <p class="mt-1 text-xs text-gray-400">Questions ready for export</p>
                </div>

                <div class="admin-panel rounded-xl border border-gray-100 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-xs font-medium tracking-wider text-amber-600 uppercase dark:text-amber-400">Needs Attention</p>
                    <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ metrics.needs_attention_count }}</p>
                    <p class="mt-1 text-xs text-gray-400">
                        Regen: {{ metrics.needs_regeneration_count }} · Valid: {{ metrics.needs_validation_count }}
                    </p>
                </div>

                <div class="admin-panel rounded-xl border border-gray-100 bg-white p-5 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <p class="text-xs font-medium tracking-wider text-indigo-600 uppercase dark:text-indigo-400">Last Scan</p>
                    <p class="mt-2 truncate text-lg font-semibold text-gray-900 dark:text-white">
                        {{ metrics.last_inventory_scan_at || 'Never' }}
                    </p>
                    <p class="mt-1 text-xs text-gray-400">Inventory Drive scan timestamp</p>
                </div>
            </div>

            <!-- Recent Scans Table -->
            <div class="admin-panel overflow-hidden rounded-xl border border-gray-100 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
                <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Recent Discovery & Scans</h2>

                <div class="overflow-x-auto">
                    <table class="w-full border-collapse text-left">
                        <thead>
                            <tr class="border-b border-gray-200 text-xs font-medium tracking-wider text-gray-500 uppercase dark:border-gray-700">
                                <th class="px-4 py-3">Scan ID</th>
                                <th class="px-4 py-3">Level</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Course / Vendor</th>
                                <th class="px-4 py-3">Started At</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 text-sm dark:divide-gray-700">
                            <tr v-for="scan in recent_scans" :key="scan.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="px-4 py-3 font-mono text-xs text-gray-600 dark:text-gray-300">#{{ scan.id }}</td>
                                <td class="px-4 py-3 capitalize">{{ scan.level }}</td>
                                <td class="px-4 py-3">
                                    <span
                                        class="rounded-full px-2 py-0.5 text-xs font-medium"
                                        :class="{
                                            'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300':
                                                scan.status === 'completed',
                                            'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300':
                                                scan.status === 'running' || scan.status === 'queued',
                                            'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300': scan.status === 'failed',
                                        }"
                                    >
                                        {{ scan.status }}
                                    </span>
                                </td>
                                <td class="px-4 py-3">
                                    <span v-if="scan.course"> {{ scan.course.vendor?.name }} — {{ scan.course.name }} </span>
                                    <span v-else class="text-gray-400">—</span>
                                </td>
                                <td class="px-4 py-3 text-xs text-gray-500">{{ scan.started_at || '—' }}</td>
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
