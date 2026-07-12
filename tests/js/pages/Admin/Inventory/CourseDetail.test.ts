import { describe, it, expect, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import CourseDetail from '@/pages/Admin/Inventory/CourseDetail.vue';

// Mock @inertiajs/vue3
vi.mock('@inertiajs/vue3', () => ({
    Head: {
        template: '<div />',
    },
    router: {
        post: vi.fn(),
        reload: vi.fn(),
    },
    usePage: vi.fn(() => ({
        props: {},
        url: '/admin/inventory/courses/1',
    })),
}));

// Mock AdminLayout
vi.mock('@/layouts/AdminLayout.vue', () => ({
    default: {
        template: '<div><slot /></div>',
    },
}));

// Mock route helper — CourseDetail.vue imports `route` directly from 'ziggy-js', so this
// must mock that module rather than globalThis.route, otherwise it silently falls through
// to the real ziggy-js implementation, which depends on a `window.Ziggy` global that's only
// populated (and order-dependent) when another test file happens to set it first.
vi.mock('ziggy-js', () => ({
    route: vi.fn((name: string, id?: any) => `/admin/inventory/${name}/${id || ''}`),
}));

describe('CourseDetail.vue', () => {
    const mockCourse = {
        id: 1,
        name: 'CISSP',
        code: 'CISSP-2026',
        slug: 'cissp-2026',
        spreadsheet_id: 'sheet_123',
        is_active: true,
        status: 'Scanned',
        vendor: {
            id: 10,
            name: 'ISC2',
            code: 'ISC2',
        },
    };

    const mockOntologySummary = {
        domains: 5,
        objectives: 10,
        topics: 20,
        concepts: 50,
        supporting_tasks: 0,
        exam_blueprint: 1,
    };

    it('renders cached props and gates action buttons based on worksheet lifecycle', () => {
        const questionWorksheets = [
            {
                id: 101,
                title: 'Domain 1 Questions',
                gid: '111',
                row_count: 50,
                last_scanned_at: '2026-07-11 12:00:00',
                statistics: {
                    rows: 50,
                    mapped: 50,
                    ready: 30,
                    importable: 30,
                    needs_mapping: 0,
                    needs_validation: 20,
                    needs_regeneration: 0,
                    progress: 60,
                },
                can_generate: true,
                can_validate: true,
                can_regenerate: false,
                can_import: true,
                google_sheet_url: 'https://docs.google.com/spreadsheets/d/sheet_123/edit#gid=111',
            },
        ];

        const wrapper = mount(CourseDetail, {
            props: {
                course: mockCourse,
                ontology_summary: mockOntologySummary,
                question_worksheets: questionWorksheets,
            },
        });

        expect(wrapper.text()).toContain('CISSP');
        expect(wrapper.text()).toContain('Domain 1 Questions');
        expect(wrapper.text()).toContain('Generate');
        expect(wrapper.text()).toContain('Validate');
        expect(wrapper.text()).not.toContain('Regenerate');
        expect(wrapper.text()).toContain('Import');
    });

    it('posts to the generate/validate/regenerate routes when their buttons are clicked', async () => {
        const { router } = await import('@inertiajs/vue3');

        const questionWorksheets = [
            {
                id: 202,
                title: 'Domain 2 Questions',
                gid: '222',
                row_count: 30,
                last_scanned_at: null,
                statistics: {
                    rows: 30,
                    mapped: 30,
                    ready: 10,
                    importable: 10,
                    needs_mapping: 0,
                    needs_validation: 10,
                    needs_regeneration: 10,
                    progress: 33,
                },
                can_generate: true,
                can_validate: true,
                can_regenerate: true,
                can_import: true,
                google_sheet_url: 'https://docs.google.com/spreadsheets/d/sheet_123/edit#gid=222',
            },
        ];

        const wrapper = mount(CourseDetail, {
            props: {
                course: mockCourse,
                ontology_summary: mockOntologySummary,
                question_worksheets: questionWorksheets,
            },
        });

        const buttons = wrapper.findAll('button');
        const findByText = (text: string) => buttons.find((b) => b.text().includes(text));

        await findByText('Generate')?.trigger('click');
        expect(router.post).toHaveBeenCalledWith(
            '/admin/inventory/admin.inventory.worksheets.generate/202',
            {},
            expect.any(Object),
        );

        await findByText('Validate')?.trigger('click');
        expect(router.post).toHaveBeenCalledWith(
            '/admin/inventory/admin.inventory.worksheets.validate/202',
            {},
            expect.any(Object),
        );

        await findByText('Regenerate')?.trigger('click');
        expect(router.post).toHaveBeenCalledWith(
            '/admin/inventory/admin.inventory.worksheets.regenerate/202',
            {},
            expect.any(Object),
        );
    });
});
