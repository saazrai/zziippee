import axios from 'axios';
import { onUnmounted, reactive, ref, watch, type Ref } from 'vue';

export interface ScanPayload {
    scanId: number;
    level: string;
    status: 'queued' | 'running' | 'completed' | 'failed';
    stage?: string | null;
    message?: string | null;
    progress: number;
    stats?: Record<string, any> | null;
    error?: string | null;
    started_at?: string | null;
    finished_at?: string | null;
}

export interface UseScanStatusOptions {
    onCompleted?: (payload: ScanPayload) => void;
    onFailed?: (payload: ScanPayload) => void;
}

export function useScanStatus(
    scanIdSource: Ref<number | null> | (() => number | null),
    options: UseScanStatusOptions = {}
) {
    const state = reactive<ScanPayload>({
        scanId: 0,
        level: '',
        status: 'queued',
        stage: null,
        message: null,
        progress: 0,
        stats: null,
        error: null,
        started_at: null,
        finished_at: null,
    });

    const isPolling = ref(false);
    const displayProgress = ref(0);

    let eventSource: EventSource | null = null;
    let pollInterval: ReturnType<typeof setInterval> | null = null;
    let smoothTimer: ReturnType<typeof setInterval> | null = null;

    function startSmoothing() {
        if (smoothTimer) return;
        smoothTimer = setInterval(() => {
            const ceiling = Math.min(state.progress + 15, 99);
            if (displayProgress.value < ceiling) {
                const increment = Math.max(0.15, (ceiling - displayProgress.value) * 0.05);
                displayProgress.value = Math.min(ceiling, displayProgress.value + increment);
            }
        }, 200);
    }

    function stopSmoothing() {
        if (smoothTimer) {
            clearInterval(smoothTimer);
            smoothTimer = null;
        }
    }

    function cleanup() {
        if (eventSource) {
            eventSource.close();
            eventSource = null;
        }
        if (pollInterval) {
            clearInterval(pollInterval);
            pollInterval = null;
        }
        stopSmoothing();
        isPolling.value = false;
    }

    function updateState(payload: ScanPayload) {
        state.scanId = payload.scanId;
        state.level = payload.level;
        state.status = payload.status;
        state.stage = payload.stage ?? null;
        state.message = payload.message ?? null;
        state.progress = typeof payload.progress === 'number' ? payload.progress : 0;
        state.stats = payload.stats ?? null;
        state.error = payload.error ?? null;
        state.started_at = payload.started_at ?? null;
        state.finished_at = payload.finished_at ?? null;

        displayProgress.value = Math.max(displayProgress.value, state.progress);

        if (payload.status === 'completed') {
            displayProgress.value = 100;
        }

        if (payload.status === 'completed' || payload.status === 'failed') {
            cleanup();
            if (payload.status === 'completed' && options.onCompleted) {
                options.onCompleted(payload);
            } else if (payload.status === 'failed' && options.onFailed) {
                options.onFailed(payload);
            }
        }
    }

    function startPolling(id: number) {
        if (pollInterval) return;
        isPolling.value = true;

        const fetchStatus = async () => {
            try {
                const response = await axios.get<ScanPayload>(`/admin/inventory/scans/${id}/status`);
                updateState(response.data);
            } catch (err) {
                console.error('Failed to poll scan status:', err);
            }
        };

        void fetchStatus();
        pollInterval = setInterval(() => {
            void fetchStatus();
        }, 2000);
    }

    function startTracking(id: number | null) {
        cleanup();
        if (!id) return;

        state.scanId = id;
        state.status = 'queued';
        state.progress = 0;
        state.stage = null;
        state.message = null;
        state.error = null;
        state.stats = null;
        state.started_at = null;
        state.finished_at = null;
        displayProgress.value = 0;
        startSmoothing();

        try {
            eventSource = new EventSource(`/admin/inventory/scans/${id}/stream`);

            eventSource.addEventListener('progress', (event: MessageEvent) => {
                try {
                    const data = JSON.parse(event.data) as ScanPayload;
                    updateState(data);
                } catch (e) {
                    console.error('Failed to parse SSE progress event:', e);
                }
            });

            eventSource.onerror = () => {
                if (eventSource) {
                    eventSource.close();
                    eventSource = null;
                }
                startPolling(id);
            };
        } catch (e) {
            console.error('EventSource error, falling back to polling:', e);
            startPolling(id);
        }
    }

    watch(
        () => (typeof scanIdSource === 'function' ? scanIdSource() : scanIdSource.value),
        (newId) => {
            startTracking(newId);
        },
        { immediate: true }
    );

    onUnmounted(() => {
        cleanup();
    });

    return {
        state,
        isPolling,
        displayProgress,
        cleanup,
    };
}
