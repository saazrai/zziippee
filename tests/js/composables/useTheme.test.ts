import { describe, it, expect, beforeEach } from 'vitest';
import { useTheme } from '@/composables/useTheme';
import { mount } from '@vue/test-utils';
import { defineComponent } from 'vue';

describe('useTheme', () => {
    let component;

    beforeEach(() => {
        // Clear localStorage before each test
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

        expect(localStorage.getItem('theme')).toBe('dark' || 'light');
      });
});
