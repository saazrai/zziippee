<script setup lang="ts">
import Modal from '@/Components/Modal.vue';
import { useScanStatus, type ScanPayload } from '@/composables/useScanStatus';
import {
    AlertCircle,
    CheckCircle2,
    Loader2,
    Radio,
} from 'lucide-vue-next';
import { computed, onMounted, onUnmounted, ref, watch } from 'vue';

const props = withDefaults(
    defineProps<{
        show: boolean;
        scanId: number | null;
        title?: string;
    }>(),
    {
        title: 'Inventory Scan Status',
    }
);

const emit = defineEmits<{
    (e: 'close'): void;
    (e: 'completed', payload: ScanPayload): void;
    (e: 'failed', payload: ScanPayload): void;
    (e: 'retry'): void;
}>();

const { state, isPolling, displayProgress } = useScanStatus(
    computed(() => props.scanId),
    {
        onCompleted: (payload) => emit('completed', payload),
        onFailed: (payload) => emit('failed', payload),
    }
);

const isFinished = computed(
    () => state.status === 'completed' || state.status === 'failed'
);

const canClose = computed(() => isFinished.value || !props.scanId);

const STAGE_LABELS: Record<string, string> = {
    discovering_vendors: 'Discovering vendor folders...',
    discovering_courses: 'Discovering courses...',
    scanning_worksheets: 'Scanning worksheets...',
    computing_statistics: 'Computing statistics...',
};

const stageLabel = computed(() => {
    if (state.stage && STAGE_LABELS[state.stage]) {
        return STAGE_LABELS[state.stage];
    }
    return state.message || 'Working...';
});

function formatKey(key: string): string {
    return key
        .replace(/([A-Z])/g, ' $1')
        .replace(/_/g, ' ')
        .replace(/^\w/, (c) => c.toUpperCase())
        .trim();
}

function handleClose() {
    if (canClose.value) {
        emit('close');
    }
}

function handleRetry() {
    emit('retry');
}

// Elapsed-time ticker
const elapsedSeconds = ref(0);
let elapsedTimer: ReturnType<typeof setInterval> | null = null;

function formatElapsed(sec: number): string {
    const mins = Math.floor(sec / 60);
    const secs = Math.floor(sec % 60);
    return `${mins}:${secs.toString().padStart(2, '0')}`;
}

function updateElapsed() {
    if (!state.started_at) {
        elapsedSeconds.value = 0;
        return;
    }
    const started = new Date(state.started_at).getTime();
    elapsedSeconds.value = Math.max(0, Math.floor((Date.now() - started) / 1000));
}

function startElapsedTimer() {
    stopElapsedTimer();
    updateElapsed();
    elapsedTimer = setInterval(updateElapsed, 1000);
}

function stopElapsedTimer() {
    if (elapsedTimer) {
        clearInterval(elapsedTimer);
        elapsedTimer = null;
    }
}

watch(
    () => state.status,
    (status) => {
        if (status === 'queued' || status === 'running') {
            startElapsedTimer();
        } else {
            stopElapsedTimer();
        }
    },
    { immediate: true }
);

onMounted(updateElapsed);
onUnmounted(stopElapsedTimer);
</script>

<template>
    <Modal
        :show="show"
        max-width="lg"
        :closeable="canClose"
        @close="handleClose"
    >
        <div class="p-6">
            <!-- Header -->
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 dark:border-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full" :class="{
                        'bg-blue-50 text-blue-600 dark:bg-blue-900/30 dark:text-blue-400': state.status === 'queued' || state.status === 'running',
                        'bg-green-50 text-green-600 dark:bg-green-900/30 dark:text-green-400': state.status === 'completed',
                        'bg-red-50 text-red-600 dark:bg-red-900/30 dark:text-red-400': state.status === 'failed',
                    }">
                        <Loader2 v-if="state.status === 'queued' || state.status === 'running'" class="h-5 w-5 animate-spin" />
                        <CheckCircle2 v-else-if="state.status === 'completed'" class="h-5 w-5" />
                        <AlertCircle v-else class="h-5 w-5" />
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">
                            {{ title }}
                        </h3>
                        <p class="text-xs text-gray-500 dark:text-gray-400">
                            Scan ID #{{ state.scanId || '---' }}
                        </p>
                    </div>
                </div>

                <!-- Polling fallback indicator -->
                <div v-if="isPolling" class="flex items-center space-x-1.5 rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700 dark:bg-amber-900/30 dark:text-amber-300">
                    <Radio class="h-3.5 w-3.5 animate-pulse" />
                    <span>Polling fallback</span>
                </div>
            </div>

            <!-- Body -->
            <div class="my-6 space-y-5">
                <!-- Status & Message -->
                <div class="flex items-center justify-between text-sm">
                    <span class="font-medium text-gray-700 dark:text-gray-300">
                        {{ stageLabel }}
                    </span>
                    <span class="flex items-center gap-2">
                        <span
                            v-if="state.status === 'queued' || state.status === 'running'"
                            class="text-xs text-gray-400 dark:text-gray-500"
                        >
                            {{ formatElapsed(elapsedSeconds) }}
                        </span>
                        <span class="font-semibold text-gray-900 dark:text-white">
                            {{ Math.round(displayProgress) }}%
                        </span>
                    </span>
                </div>

                <!-- Progress Bar -->
                <div class="h-2.5 w-full overflow-hidden rounded-full bg-gray-100 dark:bg-gray-700">
                    <div
                        data-testid="scan-progress-bar"
                        class="h-full rounded-full transition-all duration-500"
                        :class="{
                            'bg-blue-600': state.status === 'queued' || state.status === 'running',
                            'bg-green-600': state.status === 'completed',
                            'bg-red-600': state.status === 'failed',
                        }"
                        :style="{ width: `${displayProgress}%` }"
                    />
                </div>

                <!-- Error Banner -->
                <div
                    v-if="state.status === 'failed' && state.error"
                    class="rounded-lg bg-red-50 p-4 text-sm text-red-700 dark:bg-red-900/20 dark:text-red-300"
                >
                    <div class="flex items-start space-x-2">
                        <AlertCircle class="mt-0.5 h-4 w-4 flex-shrink-0" />
                        <div>
                            <p class="font-medium">Scan failed</p>
                            <p class="mt-1 text-xs opacity-90">{{ state.error }}</p>
                        </div>
                    </div>
                </div>

                <!-- Statistics Grid -->
                <div
                    v-if="state.stats && Object.keys(state.stats).length > 0"
                    class="rounded-lg border border-gray-200 bg-gray-50/50 p-4 dark:border-gray-700 dark:bg-gray-800/50"
                >
                    <h4 class="mb-3 text-xs font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">
                        Scan Results
                    </h4>
                    <dl class="grid grid-cols-2 gap-4 sm:grid-cols-3">
                        <div
                            v-for="(val, key) in state.stats"
                            :key="key"
                            class="overflow-hidden rounded-md bg-white p-2.5 shadow-sm dark:bg-gray-800"
                        >
                            <dt class="truncate text-xs text-gray-500 dark:text-gray-400">
                                {{ formatKey(String(key)) }}
                            </dt>
                            <dd class="mt-1 text-lg font-semibold tracking-tight text-gray-900 dark:text-white">
                                {{ val }}
                            </dd>
                        </div>
                    </dl>
                </div>
            </div>

            <!-- Footer -->
            <div class="flex justify-end gap-2 border-t border-gray-100 pt-4 dark:border-gray-700">
                <button
                    v-if="state.status === 'failed'"
                    type="button"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 dark:border-gray-600 dark:text-gray-200 dark:hover:bg-gray-700"
                    @click="handleRetry"
                >
                    Retry
                </button>
                <button
                    type="button"
                    class="inline-flex items-center justify-center rounded-lg px-4 py-2 text-sm font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2"
                    :class="
                        canClose
                            ? 'bg-gray-900 text-white hover:bg-gray-800 dark:bg-gray-100 dark:text-gray-900 dark:hover:bg-gray-200'
                            : 'cursor-not-allowed bg-gray-100 text-gray-400 dark:bg-gray-700 dark:text-gray-500'
                    "
                    :disabled="!canClose"
                    @click="handleClose"
                >
                    {{ isFinished ? 'Close' : 'Scanning in background...' }}
                </button>
            </div>
        </div>
    </Modal>
</template>
