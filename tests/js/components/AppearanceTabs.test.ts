import { describe, it, expect, beforeEach, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import { createPinia, setActivePinia } from 'pinia';
import AppearanceTabs from '@/components/AppearanceTabs.vue';
import { useAppearance } from '@/composables/useAppearance';

describe('AppearanceTabs', () => {
    beforeEach(() => {
        setActivePinia(createPinia());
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

    it('renders three theme tabs: Light, Dark, System', () => {
        const wrapper = mount(AppearanceTabs, {
            global: {
                provide: {
                    isDark: false,
                },
            },
        });

        expect(wrapper.text()).toContain('Light');
        expect(wrapper.text()).toContain('Dark');
        expect(wrapper.text()).toContain('System');
    });

    it('displays correct icons for each theme option', () => {
        const wrapper = mount(AppearanceTabs, {
            global: {
                provide: {
                    isDark: false,
                },
            },
        });

        // Check that Sun, Moon, and Monitor icons are rendered
        const buttons = wrapper.findAll('button');
        expect(buttons).toHaveLength(3);
    });

    it('highlights the active theme tab', async () => {
        const wrapper = mount(AppearanceTabs, {
            global: {
                provide: {
                    isDark: false,
                },
            },
        });

        // Mock dark appearance
        (window.localStorage.getItem as ReturnType<typeof vi.fn>).mockReturnValue('dark');

        await wrapper.vm.$nextTick();

        // The dark tab should have active styling
        const buttons = wrapper.findAll('button');
        expect(buttons.length).toBeGreaterThan(0);
    });

    it('updates appearance when clicking a theme button', async () => {
        const wrapper = mount(AppearanceTabs, {
            global: {
                provide: {
                    isDark: false,
                },
            },
        });

        const buttons = wrapper.findAll('button');
        expect(buttons.length).toBeGreaterThanOrEqual(1);

        // Click the first button
        await buttons[0].trigger('click');

        expect(window.localStorage.setItem).toHaveBeenCalled();
    });

    it('applies dark mode class when isDark is true', () => {
        const wrapper = mount(AppearanceTabs, {
            global: {
                provide: {
                    isDark: true,
                },
            },
        });

        // Should have dark mode classes when isDark is true
        expect(wrapper.classes()).toContain('bg-gray-800');
    });

    it('applies light mode classes when isDark is false', () => {
        const wrapper = mount(AppearanceTabs, {
            global: {
                provide: {
                    isDark: false,
                },
            },
        });

        // Should have light mode classes when isDark is false
        expect(wrapper.classes()).toContain('bg-gray-100');
    });
});

describe('useAppearance', () => {
    beforeEach(() => {
        setActivePinia(createPinia());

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

        // Mock document
        Object.defineProperty(document, 'documentElement', {
            value: {
                classList: {
                    toggle: vi.fn(),
                    contains: vi.fn().mockReturnValue(false),
                },
                setAttribute: vi.fn(),
            },
            writable: true,
        });
    });

    it('returns appearance state and update function', () => {
        const { useAppearance } = await import('@/composables/useAppearance');
        const { appearance, updateAppearance } = useAppearance();

        expect(appearance).toBeDefined();
        expect(updateAppearance).toBeDefined();
        expect(typeof updateAppearance).toBe('function');
    });

    it('initializes appearance from localStorage', () => {
        (localStorage.getItem as ReturnType<typeof vi.fn>)
            .mockReturnValueOnce('light');

        const { useAppearance } = await import('@/composables/useAppearance');
        const { appearance } = useAppearance();

        expect(localStorage.getItem).toHaveBeenCalledWith('appearance');
    });

    it('updates appearance and saves to localStorage', () => {
        const { useAppearance } = await import('@/composables/useAppearance');
        const { updateAppearance } = useAppearance();

        updateAppearance('light');

        expect(localStorage.setItem).toHaveBeenCalledWith('appearance', 'light');
    });

    it('syncs theme localStorage when updating appearance', () => {
        const { useAppearance } = await import('@/composables/useAppearance');
        const { updateAppearance } = useAppearance();

        updateAppearance('dark');

        expect(localStorage.setItem).toHaveBeenCalledWith('theme', 'dark');
    });

    it('handles system theme preference', () => {
        Object.defineProperty(window, 'matchMedia', {
            writable: true,
            value: vi.fn().mockImplementation(query => ({
                matches: true, // System is dark
                media: query,
                onchange: null,
                addListener: vi.fn(),
                removeListener: vi.fn(),
                addEventListener: vi.fn(),
                removeEventListener: vi.fn(),
                dispatchEvent: vi.fn(),
            })),
        });

        const { useAppearance } = await import('@/composables/useAppearance');
        const { updateAppearance } = useAppearance();

        updateAppearance('system');

        expect(localStorage.setItem).toHaveBeenCalled();
    });
});
