<script setup lang="ts">
import { useTheme } from '@/composables/useTheme';
import AdminLayout from '@/layouts/AdminLayout.vue';
import { Head, router } from '@inertiajs/vue3';
import axios from 'axios';
import {
    AlertCircle,
    CheckCheck,
    CheckCircle,
    CheckCircle2,
    Clock,
    Database,
    FileSpreadsheet,
    Layers,
    Loader2,
    MinusCircle,
    RefreshCw,
    Upload,
    XCircle,
} from 'lucide-vue-next';
import { computed, onUnmounted, ref, watch } from 'vue';
import { route } from 'ziggy-js';

const { isAdminDark } = useTheme();
const isDark = computed(() => isAdminDark.value);

interface Course {
    id: number;
    name: string;
    code: string;
}

const props = defineProps<{ courses?: Course[] }>();

type EntityStatus = 'idle' | 'pending' | 'running' | 'done' | 'error' | 'skipped';

interface EntityState {
    key: string;
    label: string;
    description: string;
    spreadsheetName: string;
    sheetName: string;
    courseId: number | null;
    status: EntityStatus;
    progress: number;
    message: string;
    stats: Record<string, number>;
    errors: string[];
    importId: string;
}

const entities = ref<EntityState[]>([
    {
        key: 'vendors',
        label: 'Vendors',
        description: 'Certification bodies & training providers',
        spreadsheetName: 'Vendors',
        sheetName: '',
        courseId: null,
        status: 'idle',
        progress: 0,
        message: '',
        stats: {},
        errors: [],
        importId: '',
    },
    {
        key: 'courses',
        label: 'Courses & Exam Settings',
        description: 'Certification exam courses, settings & types',
        spreadsheetName: 'Courses',
        sheetName: '',
        courseId: null,
        status: 'idle',
        progress: 0,
        message: '',
        stats: {},
        errors: [],
        importId: '',
    },
    {
        key: 'products',
        label: 'Products & Prices',
        description: 'Products + pricing plans & types',
        spreadsheetName: 'Products',
        sheetName: '',
        courseId: null,
        status: 'idle',
        progress: 0,
        message: '',
        stats: {},
        errors: [],
        importId: '',
    },
    {
        key: 'product_types',
        label: 'Product Types',
        description: 'Master dictionary of product types',
        spreadsheetName: 'Product Types',
        sheetName: '',
        courseId: null,
        status: 'idle',
        progress: 0,
        message: '',
        stats: {},
        errors: [],
        importId: '',
    },
]);

const SYNC_CONFIG: Record<string, { post: string; stream: string; status: string }> = {
    vendors: {
        post: 'admin.catalog.vendors.sync-from-sheets',
        stream: 'admin.catalog.vendors.import-stream',
        status: 'admin.catalog.vendors.import-status',
    },
    courses: {
        post: 'admin.catalog.courses.sync-catalog',
        stream: 'admin.catalog.courses.sync-catalog-stream',
        status: 'admin.catalog.courses.sync-catalog-status',
    },
    product_types: {
        post: 'admin.master.product-types.sync-from-sheets',
        stream: 'admin.master.product-types.import-stream',
        status: 'admin.master.product-types.import-status',
    },
    products: {
        post: 'admin.products.sync-catalog',
        stream: 'admin.products.sync-catalog-stream',
        status: 'admin.products.sync-catalog-status',
    },
};

const isAnyRunning = computed(
    () =>
        entities.value.some((e) => e.status === 'running' || e.status === 'pending') ||
        (showSyncModal.value && (syncStatus.value === 'queued' || syncStatus.value === 'processing')),
);
const activeSyncEntity = computed(() => entities.value.find((e) => e.status !== 'idle'));

// SSE & Modal Sync State
const showSyncModal = ref<boolean>(false);
const syncMode = ref<'single' | 'all'>('single');
const currentAllStep = ref<number>(1);
const syncType = ref<string>('vendors');
const syncStatus = ref<'queued' | 'processing' | 'done' | 'failed' | 'timed_out'>('queued');
const syncProgress = ref<number>(0);
const syncMessage = ref<string>('');
const syncLogs = ref<string[]>([]);
const syncErrors = ref<string[]>([]);
const syncSummary = ref<Record<string, any> | null>(null);
const syncModalTitle = ref<string>('');
const syncSubtitle = ref<string>('');
let lastSyncKey = '';
let lastSyncLabel = '';

// Smooth Progress & ETA State
const syncStartTime = ref<number>(0);
const elapsedSeconds = ref<number>(0);
const etaSeconds = ref<number | null>(null);
let progressTimer: ReturnType<typeof setInterval> | null = null;

function formatDuration(sec: number): string {
    if (sec === Infinity || isNaN(sec) || sec < 0) return '0:00';
    const mins = Math.floor(sec / 60);
    const secs = Math.floor(sec % 60);
    return `${mins}:${secs.toString().padStart(2, '0')}`;
}

function getStepBoundaries(step: number): { min: number; max: number } {
    switch (step) {
        case 1:
            return { min: 2, max: 12 }; // vendors
        case 2:
            return { min: 12, max: 40 }; // courses & exam settings
        case 3:
            return { min: 40, max: 58 }; // product_types
        case 4:
            return { min: 58, max: 98 }; // products & prices
        default:
            return { min: 0, max: 98 };
    }
}

function startProgressTimer() {
    stopProgressTimer();
    syncStartTime.value = Date.now();
    elapsedSeconds.value = 0;
    etaSeconds.value = null;
    progressTimer = setInterval(() => {
        if (syncStatus.value !== 'processing' && syncStatus.value !== 'queued') {
            return;
        }
        const now = Date.now();
        elapsedSeconds.value = Math.floor((now - syncStartTime.value) / 1000);

        // Asymptotic smooth progress simulation to prevent freezing while waiting for chunks
        if (syncStatus.value === 'processing' && syncProgress.value < 98) {
            const upperBound = syncMode.value === 'all' ? getStepBoundaries(currentAllStep.value).max : 98;

            if (syncProgress.value < upperBound - 0.5) {
                const inc = Math.max(0.15, (upperBound - syncProgress.value) * 0.015);
                syncProgress.value = Math.min(upperBound - 0.5, syncProgress.value + inc);
            }
        }

        // Compute estimated remaining time (ETA)
        if (syncProgress.value >= 3 && syncProgress.value < 100 && elapsedSeconds.value >= 2) {
            const totalEst = elapsedSeconds.value / (syncProgress.value / 100);
            const remaining = Math.max(0, Math.round(totalEst - elapsedSeconds.value));
            etaSeconds.value = etaSeconds.value === null ? remaining : Math.round(etaSeconds.value * 0.7 + remaining * 0.3);
        } else if (syncProgress.value >= 100) {
            etaSeconds.value = 0;
        }
    }, 400);
}

function stopProgressTimer() {
    if (progressTimer) {
        clearInterval(progressTimer);
        progressTimer = null;
    }
}

watch(syncStatus, (newVal) => {
    if (newVal === 'done' || newVal === 'failed' || newVal === 'timed_out') {
        stopProgressTimer();
    }
});

const isAllSkipped = computed(() => {
    if (syncStatus.value !== 'done' || !syncSummary.value) return false;
    const created = getSummaryStat(syncSummary.value, 'created');
    const updated = getSummaryStat(syncSummary.value, 'updated');
    const errors = getSummaryStat(syncSummary.value, 'errors');
    return created === 0 && updated === 0 && errors === 0;
});

function getSummaryStat(summary: Record<string, any> | null, type: 'created' | 'updated' | 'errors' | 'skipped'): number {
    if (!summary) return 0;
    if (type === 'created') {
        return (summary.created || 0) + (summary.price_created || 0) + (summary.type_synced || 0);
    }
    if (type === 'updated') {
        return (summary.updated || 0) + (summary.price_updated || 0);
    }
    if (type === 'errors') {
        return summary.errors || 0;
    }
    if (type === 'skipped') {
        return summary.skipped || 0;
    }
    return 0;
}

function getTotalProcessed(summary: Record<string, any> | null): number {
    if (!summary) return 0;
    return (
        summary.processed ||
        summary.total ||
        0 ||
        getSummaryStat(summary, 'created') +
            getSummaryStat(summary, 'updated') +
            getSummaryStat(summary, 'errors') +
            getSummaryStat(summary, 'skipped')
    );
}

const allStreams: EventSource[] = [];
const allPolls: ReturnType<typeof setInterval>[] = [];

// Comparison state
const comparisonData = ref<any>(null);
const loadingComparison = ref(false);
const comparisonError = ref('');
const activeTab = ref('vendors');
const activeView = ref<'db' | 'sheet'>('db');
const vendorsSheetName = ref('Vendors');
const coursesSheetName = ref('Courses');
const productsSheetName = ref('Products');
const productTypesSheetName = ref('Product Types');

watch(
    () => entities.value.find((e) => e.key === 'courses')?.status,
    (status) => {
        if (status === 'done') {
            router.reload({ only: ['courses'] });
            runComparison();
        }
    },
);

watch(
    () => entities.value.some((e) => e.status === 'done'),
    () => {
        runComparison();
    },
);

function resetSection(sectionEntities: EntityState[]) {
    sectionEntities.forEach((e) => {
        e.status = 'idle';
        e.progress = 0;
        e.message = '';
        e.stats = {};
        e.errors = [];
        e.importId = '';
    });
}

function applySnapshot(entity: EntityState, data: Record<string, unknown>) {
    entity.progress = (data.progress as number) ?? 0;
    const msg = (data.message as string) ?? '';
    if (msg && msg !== entity.message) {
        entity.message = msg;
        const timestamp = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        syncLogs.value.unshift(`[${timestamp}] [${entity.label}] ${msg}`);
        if (syncMode.value === 'single') {
            syncMessage.value = msg;
        } else {
            syncMessage.value = `[${entity.label}] ${msg}`;
        }
    } else {
        entity.message = msg;
    }
    const d = (data.data as Record<string, unknown>) ?? {};
    entity.stats = Object.fromEntries(Object.entries(d).filter(([, v]) => typeof v === 'number') as [string, number][]);
    const errs = (d.errorMessages as string[]) ?? (data.errorMessages as string[]) ?? [];
    if (errs.length > 0) {
        entity.errors = errs;
        for (const err of errs) {
            if (!syncErrors.value.includes(err)) {
                syncErrors.value.push(err);
            }
        }
    }

    if (syncMode.value === 'single') {
        if (data.progress !== undefined) syncProgress.value = Math.max(syncProgress.value, Number(data.progress));
        if (Object.keys(entity.stats).length > 0) {
            syncSummary.value = { ...entity.stats };
        }
    } else {
        if (data.progress !== undefined) {
            const p = Number(data.progress);
            const bounds = getStepBoundaries(currentAllStep.value);
            const target = bounds.min + (bounds.max - bounds.min) * (p / 100);
            syncProgress.value = Math.max(syncProgress.value, target);
        }
    }

    if (data.status === 'completed' || data.status === 'completed_with_errors') {
        entity.status = 'done';
        if (syncMode.value === 'single') {
            syncStatus.value = 'done';
            if (Object.keys(entity.stats).length > 0) {
                syncSummary.value = { ...entity.stats };
            }
        }
    } else if (data.status === 'failed') {
        entity.status = 'error';
        if (syncMode.value === 'single') {
            syncStatus.value = 'failed';
        }
    } else {
        if (syncStatus.value === 'queued') {
            syncStatus.value = 'processing';
        }
    }
}

function syncOneEntity(entity: EntityState): Promise<boolean> {
    return new Promise((resolve) => {
        const cfg = SYNC_CONFIG[entity.key];
        const params: Record<string, string | number> = {
            sheet_name: entity.spreadsheetName,
        };

        if (entity.courseId) params.course_id = entity.courseId;

        axios
            .post(route(cfg.post), params)
            .then((res) => {
                entity.importId = res.data.importId;

                const stream = new EventSource(route(cfg.stream, { importId: entity.importId }));
                allStreams.push(stream);

                stream.addEventListener('progress', (e: MessageEvent) => {
                    try {
                        const data = JSON.parse(e.data);
                        applySnapshot(entity, data);
                        if (['completed', 'completed_with_errors', 'failed'].includes(data.status)) {
                            stream.close();
                            resolve(['completed', 'completed_with_errors'].includes(data.status));
                        }
                    } catch {
                        /* ignore */
                    }
                });

                stream.onerror = () => {
                    stream.close();
                    const poll = setInterval(async () => {
                        try {
                            const r = await axios.get(route(cfg.status, { importId: entity.importId }));
                            applySnapshot(entity, r.data);
                            if (['completed', 'completed_with_errors', 'failed'].includes(r.data.status)) {
                                clearInterval(poll);
                                resolve(['completed', 'completed_with_errors'].includes(r.data.status));
                            }
                        } catch {
                            /* ignore */
                        }
                    }, 2000);
                    allPolls.push(poll);
                };
            })
            .catch((err) => {
                entity.status = 'error';
                entity.message = axios.isAxiosError(err) ? (err.response?.data?.message ?? 'Failed to start sync.') : 'Failed to start sync.';
                const timestamp = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
                syncLogs.value.unshift(`[${timestamp}] [${entity.label}] Error — ${entity.message}`);
                syncMessage.value = entity.message;
                resolve(false);
            });
    });
}

async function triggerSingleSync(key: string, customLabel?: string) {
    const entity = entities.value.find((e) => e.key === key);
    if (!entity || isAnyRunning.value) return;

    lastSyncKey = key;
    lastSyncLabel = customLabel || entity.label;

    resetSection(entities.value);
    syncMode.value = 'single';
    syncType.value = key;
    syncStatus.value = 'queued';
    syncProgress.value = 2;
    startProgressTimer();
    syncModalTitle.value = `Syncing ${lastSyncLabel}`;
    syncSubtitle.value = `${entity.description} · Google Sheet: ${entity.spreadsheetName || key}`;
    syncMessage.value = `Connecting to Google Drive to sync ${lastSyncLabel}...`;
    const timestamp = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    syncLogs.value = [`[${timestamp}] Initiating sync for ${lastSyncLabel} (Sheet: ${entity.spreadsheetName || key})...`];
    syncErrors.value = [];
    syncSummary.value = null;
    showSyncModal.value = true;

    entity.status = 'running';
    entity.progress = 0;
    entity.message = `Connecting to Google Drive to sync ${entity.label}...`;
    if (key === 'vendors') entity.spreadsheetName = vendorsSheetName.value;
    if (key === 'courses') entity.spreadsheetName = coursesSheetName.value;
    if (key === 'products') entity.spreadsheetName = productsSheetName.value;
    if (key === 'product_types') entity.spreadsheetName = productTypesSheetName.value;

    await syncOneEntity(entity);
    if (entity.status === 'done' || entity.status === 'error') {
        if (Object.keys(entity.stats).length > 0) {
            syncSummary.value = { ...entity.stats };
        }
        syncStatus.value = entity.status === 'done' ? 'done' : 'failed';
    }
    stopProgressTimer();
    runComparison();
}

async function triggerAllSync() {
    if (isAnyRunning.value) return;

    lastSyncKey = 'all';
    lastSyncLabel = 'All Master Data';

    resetSection(entities.value);
    syncMode.value = 'all';
    syncType.value = 'all';
    syncStatus.value = 'queued';
    syncProgress.value = 2;
    startProgressTimer();
    syncModalTitle.value = 'Syncing All Master Data';
    syncSubtitle.value = 'Sequential synchronization of Vendors, Courses & Exam Settings, Product Types, and Products & Prices.';
    syncMessage.value = 'Queuing sequential synchronization for all master data sheets...';
    const timestamp = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    syncLogs.value = [`[${timestamp}] Initiating sequential master data sync (Vendors → Courses → Product Types → Products)...`];
    syncErrors.value = [];
    syncSummary.value = {
        created: 0,
        updated: 0,
        price_created: 0,
        price_updated: 0,
        type_synced: 0,
        deleted: 0,
        skipped: 0,
        errors: 0,
        processed: 0,
    };
    showSyncModal.value = true;

    const sequence = ['vendors', 'courses', 'product_types', 'products'];
    let stepNum = 1;
    for (const key of sequence) {
        currentAllStep.value = stepNum;
        const entity = entities.value.find((e) => e.key === key);
        if (!entity) continue;

        if (key === 'vendors') entity.spreadsheetName = vendorsSheetName.value;
        if (key === 'courses') entity.spreadsheetName = coursesSheetName.value;
        if (key === 'product_types') entity.spreadsheetName = productTypesSheetName.value;
        if (key === 'products') entity.spreadsheetName = productsSheetName.value;

        const stepTime = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
        syncLogs.value.unshift(`[${stepTime}] --- Synchronizing ${entity.label} (${stepNum} of ${sequence.length}) ---`);
        syncMessage.value = `Synchronizing ${entity.label}...`;
        entity.status = 'running';
        entity.progress = 0;

        await syncOneEntity(entity);

        if (entity.stats && Object.keys(entity.stats).length > 0) {
            if (!syncSummary.value) syncSummary.value = {};
            for (const [k, val] of Object.entries(entity.stats)) {
                const num = typeof val === 'number' ? val : 0;
                syncSummary.value[k] = (syncSummary.value[k] || 0) + num;
            }
        }
        stepNum++;
    }

    syncProgress.value = 100;
    stopProgressTimer();
    const endTime = new Date().toLocaleTimeString([], { hour: '2-digit', minute: '2-digit', second: '2-digit' });
    syncLogs.value.unshift(`[${endTime}] ✓ Completed sequential master data synchronization.`);
    syncMessage.value = 'All master data synchronized successfully.';
    syncStatus.value =
        syncErrors.value.length > 0 &&
        syncSummary.value &&
        getSummaryStat(syncSummary.value, 'created') + getSummaryStat(syncSummary.value, 'updated') === 0
            ? 'failed'
            : 'done';

    runComparison();
}

const retryLastSync = () => {
    if (lastSyncKey === 'all') {
        triggerAllSync();
    } else if (lastSyncKey) {
        triggerSingleSync(lastSyncKey, lastSyncLabel);
    }
};

const closeSyncModal = () => {
    stopProgressTimer();
    showSyncModal.value = false;
    if (syncStatus.value === 'done') {
        runComparison();
    }
};

async function triggerEntitySync(key: string) {
    return triggerSingleSync(key);
}

async function runComparison() {
    loadingComparison.value = true;
    comparisonError.value = '';
    try {
        const res = await axios.post(route('admin.sync.masters.compare'), {
            vendors_sheet: vendorsSheetName.value,
            courses_sheet: coursesSheetName.value,
            products_sheet: productsSheetName.value,
            product_types_sheet: productTypesSheetName.value,
        });
        comparisonData.value = res.data;

        // The endpoint returns 200 even when a sheet failed to load (bad credentials,
        // spreadsheet not found, etc.) — the failure is embedded per-sheet instead of
        // surfacing as an HTTP error. Surface it here so it isn't silently swallowed.
        const sheetErrors = Object.values(res.data?.sheets ?? {})
            .filter((sheet: any) => sheet?.error)
            .map((sheet: any) => `${sheet.sheet_name}: ${sheet.error}`);
        if (sheetErrors.length > 0) {
            comparisonError.value = sheetErrors.join(' | ');
        }
    } catch (err: any) {
        comparisonError.value =
            axios.isAxiosError(err) && err.response?.data?.message ? err.response.data.message : 'Failed to inspect Google Sheets and compare data.';
    } finally {
        loadingComparison.value = false;
    }
}

function needsSync(dbCount: number, sheetCount: number): boolean {
    return sheetCount > 0 && dbCount !== sheetCount;
}

function getStatusText(dbCount: number, sheetCount: number): string {
    if (sheetCount === 0 && dbCount === 0) return 'No Data';
    if (sheetCount === 0) return 'Not in Sheet';
    if (dbCount === sheetCount) return 'In Sync';
    if (sheetCount > dbCount) return `+${sheetCount - dbCount} in Sheet`;
    return `${dbCount - sheetCount} extra in DB`;
}

function getStatusBadgeClass(dbCount: number, sheetCount: number): string {
    if (sheetCount === 0 && dbCount === 0)
        return 'bg-gray-100 text-gray-600 dark:bg-gray-700 dark:text-gray-400 px-2.5 py-0.5 rounded-full text-xs font-medium';
    if (sheetCount === 0)
        return 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900/30 dark:text-yellow-400 px-2.5 py-0.5 rounded-full text-xs font-medium';
    if (dbCount === sheetCount)
        return 'bg-green-100 text-green-800 dark:bg-green-900/30 dark:text-green-400 px-2.5 py-0.5 rounded-full text-xs font-medium';
    if (sheetCount > dbCount)
        return 'bg-blue-100 text-blue-800 dark:bg-blue-900/30 dark:text-blue-400 px-2.5 py-0.5 rounded-full text-xs font-medium';
    return 'bg-orange-100 text-orange-800 dark:bg-orange-900/30 dark:text-orange-400 px-2.5 py-0.5 rounded-full text-xs font-medium';
}

function getSheetRowCount(tabKey: string): number {
    if (!comparisonData.value?.sheets) return 0;
    const s = comparisonData.value.sheets;
    if (tabKey === 'Vendors') return s.vendors?.tabs?.Vendors?.row_count ?? 0;
    if (tabKey === 'Courses') return s.courses?.tabs?.Courses?.row_count ?? 0;
    if (tabKey === 'Exam Settings') return s.courses?.tabs?.['Exam Settings']?.row_count ?? 0;
    if (tabKey === 'Products') return s.products?.tabs?.Products?.row_count ?? 0;
    if (tabKey === 'Prices') return s.products?.tabs?.Prices?.row_count ?? 0;
    if (tabKey === 'Product Types') return s.product_types?.tabs?.['Product Types']?.row_count || s.product_types?.tabs?.['Types']?.row_count || 0;
    if (tabKey === 'Product Type Links') return s.products?.tabs?.Types?.row_count ?? 0;
    return 0;
}

// When a whole sheet fails to load (bad credentials, spreadsheet not found), its `tabs`
// come back empty and the failure reason is on the sheet itself, not any individual tab.
// Fall back to that so the preview pane shows why, instead of a bare "no rows" message.
function sheetPreviewFallback(sheet: any) {
    return { header: [], rows: [], row_count: 0, error: sheet?.error ?? null };
}

const activeSheetPreview = computed(() => {
    if (!comparisonData.value?.sheets) return { header: [], rows: [], row_count: 0, error: null };
    const s = comparisonData.value.sheets;
    if (activeTab.value === 'vendors') return s.vendors?.tabs?.Vendors ?? sheetPreviewFallback(s.vendors);
    if (activeTab.value === 'courses') return s.courses?.tabs?.Courses ?? sheetPreviewFallback(s.courses);
    if (activeTab.value === 'exam_settings') return s.courses?.tabs?.['Exam Settings'] ?? sheetPreviewFallback(s.courses);
    if (activeTab.value === 'products') return s.products?.tabs?.Products ?? sheetPreviewFallback(s.products);
    if (activeTab.value === 'prices') return s.products?.tabs?.Prices ?? sheetPreviewFallback(s.products);
    if (activeTab.value === 'product_types')
        return (
            (s.product_types?.tabs?.['Product Types']?.row_count ? s.product_types.tabs['Product Types'] : null) ??
            s.product_types?.tabs?.['Types'] ??
            s.product_types?.tabs?.['Product Types'] ??
            sheetPreviewFallback(s.product_types)
        );
    if (activeTab.value === 'product_type_links') return s.products?.tabs?.Types ?? sheetPreviewFallback(s.products);
    return { header: [], rows: [], row_count: 0, error: null };
});

const activeDbItems = computed(() => {
    if (!comparisonData.value?.db) return [];
    const db = comparisonData.value.db;
    if (activeTab.value === 'vendors') return db.vendors?.items ?? [];
    if (activeTab.value === 'courses') return db.courses?.items ?? [];
    if (activeTab.value === 'exam_settings') return db.exam_settings?.items ?? [];
    if (activeTab.value === 'products') return db.products?.items ?? [];
    if (activeTab.value === 'prices') return db.prices?.items ?? [];
    if (activeTab.value === 'product_types') return db.product_types?.items ?? [];
    if (activeTab.value === 'product_type_links') return db.product_type_links?.items ?? [];
    return [];
});

onUnmounted(() => {
    stopProgressTimer();
    allStreams.forEach((s) => s.close());
    allPolls.forEach((p) => clearInterval(p));
});

function statusIcon(status: EntityStatus) {
    return {
        idle: null,
        pending: Clock,
        running: Loader2,
        done: CheckCircle,
        error: XCircle,
        skipped: MinusCircle,
    }[status];
}

function statusColor(status: EntityStatus): string {
    return {
        idle: isDark.value ? 'text-gray-500' : 'text-gray-400',
        pending: 'text-blue-400',
        running: 'text-blue-500',
        done: 'text-green-500',
        error: 'text-red-500',
        skipped: isDark.value ? 'text-gray-600' : 'text-gray-400',
    }[status];
}

function statusLabel(entity: EntityState): string {
    return {
        idle: 'Not started',
        pending: 'Waiting…',
        running: `${entity.progress}%`,
        done: 'Complete',
        error: 'Failed',
        skipped: 'Skipped',
    }[entity.status];
}

function statLabel(key: string): string {
    const map: Record<string, string> = {
        created: 'Created',
        updated: 'Updated',
        price_created: 'Prices created',
        price_updated: 'Prices updated',
        type_synced: 'Types synced',
        deleted: 'Deleted',
        skipped: 'Skipped',
        errors: 'Errors',
    };
    return map[key] ?? key;
}

function statColor(key: string): string {
    if (key === 'errors') return 'text-red-500';
    if (key === 'type_synced') return 'text-purple-500';
    if (key.includes('created')) return 'text-green-500';
    if (key.includes('updated')) return 'text-blue-500';
    if (key === 'deleted') return 'text-orange-500';
    if (key === 'skipped') return 'text-gray-500';
    return isDark.value ? 'text-gray-300' : 'text-gray-700';
}
</script>

<template>
    <AdminLayout>
        <Head title="Master Data Sync & Comparison" />

        <div class="mx-auto max-w-7xl space-y-8 p-6">
            <!-- Header -->
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h1 :class="['text-3xl font-extrabold tracking-tight', isDark ? 'text-white' : 'text-gray-900']">
                        Master Data Sync & Comparison
                    </h1>
                    <p :class="['mt-1 text-sm', isDark ? 'text-gray-400' : 'text-gray-500']">
                        Real-time comparison between PostgreSQL database records and Google Sheets. Click "Sync" whenever an item is out of sync.
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        @click="runComparison()"
                        :disabled="loadingComparison || isAnyRunning"
                        class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3.5 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:ring-2 focus:ring-blue-500 focus:outline-none disabled:opacity-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
                    >
                        <RefreshCw :class="['h-4 w-4', loadingComparison ? 'animate-spin' : '']" />
                        <span>Refresh from Drive</span>
                    </button>
                </div>
            </div>

            <!-- Google Sheet Names Selector Form -->
            <div
                class="flex flex-wrap items-center justify-between gap-3 rounded-xl border border-gray-200 bg-gray-50 p-3.5 text-xs dark:border-gray-700 dark:bg-gray-800/80"
            >
                <div class="flex flex-wrap items-center gap-4">
                    <span class="flex items-center gap-1.5 font-semibold text-gray-700 dark:text-gray-300">
                        <FileSpreadsheet class="h-4 w-4 text-green-600 dark:text-green-400" />
                        <span>Connected Master Sheets:</span>
                    </span>
                    <div class="flex items-center gap-1.5">
                        <span class="text-gray-500 dark:text-gray-400">Vendors:</span>
                        <input
                            v-model="vendorsSheetName"
                            :disabled="isAnyRunning"
                            class="w-28 rounded border border-gray-300 bg-white px-2 py-1 font-mono text-xs text-gray-900 disabled:opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-gray-500 dark:text-gray-400">Courses:</span>
                        <input
                            v-model="coursesSheetName"
                            :disabled="isAnyRunning"
                            class="w-28 rounded border border-gray-300 bg-white px-2 py-1 font-mono text-xs text-gray-900 disabled:opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-gray-500 dark:text-gray-400">Products:</span>
                        <input
                            v-model="productsSheetName"
                            :disabled="isAnyRunning"
                            class="w-28 rounded border border-gray-300 bg-white px-2 py-1 font-mono text-xs text-gray-900 disabled:opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                    <div class="flex items-center gap-1.5">
                        <span class="text-gray-500 dark:text-gray-400">Product Types:</span>
                        <input
                            v-model="productTypesSheetName"
                            :disabled="isAnyRunning"
                            class="w-32 rounded border border-gray-300 bg-white px-2 py-1 font-mono text-xs text-gray-900 disabled:opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                        />
                    </div>
                </div>
                <button
                    @click="runComparison()"
                    :disabled="loadingComparison || isAnyRunning"
                    class="rounded-lg bg-gray-900 px-3.5 py-1.5 font-semibold text-white transition hover:bg-black disabled:opacity-50 dark:bg-gray-700 dark:hover:bg-gray-600"
                >
                    Inspect Drive
                </button>
            </div>

            <!-- Error Alert -->
            <div
                v-if="comparisonError"
                class="flex items-start gap-3 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700 shadow-sm dark:border-red-900/40 dark:bg-red-900/20 dark:text-red-300"
            >
                <AlertCircle class="mt-0.5 h-5 w-5 shrink-0 text-red-500" />
                <div>
                    <h4 class="mb-1 font-semibold">Inspection Error</h4>
                    <p>{{ comparisonError }}</p>
                </div>
            </div>

            <!-- Loading Spinner -->
            <div v-if="loadingComparison" class="rounded-2xl border border-gray-200 bg-white py-16 text-center dark:border-gray-700 dark:bg-gray-800">
                <Loader2 class="mx-auto mb-4 h-10 w-10 animate-spin text-blue-500" />
                <h3 class="text-base font-semibold text-gray-800 dark:text-gray-200">Inspecting Google Sheets & Database...</h3>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">Connecting to Drive API and counting database records...</p>
            </div>

            <!-- Comparison Dashboard Content -->
            <div v-else-if="comparisonData" class="space-y-8">
                <!-- Action Bar: Sync Commands -->
                <div
                    class="mb-8 flex flex-col justify-between gap-4 rounded-xl bg-gradient-to-r from-blue-900 to-indigo-900 p-5 text-white shadow-md sm:flex-row sm:items-center"
                >
                    <div>
                        <h3 class="flex items-center gap-2 text-lg font-bold">
                            <Layers class="h-5 w-5 text-blue-300" />
                            <span>Direct Master Data Synchronization</span>
                        </h3>
                        <p class="mt-0.5 text-xs text-blue-200">
                            Sync all master data (Vendors, Courses, Products, Prices & Types) or individual cards directly from connected Google
                            Sheets into your database.
                        </p>
                    </div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <button
                            @click="triggerAllSync"
                            :disabled="isAnyRunning"
                            class="inline-flex items-center gap-1.5 rounded-lg bg-blue-500 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-blue-600 disabled:opacity-50"
                        >
                            <Upload class="h-4 w-4" />
                            <span>Sync All Master Data</span>
                        </button>
                    </div>
                </div>

                <!-- KPI Comparison Grid (7 Cards) -->
                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    <!-- Card 1: Vendors -->
                    <div
                        class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div>
                            <div class="mb-3 flex items-center justify-between">
                                <span class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">Vendors</span>
                                <span :class="getStatusBadgeClass(comparisonData.db.vendors.count, getSheetRowCount('Vendors'))">
                                    {{ getStatusText(comparisonData.db.vendors.count, getSheetRowCount('Vendors')) }}
                                </span>
                            </div>
                            <div class="flex items-baseline justify-between">
                                <div>
                                    <div class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ comparisonData.db.vendors.count }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">in Database</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">{{ getSheetRowCount('Vendors') }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">in Google Sheet</div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end border-t border-gray-100 pt-3 dark:border-gray-700/60">
                            <button
                                @click="triggerSingleSync('vendors', 'Vendors')"
                                :disabled="isAnyRunning"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600 shadow-sm transition hover:bg-blue-100 disabled:opacity-50 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                            >
                                <Upload class="h-3.5 w-3.5" />
                                <span>Sync</span>
                            </button>
                        </div>
                    </div>

                    <!-- Card 2: Courses -->
                    <div
                        class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div>
                            <div class="mb-3 flex items-center justify-between">
                                <span class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">Courses</span>
                                <span :class="getStatusBadgeClass(comparisonData.db.courses.count, getSheetRowCount('Courses'))">
                                    {{ getStatusText(comparisonData.db.courses.count, getSheetRowCount('Courses')) }}
                                </span>
                            </div>
                            <div class="flex items-baseline justify-between">
                                <div>
                                    <div class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ comparisonData.db.courses.count }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">in Database</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">{{ getSheetRowCount('Courses') }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">in Google Sheet</div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end border-t border-gray-100 pt-3 dark:border-gray-700/60">
                            <button
                                @click="triggerSingleSync('courses', 'Courses')"
                                :disabled="isAnyRunning"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600 shadow-sm transition hover:bg-blue-100 disabled:opacity-50 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                            >
                                <Upload class="h-3.5 w-3.5" />
                                <span>Sync</span>
                            </button>
                        </div>
                    </div>

                    <!-- Card 3: Exam Settings -->
                    <div
                        class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div>
                            <div class="mb-3 flex items-center justify-between">
                                <span class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">Exam Settings</span>
                                <span :class="getStatusBadgeClass(comparisonData.db.exam_settings.count, getSheetRowCount('Exam Settings'))">
                                    {{ getStatusText(comparisonData.db.exam_settings.count, getSheetRowCount('Exam Settings')) }}
                                </span>
                            </div>
                            <div class="flex items-baseline justify-between">
                                <div>
                                    <div class="text-2xl font-extrabold text-gray-900 dark:text-white">
                                        {{ comparisonData.db.exam_settings.count }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">in Database</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">
                                        {{ getSheetRowCount('Exam Settings') }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">in Google Sheet</div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end border-t border-gray-100 pt-3 dark:border-gray-700/60">
                            <button
                                @click="triggerSingleSync('courses', 'Exam Settings')"
                                :disabled="isAnyRunning"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600 shadow-sm transition hover:bg-blue-100 disabled:opacity-50 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                            >
                                <Upload class="h-3.5 w-3.5" />
                                <span>Sync</span>
                            </button>
                        </div>
                    </div>

                    <!-- Card 4: Products -->
                    <div
                        class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div>
                            <div class="mb-3 flex items-center justify-between">
                                <span class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">Products</span>
                                <span :class="getStatusBadgeClass(comparisonData.db.products.count, getSheetRowCount('Products'))">
                                    {{ getStatusText(comparisonData.db.products.count, getSheetRowCount('Products')) }}
                                </span>
                            </div>
                            <div class="flex items-baseline justify-between">
                                <div>
                                    <div class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ comparisonData.db.products.count }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">in Database</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">{{ getSheetRowCount('Products') }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">in Google Sheet</div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end border-t border-gray-100 pt-3 dark:border-gray-700/60">
                            <button
                                @click="triggerSingleSync('products', 'Products')"
                                :disabled="isAnyRunning"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600 shadow-sm transition hover:bg-blue-100 disabled:opacity-50 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                            >
                                <Upload class="h-3.5 w-3.5" />
                                <span>Sync</span>
                            </button>
                        </div>
                    </div>

                    <!-- Card 5: Prices -->
                    <div
                        class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div>
                            <div class="mb-3 flex items-center justify-between">
                                <span class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">Prices</span>
                                <span :class="getStatusBadgeClass(comparisonData.db.prices.count, getSheetRowCount('Prices'))">
                                    {{ getStatusText(comparisonData.db.prices.count, getSheetRowCount('Prices')) }}
                                </span>
                            </div>
                            <div class="flex items-baseline justify-between">
                                <div>
                                    <div class="text-2xl font-extrabold text-gray-900 dark:text-white">{{ comparisonData.db.prices.count }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">in Database</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">{{ getSheetRowCount('Prices') }}</div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">in Google Sheet</div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end border-t border-gray-100 pt-3 dark:border-gray-700/60">
                            <button
                                @click="triggerSingleSync('products', 'Prices')"
                                :disabled="isAnyRunning"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600 shadow-sm transition hover:bg-blue-100 disabled:opacity-50 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                            >
                                <Upload class="h-3.5 w-3.5" />
                                <span>Sync</span>
                            </button>
                        </div>
                    </div>

                    <!-- Card 6: Product Types (separate spreadsheet) -->
                    <div
                        class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div>
                            <div class="mb-3 flex items-center justify-between">
                                <span class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">Product Types</span>
                                <span :class="getStatusBadgeClass(comparisonData.db.product_types.count, getSheetRowCount('Product Types'))">
                                    {{ getStatusText(comparisonData.db.product_types.count, getSheetRowCount('Product Types')) }}
                                </span>
                            </div>
                            <div class="flex items-baseline justify-between">
                                <div>
                                    <div class="text-2xl font-extrabold text-gray-900 dark:text-white">
                                        {{ comparisonData.db.product_types.count }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">in Database</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">
                                        {{ getSheetRowCount('Product Types') }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">in Google Sheet</div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end border-t border-gray-100 pt-3 dark:border-gray-700/60">
                            <button
                                @click="triggerSingleSync('product_types', 'Product Types')"
                                :disabled="isAnyRunning"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600 shadow-sm transition hover:bg-blue-100 disabled:opacity-50 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                            >
                                <Upload class="h-3.5 w-3.5" />
                                <span>Sync</span>
                            </button>
                        </div>
                    </div>

                    <!-- Card 7: Product ↔ Type Links (Types tab in Products sheet) -->
                    <div
                        class="flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-5 shadow-sm transition hover:shadow-md dark:border-gray-700 dark:bg-gray-800"
                    >
                        <div>
                            <div class="mb-3 flex items-center justify-between">
                                <span class="text-xs font-bold tracking-wider text-gray-500 uppercase dark:text-gray-400">Product ↔ Type Links</span>
                                <span
                                    :class="getStatusBadgeClass(comparisonData.db.product_type_links.count, getSheetRowCount('Product Type Links'))"
                                >
                                    {{ getStatusText(comparisonData.db.product_type_links.count, getSheetRowCount('Product Type Links')) }}
                                </span>
                            </div>
                            <div class="flex items-baseline justify-between">
                                <div>
                                    <div class="text-2xl font-extrabold text-gray-900 dark:text-white">
                                        {{ comparisonData.db.product_type_links.count }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">in Database</div>
                                </div>
                                <div class="text-right">
                                    <div class="text-2xl font-extrabold text-blue-600 dark:text-blue-400">
                                        {{ getSheetRowCount('Product Type Links') }}
                                    </div>
                                    <div class="text-xs text-gray-500 dark:text-gray-400">in Google Sheet</div>
                                </div>
                            </div>
                        </div>
                        <div class="mt-4 flex justify-end border-t border-gray-100 pt-3 dark:border-gray-700/60">
                            <button
                                @click="triggerSingleSync('products', 'Product ↔ Type Links')"
                                :disabled="isAnyRunning"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-blue-50 px-2.5 py-1 text-xs font-semibold text-blue-600 shadow-sm transition hover:bg-blue-100 disabled:opacity-50 dark:bg-blue-900/30 dark:text-blue-400 dark:hover:bg-blue-900/50"
                            >
                                <Upload class="h-3.5 w-3.5" />
                                <span>Sync</span>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Expandable Deep-Dive Inspection Section -->
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm dark:border-gray-700 dark:bg-gray-800">
                    <!-- Navigation Tabs -->
                    <div class="border-b border-gray-200 bg-gray-50 px-4 dark:border-gray-700 dark:bg-gray-800/50">
                        <nav class="-mb-px flex space-x-6 overflow-x-auto">
                            <button
                                v-for="tab in [
                                    { id: 'vendors', label: 'Vendors', count: comparisonData.db.vendors.count },
                                    { id: 'courses', label: 'Courses', count: comparisonData.db.courses.count },
                                    { id: 'exam_settings', label: 'Exam Settings', count: comparisonData.db.exam_settings.count },
                                    { id: 'products', label: 'Products', count: comparisonData.db.products.count },
                                    { id: 'prices', label: 'Prices', count: comparisonData.db.prices.count },
                                    { id: 'product_types', label: 'Product Types', count: comparisonData.db.product_types.count },
                                    { id: 'product_type_links', label: 'Type Links', count: comparisonData.db.product_type_links.count },
                                ]"
                                :key="tab.id"
                                @click="activeTab = tab.id"
                                class="flex items-center gap-2 border-b-2 px-1 py-4 text-sm font-medium whitespace-nowrap transition"
                                :class="
                                    activeTab === tab.id
                                        ? 'border-blue-500 text-blue-600 dark:text-blue-400'
                                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300'
                                "
                            >
                                <span>{{ tab.label }}</span>
                                <span
                                    class="rounded-full px-2 py-0.5 text-xs"
                                    :class="
                                        activeTab === tab.id
                                            ? 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200'
                                            : 'bg-gray-200 text-gray-700 dark:bg-gray-700 dark:text-gray-300'
                                    "
                                >
                                    {{ tab.count }}
                                </span>
                            </button>
                        </nav>
                    </div>

                    <!-- Sub-toolbar: View Switcher & Action -->
                    <div
                        class="flex flex-col justify-between gap-3 border-b border-gray-100 bg-gray-50/50 p-4 sm:flex-row sm:items-center dark:border-gray-700/60 dark:bg-gray-900/30"
                    >
                        <div class="flex items-center gap-2">
                            <span class="text-xs font-semibold tracking-wider text-gray-500 uppercase dark:text-gray-400">View Mode:</span>
                            <div class="inline-flex rounded-lg border border-gray-200 bg-white p-0.5 dark:border-gray-700 dark:bg-gray-800">
                                <button
                                    @click="activeView = 'db'"
                                    class="inline-flex items-center gap-1.5 rounded-md px-3 py-1 text-xs font-medium transition"
                                    :class="
                                        activeView === 'db'
                                            ? 'bg-blue-500 text-white shadow-sm'
                                            : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'
                                    "
                                >
                                    <Database class="h-3.5 w-3.5" />
                                    <span>Database Records ({{ activeDbItems.length }})</span>
                                </button>
                                <button
                                    @click="activeView = 'sheet'"
                                    class="inline-flex items-center gap-1.5 rounded-md px-3 py-1 text-xs font-medium transition"
                                    :class="
                                        activeView === 'sheet'
                                            ? 'bg-blue-500 text-white shadow-sm'
                                            : 'text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white'
                                    "
                                >
                                    <FileSpreadsheet class="h-3.5 w-3.5" />
                                    <span>Google Sheet Preview ({{ activeSheetPreview.row_count }})</span>
                                </button>
                            </div>
                        </div>
                        <div class="flex items-center gap-3">
                            <button
                                v-if="
                                    ['vendors', 'courses', 'products', 'prices', 'exam_settings', 'product_types', 'product_type_links'].includes(
                                        activeTab,
                                    )
                                "
                                @click="
                                    triggerSingleSync(
                                        activeTab === 'vendors'
                                            ? 'vendors'
                                            : activeTab === 'product_types'
                                              ? 'product_types'
                                              : ['products', 'prices', 'product_type_links'].includes(activeTab)
                                                ? 'products'
                                                : 'courses',
                                        activeTab === 'vendors'
                                            ? 'Vendors'
                                            : activeTab === 'product_types'
                                              ? 'Product Types'
                                              : ['products', 'prices', 'product_type_links'].includes(activeTab)
                                                ? 'Products & Prices'
                                                : 'Courses & Exam Settings',
                                    )
                                "
                                :disabled="isAnyRunning"
                                class="inline-flex items-center gap-1.5 rounded-md border border-gray-300 bg-white px-3 py-1 text-xs font-medium text-gray-700 transition hover:bg-gray-50 disabled:opacity-50 dark:border-gray-600 dark:bg-gray-700 dark:text-gray-200 dark:hover:bg-gray-600"
                                title="Force sync this section from Google Sheets"
                            >
                                <RefreshCw class="h-3.5 w-3.5" :class="{ 'animate-spin': isAnyRunning }" />
                                <span>Force Sync Section</span>
                            </button>
                            <div class="hidden font-mono text-xs text-gray-500 sm:inline dark:text-gray-400">
                                <span v-if="activeView === 'db'">Source: PostgreSQL Database</span>
                                <span v-else>Source: Google Drive API (Top 100 rows)</span>
                            </div>
                        </div>
                    </div>

                    <!-- Tab Content: Database Table View -->
                    <div v-if="activeView === 'db'" class="overflow-x-auto p-4">
                        <div v-if="activeDbItems.length === 0" class="py-12 text-center text-sm text-gray-500 dark:text-gray-400">
                            No records found in the database for this section.
                        </div>
                        <table v-else class="min-w-full divide-y divide-gray-200 text-left text-xs dark:divide-gray-700">
                            <thead class="bg-gray-50 font-semibold tracking-wider text-gray-500 uppercase dark:bg-gray-800 dark:text-gray-400">
                                <tr v-if="activeTab === 'vendors'">
                                    <th class="px-4 py-3">ID</th>
                                    <th class="px-4 py-3">Code</th>
                                    <th class="px-4 py-3">Name</th>
                                    <th class="px-4 py-3">Website</th>
                                    <th class="px-4 py-3">Order</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                                <tr v-else-if="activeTab === 'courses'">
                                    <th class="px-4 py-3">ID</th>
                                    <th class="px-4 py-3">Code</th>
                                    <th class="px-4 py-3">Name</th>
                                    <th class="px-4 py-3">Vendor</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                                <tr v-else-if="activeTab === 'exam_settings'">
                                    <th class="px-4 py-3">ID</th>
                                    <th class="px-4 py-3">Course</th>
                                    <th class="px-4 py-3">Exam Type</th>
                                    <th class="px-4 py-3">Questions</th>
                                    <th class="px-4 py-3">Duration</th>
                                    <th class="px-4 py-3">Passing %</th>
                                </tr>
                                <tr v-else-if="activeTab === 'products'">
                                    <th class="px-4 py-3">ID</th>
                                    <th class="px-4 py-3">Name</th>
                                    <th class="px-4 py-3">Course</th>
                                    <th class="px-4 py-3">Slug</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                                <tr v-else-if="activeTab === 'prices'">
                                    <th class="px-4 py-3">ID</th>
                                    <th class="px-4 py-3">Product</th>
                                    <th class="px-4 py-3">Amount</th>
                                    <th class="px-4 py-3">Currency</th>
                                    <th class="px-4 py-3">Cycle</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                                <tr v-else-if="activeTab === 'product_types'">
                                    <th class="px-4 py-3">ID</th>
                                    <th class="px-4 py-3">Slug</th>
                                    <th class="px-4 py-3">Name</th>
                                    <th class="px-4 py-3">Description</th>
                                    <th class="px-4 py-3">Status</th>
                                </tr>
                                <tr v-else-if="activeTab === 'product_type_links'">
                                    <th class="px-4 py-3">ID</th>
                                    <th class="px-4 py-3">Product</th>
                                    <th class="px-4 py-3">Type</th>
                                    <th class="px-4 py-3">Sort Order</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-gray-700 dark:divide-gray-700 dark:text-gray-300">
                                <tr v-for="item in activeDbItems" :key="item.id" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                    <template v-if="activeTab === 'vendors'">
                                        <td class="px-4 py-2.5 font-mono">{{ item.id }}</td>
                                        <td class="px-4 py-2.5 font-bold text-blue-600 dark:text-blue-400">{{ item.code }}</td>
                                        <td class="px-4 py-2.5 font-medium">{{ item.name }}</td>
                                        <td class="px-4 py-2.5 text-gray-500">{{ item.website || '—' }}</td>
                                        <td class="px-4 py-2.5">{{ item.sort_order }}</td>
                                        <td class="px-4 py-2.5">
                                            <span
                                                :class="
                                                    item.is_active
                                                        ? 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400'
                                                        : 'bg-gray-100 text-gray-500 dark:bg-gray-700'
                                                "
                                                class="rounded px-2 py-0.5 text-xs"
                                            >
                                                {{ item.is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                    </template>
                                    <template v-else-if="activeTab === 'courses'">
                                        <td class="px-4 py-2.5 font-mono">{{ item.id }}</td>
                                        <td class="px-4 py-2.5 font-bold text-blue-600 dark:text-blue-400">{{ item.code }}</td>
                                        <td class="px-4 py-2.5 font-medium">{{ item.name }}</td>
                                        <td class="px-4 py-2.5">{{ item.vendor?.name || item.vendor?.code || '—' }}</td>
                                        <td class="px-4 py-2.5">
                                            <span
                                                :class="
                                                    item.is_active
                                                        ? 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400'
                                                        : 'bg-gray-100 text-gray-500 dark:bg-gray-700'
                                                "
                                                class="rounded px-2 py-0.5 text-xs"
                                            >
                                                {{ item.is_active ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                    </template>
                                    <template v-else-if="activeTab === 'exam_settings'">
                                        <td class="px-4 py-2.5 font-mono">{{ item.id }}</td>
                                        <td class="px-4 py-2.5 font-semibold">{{ item.course?.code }} - {{ item.course?.name }}</td>
                                        <td class="px-4 py-2.5">{{ item.exam_type?.name || item.exam_type_id }}</td>
                                        <td class="px-4 py-2.5">{{ item.question_count }} questions</td>
                                        <td class="px-4 py-2.5">{{ item.duration_minutes }} mins</td>
                                        <td class="px-4 py-2.5 font-bold text-green-600 dark:text-green-400">{{ item.passing_percentage }}%</td>
                                    </template>
                                    <template v-else-if="activeTab === 'products'">
                                        <td class="px-4 py-2.5 font-mono">{{ item.id }}</td>
                                        <td class="px-4 py-2.5 font-bold">{{ item.name }}</td>
                                        <td class="px-4 py-2.5">{{ item.course?.code || '—' }}</td>
                                        <td class="px-4 py-2.5 font-mono text-gray-500">{{ item.slug }}</td>
                                        <td class="px-4 py-2.5">
                                            <span
                                                class="rounded bg-blue-100 px-2 py-0.5 text-xs text-blue-800 dark:bg-blue-900/30 dark:text-blue-300"
                                            >
                                                {{ item.status || 'Active' }}
                                            </span>
                                        </td>
                                    </template>
                                    <template v-else-if="activeTab === 'prices'">
                                        <td class="px-4 py-2.5 font-mono">{{ item.id }}</td>
                                        <td class="px-4 py-2.5 font-semibold">{{ item.product?.name || item.product_id }}</td>
                                        <td class="px-4 py-2.5 font-bold text-green-600 dark:text-green-400">{{ item.price || item.amount }}</td>
                                        <td class="px-4 py-2.5">{{ item.currency_code || item.currency }}</td>
                                        <td class="px-4 py-2.5 capitalize">{{ item.plan || item.billing_cycle || 'One-time' }}</td>
                                        <td class="px-4 py-2.5">
                                            <span
                                                :class="
                                                    item.is_active !== false
                                                        ? 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400'
                                                        : 'bg-gray-100 text-gray-500 dark:bg-gray-700'
                                                "
                                                class="rounded px-2 py-0.5 text-xs"
                                            >
                                                {{ item.is_active !== false ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                    </template>
                                    <template v-else-if="activeTab === 'product_types'">
                                        <td class="px-4 py-2.5 font-mono">{{ item.id }}</td>
                                        <td class="px-4 py-2.5 font-bold text-blue-600 dark:text-blue-400">{{ item.slug || '—' }}</td>
                                        <td class="px-4 py-2.5 font-medium">{{ item.name }}</td>
                                        <td class="px-4 py-2.5 text-gray-500">{{ item.description || '—' }}</td>
                                        <td class="px-4 py-2.5">
                                            <span
                                                :class="
                                                    item.is_active !== false
                                                        ? 'bg-green-100 text-green-600 dark:bg-green-900/30 dark:text-green-400'
                                                        : 'bg-gray-100 text-gray-500 dark:bg-gray-700'
                                                "
                                                class="rounded px-2 py-0.5 text-xs"
                                            >
                                                {{ item.is_active !== false ? 'Active' : 'Inactive' }}
                                            </span>
                                        </td>
                                    </template>
                                    <template v-else-if="activeTab === 'product_type_links'">
                                        <td class="px-4 py-2.5 font-mono">{{ item.id }}</td>
                                        <td class="px-4 py-2.5 font-semibold">{{ item.product_name }}</td>
                                        <td class="px-4 py-2.5 font-medium text-purple-600 dark:text-purple-400">{{ item.type_name }}</td>
                                        <td class="px-4 py-2.5">{{ item.sort_order }}</td>
                                    </template>
                                </tr>
                            </tbody>
                        </table>
                    </div>

                    <!-- Tab Content: Google Sheets Preview View -->
                    <div v-else class="overflow-x-auto p-4">
                        <div v-if="activeSheetPreview.error" class="py-8 text-center text-sm text-red-500">
                            Error reading tab from Google Drive: {{ activeSheetPreview.error }}
                        </div>
                        <div
                            v-else-if="!activeSheetPreview.header || activeSheetPreview.header.length === 0"
                            class="py-12 text-center text-sm text-gray-500 dark:text-gray-400"
                        >
                            No rows found in this Google Sheet tab.
                        </div>
                        <table v-else class="min-w-full divide-y divide-gray-200 text-left text-xs dark:divide-gray-700">
                            <thead class="bg-gray-50 font-semibold tracking-wider text-gray-500 uppercase dark:bg-gray-800 dark:text-gray-400">
                                <tr>
                                    <th class="w-12 px-3 py-3 text-gray-400">#</th>
                                    <th v-for="(col, idx) in activeSheetPreview.header" :key="idx" class="px-4 py-3">
                                        {{ col || `Col ${idx + 1}` }}
                                    </th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200 text-gray-700 dark:divide-gray-700 dark:text-gray-300">
                                <tr v-for="(row, rIdx) in activeSheetPreview.rows" :key="rIdx" class="hover:bg-gray-50 dark:hover:bg-gray-700/50">
                                    <td class="px-3 py-2 font-mono text-gray-400">{{ rIdx + 2 }}</td>
                                    <td v-for="(col, cIdx) in activeSheetPreview.header" :key="cIdx" class="px-4 py-2 whitespace-nowrap">
                                        {{ row[cIdx] !== undefined && row[cIdx] !== null ? row[cIdx] : '—' }}
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Empty State: no comparison run yet -->
            <div v-else class="rounded-2xl border border-gray-200 bg-white py-16 text-center dark:border-gray-700 dark:bg-gray-800">
                <FileSpreadsheet class="mx-auto mb-4 h-10 w-10 text-gray-400 dark:text-gray-500" />
                <h3 class="text-base font-semibold text-gray-800 dark:text-gray-200">No Comparison Loaded Yet</h3>
                <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">
                    Click "Inspect Drive" above to connect to Google Sheets and compare with the database.
                </p>
            </div>

            <!-- SSE Real-Time Sync Overlay Modal -->
            <Transition
                enter-active-class="transition ease-out duration-200"
                enter-from-class="opacity-0"
                enter-to-class="opacity-100"
                leave-active-class="transition ease-in duration-150"
                leave-from-class="opacity-100"
                leave-to-class="opacity-0"
            >
                <div v-if="showSyncModal" class="fixed inset-0 z-50 flex items-center justify-center bg-gray-900/60 p-4 backdrop-blur-sm">
                    <div class="w-full max-w-xl rounded-xl border bg-white p-8 text-center shadow-2xl dark:border-gray-700 dark:bg-gray-800">
                        <Loader2
                            v-if="syncStatus === 'queued' || syncStatus === 'processing'"
                            class="mx-auto mb-5 h-14 w-14 animate-spin text-blue-500"
                        />
                        <XCircle v-else-if="syncStatus === 'failed' || syncStatus === 'timed_out'" class="mx-auto mb-5 h-14 w-14 text-red-500" />
                        <AlertCircle v-else-if="syncStatus === 'done' && syncErrors.length > 0" class="mx-auto mb-5 h-14 w-14 text-yellow-500" />
                        <CheckCheck v-else-if="isAllSkipped" class="mx-auto mb-5 h-14 w-14 text-blue-500" />
                        <CheckCircle v-else-if="syncStatus === 'done'" class="mx-auto mb-5 h-14 w-14 text-green-500" />

                        <h3 class="mb-2 text-xl font-bold text-gray-900 dark:text-white">{{ syncModalTitle }}</h3>
                        <p class="mb-4 text-xs font-medium text-gray-500 dark:text-gray-400">{{ syncSubtitle }}</p>

                        <div v-if="syncStatus === 'queued' || syncStatus === 'processing'" class="mb-6">
                            <div class="mb-2.5 h-3 w-full overflow-hidden rounded-full bg-gray-200 shadow-inner dark:bg-gray-700">
                                <div
                                    class="h-full rounded-full bg-gradient-to-r from-blue-500 via-indigo-500 to-purple-600 shadow-sm transition-all duration-700 ease-out"
                                    :style="{ width: `${syncProgress}%` }"
                                ></div>
                            </div>
                            <div
                                class="flex flex-col justify-between gap-1.5 text-xs font-semibold text-gray-700 sm:flex-row sm:items-center dark:text-gray-300"
                            >
                                <span class="truncate pr-2 text-left">{{ syncMessage }}</span>
                                <span
                                    class="flex-shrink-0 rounded-md bg-gray-100 px-2 py-0.5 font-mono text-gray-500 dark:bg-gray-700/60 dark:text-gray-400"
                                >
                                    {{ Math.round(syncProgress) }}%
                                    <template v-if="syncStatus === 'processing' || syncStatus === 'queued'">
                                        · {{ formatDuration(elapsedSeconds) }} elapsed<template v-if="etaSeconds !== null">
                                            · ~{{ formatDuration(etaSeconds) }} left</template
                                        >
                                    </template>
                                </span>
                            </div>
                        </div>

                        <div
                            v-if="syncStatus === 'done' && syncSummary"
                            class="mb-6 rounded-xl border border-gray-200 bg-gray-50/80 p-4 text-left shadow-sm dark:border-gray-700 dark:bg-gray-900/60"
                        >
                            <div class="mb-3 flex items-center justify-between border-b border-gray-200/60 pb-2 dark:border-gray-700/60">
                                <span class="flex items-center gap-1.5 text-xs font-bold tracking-wider text-gray-700 uppercase dark:text-gray-200">
                                    <CheckCircle2 class="h-4 w-4 text-green-500" />
                                    <span>Post-Sync Summary Results</span>
                                </span>
                                <span class="text-[11px] font-semibold text-gray-500 dark:text-gray-400">
                                    {{ getTotalProcessed(syncSummary) }} Rows Processed
                                </span>
                            </div>
                            <div class="grid grid-cols-3 gap-3 text-center">
                                <div class="rounded-lg border border-green-200/60 bg-green-50 p-2.5 dark:border-green-800/40 dark:bg-green-950/30">
                                    <div class="text-lg font-extrabold text-green-700 dark:text-green-400">
                                        {{ getSummaryStat(syncSummary, 'created') }}
                                    </div>
                                    <div class="text-[11px] font-medium text-green-800 dark:text-green-300">New Created</div>
                                </div>
                                <div class="rounded-lg border border-blue-200/60 bg-blue-50 p-2.5 dark:border-blue-800/40 dark:bg-blue-950/30">
                                    <div class="text-lg font-extrabold text-blue-700 dark:text-blue-400">
                                        {{ getSummaryStat(syncSummary, 'updated') }}
                                    </div>
                                    <div class="text-[11px] font-medium text-blue-800 dark:text-blue-300">Updated</div>
                                </div>
                                <div
                                    class="rounded-lg border p-2.5"
                                    :class="
                                        getSummaryStat(syncSummary, 'errors') > 0
                                            ? 'border-red-200/60 bg-red-50 text-red-700 dark:border-red-800/40 dark:bg-red-950/30 dark:text-red-400'
                                            : isAllSkipped
                                              ? 'border-indigo-200/60 bg-indigo-50 text-indigo-700 dark:border-indigo-800/40 dark:bg-indigo-950/30 dark:text-indigo-400'
                                              : 'border-amber-200/60 bg-amber-50 text-amber-700 dark:border-amber-800/40 dark:bg-amber-950/30 dark:text-amber-400'
                                    "
                                >
                                    <div class="text-lg font-extrabold">
                                        {{ getSummaryStat(syncSummary, 'errors') + getSummaryStat(syncSummary, 'skipped') }}
                                    </div>
                                    <div class="text-[11px] font-medium" :class="isAllSkipped ? 'text-indigo-800 dark:text-indigo-300' : ''">
                                        {{ getSummaryStat(syncSummary, 'errors') > 0 ? 'Errors Encountered' : 'Skipped / Unchanged' }}
                                    </div>
                                </div>
                            </div>
                            <div
                                v-if="isAllSkipped"
                                class="mt-3 flex items-center gap-2 rounded-lg border border-blue-200/60 bg-blue-100/60 p-2.5 text-xs font-medium text-blue-800 dark:border-blue-800/40 dark:bg-blue-900/30 dark:text-blue-200"
                            >
                                <CheckCheck class="h-4 w-4 shrink-0 text-blue-600 dark:text-blue-400" />
                                <span
                                    >All inspected items already exist in your database with identical content. Zero duplicate records were
                                    created.</span
                                >
                            </div>
                        </div>

                        <div
                            v-if="syncLogs.length > 0"
                            class="mb-6 max-h-48 overflow-y-auto rounded-lg border border-gray-200 bg-gray-50 p-3 text-left dark:border-gray-700 dark:bg-gray-900/50"
                        >
                            <p class="mb-1.5 text-[11px] font-bold tracking-wider text-gray-400 uppercase">Activity Log</p>
                            <ul class="space-y-1 font-mono text-xs text-gray-700 dark:text-gray-300">
                                <li v-for="(log, idx) in syncLogs" :key="idx">{{ log }}</li>
                            </ul>
                        </div>

                        <div v-if="syncErrors.length > 0" class="mb-6 max-h-32 overflow-y-auto rounded-lg bg-red-50 p-3 text-left dark:bg-red-900/20">
                            <p class="mb-1 text-xs font-bold text-red-800 dark:text-red-300">Errors Encountered:</p>
                            <ul class="list-inside list-disc text-xs text-red-700 dark:text-red-300">
                                <li v-for="(err, idx) in syncErrors" :key="idx">{{ err }}</li>
                            </ul>
                        </div>

                        <div class="flex justify-center gap-3">
                            <button
                                v-if="syncStatus === 'failed' || syncStatus === 'timed_out'"
                                type="button"
                                @click="retryLastSync"
                                class="rounded-lg bg-red-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-red-500"
                            >
                                Retry Sync
                            </button>
                            <button
                                type="button"
                                @click="closeSyncModal"
                                class="rounded-lg bg-gray-900 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-gray-800 dark:bg-gray-700 dark:hover:bg-gray-600"
                            >
                                {{
                                    syncStatus === 'done'
                                        ? 'Done'
                                        : syncStatus === 'failed' || syncStatus === 'timed_out'
                                          ? 'Close & Review'
                                          : 'Dismiss'
                                }}
                            </button>
                        </div>
                    </div>
                </div>
            </Transition>
        </div>
    </AdminLayout>
</template>
