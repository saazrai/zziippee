<template>
    <AdminLayout page-title="Import Questions">
        <!-- Back Navigation -->
        <div class="mb-6">
            <Link
                :href="route('admin.content.questions.index')"
                class="inline-flex items-center text-sm font-medium text-blue-500 transition-colors hover:text-blue-400 dark:text-blue-400 dark:hover:text-blue-300"
            >
                <ChevronLeft class="mr-1 h-4 w-4" />
                Back to Questions
            </Link>
        </div>

        <!-- Inline Flash Messages -->
        <InlineFlashMessage />

        <!-- Main Content Container -->
        <div class="mx-auto max-w-4xl">
            <!-- Header Section -->
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Import Questions</h1>
                <p class="text-lg text-gray-600 dark:text-gray-400">Bulk import questions from Excel or CSV files</p>
            </div>

            <!-- Import Card -->
            <div class="relative overflow-hidden rounded-xl border border-gray-200 bg-white shadow-lg dark:border-gray-700 dark:bg-gray-800">
                <!-- Loading Overlay -->
                <Transition
                    enter-active-class="transition ease-out duration-200"
                    enter-from-class="opacity-0"
                    enter-to-class="opacity-100"
                    leave-active-class="transition ease-in duration-150"
                    leave-from-class="opacity-100"
                    leave-to-class="opacity-0"
                >
                    <div
                        v-if="showOverlay"
                        class="absolute inset-0 z-50 flex items-center justify-center bg-gray-900/50 p-4 backdrop-blur-sm dark:bg-gray-900/70"
                    >
                        <div class="w-full max-w-lg rounded-lg bg-white p-8 text-center shadow-xl dark:bg-gray-800">
                            <Loader2
                                v-if="status === 'queued' || status === 'processing'"
                                class="mx-auto mb-6 h-16 w-16 animate-spin text-blue-500"
                            />
                            <CheckCircle v-else-if="status === 'done' && errorMessages.length === 0" class="mx-auto mb-6 h-16 w-16 text-green-500" />
                            <AlertCircle v-else-if="status === 'done'" class="mx-auto mb-6 h-16 w-16 text-yellow-500" />

                            <h3 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white">{{ statusTitle }}</h3>

                            <!-- Progress Messages Area (only during processing) -->
                            <div
                                v-if="status === 'processing' && progressMessages.length > 0"
                                ref="progressLog"
                                class="mb-6 max-h-48 overflow-y-auto rounded-lg bg-gray-50 p-4 text-left dark:bg-gray-900/50"
                            >
                                <div class="space-y-1.5">
                                    <div v-for="(msg, index) in progressMessages" :key="index" class="text-sm">
                                        <span class="font-mono text-xs text-gray-500 dark:text-gray-500">{{ msg.time }}</span>
                                        <span
                                            :class="[
                                                'ml-2',
                                                msg.type === 'success'
                                                    ? 'text-green-600 dark:text-green-400'
                                                    : msg.type === 'warning'
                                                      ? 'text-yellow-600 dark:text-yellow-400'
                                                      : msg.type === 'error'
                                                        ? 'text-red-600 dark:text-red-400'
                                                        : 'text-gray-700 dark:text-gray-300',
                                            ]"
                                            >{{ msg.message }}</span
                                        >
                                    </div>
                                </div>
                            </div>

                            <!-- Results Message (only after completion) -->
                            <p v-if="status === 'done' && resultsMessage" class="mb-4 text-sm font-medium text-gray-600 dark:text-gray-400">
                                {{ resultsMessage }}
                            </p>

                            <!-- Error Details (only on errors) -->
                            <div
                                v-if="status === 'done' && errorMessages.length > 0"
                                class="mb-4 max-h-32 overflow-y-auto rounded-lg bg-red-50 p-3 text-left dark:bg-red-900/20"
                            >
                                <ul class="list-inside list-disc text-xs text-red-700 dark:text-red-300">
                                    <li v-for="(err, index) in errorMessages" :key="index">{{ err }}</li>
                                </ul>
                            </div>

                            <!-- Action Buttons (only after completion) -->
                            <div v-if="status === 'done'" class="mt-4 flex items-center justify-center gap-3">
                                <Link
                                    :href="route('admin.content.questions.index')"
                                    class="inline-flex items-center justify-center rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
                                >
                                    <ChevronLeft class="mr-2 h-4 w-4" />
                                    Back to Questions
                                </Link>
                                <button
                                    type="button"
                                    @click="dismissResults"
                                    class="inline-flex items-center justify-center rounded-md bg-blue-500 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-600"
                                >
                                    <Upload class="mr-2 h-4 w-4" />
                                    Import Another File
                                </button>
                            </div>

                            <!-- Progress Bar (only during processing) -->
                            <div v-if="status === 'queued' || status === 'processing'">
                                <div class="mb-2 h-3 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                    <div
                                        class="relative h-full rounded-full bg-gradient-to-r from-blue-500 to-blue-600 transition-all duration-300"
                                        :style="{ width: `${progressPercent}%` }"
                                    >
                                        <div class="absolute inset-0 animate-pulse bg-white/20"></div>
                                    </div>
                                </div>
                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ Math.round(progressPercent) }}% · {{ progressLabel }}
                                </p>
                            </div>
                        </div>
                    </div>
                </Transition>

                <!-- Card Header -->
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 dark:from-blue-600 dark:to-blue-700">
                    <div class="flex items-center space-x-3">
                        <div class="rounded-lg bg-white/20 p-3 backdrop-blur-sm">
                            <Upload class="h-8 w-8 text-white" />
                        </div>
                        <div>
                            <h2 class="text-xl font-semibold text-white">Upload Question File</h2>
                            <p class="mt-1 text-sm text-blue-100">Supported formats: Excel (.xlsx, .xls) or CSV</p>
                        </div>
                    </div>
                </div>

                <!-- Card Body -->
                <div class="p-8">
                    <!-- Upload Form -->
                    <form @submit.prevent="uploadFile" class="space-y-6">
                        <!-- File Drop Zone -->
                        <div @drop.prevent="handleDrop" @dragover.prevent @dragenter.prevent class="relative">
                            <input
                                id="file-upload"
                                ref="fileInput"
                                type="file"
                                accept=".xlsx,.xls,.csv"
                                class="sr-only"
                                @change="handleFileSelect"
                                :disabled="uploading"
                            />
                            <label
                                for="file-upload"
                                :class="[
                                    'flex cursor-pointer justify-center rounded-xl border-2 border-dashed px-6 py-10 transition-all duration-200',
                                    uploading ? 'cursor-not-allowed opacity-50' : 'hover:border-blue-400 dark:hover:border-blue-500',
                                    'border-gray-300 dark:border-gray-600',
                                    'bg-gray-50 dark:bg-gray-900/50',
                                ]"
                            >
                                <div class="space-y-2 text-center">
                                    <div class="flex justify-center">
                                        <div
                                            :class="[
                                                'rounded-full p-4 transition-colors',
                                                selectedFile ? 'bg-green-100 dark:bg-green-900/30' : 'bg-gray-100 dark:bg-gray-800',
                                            ]"
                                        >
                                            <FileCheck v-if="selectedFile" class="h-10 w-10 text-green-600 dark:text-green-400" />
                                            <Upload v-else class="h-10 w-10 text-gray-400 dark:text-gray-500" />
                                        </div>
                                    </div>
                                    <div class="text-gray-600 dark:text-gray-400">
                                        <span class="font-medium text-blue-600 hover:text-blue-500 dark:text-blue-400 dark:hover:text-blue-300">
                                            Click to upload
                                        </span>
                                        <span class="ml-1">or drag and drop</span>
                                    </div>
                                    <p class="text-xs text-gray-500 dark:text-gray-500">Excel files (.xlsx, .xls) or CSV files up to 10MB</p>
                                </div>
                            </label>
                        </div>

                        <!-- Selected File Display -->
                        <Transition
                            enter-active-class="transition ease-out duration-200"
                            enter-from-class="opacity-0 translate-y-1"
                            enter-to-class="opacity-100 translate-y-0"
                            leave-active-class="transition ease-in duration-150"
                            leave-from-class="opacity-100 translate-y-0"
                            leave-to-class="opacity-0 translate-y-1"
                        >
                            <div
                                v-if="selectedFile"
                                class="flex items-center justify-between rounded-lg border border-blue-200 bg-blue-50 p-4 dark:border-blue-800 dark:bg-blue-900/20"
                            >
                                <div class="flex items-center space-x-3">
                                    <FileSpreadsheet class="h-8 w-8 text-blue-600 dark:text-blue-400" />
                                    <div>
                                        <p class="font-medium text-gray-900 dark:text-white">{{ selectedFile.name }}</p>
                                        <p class="text-sm text-gray-600 dark:text-gray-400">{{ formatFileSize(selectedFile.size) }}</p>
                                    </div>
                                </div>
                                <button
                                    v-if="!uploading"
                                    type="button"
                                    @click="clearFile"
                                    class="text-gray-400 hover:text-gray-500 dark:hover:text-gray-300"
                                >
                                    <X class="h-5 w-5" />
                                </button>
                            </div>
                        </Transition>

                        <!-- Submit Button -->
                        <div class="flex items-center justify-between pt-4">
                            <Button
                                type="button"
                                variant="outline"
                                @click="downloadTemplate"
                                :disabled="uploading"
                                class="dark:border-gray-600 dark:hover:bg-gray-700"
                            >
                                <Download class="mr-2 h-4 w-4" />
                                Download Template
                            </Button>
                            <Button
                                type="submit"
                                :disabled="!selectedFile || uploading"
                                class="border-0 bg-gradient-to-r from-blue-500 to-blue-600 text-white hover:from-blue-600 hover:to-blue-700 disabled:cursor-not-allowed disabled:opacity-50"
                            >
                                <Loader2 v-if="uploading" class="mr-2 h-4 w-4 animate-spin" />
                                <Upload v-else class="mr-2 h-4 w-4" />
                                {{ uploading ? 'Importing...' : 'Import Questions' }}
                            </Button>
                        </div>
                    </form>

                    <!-- Google Sheets Sync -->
                    <div class="mt-8 rounded-xl border border-gray-200 bg-gray-50 p-6 dark:border-gray-700 dark:bg-gray-900/50">
                        <h3 class="mb-4 flex items-center text-lg font-semibold text-gray-900 dark:text-white">
                            <svg class="mr-2 h-5 w-5 text-gray-600 dark:text-gray-400" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                <path
                                    d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM17 13l-5 5-5-5h3V9h4v4h3z"
                                />
                            </svg>
                            Sync from Google Sheets
                        </h3>

                        <div v-if="syncError" class="mb-4 rounded-lg bg-red-50 px-4 py-2.5 text-sm text-red-700 dark:bg-red-900/20 dark:text-red-300">
                            {{ syncError }}
                        </div>

                        <div class="space-y-4">
                            <div v-if="props.courses.length">
                                <label for="course-select" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300"> Course </label>
                                <select
                                    id="course-select"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 transition-colors focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:focus:border-blue-400"
                                    @change="
                                        (e) => {
                                            spreadsheetName = e.target.value;
                                        }
                                    "
                                >
                                    <option value="">— select a course —</option>
                                    <option v-for="course in props.courses" :key="course.id" :value="course.code">
                                        {{ course.name }} ({{ course.code }})
                                    </option>
                                </select>
                            </div>

                            <div>
                                <label for="spreadsheet-name" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Spreadsheet Name
                                </label>
                                <input
                                    id="spreadsheet-name"
                                    v-model="spreadsheetName"
                                    type="text"
                                    placeholder="e.g. CISSP (2024)"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-400 transition-colors focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder-gray-500 dark:focus:border-blue-400"
                                />
                            </div>

                            <div>
                                <label for="sheet-name" class="mb-1 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                    Sheet Name
                                    <span class="ml-1 font-normal text-gray-500 dark:text-gray-400">(comma-separated for multiple tabs)</span>
                                </label>
                                <input
                                    id="sheet-name"
                                    v-model="sheetName"
                                    type="text"
                                    placeholder="MCQs or D1, D2, D3"
                                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 placeholder-gray-400 transition-colors focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder-gray-500 dark:focus:border-blue-400"
                                />
                            </div>

                            <button
                                type="button"
                                :disabled="syncing || uploading || !spreadsheetName"
                                class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-5 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                                @click="syncFromSheets"
                            >
                                <Loader2 v-if="syncing" class="mr-2 h-4 w-4 animate-spin" />
                                <svg v-else class="mr-2 h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                                    <path
                                        d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM17 13l-5 5-5-5h3V9h4v4h3z"
                                    />
                                </svg>
                                {{ syncing ? 'Connecting...' : 'Sync from Google Sheets' }}
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <!-- File Format Information -->
            <div class="mt-8 rounded-xl border border-gray-200 bg-gray-50 p-6 dark:border-gray-700 dark:bg-gray-900/50">
                <h3 class="mb-4 flex items-center text-lg font-semibold text-gray-900 dark:text-white">
                    <FileText class="mr-2 h-5 w-5 text-gray-600 dark:text-gray-400" />
                    File Format Guide
                </h3>

                <div class="grid gap-6 md:grid-cols-2">
                    <!-- Required Columns -->
                    <div>
                        <h4 class="mb-2 font-medium text-gray-900 dark:text-white">Required Columns</h4>
                        <ul class="space-y-1 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-start">
                                <span class="mr-2 text-blue-500">•</span>
                                <span><code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">content</code> - Question text</span>
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-blue-500">•</span>
                                <span
                                    ><code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">type_code</code> - Question type code (for
                                    example MC)</span
                                >
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-blue-500">•</span>
                                <span
                                    ><code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">difficulty</code> - Difficulty level
                                    score/code</span
                                >
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-blue-500">•</span>
                                <span><code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">options</code> - Answer choices</span>
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-blue-500">•</span>
                                <span
                                    ><code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">correct_options</code> - Correct
                                    answer(s)</span
                                >
                            </li>
                        </ul>
                    </div>

                    <!-- Optional Columns -->
                    <div>
                        <h4 class="mb-2 font-medium text-gray-900 dark:text-white">Optional Columns</h4>
                        <ul class="space-y-1 text-sm text-gray-600 dark:text-gray-400">
                            <li class="flex items-start">
                                <span class="mr-2 text-gray-400">•</span>
                                <span
                                    ><code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">bloom_code</code> - Bloom taxonomy code
                                    (for example L2)</span
                                >
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-gray-400">•</span>
                                <span
                                    ><code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">justifications</code> - Answer
                                    explanations</span
                                >
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-gray-400">•</span>
                                <span
                                    ><code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">settings</code> - Type-specific config
                                    (JSON)</span
                                >
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-gray-400">•</span>
                                <span
                                    ><code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">topics</code> - Topic codes
                                    (comma-separated)</span
                                >
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-gray-400">•</span>
                                <span
                                    ><code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">topic_number</code> - Topic number within
                                    the provided <code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">course_code</code></span
                                >
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-gray-400">•</span>
                                <span
                                    ><code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">lesson_code</code> - Associated
                                    lesson</span
                                >
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Type Reference -->
                <div class="mt-4 rounded-lg border border-blue-200 bg-blue-50 p-3 dark:border-blue-800 dark:bg-blue-900/20">
                    <p class="text-xs text-blue-700 dark:text-blue-300">
                        <strong>Tip:</strong> Prefer code-based columns like <code>type_code</code> to keep imports portable across environments.
                    </p>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup>
import InlineFlashMessage from '@/components/InlineFlashMessage.vue';
import { Button } from '@/components/shadcn/ui/button';
import { useToast } from '@/composables/useToast';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';
import { AlertCircle, CheckCircle, ChevronLeft, Download, FileCheck, FileSpreadsheet, FileText, Loader2, Upload, X } from 'lucide-vue-next';
import { computed, onUnmounted, ref } from 'vue';
import { route } from 'ziggy-js';

const props = defineProps({
    courses: { type: Array, default: () => [] },
});

const { addToast } = useToast();

// Reactive state
const fileInput = ref(null);
const progressLog = ref(null);
const selectedFile = ref(null);
const uploading = ref(false);
const uploadProgress = ref(0);
const CLIENT_UPLOAD_PROGRESS_CAP = 10; // Keep first 10% for network upload; server processing drives remaining progress.
const POLLING_TIMEOUT_MS = 15 * 60 * 1000;
const status = ref('idle'); // idle | queued | processing | done
const importId = ref('');
const errorMessages = ref([]);
const progressMessages = ref([]);
const importResult = ref({ created: 0, updated: 0, skipped: 0, errors: 0, processed: 0, total: 0 });
let importStream = null;
let pollInterval = null;
let idleTimer = null;
let pollingStartedAt = null;

// Google Sheets sync state
const spreadsheetName = ref('');
const sheetName = ref('');
const syncing = ref(false);
const syncError = ref('');

// Computed values for overlay control
const showOverlay = computed(() => uploading.value || status.value === 'queued' || status.value === 'processing' || status.value === 'done');
const progressPercent = computed(() => {
    const total = Number(importResult.value.total || 0);
    const processed = Number(importResult.value.processed || 0);
    const isActive = status.value === 'queued' || status.value === 'processing';
    if (total > 0) {
        const percent = Math.max(0, Math.min(100, Math.floor((processed / total) * 100)));
        return isActive ? Math.min(99, percent) : percent;
    }

    const fallbackPercent = Math.max(0, Math.min(100, Math.round(uploadProgress.value)));
    return isActive ? Math.min(99, fallbackPercent) : fallbackPercent;
});
const progressLabel = computed(() => {
    const processed = Number(importResult.value.processed || 0);
    const total = Number(importResult.value.total || 0);
    if (status.value === 'processing' && total > 0 && processed >= total) {
        return `Finalizing (${processed}/${total})`;
    }
    if (status.value === 'queued') {
        return total > 0 ? `Queued (${processed}/${total}) - waiting for worker` : 'Queued - waiting for worker';
    }
    if (total > 0) {
        return `${processed}/${total} rows`;
    }

    return `${Math.round(progressPercent.value)}%`;
});

const statusTitle = computed(() => {
    if (status.value === 'queued') return 'Queued For Processing';
    if (status.value === 'processing') return 'Processing Import';
    if (status.value === 'done') {
        return errorMessages.value.length > 0 ? 'Import Finished With Errors' : 'Import Complete';
    }
    return 'Importing...';
});

const resultsMessage = computed(() => {
    const { created, updated, skipped, errors } = importResult.value;
    if (status.value !== 'done') return '';

    const parts = [];
    if (created > 0) parts.push(`Created: ${created}`);
    if (updated > 0) parts.push(`Updated: ${updated}`);
    if (skipped > 0) parts.push(`Skipped duplicates: ${skipped}`);
    if (importResult.value.total > 0) parts.push(`Rows: ${importResult.value.processed}/${importResult.value.total}`);
    if (errors > 0) {
        parts.push(`${errors} errors`);
    } else if (parts.length === 0) {
        parts.push('All questions imported successfully');
    }
    return parts.join(' · ');
});

// Add progress message
const addProgressMessage = (message, type = 'info') => {
    const time = new Date().toLocaleTimeString('en-US', {
        hour12: false,
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit',
    });
    progressMessages.value.push({ time, message, type });

    // Auto-scroll to bottom
    setTimeout(() => {
        if (progressLog.value) {
            progressLog.value.scrollTop = progressLog.value.scrollHeight;
        }
    }, 10);
};

// Format file size
const formatFileSize = (bytes) => {
    if (bytes < 1024) return bytes + ' B';
    if (bytes < 1048576) return Math.round(bytes / 1024) + ' KB';
    return Math.round((bytes / 1048576) * 10) / 10 + ' MB';
};

// Handle file selection
const handleFileSelect = (event) => {
    const file = event.target.files[0];
    if (file && validateFile(file)) {
        selectedFile.value = file;
    }
};

// Handle drag and drop
const handleDrop = (event) => {
    const file = event.dataTransfer.files[0];
    if (file && validateFile(file)) {
        selectedFile.value = file;
    }
};

// Validate file
const validateFile = (file) => {
    const validTypes = ['application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'text/csv'];
    const validExtensions = ['.xlsx', '.xls', '.csv'];
    const maxSize = 10 * 1024 * 1024; // 10MB

    const extension = '.' + file.name.split('.').pop().toLowerCase();

    if (!validTypes.includes(file.type) && !validExtensions.includes(extension)) {
        addToast('Invalid file type. Please upload an Excel (.xlsx, .xls) or CSV file.', 'error');
        return false;
    }

    if (file.size > maxSize) {
        addToast('File size exceeds 10MB limit.', 'error');
        return false;
    }

    return true;
};

// Clear selected file
const clearFile = () => {
    selectedFile.value = null;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
};

const dismissResults = () => {
    status.value = 'idle';
    importId.value = '';
    uploading.value = false;
    errorMessages.value = [];
    progressMessages.value = [];
    importResult.value = { created: 0, updated: 0, skipped: 0, errors: 0, processed: 0, total: 0 };
    selectedFile.value = null;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
    if (pollInterval) {
        clearInterval(pollInterval);
        pollInterval = null;
    }
    if (importStream) {
        importStream.close();
        importStream = null;
    }
};

const syncFromSheets = async () => {
    syncing.value = true;
    syncError.value = '';
    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const response = await axios.post(
            route('admin.content.questions.import.sync-from-sheets'),
            {
                spreadsheet_name: spreadsheetName.value,
                sheet_name: sheetName.value || null,
            },
            { headers: { 'X-CSRF-TOKEN': csrfToken } },
        );
        importId.value = response.data?.importId || '';
        if (!importId.value) {
            syncError.value = 'Sync failed — server did not return an import ID.';
            return;
        }
        status.value = 'queued';
        addProgressMessage('Google Sheets sync queued for processing...', 'info');
        setupEventListener();
    } catch (error) {
        const data = error?.response?.data;
        const firstValidationError = data?.errors ? Object.values(data.errors).flat()[0] : null;
        syncError.value = firstValidationError || data?.message || 'Failed to connect to Google Sheets.';
    } finally {
        syncing.value = false;
    }
};

const uploadFile = async () => {
    if (!selectedFile.value) return;

    uploading.value = true;
    uploadProgress.value = 0;
    status.value = 'queued';
    errorMessages.value = [];
    progressMessages.value = [];
    importId.value = '';

    // Start upload with actual network progress only
    const formData = new FormData();
    formData.append('file', selectedFile.value);

    addProgressMessage(`File: ${selectedFile.value.name} (${formatFileSize(selectedFile.value.size)})`, 'info');

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const response = await axios.post(route('admin.content.questions.import.store'), formData, {
            headers: {
                'X-CSRF-TOKEN': csrfToken,
            },
            onUploadProgress: (progressEvent) => {
                if (progressEvent.total) {
                    uploadProgress.value = Math.min(Math.round((progressEvent.loaded * 100) / progressEvent.total), CLIENT_UPLOAD_PROGRESS_CAP);
                }
            },
        });

        importId.value = response.data?.importId || '';
        if (!importId.value) {
            addToast('Import failed -- server did not return an ID.', 'error');
            uploading.value = false;
            status.value = 'idle';
            return;
        }

        // Add queued message
        status.value = 'queued';
        addProgressMessage('Queued for processing...', 'info');

        // Set up SSE listener for import progress events
        setupEventListener();
    } catch (error) {
        console.error('Upload error:', error);

        if (error.response?.status === 401) {
            addToast('Your session has expired. Please sign in again.', 'error');
            setTimeout(() => {
                window.location.href = route('login');
            }, 300);
        } else if (error.response?.status === 413) {
            addToast('File is too large. Please reduce the file size and try again.', 'error');
        } else if (error.response?.status === 422) {
            const msgs = Object.values(error.response.data.errors || {}).flat();
            addToast(msgs[0] || 'Invalid file format.', 'error');
        } else if (error.response?.data?.message) {
            addToast(error.response.data.message, 'error');
        } else {
            addToast('An unexpected error occurred. Please try again.', 'error');
        }

        uploading.value = false;
        status.value = 'idle';
    }
};

const setupEventListener = () => {
    let hasReceivedEvent = false;
    if (importStream) {
        importStream.close();
        importStream = null;
    }
    clearTimeout(idleTimer);
    clearInterval(pollInterval);
    pollingStartedAt = Date.now();

    const startPolling = () => {
        clearInterval(pollInterval);
        pollInterval = setInterval(async () => {
            if (!importId.value) return;
            if (pollingStartedAt && Date.now() - pollingStartedAt > POLLING_TIMEOUT_MS) {
                clearInterval(pollInterval);
                addToast('Import status polling timed out. You can refresh later to check final status.', 'warning');
                return;
            }
            try {
                const res = await axios.get(route('admin.content.questions.import.status', importId.value));
                applyImportEvent({
                    status: res.data?.status,
                    progress: res.data?.progress ?? uploadProgress.value,
                    message: '',
                    data: res.data?.data ?? {},
                    importId: importId.value,
                });
            } catch {
                // transient polling errors are ignored and retried
            }
        }, 2000);
    };

    idleTimer = setTimeout(() => {
        if (!hasReceivedEvent) {
            addProgressMessage('Connected — checking status...', 'info');
            startPolling();
        }
    }, 3000);

    if (typeof EventSource === 'undefined') {
        startPolling();
        return;
    }

    const streamUrl = route('admin.content.questions.import.stream', importId.value);
    importStream = new EventSource(streamUrl, { withCredentials: true });

    importStream.addEventListener('progress', (event) => {
        let payload = {};
        try {
            payload = JSON.parse(event.data || '{}');
        } catch {
            return;
        }
        if (!importId.value || payload.importId !== importId.value) return;
        hasReceivedEvent = true;
        clearTimeout(idleTimer);
        applyImportEvent(payload);
    });

    importStream.addEventListener('error', () => {
        if (importStream) {
            importStream.close();
            importStream = null;
        }
        if (status.value !== 'done') {
            startPolling();
        }
    });
};

const applyImportEvent = (event) => {
    const data = event.data || {};
    if (event.status === 'queued' || event.status === 'processing') {
        status.value = event.status;
        importResult.value = {
            created: data.created ?? importResult.value.created,
            updated: data.updated ?? importResult.value.updated,
            skipped: data.skipped ?? importResult.value.skipped,
            errors: data.errors ?? importResult.value.errors,
            processed: data.processed ?? importResult.value.processed,
            total: data.total ?? importResult.value.total,
        };
        const total = Number(importResult.value.total || 0);
        const processed = Number(importResult.value.processed || 0);
        if (total > 0) {
            uploadProgress.value = Math.max(uploadProgress.value, Math.floor((processed / total) * 100));
        } else {
            uploadProgress.value = Math.max(uploadProgress.value, event.progress ?? CLIENT_UPLOAD_PROGRESS_CAP);
        }
        if (event.message) addProgressMessage(event.message, 'info');
        return;
    }

    if (['completed', 'completed_with_errors', 'failed'].includes(event.status)) {
        clearInterval(pollInterval);
        status.value = 'done';
        uploadProgress.value = event.status === 'failed' ? uploadProgress.value : 100;
        importResult.value = {
            created: data.created ?? 0,
            updated: data.updated ?? 0,
            skipped: data.skipped ?? 0,
            errors: data.errors ?? (event.status === 'failed' ? 1 : 0),
            processed: data.processed ?? 0,
            total: data.total ?? 0,
        };
        errorMessages.value = data.errorMessages || (event.status === 'failed' ? [event.message || 'Import failed'] : []);
        addProgressMessage(event.message || 'Import finished.', event.status === 'failed' ? 'error' : data.errors ? 'warning' : 'success');
        if (event.status === 'failed') {
            addToast(event.message || 'Import failed.', 'error');
        } else if (errorMessages.value.length > 0) {
            addToast('Import completed with row-level errors.', 'warning');
        }
    }
};

// Clean up SSE listener and polling on component destroy
onUnmounted(() => {
    if (importStream) {
        importStream.close();
        importStream = null;
    }
    clearInterval(pollInterval);
    clearTimeout(idleTimer);
});

// Download template
const downloadTemplate = () => {
    const csvContent = `uuid,content,type_code,difficulty,bloom_code,options,correct_options,justifications,settings,topics,topic_number,lesson_code,course_code
"","What is the primary goal of information security?","MC","2","L2","A) To eliminate all risks
B) To protect the confidentiality, integrity, and availability of information
C) To prevent all cyber attacks
D) To ensure 100% uptime","B) To protect the confidentiality, integrity, and availability of information","The CIA triad (Confidentiality, Integrity, Availability) is the fundamental model of information security.","{}","CISSP-D1-T1,SECURITY-BASICS","18","L1.1","CISSP-2024"
"","Which of the following are components of the CIA triad? (Select all that apply)","MC","2","L2","[""Confidentiality"",""Integrity"",""Authentication"",""Availability"",""Authorization""]","[""Confidentiality"",""Integrity"",""Availability""]","The CIA triad consists of Confidentiality, Integrity, and Availability. Authentication and Authorization are security controls but not part of the triad.","{}","CISSP-D1-T1","","L1.1","CISSP-2024"
"","True or False: Encryption is primarily used to ensure data integrity.","TF","2","L3","True
False","False","Encryption is primarily used to ensure confidentiality. While some encryption methods can help detect tampering, integrity is typically ensured through hashing and digital signatures.","{}","CISSP-D1-T2,CRYPTO-BASICS","","L1.2","CISSP-2024"`;

    const blob = new Blob([csvContent], { type: 'text/csv;charset=utf-8;' });
    const link = document.createElement('a');
    const url = URL.createObjectURL(blob);
    link.setAttribute('href', url);
    link.setAttribute('download', 'question_import_template.csv');
    link.style.visibility = 'hidden';
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
};
</script>
