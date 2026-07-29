import { mount } from '@vue/test-utils';
import { beforeEach, describe, expect, it, vi } from 'vitest';
import Compare from '@/pages/admin/catalog/courses/Compare.vue';

const mockAxiosPost = vi.fn(() =>
    Promise.resolve({
        data: {
            error: false,
            sheet: null,
            db: {
                course: { id: 1, name: 'CompTIA Security+', code: 'SY0-701', slug: 'sy0-701' },
                domains: { count: 0, items: [] },
                objectives: { count: 0, items: [] },
                lessons: { count: 0, items: [] },
                topics: { count: 0, items: [] },
                concepts: { count: 0, mapped_count: 0, items: [] },
                supporting_tasks: { count: 0, items: [] },
                questions: { total: 0, published: 0, draft: 0, retired: 0, exam_questions: 0, by_domain: [], by_difficulty: {}, by_bloom: {} },
            },
        },
    }),
);

vi.mock('axios', () => ({ default: { post: (...args: unknown[]) => mockAxiosPost(...args) } }));

vi.mock('@inertiajs/vue3', () => ({
    Link: { template: '<a><slot /></a>' },
}));

vi.mock('@/layouts/AdminLayout.vue', () => ({
    default: { template: '<div><slot /></div>' },
}));

vi.mock('ziggy-js', () => ({
    route: vi.fn((name: string, params?: unknown) => `/admin/${name}/${params ?? ''}`),
}));

describe('admin/catalog/courses/Compare.vue', () => {
    const courses = [
        {
            id: 1,
            vendor_id: 10,
            name: 'CompTIA Security+',
            code: 'SY0-701',
            slug: 'sy0-701',
            vendor: { id: 10, name: 'CompTIA', code: 'COMPTIA' },
            stats: { domains: 5, topics: 20, questions_total: 100, questions_published: 60, questions_draft: 40 },
        },
        {
            id: 2,
            vendor_id: 11,
            name: 'CISSP',
            code: 'CISSP-2026',
            slug: 'cissp-2026',
            vendor: { id: 11, name: 'ISC2', code: 'ISC2' },
            stats: { domains: 8, topics: 0, questions_total: 0, questions_published: 0, questions_draft: 0 },
        },
    ];

    beforeEach(() => {
        mockAxiosPost.mockClear();
    });

    it('renders a status card per course with its db-only stat counts', () => {
        const wrapper = mount(Compare, {
            props: { courses, initialCourseId: null },
        });

        expect(wrapper.text()).toContain('CompTIA Security+');
        expect(wrapper.text()).toContain('SY0-701');
        expect(wrapper.text()).toContain('CISSP');
        // Domains / Topics / Ready MCQs counts for the first course card
        expect(wrapper.text()).toContain('60/100');
    });

    it('selecting a course card fetches its comparison details from Google Sheets', async () => {
        const wrapper = mount(Compare, {
            props: { courses, initialCourseId: null },
        });

        const cards = wrapper.findAll('button').filter((b) => b.text().includes('SY0-701'));
        expect(cards.length).toBeGreaterThan(0);

        await cards[0].trigger('click');
        await flushPromises();

        expect(mockAxiosPost).toHaveBeenCalledWith(
            expect.stringContaining('admin.sync.courses.run'),
            expect.objectContaining({ sheet_name: 'SY0-701' }),
        );
        expect(wrapper.text()).toContain('CompTIA Security+');
    });
});

function flushPromises() {
    return new Promise((resolve) => setTimeout(resolve, 0));
}
