import { afterEach, describe, expect, it, vi } from 'vitest';
import { flushPromises, mount } from '@vue/test-utils';
import { PinInput } from '@/components/shadcn/ui/pin-input';
import TwoFactorChallenge from '@/pages/auth/TwoFactorChallenge.vue';

vi.mock('ziggy-js', () => ({
    route: vi.fn((name: string) => `/${name}`),
}));

const mockForm = {
    code: '',
    recovery_code: '',
    errors: {} as Record<string, string>,
    processing: false,
    post: vi.fn(),
    reset: vi.fn(),
    clearErrors: vi.fn(),
};

vi.mock('@inertiajs/vue3', () => ({
    usePage: vi.fn(() => ({ props: { flash: null }, url: '/test' })),
    useForm: vi.fn(() => mockForm),
    Head: { render: () => null },
}));

vi.mock('@/layouts/AuthLayout.vue', () => ({
    default: { template: '<div><slot /></div>' },
}));

describe('TwoFactorChallenge authenticator code input', () => {
    afterEach(() => {
        mockForm.code = '';
        mockForm.post.mockReset();
    });

    it('renders 6 separate pin boxes instead of a single text field', () => {
        const wrapper = mount(TwoFactorChallenge);

        expect(wrapper.findAll('input[aria-label^="pin input"]')).toHaveLength(6);
    });

    it('assembles the 6 pin-box values (as Ziggy/radix-vue delivers them) into form.code', async () => {
        const wrapper = mount(TwoFactorChallenge);

        await wrapper.findComponent(PinInput).vm.$emit('update:modelValue', ['1', '2', '3', '4', '5', '6']);

        expect(mockForm.code).toBe('123456');
    });

    it('submits automatically once all 6 digits are entered', async () => {
        const wrapper = mount(TwoFactorChallenge);

        await wrapper.findComponent(PinInput).vm.$emit('complete', ['1', '2', '3', '4', '5', '6']);
        await flushPromises();

        expect(mockForm.post).toHaveBeenCalledWith('/two-factor.challenge.store', expect.any(Object));
    });
});
