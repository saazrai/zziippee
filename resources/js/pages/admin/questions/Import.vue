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
                             <Loader2 v-if="status === 'processing'" class="mx-auto mb-6 h-16 w-16 animate-spin text-blue-500" />
                             <CheckCircle v-else-if="status === 'done' && errorMessages.length === 0" class="mx-auto mb-6 h-16 w-16 text-green-500" />
                             <AlertCircle v-else-if="status === 'done'" class="mx-auto mb-6 h-16 w-16 text-yellow-500" />

                             <h3 class="mb-4 text-xl font-semibold text-gray-900 dark:text-white">{{ statusTitle }}</h3>

                             <!-- Progress Messages Area (only during processing) -->
                             <div
                                v-if="status === 'processing' && progressMessages.length > 0"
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
                             <div v-if="status === 'done' && errorMessages.length > 0" class="mb-4 max-h-32 overflow-y-auto rounded-lg bg-red-50 p-3 text-left dark:bg-red-900/20">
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
                             <div v-if="status === 'processing'">
                                 <div class="mb-2 h-3 w-full overflow-hidden rounded-full bg-gray-200 dark:bg-gray-700">
                                     <div
                                        class="relative h-full rounded-full bg-gradient-to-r from-blue-500 to-blue-600 transition-all duration-300"
                                         :style="{ width: `${uploadProgress}%` }"
                                     >
                                         <div class="absolute inset-0 animate-pulse bg-white/20"></div>
                                     </div>
                                 </div>
                                 <p class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ Math.round(uploadProgress) }}%</p>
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
                                <span><code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">type_id</code> - Question type ID</span>
                            </li>
                            <li class="flex items-start">
                                <span class="mr-2 text-blue-500">•</span>
                                <span
                                    ><code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">difficulty_id</code> - Difficulty level
                                    ID</span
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
                                    ><code class="rounded bg-gray-200 px-1 py-0.5 text-xs dark:bg-gray-700">bloom_id</code> - Bloom taxonomy
                                    level</span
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
                        <strong>Question Types:</strong> 1 = Multiple Choice, 2 = Multiple Select, 3 = True/False, 4 = Fill in Blank, 5 = Matching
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
import { Link, usePage } from '@inertiajs/vue3';
import { route } from 'ziggy-js';
import { AlertCircle, CheckCircle, ChevronLeft, Download, FileCheck, FileSpreadsheet, FileText, Loader2, Upload, X } from 'lucide-vue-next';
import { computed, onUnmounted, ref } from 'vue';

const page = usePage();
const { toasts, addToast, removeToast, getToastClass } = useToast();

// Reactive state
const fileInput = ref(null);
const selectedFile = ref(null);
const uploading = ref(false);
const uploadProgress = ref(0);
const status = ref('idle'); // idle | processing | done
const importId = ref('');
const errorMessages = ref([]);
const progressMessages = ref([]);
let importChannel = null;

// Computed values for overlay control
const showOverlay = computed(() => uploading.value || status.value === 'processing' || status.value === 'done');

const statusTitle = computed(() => {
    if (status.value === 'processing') return 'Processing Import';
    if (status.value === 'done') {
        return errorMessages.value.length > 0 ? 'Import Finished With Errors' : 'Import Complete';
    }
    return 'Importing...';
});

const resultsMessage = computed(() => {
    const created = page.props.importResult?.created ?? 0;
    const updated = page.props.importResult?.updated ?? 0;
    const errors = page.props.importResult?.errors ?? 0;
    if (status.value !== 'done') return '';

    const parts = [];
    if (created > 0) parts.push(`Created: ${created}`);
    if (updated > 0) parts.push(`Updated: ${updated}`);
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
        const container = document.querySelector('.max-h-48');
        if (container) {
            container.scrollTop = container.scrollHeight;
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

// Dismiss results and return to upload form
// Dismiss results and return to upload form
const dismissResults = () => {
    status.value = 'idle';
    importId.value = '';
    uploading.value = false;
    errorMessages.value = [];
    progressMessages.value = [];
    page.props.importResult = {};
    selectedFile.value = null;
    if (fileInput.value) {
        fileInput.value.value = '';
    }
    if (pollInterval) {
        clearInterval(pollInterval);
        pollInterval = null;
    }
    if (importChannel) {
        importChannel.unsubscribe();
        importChannel = null;
    }
};

const uploadFile = async () => {
    if (!selectedFile.value) return;

    uploading.value = true;
    uploadProgress.value = 0;
    status.value = 'processing';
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
                    uploadProgress.value = Math.min(Math.round((progressEvent.loaded * 100) / progressEvent.total), 10);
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
        addProgressMessage('Queued for processing...', 'info');

        // Set up WebSocket listener for import progress events
        setupEventListener();
    } catch (error) {
        console.error('Upload error:', error);

        if (error.response?.status === 413) {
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

// Set up WebSocket listener for ImportProgress events with polling fallback
let pollInterval = null;
let idleTimer = null;

const setupEventListener = () => {
    const userId = page.props.auth?.user?.id;
    if (!userId || !window.Echo) return;

    let hasReceivedEvent = false;
    importChannel?.unsubscribe();

    // Clear polling timer when any WebSocket event arrives
    idleTimer = setTimeout(() => {
        if (!hasReceivedEvent) {
            console.log('[Import] No WS events, falling back to polling');
            addProgressMessage('Connected — checking status...', 'info');

            pollInterval = setInterval(async () => {
                try {
                    const res = await axios.get(route('admin.content.questions.import.status', importId.value));
                    if (res.data?.status === 'processing') {
                        status.value = 'processing';
                        uploadProgress.value = res.data.progress ?? 0;
                    } else if (res.data?.status) {
                        clearInterval(pollInterval);
                        hasReceivedEvent = true;
                        status.value = 'done';
                        uploadProgress.value = 100;
                        const d = res.data.data || {};
                        page.props.importResult = { created: d.created ?? 0, updated: d.updated ?? 0, errors: d.errors ?? 0 };
                        errorMessages.value = d.errorMessages || [];

                        const msgParts = [];
                        if (d.created > 0) msgParts.push('Created: ' + d.created);
                        if (d.updated > 0) msgParts.push('Updated: ' + d.updated);
                        if (d.errors > 0) msgParts.push(d.errors + ' errors');
                        addProgressMessage(msgParts.join(' \u00b7 ') || 'Import complete', d.errors ? 'warning' : 'success');

                        if (d.errorMessages?.length > 0) {
                            addToast('Import finished with errors.', 'warning');
                        }
                    }
                } catch { /* ignore */ }
            }, 2000);
        }
    }, 3000);

    importChannel = window.Echo.private(`import.${userId}`).listen('ImportProgress', (event) => {
        // Ignore stale events from a dismissed/cleared session
        if (!importId.value && status.value !== 'processing') return;
        // Only process events for this specific import
        if (event.importId !== importId.value) return;
        hasReceivedEvent = true;
        // Clear polling timer and interval
        clearTimeout(idleTimer);
        clearInterval(pollInterval);

        switch (event.status) {
            case 'processing':
                status.value = 'processing';
                uploadProgress.value = Math.max(uploadProgress.value, event.progress);
                addProgressMessage(event.message, 'info');
                break;

            case 'completed':
            case 'completed_with_errors':
                status.value = 'done';
                uploadProgress.value = 100;
                page.props.importResult = {
                    created: event.data?.created ?? 0,
                    updated: event.data?.updated ?? 0,
                    errors: event.data?.errors ?? 0,
                 };

                if (event.data?.errorMessages) {
                    errorMessages.value = event.data.errorMessages || [];
                 }

                addProgressMessage(event.message, event.data?.errors ? 'warning' : 'success');
                break;

            case 'failed':
                status.value = 'done';
                uploadProgress.value = 0;
                page.props.importResult = { created: 0, updated: 0, errors: -1 };
                errorMessages.value = [event.message || 'Import failed'];
                addToast('Import failed: ' + event.message, 'error');
                break;

            default:
                 break;
          }
      });
};

// Clean up WebSocket listener and polling on component destroy
onUnmounted(() => {
    importChannel?.unsubscribe();
    clearInterval(pollInterval);
    clearTimeout(idleTimer);
    clearInterval(window._importInterval);
});


// Download template
const downloadTemplate = () => {
    const csvContent = `content,type_id,difficulty_id,bloom_id,options,correct_options,justifications,settings,topics,lesson_code,course_code
"What is the primary goal of information security?","1","2","2","A) To eliminate all risks
B) To protect the confidentiality, integrity, and availability of information
C) To prevent all cyber attacks
D) To ensure 100% uptime","B) To protect the confidentiality, integrity, and availability of information","The CIA triad (Confidentiality, Integrity, Availability) is the fundamental model of information security.","{}","CISSP-D1-T1,SECURITY-BASICS","L1.1","CISSP-2024"
"Which of the following are components of the CIA triad? (Select all that apply)","2","2","2","[""Confidentiality"",""Integrity"",""Authentication"",""Availability"",""Authorization""]","[""Confidentiality"",""Integrity"",""Availability""]","The CIA triad consists of Confidentiality, Integrity, and Availability. Authentication and Authorization are security controls but not part of the triad.","{}","CISSP-D1-T1","L1.1","CISSP-2024"
"True or False: Encryption is primarily used to ensure data integrity.","3","2","3","True
False","False","Encryption is primarily used to ensure confidentiality. While some encryption methods can help detect tampering, integrity is typically ensured through hashing and digital signatures.","{}","CISSP-D1-T2,CRYPTO-BASICS","L1.2","CISSP-2024"`;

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
