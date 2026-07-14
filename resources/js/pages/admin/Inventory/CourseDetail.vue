<script setup lang="ts">
import { Head, router, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import AdminLayout from '@/layouts/AdminLayout.vue';
import ScanStatusModal from '@/Components/Inventory/ScanStatusModal.vue';
import TaskDetailsModal from '@/components/Inventory/TaskDetailsModal.vue';
import axios from 'axios';
import { ref, watch } from 'vue';

interface OntologySummary {
    domains: number;
    objectives: number;
    topics: number;
    concepts: number;
    supporting_tasks: number;
    exam_blueprint: number;
}

interface WorksheetStats {
    rows: number;
    mapped: number;
    ready: number;
    importable: number;
    needs_mapping: number;
    needs_validation: number;
    needs_regeneration: number;
    progress: number;
}

interface QuestionWorksheet {
    id: number;
    title: string;
    gid: string | null;
    row_count: number;
    last_scanned_at: string | null;
    statistics: WorksheetStats;
    can_generate: boolean;
    can_validate: boolean;
    can_regenerate: boolean;
    can_import: boolean;
    google_sheet_url: string;
}

interface CatalogCourseOption {
    id: number;
    name: string;
    code?: string;
}

interface Course {
    id: number;
    name: string;
    code: string;
    slug: string;
    spreadsheet_id: string;
    is_active: boolean;
    status: string;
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

interface AgentTaskItem {
    id: number;
    worksheet_title: string;
    type: string;
    status: string;
    agent_name: string;
    attempt_count: number;
    max_attempts: number;
    events: any[];
    error?: string | null;
    created_at?: string;
    started_at?: string;
    completed_at?: string;
}

const props = defineProps<{
    course: Course;
    ontology_summary: OntologySummary;
    question_worksheets: QuestionWorksheet[];
    agent_tasks?: AgentTaskItem[];
    available_catalog_courses: CatalogCourseOption[];
}>();

const refreshingCourse = ref(false);
const refreshingWorksheetId = ref<number | null>(null);
const importingWorksheetId = ref<number | null>(null);
const generatingWorksheetId = ref<number | null>(null);
const validatingWorksheetId = ref<number | null>(null);
const regeneratingWorksheetId = ref<number | null>(null);
const selectedCatalogCourseId = ref<number | null>(props.course.catalog_course?.id || null);
const linkingCourse = ref(false);
const selectedTaskForDetails = ref<any | null>(null);

const page = usePage();
const flashSuccess = ref<string | null>((page.props.flash as any)?.success ?? null);
const flashError = ref<string | null>((page.props.flash as any)?.error ?? null);
const dismissFlash = () => {
    flashSuccess.value = null;
    flashError.value = null;
};
// link/import redirect back to this same page rather than reloading it, so the
// flash prop must be watched — a one-time ref read would miss every message
// after the first page load.
watch(
    () => (page.props.flash as any),
    (flash) => {
        flashSuccess.value = flash?.success ?? null;
        flashError.value = flash?.error ?? null;
    },
);

const activeScanId = ref<number | null>(null);
const showScanModal = ref(false);
const scanModalTitle = ref('Course Scan Status');
let activeRetry: (() => void) | null = null;
let activeScanScope: 'course' | 'worksheet' = 'course';

async function refreshCourse() {
    if (refreshingCourse.value) return;
    refreshingCourse.value = true;
    activeRetry = () => refreshCourse();
    activeScanScope = 'course';
    try {
        const response = await axios.post(route('admin.inventory.courses.refresh', props.course.id));
        activeScanId.value = response.data.scanId;
        scanModalTitle.value = `Scanning Course: ${props.course.name}`;
        showScanModal.value = true;
    } catch (e) {
        console.error('Failed to dispatch course scan:', e);
    } finally {
        refreshingCourse.value = false;
    }
}

async function refreshWorksheet(worksheet: QuestionWorksheet) {
    if (refreshingWorksheetId.value !== null) return;
    refreshingWorksheetId.value = worksheet.id;
    activeRetry = () => refreshWorksheet(worksheet);
    activeScanScope = 'worksheet';
    try {
        const response = await axios.post(route('admin.inventory.worksheets.refresh', worksheet.id));
        activeScanId.value = response.data.scanId;
        scanModalTitle.value = `Refreshing Worksheet: ${worksheet.title}`;
        showScanModal.value = true;
    } catch (e) {
        console.error('Failed to dispatch worksheet scan:', e);
    } finally {
        refreshingWorksheetId.value = null;
    }
}

function handleScanModalClose() {
    showScanModal.value = false;
    activeScanId.value = null;
}

function handleScanCompleted() {
    const only = activeScanScope === 'course'
        ? ['course', 'ontology_summary', 'question_worksheets']
        : ['question_worksheets'];
    router.reload({ only });
}

function handleScanRetry() {
    activeRetry?.();
}

function linkCatalogCourse() {
    if (linkingCourse.value) return;
    linkingCourse.value = true;
    router.post(route('admin.inventory.courses.link-catalog', props.course.id), {
        catalog_course_id: selectedCatalogCourseId.value,
    }, {
        onFinish: () => {
            linkingCourse.value = false;
        },
    });
}

function importWorksheet(worksheet: QuestionWorksheet) {
    if (!props.course.catalog_course) {
        alert('Please link this inventory course to a Catalog Course before importing worksheets.');
        return;
    }
    if (importingWorksheetId.value !== null) return;
    importingWorksheetId.value = worksheet.id;
    router.post(route('admin.inventory.worksheets.import', worksheet.id), {}, {
        onFinish: () => {
            importingWorksheetId.value = null;
        },
    });
}

function generateWorksheet(worksheet: QuestionWorksheet) {
    if (generatingWorksheetId.value !== null) return;
    generatingWorksheetId.value = worksheet.id;
    router.post(route('admin.inventory.worksheets.generate', worksheet.id), {}, {
        onFinish: () => {
            generatingWorksheetId.value = null;
        },
    });
}

function validateWorksheet(worksheet: QuestionWorksheet) {
    if (validatingWorksheetId.value !== null) return;
    validatingWorksheetId.value = worksheet.id;
    router.post(route('admin.inventory.worksheets.validate', worksheet.id), {}, {
        onFinish: () => {
            validatingWorksheetId.value = null;
        },
    });
}

function regenerateWorksheet(worksheet: QuestionWorksheet) {
    if (regeneratingWorksheetId.value !== null) return;
    regeneratingWorksheetId.value = worksheet.id;
    router.post(route('admin.inventory.worksheets.regenerate', worksheet.id), {}, {
        onFinish: () => {
            regeneratingWorksheetId.value = null;
        },
    });
}
</script>

<template>
    <Head :title="`${course.name} - Inventory Detail`" />

    <AdminLayout>
        <div class="space-y-6">
            <!-- Flash Message -->
            <div
                v-if="flashSuccess"
                class="rounded-lg p-4 text-sm font-medium flex items-center justify-between bg-emerald-50 border border-emerald-200 text-emerald-700 dark:bg-emerald-900/20 dark:border-emerald-800 dark:text-emerald-400"
            >
                <span>{{ flashSuccess }}</span>
                <button @click="dismissFlash" class="ml-4 text-emerald-500 hover:text-emerald-700 dark:text-emerald-400 dark:hover:text-emerald-300 text-lg leading-none">&times;</button>
            </div>
            <div
                v-if="flashError"
                class="rounded-lg p-4 text-sm font-medium flex items-center justify-between bg-rose-50 border border-rose-200 text-rose-700 dark:bg-rose-900/20 dark:border-rose-800 dark:text-rose-400"
            >
                <span>{{ flashError }}</span>
                <button @click="dismissFlash" class="ml-4 text-rose-500 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300 text-lg leading-none">&times;</button>
            </div>

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <div class="text-xs uppercase tracking-wider font-semibold text-indigo-600 dark:text-indigo-400">
                        {{ course.vendor?.name || 'Vendor' }}
                    </div>
                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white mt-1">
                        {{ course.name }} <span class="text-gray-400 font-mono text-lg">({{ course.code }})</span>
                    </h1>
                </div>
                <div class="flex items-center gap-3">
                    <button
                        @click="refreshCourse"
                        :disabled="refreshingCourse"
                        class="px-4 py-2 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white text-sm font-medium rounded-lg transition shadow-sm flex items-center gap-2"
                    >
                        <span v-if="refreshingCourse" class="animate-spin">↻</span>
                        Refresh Course Inventory
                    </button>
                </div>
            </div>

            <!-- Catalog Course Link Banner -->
            <div
                v-if="!course.catalog_course"
                class="p-4 bg-amber-50 dark:bg-amber-900/20 border border-amber-200 dark:border-amber-800/50 rounded-xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4"
            >
                <div>
                    <h3 class="text-sm font-semibold text-amber-800 dark:text-amber-300">
                        Not Linked to a Catalog Course
                    </h3>
                    <p class="text-xs text-amber-700 dark:text-amber-400 mt-0.5">
                        Link this inventory course to a Catalog Course before triggering worksheet imports.
                    </p>
                </div>
                <div class="flex items-center gap-2 w-full sm:w-auto">
                    <select
                        v-model="selectedCatalogCourseId"
                        class="text-xs rounded-lg border-amber-300 dark:border-amber-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white px-3 py-1.5 focus:ring-amber-500"
                    >
                        <option :value="null">Select a Catalog Course...</option>
                        <option
                            v-for="cat in available_catalog_courses"
                            :key="cat.id"
                            :value="cat.id"
                        >
                            {{ cat.name }} {{ cat.code ? `(${cat.code})` : '' }}
                        </option>
                    </select>
                    <button
                        @click="linkCatalogCourse"
                        :disabled="linkingCourse || !selectedCatalogCourseId"
                        class="px-3 py-1.5 bg-amber-600 hover:bg-amber-700 disabled:opacity-50 text-white text-xs font-medium rounded-lg transition"
                    >
                        Link Course
                    </button>
                </div>
            </div>

            <div
                v-else
                class="p-4 bg-emerald-50 dark:bg-emerald-900/20 border border-emerald-200 dark:border-emerald-800/50 rounded-xl flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4"
            >
                <div>
                    <h3 class="text-sm font-semibold text-emerald-800 dark:text-emerald-300">
                        Linked to Catalog Course: {{ course.catalog_course.name }}
                    </h3>
                    <p class="text-xs text-emerald-700 dark:text-emerald-400 mt-0.5">
                        Worksheet imports will orchestrate import jobs targeting this course in the commerce catalog.
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <select
                        v-model="selectedCatalogCourseId"
                        class="text-xs rounded-lg border-emerald-300 dark:border-emerald-700 bg-white dark:bg-gray-800 text-gray-900 dark:text-white px-3 py-1.5"
                    >
                        <option
                            v-for="cat in available_catalog_courses"
                            :key="cat.id"
                            :value="cat.id"
                        >
                            {{ cat.name }} {{ cat.code ? `(${cat.code})` : '' }}
                        </option>
                    </select>
                    <button
                        @click="linkCatalogCourse"
                        :disabled="linkingCourse || selectedCatalogCourseId === course.catalog_course.id"
                        class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white text-xs font-medium rounded-lg transition"
                    >
                        Change Link
                    </button>
                </div>
            </div>

            <!-- Ontology Summary Grid -->
            <div>
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-3">Ontology Summary</h2>
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                    <div class="admin-panel p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Domains</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ ontology_summary.domains }}</p>
                    </div>
                    <div class="admin-panel p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Objectives</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ ontology_summary.objectives }}</p>
                    </div>
                    <div class="admin-panel p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Topics</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ ontology_summary.topics }}</p>
                    </div>
                    <div class="admin-panel p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Concepts</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ ontology_summary.concepts }}</p>
                    </div>
                    <div class="admin-panel p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Supporting Tasks</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ ontology_summary.supporting_tasks }}</p>
                    </div>
                    <div class="admin-panel p-4 bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Exam Blueprint</p>
                        <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">{{ ontology_summary.exam_blueprint }}</p>
                    </div>
                </div>
            </div>

            <!-- Question Worksheets Table -->
            <div class="admin-panel bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden p-6">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white mb-4">Question Worksheets</h2>

                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Worksheet Title</th>
                                <th class="py-3 px-4">Rows</th>
                                <th class="py-3 px-4">Ready / Importable</th>
                                <th class="py-3 px-4">Needs Action</th>
                                <th class="py-3 px-4 text-right">Lifecycle Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                            <tr v-for="worksheet in question_worksheets" :key="worksheet.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="py-4 px-4">
                                    <div class="font-medium text-gray-900 dark:text-white">{{ worksheet.title }}</div>
                                    <div class="text-xs text-gray-400 font-mono">GID: {{ worksheet.gid || '0' }}</div>
                                </td>
                                <td class="py-4 px-4 font-semibold text-gray-900 dark:text-white">
                                    {{ worksheet.statistics.rows }}
                                </td>
                                <td class="py-4 px-4">
                                    <div class="text-emerald-600 dark:text-emerald-400 font-semibold">
                                        {{ worksheet.statistics.ready }} Ready
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ worksheet.statistics.importable }} Importable
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-xs space-y-1">
                                    <div v-if="worksheet.statistics.needs_validation > 0" class="text-amber-600">
                                        {{ worksheet.statistics.needs_validation }} Needs Validation
                                    </div>
                                    <div v-if="worksheet.statistics.needs_regeneration > 0" class="text-rose-600">
                                        {{ worksheet.statistics.needs_regeneration }} Needs Regeneration
                                    </div>
                                    <div v-if="worksheet.statistics.needs_mapping > 0" class="text-indigo-600">
                                        {{ worksheet.statistics.needs_mapping }} Needs Mapping
                                    </div>
                                </td>
                                <td class="py-4 px-4 text-right">
                                    <div class="flex items-center justify-end flex-wrap gap-2">
                                        <button
                                            @click="refreshWorksheet(worksheet)"
                                            :disabled="refreshingWorksheetId === worksheet.id"
                                            class="px-2.5 py-1.5 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 text-xs font-medium rounded-lg transition"
                                        >
                                            <span v-if="refreshingWorksheetId === worksheet.id" class="animate-spin mr-1">↻</span>
                                            Refresh Stats
                                        </button>
                                        <button
                                            v-if="worksheet.can_generate"
                                            @click="generateWorksheet(worksheet)"
                                            :disabled="generatingWorksheetId === worksheet.id"
                                            class="px-2.5 py-1.5 bg-indigo-600 hover:bg-indigo-700 disabled:opacity-50 text-white text-xs font-medium rounded-lg transition"
                                        >
                                            <span v-if="generatingWorksheetId === worksheet.id" class="animate-spin mr-1">↻</span>
                                            Generate
                                        </button>
                                        <button
                                            v-if="worksheet.can_validate"
                                            @click="validateWorksheet(worksheet)"
                                            :disabled="validatingWorksheetId === worksheet.id"
                                            class="px-2.5 py-1.5 bg-amber-600 hover:bg-amber-700 disabled:opacity-50 text-white text-xs font-medium rounded-lg transition"
                                        >
                                            <span v-if="validatingWorksheetId === worksheet.id" class="animate-spin mr-1">↻</span>
                                            Validate
                                        </button>
                                        <button
                                            v-if="worksheet.can_regenerate"
                                            @click="regenerateWorksheet(worksheet)"
                                            :disabled="regeneratingWorksheetId === worksheet.id"
                                            class="px-2.5 py-1.5 bg-rose-600 hover:bg-rose-700 disabled:opacity-50 text-white text-xs font-medium rounded-lg transition"
                                        >
                                            <span v-if="regeneratingWorksheetId === worksheet.id" class="animate-spin mr-1">↻</span>
                                            Regenerate
                                        </button>
                                        <button
                                            v-if="worksheet.can_import"
                                            @click="importWorksheet(worksheet)"
                                            :disabled="importingWorksheetId === worksheet.id"
                                            class="px-2.5 py-1.5 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-50 text-white text-xs font-medium rounded-lg transition"
                                        >
                                            <span v-if="importingWorksheetId === worksheet.id" class="animate-spin mr-1">↻</span>
                                            Import
                                        </button>
                                        <a
                                            :href="worksheet.google_sheet_url"
                                            target="_blank"
                                            rel="noopener noreferrer"
                                            class="px-2.5 py-1.5 border border-gray-200 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700 text-gray-700 dark:text-gray-300 text-xs font-medium rounded-lg transition"
                                        >
                                            Open Sheet ↗
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            <tr v-if="question_worksheets.length === 0">
                                <td colspan="5" class="py-6 text-center text-gray-400">No question worksheets found for this course.</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Agent Execution Tasks & Progress Table -->
            <div v-if="agent_tasks && agent_tasks.length > 0" class="admin-panel bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Agent Execution Tasks & Live Progress</h2>
                    <span class="text-xs text-gray-500">Auto-updating on heartbeat & event relay</span>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-200 dark:border-gray-700 text-xs font-medium text-gray-500 uppercase tracking-wider">
                                <th class="py-3 px-4">Task ID & Type</th>
                                <th class="py-3 px-4">Worksheet</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4">Assigned Agent</th>
                                <th class="py-3 px-4">Latest Progress / Event</th>
                                <th class="py-3 px-4 text-right">Time</th>
                                <th class="py-3 px-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-700 text-sm">
                            <tr v-for="task in agent_tasks" :key="task.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                <td class="py-3 px-4 font-medium text-gray-900 dark:text-white">
                                    #{{ task.id }} — <span class="capitalize">{{ task.type }}</span>
                                </td>
                                <td class="py-3 px-4 text-xs text-gray-600 dark:text-gray-300">
                                    {{ task.worksheet_title }}
                                </td>
                                <td class="py-3 px-4">
                                    <span
                                        class="px-2 py-0.5 rounded-full text-xs font-medium"
                                        :class="{
                                            'bg-emerald-100 text-emerald-800 dark:bg-emerald-900/40 dark:text-emerald-300': task.status === 'completed',
                                            'bg-amber-100 text-amber-800 dark:bg-amber-900/40 dark:text-amber-300 animate-pulse': task.status === 'running' || task.status === 'assigned',
                                            'bg-blue-100 text-blue-800 dark:bg-blue-900/40 dark:text-blue-300': task.status === 'pending',
                                            'bg-rose-100 text-rose-800 dark:bg-rose-900/40 dark:text-rose-300': task.status === 'failed',
                                        }"
                                    >
                                        {{ task.status }}
                                    </span>
                                </td>
                                <td class="py-3 px-4 text-xs font-medium text-gray-700 dark:text-gray-300">
                                    {{ task.agent_name }}
                                </td>
                                <td class="py-3 px-4 text-xs text-gray-600 dark:text-gray-400">
                                    <div v-if="task.error" class="text-rose-600 dark:text-rose-400 font-medium">
                                        Error: {{ task.error }}
                                    </div>
                                    <div v-else-if="task.events && task.events.length > 0" class="font-mono text-xs text-indigo-600 dark:text-indigo-400">
                                        {{ task.events[task.events.length - 1].stage || task.events[task.events.length - 1].type }}
                                        <span v-if="task.events[task.events.length - 1].percentage">({{ task.events[task.events.length - 1].percentage }}%)</span>
                                    </div>
                                    <div v-else-if="task.status === 'completed'" class="text-emerald-600 dark:text-emerald-400">
                                        Finished execution successfully
                                    </div>
                                    <div v-else class="text-gray-400">
                                        Waiting for execution events...
                                    </div>
                                </td>
                                <td class="py-3 px-4 text-right text-xs text-gray-500 dark:text-gray-400">
                                    {{ task.completed_at || task.started_at || task.created_at || 'Just now' }}
                                </td>
                                <td class="py-3 px-4 text-right">
                                    <button
                                        @click="selectedTaskForDetails = task"
                                        class="px-2.5 py-1 text-xs font-medium text-indigo-700 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 dark:bg-indigo-900/30 dark:text-indigo-300 rounded-lg transition"
                                    >
                                        View Details
                                    </button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <ScanStatusModal
                :show="showScanModal"
                :scan-id="activeScanId"
                :title="scanModalTitle"
                @close="handleScanModalClose"
                @completed="handleScanCompleted"
                @retry="handleScanRetry"
            />

            <TaskDetailsModal
                v-if="selectedTaskForDetails"
                :task="selectedTaskForDetails"
                @close="selectedTaskForDetails = null"
            />
        </div>
    </AdminLayout>
</template>
