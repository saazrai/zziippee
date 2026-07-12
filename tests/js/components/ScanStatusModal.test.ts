import { describe, it, expect, beforeEach, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import ScanStatusModal from '@/Components/Inventory/ScanStatusModal.vue';
import { reactive, ref, nextTick } from 'vue';

const mockScanState = reactive({
    scanId: 101,
    level: 'worksheet',
    status: 'running',
    stage: 'scanning_worksheets',
    message: 'Scanning spreadsheets...',
    progress: 45,
    stats: null as Record<string, any> | null,
    error: null as string | null,
    started_at: null as string | null,
});

const mockIsPolling = ref(false);
const mockDisplayProgress = ref(45);

vi.mock('@/composables/useScanStatus', () => ({
    useScanStatus: () => ({
        state: mockScanState,
        isPolling: mockIsPolling,
        displayProgress: mockDisplayProgress,
    }),
}));

describe('ScanStatusModal', () => {
    beforeEach(() => {
        mockScanState.scanId = 101;
        mockScanState.status = 'running';
        mockScanState.stage = 'scanning_worksheets';
        mockScanState.message = 'Scanning spreadsheets...';
        mockScanState.progress = 45;
        mockScanState.stats = null;
        mockScanState.error = null;
        mockScanState.started_at = null;
        mockIsPolling.value = false;
        mockDisplayProgress.value = 45;
    });

    it('renders scan status modal with mapped stage label and the smoothed progress value', () => {
        mockDisplayProgress.value = 52;

        const wrapper = mount(ScanStatusModal, {
            props: {
                show: true,
                scanId: 101,
                title: 'Test Scan Status',
            },
            global: {
                stubs: {
                    Modal: {
                        template: '<div><slot /></div>',
                    },
                },
            },
        });

        expect(wrapper.text()).toContain('Test Scan Status');
        expect(wrapper.text()).toContain('Scan ID #101');
        expect(wrapper.text()).toContain('Scanning worksheets...');
        expect(wrapper.text()).toContain('52%');

        const bar = wrapper.find('[data-testid="scan-progress-bar"]');
        expect(bar.attributes('style')).toContain('width: 52%');
    });

    it('falls back to the raw message, then a generic label, when stage is unmapped or null', () => {
        mockScanState.stage = null;
        mockScanState.message = 'Custom status text';

        let wrapper = mount(ScanStatusModal, {
            props: { show: true, scanId: 101 },
            global: { stubs: { Modal: { template: '<div><slot /></div>' } } },
        });
        expect(wrapper.text()).toContain('Custom status text');

        mockScanState.message = null;
        wrapper = mount(ScanStatusModal, {
            props: { show: true, scanId: 101 },
            global: { stubs: { Modal: { template: '<div><slot /></div>' } } },
        });
        expect(wrapper.text()).toContain('Working...');
    });

    it('renders statistics grid when stats are present', () => {
        mockScanState.status = 'completed';
        mockScanState.progress = 100;
        mockScanState.stats = {
            worksheets: 12,
            rows: 340,
        };

        const wrapper = mount(ScanStatusModal, {
            props: {
                show: true,
                scanId: 101,
            },
            global: {
                stubs: {
                    Modal: {
                        template: '<div><slot /></div>',
                    },
                },
            },
        });

        expect(wrapper.text()).toContain('Scan Results');
        expect(wrapper.text()).toContain('Worksheets');
        expect(wrapper.text()).toContain('12');
        expect(wrapper.text()).toContain('Rows');
        expect(wrapper.text()).toContain('340');
    });

    it('shows error banner and a Retry button when status is failed, emitting retry on click', async () => {
        mockScanState.status = 'failed';
        mockScanState.error = 'Google Drive API timeout';

        const wrapper = mount(ScanStatusModal, {
            props: {
                show: true,
                scanId: 101,
            },
            global: {
                stubs: {
                    Modal: {
                        template: '<div><slot /></div>',
                    },
                },
            },
        });

        expect(wrapper.text()).toContain('Scan failed');
        expect(wrapper.text()).toContain('Google Drive API timeout');

        const retryButton = wrapper.findAll('button').find((b) => b.text().includes('Retry'));
        expect(retryButton).toBeTruthy();

        await retryButton!.trigger('click');
        expect(wrapper.emitted('retry')).toHaveLength(1);
    });

    it('does not show a Retry button while queued/running or completed', () => {
        mockScanState.status = 'running';
        let wrapper = mount(ScanStatusModal, {
            props: { show: true, scanId: 101 },
            global: { stubs: { Modal: { template: '<div><slot /></div>' } } },
        });
        expect(wrapper.findAll('button').some((b) => b.text().includes('Retry'))).toBe(false);

        mockScanState.status = 'completed';
        mockScanState.stats = { worksheets: 5 };
        wrapper = mount(ScanStatusModal, {
            props: { show: true, scanId: 101 },
            global: { stubs: { Modal: { template: '<div><slot /></div>' } } },
        });
        expect(wrapper.findAll('button').some((b) => b.text().includes('Retry'))).toBe(false);
    });

    it('shows a ticking elapsed time while queued/running', async () => {
        vi.useFakeTimers();
        const now = new Date();
        vi.setSystemTime(now);
        mockScanState.status = 'running';
        mockScanState.started_at = now.toISOString();

        const wrapper = mount(ScanStatusModal, {
            props: { show: true, scanId: 101 },
            global: { stubs: { Modal: { template: '<div><slot /></div>' } } },
        });

        await nextTick();
        expect(wrapper.text()).toMatch(/0:00/);

        vi.advanceTimersByTime(3000);
        await nextTick();

        expect(wrapper.text()).toMatch(/0:0[2-4]/);

        vi.useRealTimers();
    });
});
