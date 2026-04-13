import { describe, it, expect, beforeEach, vi, afterEach } from 'vitest';
import { mount } from '@vue/test-utils';
import FlashMessage from '@/components/FlashMessage.vue';

// Mock usePage from @inertiajs/vue3
vi.mock('@inertiajs/vue3', async () => {
    const actual = await vi.importActual('@inertiajs/vue3');
    return {
        ...actual,
        usePage: vi.fn(() => ({
            props: {
                flash: null,
                errors: {},
            },
            url: '/test',
        })),
    };
});

describe('FlashMessage', () => {
    beforeEach(() => {
        vi.clearAllMocks();
        vi.useFakeTimers();
    });

    afterEach(() => {
        vi.useRealTimers();
    });

    it('does not show message initially', () => {
        const wrapper = mount(FlashMessage);

        expect(wrapper.find('.flash-message').exists()).toBe(false);
    });

    it('shows success message when flash status is success', async () => {
        const { usePage } = await import('@inertiajs/vue3');
        const mockPage = usePage();

        mockPage.props = {
            flash: { message: 'Success!', status: 'success' },
            errors: {},
            url: '/test',
        };

        const wrapper = mount(FlashMessage);

        await vi.advanceTimersByTime(100);

        expect(wrapper.find('.flash-message').exists()).toBe(true);
        expect(wrapper.classes()).toContain('bg-green-600');
    });

    it('shows error message when there are validation errors', async () => {
        const { usePage } = await import('@inertiajs/vue3');
        const mockPage = usePage();

        mockPage.props = {
            flash: { message: 'Validation failed', status: 'error' },
            errors: { email: 'Email is required' },
            url: '/test',
        };

        const wrapper = mount(FlashMessage);

        await vi.advanceTimersByTime(100);

        expect(wrapper.find('.flash-message').exists()).toBe(true);
        expect(wrapper.classes()).toContain('bg-red-600');
    });

    it('applies correct color class for success type', () => {
        const { usePage } = await import('@inertiajs/vue3');
        const mockPage = usePage();

        mockPage.props = {
            flash: { message: 'Success!', status: 'success' },
            errors: {},
            url: '/test',
        };

        const wrapper = mount(FlashMessage);

        expect(wrapper.classes()).toContain('bg-green-600');
    });

    it('applies correct color class for error type', () => {
        const { usePage } = await import('@inertiajs/vue3');
        const mockPage = usePage();

        mockPage.props = {
            flash: { message: 'Error occurred', status: 'error' },
            errors: {},
            url: '/test',
        };

        const wrapper = mount(FlashMessage);

        expect(wrapper.classes()).toContain('bg-red-600');
    });

    it('applies correct color class for info type', () => {
        const { usePage } = await import('@inertiajs/vue3');
        const mockPage = usePage();

        mockPage.props = {
            flash: { message: 'Info message', status: 'info' },
            errors: {},
            url: '/test',
        };

        const wrapper = mount(FlashMessage);

        expect(wrapper.classes()).toContain('bg-blue-600');
    });

    it('closes when close button is clicked', async () => {
        const { usePage } = await import('@inertiajs/vue3');
        const mockPage = usePage();

        mockPage.props = {
            flash: { message: 'Test message', status: 'success' },
            errors: {},
            url: '/test',
        };

        const wrapper = mount(FlashMessage);

        await vi.advanceTimersByTime(100);

        const closeButton = wrapper.find('button');
        await closeButton.trigger('click');

        expect(wrapper.find('.flash-message').exists()).toBe(false);
    });

    it('hides automatically after duration', async () => {
        const { usePage } = await import('@inertiajs/vue3');
        const mockPage = usePage();

        mockPage.props = {
            flash: { message: 'Auto-hide message', status: 'success' },
            errors: {},
            url: '/test',
        };

        const wrapper = mount(FlashMessage);

        await vi.advanceTimersByTime(4000);

        expect(wrapper.find('.flash-message').exists()).toBe(false);
    });

    it('does not show on pages with inline flash message', async () => {
        const { usePage } = await import('@inertiajs/vue3');
        const mockPage = usePage();

        mockPage.props = {
            flash: { message: 'Test message', status: 'success' },
            errors: {},
            url: '/admin/content/questions/import',
        };

        const wrapper = mount(FlashMessage);

        await vi.advanceTimersByTime(100);

        expect(wrapper.find('.flash-message').exists()).toBe(false);
    });

    it('displays error details when validation errors exist', async () => {
        const { usePage } = await import('@inertiajs/vue3');
        const mockPage = usePage();

        mockPage.props = {
            flash: { message: 'Validation failed', status: 'error' },
            errors: { email: 'Email is required', password: 'Password too short' },
            url: '/test',
        };

        const wrapper = mount(FlashMessage);

        await vi.advanceTimersByTime(100);

        expect(wrapper.text()).toContain('Email is required');
        expect(wrapper.text()).toContain('Password too short');
    });

    it('progress bar width decreases over time', async () => {
        const { usePage } = await import('@inertiajs/vue3');
        const mockPage = usePage();

        mockPage.props = {
            flash: { message: 'Test', status: 'success' },
            errors: {},
            url: '/test',
        };

        const wrapper = mount(FlashMessage);

        await vi.advanceTimersByTime(100);
        const initialProgress = wrapper.find('.toast-progress').element.getAttribute('style');

        await vi.advanceTimersByTime(2000);
        const laterProgress = wrapper.find('.toast-progress').element.getAttribute('style');

        // Progress should decrease over time
        expect(initialProgress).not.toBe(laterProgress);
    });
});
