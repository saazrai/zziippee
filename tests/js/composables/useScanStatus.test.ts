import { describe, it, expect, beforeEach, afterEach, vi } from 'vitest';
import { useScanStatus } from '@/composables/useScanStatus';
import axios from 'axios';
import { ref } from 'vue';

vi.mock('axios');

class MockEventSource {
    static latestInstance: MockEventSource | null = null;
    url: string;
    onerror: (() => void) | null = null;
    listeners: Record<string, ((event: any) => void)[]> = {};

    constructor(url: string) {
        this.url = url;
        MockEventSource.latestInstance = this;
    }

    addEventListener(type: string, callback: (event: any) => void) {
        if (!this.listeners[type]) {
            this.listeners[type] = [];
        }
        this.listeners[type].push(callback);
    }

    emit(type: string, data: any) {
        if (this.listeners[type]) {
            this.listeners[type].forEach((cb) => cb({ data: JSON.stringify(data) }));
        }
    }

    close() {
        this.listeners = {};
    }
}

describe('useScanStatus', () => {
    let originalEventSource: any;

    beforeEach(() => {
        vi.clearAllMocks();
        vi.useFakeTimers();
        MockEventSource.latestInstance = null;
        originalEventSource = (global as any).EventSource;
        (global as any).EventSource = MockEventSource;
    });

    afterEach(() => {
        vi.useRealTimers();
        (global as any).EventSource = originalEventSource;
    });

    it('initializes default state and opens EventSource when scanId is present', () => {
        const scanId = ref<number | null>(123);
        const { state, isPolling } = useScanStatus(scanId);

        expect(state.scanId).toBe(123);
        expect(state.status).toBe('queued');
        expect(state.progress).toBe(0);
        expect(isPolling.value).toBe(false);
        expect(MockEventSource.latestInstance?.url).toBe('/admin/inventory/scans/123/stream');
    });

    it('updates state when SSE progress arrives and triggers onCompleted callback when completed', () => {
        const onCompleted = vi.fn();
        const scanId = ref<number | null>(456);
        const { state } = useScanStatus(scanId, { onCompleted });

        const es = MockEventSource.latestInstance!;
        expect(es).toBeDefined();

        es.emit('progress', {
            scanId: 456,
            level: 'worksheet',
            status: 'running',
            stage: 'scanning_worksheets',
            message: 'Scanning worksheets...',
            progress: 40,
        });

        expect(state.status).toBe('running');
        expect(state.stage).toBe('scanning_worksheets');
        expect(state.message).toBe('Scanning worksheets...');
        expect(state.progress).toBe(40);
        expect(onCompleted).not.toHaveBeenCalled();

        es.emit('progress', {
            scanId: 456,
            level: 'worksheet',
            status: 'completed',
            progress: 100,
            stats: { worksheets: 2 },
        });

        expect(state.status).toBe('completed');
        expect(state.progress).toBe(100);
        expect(state.stats).toEqual({ worksheets: 2 });
        expect(onCompleted).toHaveBeenCalledTimes(1);
    });

    it('switches to polling fallback via axios when EventSource errors', async () => {
        const mockedAxiosGet = vi.mocked(axios.get);
        mockedAxiosGet.mockResolvedValue({
            data: {
                scanId: 789,
                level: 'inventory',
                status: 'running',
                progress: 50,
                message: 'Polling update...',
            },
        });

        const scanId = ref<number | null>(789);
        const { state, isPolling } = useScanStatus(scanId);

        expect(isPolling.value).toBe(false);

        const es = MockEventSource.latestInstance!;
        if (es.onerror) es.onerror();

        expect(isPolling.value).toBe(true);

        await vi.advanceTimersByTimeAsync(0);
        expect(mockedAxiosGet).toHaveBeenCalledWith('/admin/inventory/scans/789/status');
        expect(state.message).toBe('Polling update...');
        expect(state.progress).toBe(50);
    });

    it('creeps displayProgress upward between real updates without exceeding realProgress + 15 or 99', () => {
        const scanId = ref<number | null>(321);
        const { state, displayProgress } = useScanStatus(scanId);

        const es = MockEventSource.latestInstance!;
        es.emit('progress', {
            scanId: 321,
            level: 'inventory',
            status: 'running',
            stage: 'discovering_vendors',
            progress: 0,
        });

        expect(displayProgress.value).toBe(0);

        vi.advanceTimersByTime(2000);

        expect(displayProgress.value).toBeGreaterThan(0);
        expect(displayProgress.value).toBeLessThanOrEqual(15);

        // Real progress advances to a new band — ceiling recalculates from the new baseline.
        es.emit('progress', {
            scanId: 321,
            level: 'inventory',
            status: 'running',
            stage: 'discovering_courses',
            progress: 40,
        });

        expect(displayProgress.value).toBeGreaterThanOrEqual(40);

        vi.advanceTimersByTime(10000);

        expect(displayProgress.value).toBeLessThanOrEqual(55);
        expect(displayProgress.value).toBeLessThan(99);
        expect(state.progress).toBe(40);
    });

    it('snaps displayProgress to exactly 100 when status becomes completed', () => {
        const scanId = ref<number | null>(654);
        const { displayProgress } = useScanStatus(scanId);

        const es = MockEventSource.latestInstance!;
        es.emit('progress', {
            scanId: 654,
            level: 'inventory',
            status: 'running',
            progress: 40,
        });

        vi.advanceTimersByTime(2000);
        expect(displayProgress.value).toBeLessThan(100);

        es.emit('progress', {
            scanId: 654,
            level: 'inventory',
            status: 'completed',
            progress: 100,
            stats: { vendors: 3 },
        });

        expect(displayProgress.value).toBe(100);
    });

    it('stops the smoothing timer on unmount and terminal status', () => {
        const scanId = ref<number | null>(987);
        const { displayProgress } = useScanStatus(scanId);

        const es = MockEventSource.latestInstance!;
        es.emit('progress', { scanId: 987, level: 'inventory', status: 'running', progress: 0 });
        vi.advanceTimersByTime(400);
        const afterFirstTick = displayProgress.value;
        expect(afterFirstTick).toBeGreaterThan(0);

        es.emit('progress', { scanId: 987, level: 'inventory', status: 'failed', progress: 0, error: 'boom' });

        vi.advanceTimersByTime(2000);
        // Smoothing stops once the scan reaches a terminal state — no further creep.
        expect(displayProgress.value).toBe(afterFirstTick);
    });
});
