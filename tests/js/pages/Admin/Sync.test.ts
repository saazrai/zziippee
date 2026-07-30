import { describe, expect, it, vi, afterEach } from 'vitest';
import { flushPromises, mount } from '@vue/test-utils';
import { ref } from 'vue';
import Sync from '@/pages/admin/Sync.vue';

vi.mock('ziggy-js', () => ({
    route: vi.fn((name: string) => `/${name}`),
}));

vi.mock('@inertiajs/vue3', () => ({
    usePage: vi.fn(() => ({ props: { flash: null }, url: '/admin/sync/masters' })),
    router: { reload: vi.fn() },
    Head: { render: () => null },
}));

vi.mock('@/layouts/AdminLayout.vue', () => ({
    default: { template: '<div><slot /></div>' },
}));

vi.mock('@/composables/useTheme', () => ({
    useTheme: () => ({ isAdminDark: ref(false) }),
}));

const mockAxiosPost = vi.fn();
vi.mock('axios', () => ({
    default: {
        post: (...args: unknown[]) => mockAxiosPost(...args),
        get: vi.fn(),
        isAxiosError: () => false,
    },
}));

function emptyDb() {
    return {
        vendors: { count: 0, items: [] },
        courses: { count: 0, items: [] },
        exam_settings: { count: 0, items: [] },
        products: { count: 0, items: [] },
        prices: { count: 0, items: [] },
        product_types: { count: 0, items: [] },
        product_type_links: { count: 0, items: [] },
    };
}

describe('admin Sync page surfaces backend inspection errors', () => {
    afterEach(() => {
        mockAxiosPost.mockReset();
    });

    it('shows an error banner when a sheet fails to authenticate, instead of silently rendering as empty', async () => {
        mockAxiosPost.mockResolvedValue({
            data: {
                db: emptyDb(),
                sheets: {
                    vendors: {
                        sheet_name: 'Vendors',
                        spreadsheet_id: null,
                        tabs: {},
                        error: 'Google service account credentials file not found at: /app/storage/app/google/service-account.json',
                    },
                    courses: { sheet_name: 'Courses', spreadsheet_id: 'abc', tabs: {}, error: null },
                    products: { sheet_name: 'Products', spreadsheet_id: 'abc', tabs: {}, error: null },
                    product_types: { sheet_name: 'Product Types', spreadsheet_id: 'abc', tabs: {}, error: null },
                },
            },
        });

        const wrapper = mount(Sync, { props: { courses: [] } });

        const inspectButton = wrapper.findAll('button').find((b) => b.text().includes('Inspect Drive'));
        expect(inspectButton).toBeTruthy();
        await inspectButton!.trigger('click');
        await flushPromises();

        expect(wrapper.text()).toContain('Google service account credentials file not found');
    });

    it('shows the sheet-level error inside the Google Sheets preview pane instead of a bare "no rows" message', async () => {
        mockAxiosPost.mockResolvedValue({
            data: {
                db: emptyDb(),
                sheets: {
                    vendors: {
                        sheet_name: 'Vendors',
                        spreadsheet_id: null,
                        tabs: {},
                        error: 'Google service account credentials file not found at: /app/storage/app/google/service-account.json',
                    },
                    courses: { sheet_name: 'Courses', spreadsheet_id: 'abc', tabs: {}, error: null },
                    products: { sheet_name: 'Products', spreadsheet_id: 'abc', tabs: {}, error: null },
                    product_types: { sheet_name: 'Product Types', spreadsheet_id: 'abc', tabs: {}, error: null },
                },
            },
        });

        const wrapper = mount(Sync, { props: { courses: [] } });

        const inspectButton = wrapper.findAll('button').find((b) => b.text().includes('Inspect Drive'));
        await inspectButton!.trigger('click');
        await flushPromises();

        const sheetViewToggle = wrapper.findAll('button').find((b) => b.text().includes('Google Sheet'));
        if (sheetViewToggle) {
            await sheetViewToggle.trigger('click');
            await flushPromises();
        }

        expect(wrapper.text()).not.toContain('No rows found in this Google Sheet tab.');
        expect(wrapper.text()).toContain('Google service account credentials file not found');
    });
});
