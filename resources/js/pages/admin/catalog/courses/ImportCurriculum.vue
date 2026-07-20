<template>
    <AdminLayout pageTitle="Import Curriculum">
        <div class="container mx-auto max-w-4xl px-4 py-8">
            <div class="mb-6">
                <Link
                    :href="route('admin.catalog.courses.show', course)"
                    class="inline-flex items-center gap-1 text-sm text-blue-600 hover:text-blue-700 dark:text-blue-400 dark:hover:text-blue-300"
                >
                    <ChevronLeft class="h-4 w-4" />
                    Back to Course
                </Link>
            </div>

            <div class="relative rounded-lg border bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-800">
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
                        <div class="w-full max-w-2xl rounded-lg bg-white p-8 text-center shadow-xl dark:bg-gray-800">
                            <Loader2
                                v-if="status === 'queued' || status === 'processing'"
                                class="mx-auto mb-6 h-16 w-16 animate-spin text-blue-500"
                            />
                            <CheckCircle v-else-if="status === 'done' && errorMessages.length === 0" class="mx-auto mb-6 h-16 w-16 text-green-500" />
                            <AlertCircle v-else-if="status === 'done'" class="mx-auto mb-6 h-16 w-16 text-yellow-500" />
                            <h3 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white">{{ statusTitle }}</h3>
                            <p v-if="status === 'done' && resultsMessage" class="mb-4 text-sm font-medium text-gray-600 dark:text-gray-400">
                                {{ resultsMessage }}
                            </p>

                            <div class="mb-4 rounded-lg border border-gray-200 bg-gray-50 p-3 text-left dark:border-gray-700 dark:bg-gray-900/40">
                                <p class="mb-2 text-xs font-semibold tracking-wide text-gray-500 uppercase dark:text-gray-400">Import Details</p>
                                <div class="max-h-48 overflow-y-auto pr-1">
                                    <ul class="space-y-1 text-sm text-gray-700 dark:text-gray-200">
                                        <li v-for="(line, index) in detailLines" :key="index">{{ line }}</li>
                                    </ul>
                                </div>
                            </div>
                            <div
                                v-if="status === 'done' && errorMessages.length > 0"
                                class="mb-4 max-h-32 overflow-y-auto rounded-lg bg-red-50 p-3 text-left dark:bg-red-900/20"
                            >
                                <ul class="list-inside list-disc text-xs text-red-700 dark:text-red-300">
                                    <li v-for="(err, index) in errorMessages" :key="index">{{ err }}</li>
                                </ul>
                            </div>
                            <div v-if="status === 'queued' || status === 'processing'">
                                <div class="mb-2 h-3 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                    <div
                                        class="h-full rounded-full bg-gradient-to-r from-blue-500 to-blue-600 transition-all duration-300"
                                        :style="{ width: `${progressPercent}%` }"
                                    ></div>
                                </div>
                                <p class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ Math.round(progressPercent) }}% · {{ progressLabel }}
                                </p>
                                <button
                                    type="button"
                                    class="mt-4 text-xs text-gray-400 underline hover:text-gray-600 dark:text-gray-500 dark:hover:text-gray-300"
                                    @click="resetOverlay"
                                >
                                    Dismiss
                                </button>
                            </div>

                            <div v-if="status === 'done'" class="mt-2 flex items-center justify-center gap-3">
                                <Link
                                    :href="route('admin.catalog.courses.show', course)"
                                    class="inline-flex items-center rounded-md bg-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-300 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                                >
                                    <ChevronLeft class="mr-1 h-4 w-4" />
                                    Back to Course
                                </Link>
                                <button
                                    type="button"
                                    class="inline-flex items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700"
                                    @click="resetOverlay"
                                >
                                    Import Another File
                                </button>
                            </div>
                        </div>
                    </div>
                </Transition>

                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Import Curriculum for {{ course.slug }}</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                    Upload an Excel file with <code>Domains</code>, <code>Objectives</code>, <code>Lessons</code>, and <code>Topics</code> sheets.
                </p>

                <form class="mt-6 space-y-4" @submit.prevent="uploadFile">
                    <input
                        ref="fileInput"
                        type="file"
                        accept=".xlsx,.xls"
                        @change="onFileChange"
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-900 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        required
                    />
                    <label
                        class="flex items-start gap-3 rounded-md border border-amber-200 bg-amber-50 p-3 dark:border-amber-700/50 dark:bg-amber-900/20"
                    >
                        <input
                            v-model="deleteMissing"
                            type="checkbox"
                            class="mt-0.5 h-4 w-4 rounded border-gray-300 text-amber-600 focus:ring-amber-500"
                        />
                        <span class="text-sm text-amber-900 dark:text-amber-200">Delete records not present in file (for imported sheets).</span>
                    </label>
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-gray-500 dark:text-gray-400"
                            >Required: <code>Domains</code>. Optional (auto-skipped if missing): <code>Objectives</code>, <code>Lessons</code>,
                            <code>Topics</code></span
                        >
                        <button
                            type="submit"
                            :disabled="uploading || !selectedFile"
                            class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                        >
                            {{ uploading ? 'Uploading...' : 'Upload & Begin' }}
                        </button>
                    </div>
                </form>

                <div class="mt-6 border-t border-gray-200 pt-6 dark:border-gray-700">
                    <p class="mb-3 text-sm font-medium text-gray-700 dark:text-gray-300">Or sync directly from Google Sheets</p>
                    <div v-if="syncError" class="mb-3 rounded-md bg-red-50 px-3 py-2 text-sm text-red-700 dark:bg-red-900/20 dark:text-red-300">
                        {{ syncError }}
                    </div>
                    <button
                        type="button"
                        :disabled="syncing || uploading"
                        class="inline-flex items-center gap-2 rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                        @click="syncFromSheets"
                    >
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path
                                d="M19.35 10.04C18.67 6.59 15.64 4 12 4 9.11 4 6.6 5.64 5.35 8.04 2.34 8.36 0 10.91 0 14c0 3.31 2.69 6 6 6h13c2.76 0 5-2.24 5-5 0-2.64-2.05-4.78-4.65-4.96zM17 13l-5 5-5-5h3V9h4v4h3z"
                            />
                        </svg>
                        {{ syncing ? 'Connecting...' : 'Sync from Google Sheets' }}
                    </button>
                </div>
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link } from '@inertiajs/vue3';
import { AlertCircle, CheckCircle, ChevronLeft, Loader2 } from 'lucide-vue-next';
import { computed, onUnmounted, ref } from 'vue';
import { route } from 'ziggy-js';

const props = defineProps<{ course: { id: number; name: string; code: string } }>();
const fileInput = ref<HTMLInputElement | null>(null);
const selectedFile = ref<File | null>(null);
const deleteMissing = ref(false);
const uploading = ref(false);
const status = ref<'idle' | 'queued' | 'processing' | 'done'>('idle');
const importId = ref('');
const errorMessages = ref<string[]>([]);
const progressMessages = ref<string[]>([]);
const importResult = ref({ created: 0, updated: 0, deleted: 0, errors: 0, processed: 0, total: 0 });
let importStream: EventSource | null = null;
let pollInterval: ReturnType<typeof setInterval> | null = null;
const syncError = ref('');
const syncing = ref(false);

const showOverlay = computed(() => uploading.value || status.value === 'queued' || status.value === 'processing' || status.value === 'done');
const progressPercent = computed(() =>
    importResult.value.total > 0 ? Math.min(99, Math.round((importResult.value.processed / importResult.value.total) * 100)) : 5,
);
const progressLabel = computed(() =>
    importResult.value.total > 0 ? `${importResult.value.processed}/${importResult.value.total} rows` : 'Processing',
);
const statusTitle = computed(() =>
    status.value === 'queued'
        ? 'Queued For Processing'
        : status.value === 'processing'
          ? 'Processing Curriculum'
          : status.value === 'done'
            ? errorMessages.value.length
                ? 'Import Finished With Errors'
                : 'Import Complete'
            : 'Importing...',
);
const resultsMessage = computed(
    () =>
        `Created: ${importResult.value.created} · Updated: ${importResult.value.updated} · Deleted: ${importResult.value.deleted} · Errors: ${importResult.value.errors}`,
);
const detailLines = computed(() => {
    const lines: string[] = [];
    lines.push(`Course: ${props.course.slug}`);
    lines.push(`Delete missing: ${deleteMissing.value ? 'Yes' : 'No'}`);
    lines.push(`Progress: ${importResult.value.processed}/${importResult.value.total || 0}`);
    lines.push(`Created: ${importResult.value.created}`);
    lines.push(`Updated: ${importResult.value.updated}`);
    lines.push(`Deleted: ${importResult.value.deleted}`);
    lines.push(`Errors: ${importResult.value.errors}`);
    if (progressMessages.value.length > 0) {
        lines.push('--- Activity ---');
        lines.push(...progressMessages.value.slice(-30));
    }
    if (errorMessages.value.length > 0) {
        lines.push('--- Error Details ---');
        lines.push(...errorMessages.value);
    }
    return lines;
});

const addProgressMessage = (message?: string) => {
    if (!message) return;
    const stamp = new Date().toLocaleTimeString('en-US', { hour12: false });
    progressMessages.value.push(`[${stamp}] ${message}`);
};

const resetOverlay = () => {
    status.value = 'idle';
    uploading.value = false;
    importId.value = '';
    errorMessages.value = [];
    progressMessages.value = [];
    importResult.value = { created: 0, updated: 0, deleted: 0, errors: 0, processed: 0, total: 0 };
    syncError.value = '';
    selectedFile.value = null;
    if (fileInput.value) fileInput.value.value = '';
};

const onFileChange = (event: Event) => {
    const target = event.target as HTMLInputElement;
    selectedFile.value = target.files?.[0] ?? null;
};

const applyImportEvent = (event: any) => {
    const data = event.data || {};
    if (event.status === 'queued' || event.status === 'processing') {
        status.value = event.status;
        addProgressMessage(event.message);
        importResult.value = {
            created: data.created ?? importResult.value.created,
            updated: data.updated ?? importResult.value.updated,
            deleted: data.deleted ?? importResult.value.deleted,
            errors: data.errors ?? importResult.value.errors,
            processed: data.processed ?? importResult.value.processed,
            total: data.total ?? importResult.value.total,
        };
        return;
    }
    if (['completed', 'completed_with_errors', 'failed'].includes(event.status)) {
        status.value = 'done';
        addProgressMessage(event.message || 'Import finished.');
        importResult.value = {
            created: data.created ?? 0,
            updated: data.updated ?? 0,
            deleted: data.deleted ?? 0,
            errors: data.errors ?? 0,
            processed: data.processed ?? 0,
            total: data.total ?? 0,
        };
        errorMessages.value = data.errorMessages || [];
        uploading.value = false;
        if (importStream) {
            importStream.close();
            importStream = null;
        }
        if (pollInterval) {
            clearInterval(pollInterval);
            pollInterval = null;
        }
    }
};

const setupEventListener = () => {
    if (importStream) {
        importStream.close();
        importStream = null;
    }
    const streamUrl = route('admin.catalog.courses.import-curriculum.stream', [props.course.slug, importId.value]);
    importStream = new EventSource(streamUrl, { withCredentials: true });
    importStream.addEventListener('progress', (event: MessageEvent) => {
        const payload = JSON.parse(event.data || '{}');
        if (payload.importId !== importId.value) return;
        applyImportEvent(payload);
    });
    importStream.addEventListener('error', () => {
        if (importStream) {
            importStream.close();
            importStream = null;
        }
        if (!pollInterval) {
            pollInterval = setInterval(async () => {
                if (!importId.value) return;
                const res = await axios.get(route('admin.catalog.courses.import-curriculum.status', [props.course.slug, importId.value]));
                applyImportEvent(res.data);
            }, 2000);
        }
    });
};

const uploadFile = async () => {
    if (!selectedFile.value) return;
    uploading.value = true;
    status.value = 'queued';
    errorMessages.value = [];
    progressMessages.value = [`[${new Date().toLocaleTimeString('en-US', { hour12: false })}] Upload started for ${selectedFile.value.name}`];
    const formData = new FormData();
    formData.append('file', selectedFile.value);
    formData.append('delete_missing', deleteMissing.value ? '1' : '0');
    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
    const response = await axios.post(route('admin.catalog.courses.import-curriculum.store', props.course), formData, {
        headers: { 'X-CSRF-TOKEN': csrfToken },
    });
    importId.value = response.data?.importId || '';
    setupEventListener();
};

const syncFromSheets = async () => {
    const name = window.prompt('Google Sheet name to sync from:', props.course.code);
    if (name === null) return;

    const sheetName = name.trim() || props.course.code;
    syncError.value = '';
    importResult.value = { created: 0, updated: 0, deleted: 0, errors: 0, processed: 0, total: 0 };
    syncing.value = true;
    uploading.value = true;
    status.value = 'queued';
    errorMessages.value = [];
    progressMessages.value = [`[${new Date().toLocaleTimeString('en-US', { hour12: false })}] Connecting to Google Sheets: ${sheetName}`];

    try {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
        const response = await axios.post(
            route('admin.catalog.courses.sync-from-sheets', props.course),
            { sheet_name: sheetName, delete_missing: deleteMissing.value ? '1' : '0' },
            { headers: { 'X-CSRF-TOKEN': csrfToken } },
        );
        importId.value = response.data?.importId || '';
        setupEventListener();
    } catch (err) {
        const msg = (err as any)?.response?.data?.message || 'Failed to connect to Google Sheets.';
        syncError.value = msg;
        status.value = 'idle';
        uploading.value = false;
    } finally {
        syncing.value = false;
    }
};

onUnmounted(() => {
    if (importStream) importStream.close();
    if (pollInterval) clearInterval(pollInterval);
});
</script>
