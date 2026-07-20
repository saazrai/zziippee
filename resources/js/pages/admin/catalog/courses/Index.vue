<template>
    <AdminLayout pageTitle="Courses">
        <div class="container mx-auto px-4 py-8">
            <!-- Import overlay -->
            <div v-if="showOverlay" class="fixed inset-0 z-50 flex items-center justify-center bg-black/40 backdrop-blur-sm">
                <div
                    :class="[
                        'mx-4 w-full max-w-md rounded-xl p-8 shadow-2xl',
                        isDark ? 'border border-gray-700 bg-gray-900' : 'border border-gray-200 bg-white',
                    ]"
                >
                    <div class="mb-4 flex items-center gap-3">
                        <Loader2 v-if="syncStatus !== 'done'" class="h-6 w-6 animate-spin text-indigo-500" />
                        <CheckCircle v-else-if="importResult.errors === 0" class="h-6 w-6 text-green-500" />
                        <AlertCircle v-else class="h-6 w-6 text-yellow-500" />
                        <h2 :class="['text-lg font-semibold', isDark ? 'text-white' : 'text-gray-900']">
                            {{ syncStatus === 'done' ? 'Sync Complete' : 'Syncing Courses…' }}
                        </h2>
                    </div>

                    <!-- Progress bar -->
                    <div :class="['mb-4 h-2 overflow-hidden rounded-full', isDark ? 'bg-gray-700' : 'bg-gray-200']">
                        <div class="h-full bg-indigo-500 transition-all duration-500" :style="{ width: syncProgress + '%' }" />
                    </div>

                    <!-- Stats -->
                    <div v-if="syncStatus === 'done'" class="mb-4 grid grid-cols-2 gap-2 text-sm">
                        <div :class="['rounded-lg p-3 text-center', isDark ? 'bg-gray-800' : 'bg-gray-50']">
                            <div class="text-2xl font-bold text-green-500">{{ importResult.created }}</div>
                            <div :class="isDark ? 'text-gray-400' : 'text-gray-500'">Created</div>
                        </div>
                        <div :class="['rounded-lg p-3 text-center', isDark ? 'bg-gray-800' : 'bg-gray-50']">
                            <div class="text-2xl font-bold text-blue-500">{{ importResult.updated }}</div>
                            <div :class="isDark ? 'text-gray-400' : 'text-gray-500'">Updated</div>
                        </div>
                    </div>

                    <!-- Latest message -->
                    <p v-if="progressMessages.length" :class="['mb-4 truncate text-xs', isDark ? 'text-gray-400' : 'text-gray-500']">
                        {{ progressMessages[progressMessages.length - 1] }}
                    </p>

                    <!-- Errors -->
                    <div v-if="errorMessages.length" class="mb-4">
                        <p class="mb-1 text-xs font-medium text-red-500">Errors ({{ errorMessages.length }}):</p>
                        <ul class="max-h-28 space-y-0.5 overflow-y-auto text-xs text-red-400">
                            <li v-for="(msg, i) in errorMessages" :key="i" class="truncate">{{ msg }}</li>
                        </ul>
                    </div>

                    <!-- Actions -->
                    <div class="flex gap-3">
                        <button
                            v-if="syncStatus === 'done'"
                            @click="reloadCourses"
                            class="flex-1 rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                        >
                            Reload Courses
                        </button>
                        <button
                            v-if="syncStatus === 'done'"
                            @click="resetOverlay"
                            :class="[
                                'flex-1 rounded-md border px-4 py-2 text-sm font-medium',
                                isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-800' : 'border-gray-300 text-gray-700 hover:bg-gray-50',
                            ]"
                        >
                            Dismiss
                        </button>
                        <button
                            v-if="syncStatus !== 'done'"
                            @click="resetOverlay"
                            :class="[
                                'flex-1 rounded-md border px-4 py-2 text-sm font-medium',
                                isDark ? 'border-gray-600 text-gray-300 hover:bg-gray-800' : 'border-gray-300 text-gray-700 hover:bg-gray-50',
                            ]"
                        >
                            Dismiss
                        </button>
                    </div>
                </div>
            </div>

            <!-- Header -->
            <div class="mb-6 flex items-center justify-between">
                <div>
                    <h1 :class="['text-2xl font-bold', isDark ? 'text-white' : 'text-gray-900']">Courses</h1>
                    <p :class="['mt-1 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">Certification course management</p>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        @click="syncFromSheets"
                        :disabled="syncing"
                        :class="[
                            'rounded-md border px-4 py-2 text-sm font-medium transition-colors',
                            syncing
                                ? 'cursor-not-allowed border-gray-300 text-gray-400 opacity-50'
                                : isDark
                                  ? 'border-gray-600 text-gray-300 hover:bg-gray-700'
                                  : 'border-gray-300 text-gray-700 hover:bg-gray-50',
                        ]"
                    >
                        {{ syncing ? 'Syncing…' : 'Sync from Sheets' }}
                    </button>
                    <Link
                        :href="route('admin.catalog.courses.create')"
                        class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-medium text-white hover:bg-indigo-700"
                    >
                        + New Course
                    </Link>
                </div>
            </div>
            <div v-if="syncError" class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                {{ syncError }}
            </div>

            <!-- Filters -->
            <div :class="['mb-6 flex flex-wrap gap-4 rounded-lg p-4', isDark ? 'border border-gray-700 bg-gray-800' : 'bg-white shadow-sm']">
                <input
                    v-model="search"
                    type="text"
                    placeholder="Search by name or code..."
                    :class="[
                        'min-w-48 flex-1 rounded-md border px-3 py-2 text-sm',
                        isDark
                            ? 'border-gray-600 bg-gray-700 text-white placeholder-gray-400'
                            : 'border-gray-300 bg-white text-gray-900 placeholder-gray-400',
                    ]"
                    @input="debouncedSearch"
                />
                <select
                    v-model="filters.vendor_id"
                    :class="[
                        'rounded-md border px-3 py-2 text-sm',
                        isDark ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-300 bg-white text-gray-900',
                    ]"
                    @change="applyFilters"
                >
                    <option value="">All Vendors</option>
                    <option v-for="vendor in vendors" :key="vendor.id" :value="vendor.id">
                        {{ vendor.name }}
                    </option>
                </select>
                <select
                    v-model="filters.status"
                    :class="[
                        'rounded-md border px-3 py-2 text-sm',
                        isDark ? 'border-gray-600 bg-gray-700 text-white' : 'border-gray-300 bg-white text-gray-900',
                    ]"
                    @change="applyFilters"
                >
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
            </div>

            <!-- Table -->
            <div :class="['overflow-hidden rounded-lg', isDark ? 'border border-gray-700 bg-gray-800' : 'bg-white shadow-sm']">
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr :class="[isDark ? 'bg-gray-750 border-b border-gray-700' : 'border-b border-gray-200 bg-gray-50']">
                                <th
                                    :class="[
                                        'px-6 py-3 text-left text-xs font-medium tracking-wider uppercase',
                                        isDark ? 'text-gray-400' : 'text-gray-500',
                                    ]"
                                >
                                    Course
                                </th>
                                <th
                                    :class="[
                                        'px-6 py-3 text-left text-xs font-medium tracking-wider uppercase',
                                        isDark ? 'text-gray-400' : 'text-gray-500',
                                    ]"
                                >
                                    Code
                                </th>
                                <th
                                    :class="[
                                        'px-6 py-3 text-left text-xs font-medium tracking-wider uppercase',
                                        isDark ? 'text-gray-400' : 'text-gray-500',
                                    ]"
                                >
                                    Vendor
                                </th>
                                <th
                                    :class="[
                                        'px-6 py-3 text-left text-xs font-medium tracking-wider uppercase',
                                        isDark ? 'text-gray-400' : 'text-gray-500',
                                    ]"
                                >
                                    Level
                                </th>
                                <th
                                    :class="[
                                        'px-6 py-3 text-left text-xs font-medium tracking-wider uppercase',
                                        isDark ? 'text-gray-400' : 'text-gray-500',
                                    ]"
                                >
                                    Questions
                                </th>
                                <th
                                    :class="[
                                        'px-6 py-3 text-left text-xs font-medium tracking-wider uppercase',
                                        isDark ? 'text-gray-400' : 'text-gray-500',
                                    ]"
                                >
                                    Status
                                </th>
                                <th
                                    :class="[
                                        'px-6 py-3 text-right text-xs font-medium tracking-wider uppercase',
                                        isDark ? 'text-gray-400' : 'text-gray-500',
                                    ]"
                                >
                                    Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody :class="['divide-y', isDark ? 'divide-gray-700' : 'divide-gray-200']">
                            <tr v-if="courses.data.length === 0">
                                <td colspan="7" :class="['px-6 py-12 text-center text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                                    No courses found.
                                </td>
                            </tr>
                            <tr v-for="course in courses.data" :key="course.id" :class="[isDark ? 'hover:bg-gray-750' : 'hover:bg-gray-50']">
                                <td class="px-6 py-4">
                                    <div>
                                        <Link
                                            :href="route('admin.catalog.courses.show', course)"
                                            :class="[isDark ? 'text-white' : 'text-gray-900']"
                                            class="font-medium"
                                        >
                                            {{ course.name }}
                                        </Link>
                                        <p
                                            v-if="course.description"
                                            :class="['max-w-xs truncate text-xs', isDark ? 'text-gray-400' : 'text-gray-500']"
                                        >
                                            {{ course.description }}
                                        </p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <code
                                        :class="[
                                            'rounded px-2 py-0.5 font-mono text-xs',
                                            isDark ? 'bg-gray-700 text-gray-200' : 'bg-gray-100 text-gray-700',
                                        ]"
                                    >
                                        {{ course.code }}
                                    </code>
                                </td>
                                <td class="px-6 py-4">
                                    <Link
                                        :href="route('admin.catalog.vendors.show', course.vendor?.id)"
                                        :class="[isDark ? 'text-blue-400 hover:text-blue-300' : 'text-blue-600 hover:text-blue-800']"
                                        class="text-sm"
                                    >
                                        {{ course.vendor?.name || 'N/A' }}
                                    </Link>
                                </td>
                                <td class="px-6 py-4">
                                    <span
                                        :class="[
                                            'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-medium uppercase',
                                            'bg-indigo-100 text-indigo-800 dark:bg-indigo-900/20 dark:text-indigo-400',
                                        ]"
                                    >
                                        {{ course.level }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span :class="['text-sm', isDark ? 'text-gray-300' : 'text-gray-700']">
                                        {{ course.total_questions || 0 }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <label class="relative inline-flex cursor-pointer items-center">
                                        <input
                                            type="checkbox"
                                            :checked="course.is_active"
                                            @change="toggleCourseStatus(course)"
                                            class="peer sr-only"
                                        />
                                        <div
                                            class="peer h-5 w-10 rounded-full bg-gray-200 peer-checked:bg-green-600 peer-focus:ring-2 peer-focus:ring-green-300 peer-focus:outline-none after:absolute after:top-[2px] after:left-[2px] after:h-4 after:w-4 after:rounded-full after:border after:border-gray-300 after:bg-white after:transition-all after:content-[''] peer-checked:after:translate-x-full peer-checked:after:border-white dark:bg-gray-700 dark:peer-checked:bg-green-500 dark:peer-focus:ring-green-800"
                                        ></div>
                                    </label>
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <Link
                                            :href="route('admin.catalog.courses.show', course)"
                                            :class="[
                                                isDark
                                                    ? 'bg-gray-700 text-gray-200 hover:bg-gray-600'
                                                    : 'bg-gray-100 text-gray-700 hover:bg-gray-200',
                                            ]"
                                            class="rounded px-3 py-1.5 text-xs font-medium"
                                        >
                                            View
                                        </Link>
                                        <Link
                                            :href="route('admin.catalog.courses.edit', course)"
                                            :class="[
                                                isDark
                                                    ? 'bg-indigo-900/30 text-indigo-400 hover:bg-indigo-900/50'
                                                    : 'bg-indigo-50 text-indigo-700 hover:bg-indigo-100',
                                            ]"
                                            class="rounded px-3 py-1.5 text-xs font-medium"
                                        >
                                            Edit
                                        </Link>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Pagination -->
            <div v-if="courses.last_page > 1" class="mt-4 flex justify-center gap-2">
                <Link
                    v-for="link in courses.links"
                    :key="link.label"
                    :href="link.url || '#'"
                    :class="[
                        'rounded px-3 py-1.5 text-sm',
                        link.active
                            ? 'bg-indigo-600 text-white'
                            : link.url
                              ? isDark
                                  ? 'bg-gray-700 text-gray-200 hover:bg-gray-600'
                                  : 'border border-gray-300 bg-white text-gray-700 hover:bg-gray-50'
                              : isDark
                                ? 'cursor-not-allowed bg-gray-800 text-gray-600'
                                : 'cursor-not-allowed bg-gray-50 text-gray-400',
                    ]"
                    v-html="link.label"
                    :preserve-scroll="true"
                />
            </div>
        </div>
    </AdminLayout>
</template>

<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Link, router } from '@inertiajs/vue3';
import axios from 'axios';
import { debounce } from 'lodash';
import { AlertCircle, CheckCircle, Loader2 } from 'lucide-vue-next';
import { computed, onUnmounted, ref } from 'vue';
import { route } from 'ziggy-js';

interface Vendor {
    id: number;
    name: string;
    code: string;
}

interface Course {
    id: number;
    name: string;
    code: string;
    description?: string;
    level: string;
    total_questions: number;
    is_active: boolean;
    vendor?: Vendor;
}

interface CoursesResponse {
    data: Course[];
    current_page: number;
    last_page: number;
    from: number;
    to: number;
    total: number;
    links: { [key: string]: { url: string | null } };
}

interface VendorsResponse {
    data: Vendor[];
}

const props = defineProps<{
    courses: CoursesResponse;
    vendors: VendorsResponse;
    filters: {
        search?: string;
        vendor_id?: string;
        status?: string;
    };
}>();

const { isAdminDark } = useTheme();
const isDark = computed(() => isAdminDark.value);
const search = ref(props.filters.search || '');

const applyFilters = () => {
    router.get(
        route('admin.catalog.courses.index'),
        {
            search: search.value || undefined,
            vendor_id: props.filters.vendor_id || undefined,
            status: props.filters.status || undefined,
        },
        { preserveState: true, replace: true },
    );
};

const toggleCourseStatus = (course: Course) => {
    router.visit(route('admin.catalog.courses.toggle', course), {
        method: 'post',
        preserveState: true,
        preserveScroll: true,
        onSuccess: () => {
            // Status updated successfully
        },
        onError: (errors) => {
            alert(errors.message || 'Failed to toggle course status');
        },
    });
};

const debouncedSearch = debounce(applyFilters, 300);

// --- Sheets sync ---
const syncing = ref(false);
const syncStatus = ref<'idle' | 'queued' | 'processing' | 'done'>('idle');
const syncProgress = ref(0);
const syncError = ref('');
const importId = ref('');
const importResult = ref({ created: 0, updated: 0, processed: 0, total: 0, errors: 0 });
const errorMessages = ref<string[]>([]);
const progressMessages = ref<string[]>([]);
let importStream: EventSource | null = null;
let pollInterval: ReturnType<typeof setInterval> | null = null;

const showOverlay = computed(
    () => syncing.value || syncStatus.value === 'queued' || syncStatus.value === 'processing' || syncStatus.value === 'done',
);

function resetOverlay() {
    syncing.value = false;
    syncStatus.value = 'idle';
    syncProgress.value = 0;
    importId.value = '';
    importResult.value = { created: 0, updated: 0, processed: 0, total: 0, errors: 0 };
    errorMessages.value = [];
    progressMessages.value = [];
    importStream?.close();
    importStream = null;
    if (pollInterval) {
        clearInterval(pollInterval);
        pollInterval = null;
    }
}

function applyImportPayload(data: any) {
    if (!data) return;
    syncProgress.value = data.progress ?? syncProgress.value;
    syncStatus.value = ['completed', 'failed'].includes(data.status) ? 'done' : (data.status ?? syncStatus.value);
    if (data.message) progressMessages.value.push(data.message);
    if (data.data) {
        importResult.value = {
            created: data.data.created ?? 0,
            updated: data.data.updated ?? 0,
            processed: data.data.processed ?? 0,
            total: data.data.total ?? 0,
            errors: data.data.errors ?? 0,
        };
        errorMessages.value = data.data.errorMessages ?? [];
    }
}

function setupEventSource(id: string) {
    importStream = new EventSource(route('admin.catalog.courses.sync-catalog-stream', { importId: id }));
    importStream.addEventListener('progress', (e: MessageEvent) => {
        const payload = JSON.parse(e.data);
        applyImportPayload(payload);
        if (payload.status === 'completed' || payload.status === 'failed') {
            importStream?.close();
            importStream = null;
            syncing.value = false;
        }
    });
    importStream.onerror = () => {
        importStream?.close();
        importStream = null;
        pollInterval = setInterval(async () => {
            try {
                const res = await axios.get(route('admin.catalog.courses.sync-catalog-status', { importId: id }));
                applyImportPayload(res.data);
                if (res.data.status === 'completed' || res.data.status === 'failed') {
                    clearInterval(pollInterval!);
                    pollInterval = null;
                    syncing.value = false;
                }
            } catch {
                /* keep polling */
            }
        }, 2000);
    };
}

async function syncFromSheets() {
    const name = window.prompt('Google Sheets spreadsheet name (leave blank for "Courses"):', 'Courses');
    if (name === null) return;

    resetOverlay();
    syncing.value = true;
    syncStatus.value = 'queued';
    syncError.value = '';

    try {
        const res = await axios.post(route('admin.catalog.courses.sync-catalog'), {
            sheet_name: name || 'Courses',
        });
        importId.value = res.data.importId;
        setupEventSource(res.data.importId);
    } catch (err: any) {
        syncing.value = false;
        syncStatus.value = 'idle';
        syncError.value = 'Courses sync: ' + (err.response?.data?.message ?? err.message ?? 'Unknown error');
    }
}

function reloadCourses() {
    resetOverlay();
    router.reload();
}

onUnmounted(() => {
    importStream?.close();
    if (pollInterval) clearInterval(pollInterval);
});
</script>
