import { describe, it, expect, beforeEach, vi } from 'vitest';
import { shallowMount, flushPromises } from '@vue/test-utils';
import ImportPage from '@/pages/admin/questions/Import.vue';

vi.mock('ziggy-js', () => ({
    route: vi.fn((name: string) => `/admin/content/questions/import/${name}`),
}));

vi.mock('@inertiajs/vue3', () => ({
    usePage: vi.fn(() => ({ props: { flash: null, errors: {} }, url: '/test' })),
    Link: { props: ['href', 'method', 'as'], template: '<a :href="href"><slot /></a>' },
}));

vi.mock('@/composables/useToast', () => ({
    useToast: () => ({ addToast: vi.fn() }),
}));

const mockAxiosPost = vi.fn();
const mockAxiosGet = vi.fn();

vi.stubGlobal('axios', { post: mockAxiosPost, get: mockAxiosGet });
vi.stubGlobal('EventSource', class {
    addEventListener() {}
    close() {}
});

const globalConfig = {
    stubs: {
        AdminLayout: { template: '<div><slot /></div>' },
        InlineFlashMessage: true,
        Button: { props: ['type', 'variant', 'size', 'disabled'], template: '<button :type="type" :disabled="disabled"><slot /></button>' },
        Link: { props: ['href'], template: '<a :href="href"><slot /></a>' },
        Loader2: { template: '<span class="loader2-icon" />' },
        Upload: true, Download: true, FileCheck: true,
        FileSpreadsheet: true, FileText: true, ChevronLeft: true,
        X: true, CheckCircle: true, AlertCircle: true,
        DropdownMenu: true, DropdownMenuTrigger: true,
        DropdownMenuContent: true, DropdownMenuItem: true,
        DropdownMenuSeparator: true, DropdownMenuLabel: true,
        Avatar: true, AvatarImage: true, AvatarFallback: true,
    },
};

const sampleCourses = [
    { id: 1, code: 'CISSP (2024)', name: 'Certified Information Systems Security Professional (2024)' },
    { id: 2, code: 'SY0-701', name: 'CompTIA Security+ (SY0-701)' },
];

describe('QuestionImport — Google Sheets sync section', () => {
    beforeEach(() => {
        vi.clearAllMocks();
    });

    it('pre-fills the spreadsheet name input when a course is selected', async () => {
        const wrapper = shallowMount(ImportPage, {
            props: { courses: sampleCourses },
            global: globalConfig,
        });

        await wrapper.find('#course-select').setValue('CISSP (2024)');

        expect((wrapper.find('#spreadsheet-name').element as HTMLInputElement).value).toBe('CISSP (2024)');
    });

    it('POSTs to the sync endpoint with the entered spreadsheet and sheet names', async () => {
        mockAxiosPost.mockResolvedValueOnce({ data: { importId: 'test-uuid-123' } });

        const wrapper = shallowMount(ImportPage, { global: globalConfig });

        await wrapper.find('#spreadsheet-name').setValue('courses.cissp');
        await wrapper.find('#sheet-name').setValue('MCQs');

        const syncBtn = wrapper.findAll('button').find((b) => b.text().includes('Sync from Google Sheets'));
        await syncBtn!.trigger('click');
        await flushPromises();

        expect(mockAxiosPost).toHaveBeenCalledWith(
            expect.stringContaining('sync-from-sheets'),
            expect.objectContaining({
                spreadsheet_name: 'courses.cissp',
                sheet_name: 'MCQs',
            }),
            expect.any(Object),
        );
    });

    it('shows "Connecting..." on the button while the sync request is in progress', async () => {
        let resolvePost!: (v: unknown) => void;
        mockAxiosPost.mockReturnValueOnce(new Promise((r) => { resolvePost = r; }));

        const wrapper = shallowMount(ImportPage, { global: globalConfig });

        await wrapper.find('#spreadsheet-name').setValue('CISSP (2024)');
        const syncBtn = wrapper.findAll('button').find((b) => b.text().includes('Sync from Google Sheets'));
        await syncBtn!.trigger('click');
        await wrapper.vm.$nextTick();

        expect(wrapper.text()).toContain('Connecting...');

        resolvePost({ data: { importId: 'test-uuid-123' } });
        await flushPromises();
    });

    it('displays the error message when the sync request fails', async () => {
        mockAxiosPost.mockRejectedValueOnce({
            response: { data: { message: 'Spreadsheet "missing-sheet" not found in Drive.' } },
        });

        const wrapper = shallowMount(ImportPage, { global: globalConfig });

        await wrapper.find('#spreadsheet-name').setValue('missing-sheet');
        const syncBtn = wrapper.findAll('button').find((b) => b.text().includes('Sync from Google Sheets'));
        await syncBtn!.trigger('click');
        await flushPromises();

        expect(wrapper.text()).toContain('Spreadsheet "missing-sheet" not found in Drive.');
    });

    it('clears the previous error before each new sync attempt', async () => {
        mockAxiosPost.mockRejectedValueOnce({ response: { data: { message: 'First error' } } });
        mockAxiosPost.mockResolvedValueOnce({ data: { importId: 'ok-uuid' } });

        const wrapper = shallowMount(ImportPage, { global: globalConfig });

        await wrapper.find('#spreadsheet-name').setValue('some-sheet');
        const syncBtn = wrapper.findAll('button').find((b) => b.text().includes('Sync from Google Sheets'));
        await syncBtn!.trigger('click');
        await flushPromises();
        expect(wrapper.text()).toContain('First error');

        await syncBtn!.trigger('click');
        await wrapper.vm.$nextTick();
        expect(wrapper.text()).not.toContain('First error');

        await flushPromises();
    });
});
