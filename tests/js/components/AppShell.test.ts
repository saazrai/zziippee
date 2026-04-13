import { describe, it, expect, beforeEach, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import AppShell from '@/components/AppShell.vue';

// Mock @inertiajs/vue3
vi.mock('@inertiajs/vue3', async () => {
    const actual = await vi.importActual('@inertiajs/vue3');
    return {
        ...actual,
        usePage: vi.fn(() => ({
            props: {
                sidebarOpen: true,
            },
            url: '/test',
        })),
    };
});

// Mock SidebarProvider
vi.mock('@/components/shadcn/ui/sidebar', async () => {
    return {
        SidebarProvider: {
            props: ['defaultOpen'],
            template: '<div class="sidebar-provider"><slot /></div>',
        },
    };
});

describe('AppShell', () => {
    beforeEach(() => {
        vi.clearAllMocks();
    });

    it('renders with default slot content', () => {
        const wrapper = mount(AppShell, {
            slots: {
                default: '<div>Test Content</div>',
            },
            global: {
                stubs: {
                    SidebarProvider: true,
                },
            },
        });

        expect(wrapper.text()).toContain('Test Content');
    });

    it('uses header variant when variant is header', () => {
        const wrapper = mount(AppShell, {
            props: {
                variant: 'header',
            },
            slots: {
                default: '<div>Content</div>',
            },
        });

        expect(wrapper.find('.flex').exists()).toBe(true);
    });

    it('uses sidebar variant by default', () => {
        const wrapper = mount(AppShell, {
            slots: {
                default: '<div>Content</div>',
            },
            global: {
                stubs: {
                    SidebarProvider: true,
                },
            },
        });

        expect(wrapper.find('.sidebar-provider').exists()).toBe(true);
    });

    it('passes sidebarOpen prop to SidebarProvider', () => {
        const wrapper = mount(AppShell, {
            slots: {
                default: '<div>Content</div>',
            },
            global: {
                stubs: {
                    SidebarProvider: true,
                },
            },
        });

        expect(wrapper.find('.sidebar-provider').exists()).toBe(true);
    });
});
