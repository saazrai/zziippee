import { describe, it, expect, beforeEach, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import Dashboard from '@/pages/Dashboard.vue';

// Mock @inertiajs/vue3
vi.mock('@inertiajs/vue3', async () => {
    const actual = await vi.importActual('@inertiajs/vue3');
    return {
        ...actual,
        usePage: vi.fn(() => ({
            props: {
                auth: {
                    user: {
                        id: 1,
                        name: 'Test User',
                        email: 'test@example.com',
                    },
                },
                dashboardStats: {
                    totalCourses: 5,
                    completedCourses: 2,
                    totalEnrollments: 10,
                    pendingEnrollments: 3,
                },
            },
            url: '/dashboard',
        })),
        Link: {
            props: ['href'],
            template: '<a :href="href"><slot /></a>',
        },
    };
});

describe('Dashboard', () => {
    beforeEach(() => {
        vi.clearAllMocks();

        // Mock localStorage
        vi.stubGlobal('localStorage', {
            getItem: vi.fn(),
            setItem: vi.fn(),
            removeItem: vi.fn(),
        });

        // Mock matchMedia
        Object.defineProperty(window, 'matchMedia', {
            writable: true,
            value: vi.fn().mockImplementation(query => ({
                matches: false,
                media: query,
                onchange: null,
                addListener: vi.fn(),
                removeListener: vi.fn(),
                addEventListener: vi.fn(),
                removeEventListener: vi.fn(),
                dispatchEvent: vi.fn(),
            })),
        });
    });

    it('renders dashboard heading', () => {
        const wrapper = mount(Dashboard);

        expect(wrapper.text()).toContain('Dashboard');
    });

    it('displays user greeting with name', () => {
        const wrapper = mount(Dashboard);

        expect(wrapper.text()).toContain('Test User');
    });

    it('displays total courses count', () => {
        const wrapper = mount(Dashboard);

        expect(wrapper.text()).toContain('5');
    });

    it('displays completed courses count', () => {
        const wrapper = mount(Dashboard);

        expect(wrapper.text()).toContain('2');
    });

    it('displays total enrollments count', () => {
        const wrapper = mount(Dashboard);

        expect(wrapper.text()).toContain('10');
    });

    it('displays pending enrollments count', () => {
        const wrapper = mount(Dashboard);

        expect(wrapper.text()).toContain('3');
    });

    it('renders stats cards container', () => {
        const wrapper = mount(Dashboard);

        // Should have stats cards section
        expect(wrapper.find('[data-cy="stats-card"]').exists() ||
               wrapper.findAll('[class*="card"]').length).toBeGreaterThan(0);
    });

    it('renders action buttons', () => {
        const wrapper = mount(Dashboard);

        // Check for common dashboard action buttons
        expect(wrapper.text()).toMatch(/explore|browse|courses/i);
    });

    it('handles missing user gracefully', async () => {
        const { usePage } = await import('@inertiajs/vue3');
        const mockPage = usePage();

        mockPage.props = {
            auth: { user: null },
            dashboardStats: {
                totalCourses: 0,
                completedCourses: 0,
                totalEnrollments: 0,
                pendingEnrollments: 0,
            },
        };

        const wrapper = mount(Dashboard);

        expect(wrapper.exists()).toBe(true);
    });

    it('handles empty stats gracefully', async () => {
        const { usePage } = await import('@inertiajs/vue3');
        const mockPage = usePage();

        mockPage.props = {
            auth: {
                user: { id: 1, name: 'User', email: 'user@test.com' },
            },
            dashboardStats: null,
        };

        const wrapper = mount(Dashboard);

        expect(wrapper.exists()).toBe(true);
    });
});
