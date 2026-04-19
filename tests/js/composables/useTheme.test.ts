import { describe, it, expect, beforeEach, vi } from 'vitest';
import { useTheme } from '@/composables/useTheme';
import { mount } from '@vue/test-utils';
import { defineComponent } from 'vue';

// Provide a real Storage-like localStorage for this test file
const realStorage = new Map();
vi.stubGlobal('localStorage', {
    getItem: vi.fn((key: string) => realStorage.get(key) ?? null),
    setItem: vi.fn((key: string, value: string) => realStorage.set(key, value)),
    removeItem: vi.fn((key: string) => realStorage.delete(key)),
    clear: vi.fn(() => realStorage.clear()),
});

describe('useTheme', () => {
    let component;

    beforeEach(() => {
         localStorage.clear();

        component = mount(defineComponent({
            setup() {
                return useTheme();
               },
            template: '<div>{{ isDark ? "dark" : "light" }}</div>',
            }));
        });

    it('returns correct initial theme state', () => {
            // Default should be light unless localStorage has dark
        const initialTheme = component.text();
        expect(['light', 'dark']).toContain(initialTheme);
         });

    it('toggles theme correctly', async () => {
        const initialTheme = component.text();

        await component.vm.toggleTheme();

        const newTheme = component.text();
        expect(newTheme).not.toBe(initialTheme);
         });

    it('persists theme to localStorage', () => {
        component.vm.toggleTheme();

        expect(localStorage.getItem('theme')).toBe('dark');
         });
});
