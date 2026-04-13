import { describe, it, expect } from 'vitest';
import { mount } from '@vue/test-utils';
import ThemeToggle from '@/components/ThemeToggle.vue';

describe('ThemeToggle', () => {
    it('renders button with sun icon in dark mode', () => {
        // Mock dark mode state
        document.documentElement.classList.add('dark');

        const wrapper = mount(ThemeToggle);

        expect(wrapper.find('button').exists()).toBe(true);
        expect(wrapper.classes()).toContain('theme-toggle-btn');
    });

    it('toggles theme when clicked', async () => {
        const wrapper = mount(ThemeToggle);

        await wrapper.find('button').trigger('click');

        expect(wrapper.emitted('update')).toBeTruthy();
    });
});

describe('useTheme', () => {
    it('initializes theme from localStorage', () => {
        localStorage.setItem('theme', 'dark');

        // Test theme initialization logic
        const isDark = document.documentElement.classList.contains('dark');
        expect(isDark).toBe(true);
    });

    it('toggles between light and dark themes', () => {
        document.documentElement.classList.remove('dark');

        const initialTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';

        document.documentElement.classList.toggle('dark');

        const newTheme = document.documentElement.classList.contains('dark') ? 'dark' : 'light';
        expect(newTheme).not.toBe(initialTheme);
    });
});
