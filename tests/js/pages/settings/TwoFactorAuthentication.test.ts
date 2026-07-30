import { afterEach, describe, expect, it, vi } from 'vitest';
import { flushPromises, mount } from '@vue/test-utils';
import { PinInput } from '@/components/shadcn/ui/pin-input';
import { installGlobalRoute } from '@/lib/route';
import TwoFactorAuthentication from '@/pages/settings/TwoFactorAuthentication.vue';

// Deliberately NOT mocking 'ziggy-js' here: this page calls the bare `route()` global
// (declared in types/ziggy.d.ts) instead of importing it, same as most pages in the app.
// The test wires globalThis.route the same way app.ts does in production, to prove that
// wiring is actually required — and sufficient — for the page to work.
const mockConfirmForm = { code: '', errors: {} as Record<string, string>, processing: false, post: vi.fn(), reset: vi.fn() };
const mockDisableForm = { current_password: '', errors: {} as Record<string, string>, processing: false, delete: vi.fn(), reset: vi.fn() };

vi.mock('@inertiajs/vue3', () => ({
    usePage: vi.fn(() => ({ props: { flash: null }, url: '/test' })),
    useForm: vi.fn((initial: Record<string, unknown>) => {
        if ('code' in initial) return mockConfirmForm;
        if ('current_password' in initial) return mockDisableForm;
        return { ...initial, errors: {}, processing: false, post: vi.fn(), put: vi.fn(), delete: vi.fn(), reset: vi.fn() };
    }),
    Head: { render: () => null },
}));

const mockAxiosPost = vi.fn();
vi.mock('axios', () => ({ default: { post: (...args: unknown[]) => mockAxiosPost(...args) } }));

// Stub at the module level (not just config.global.stubs) — MainLayout's <script setup>
// reads localStorage eagerly via useTheme(), which jsdom doesn't support in this suite,
// and a static `import MainLayout from ...` in the page always evaluates that module
// regardless of render-time stubs.
vi.mock('@/layouts/MainLayout.vue', () => ({ default: { template: '<div><slot /></div>' } }));
vi.mock('@/layouts/Settings/Layout.vue', () => ({ default: { template: '<div><slot /></div>' } }));

const globalConfig = {};

describe('TwoFactorAuthentication enable flow', () => {
    afterEach(() => {
        // @ts-expect-error cleaning up a test-only global
        delete globalThis.route;
        // @ts-expect-error cleaning up a test-only global
        delete globalThis.Ziggy;
        mockAxiosPost.mockReset();
        mockConfirmForm.code = '';
        mockConfirmForm.post.mockReset();
    });

    it('posts to the resolved settings.two-factor.enable URL when the global route() is wired like app.ts does it', async () => {
        globalThis.Ziggy = {
            url: 'http://localhost:8000',
            port: 8000,
            defaults: {},
            routes: {
                'settings.two-factor.enable': { uri: 'settings/two-factor/enable', methods: ['POST'] },
            },
        } as unknown as typeof globalThis.Ziggy;
        installGlobalRoute();

        mockAxiosPost.mockResolvedValue({ data: { svg: '<svg></svg>', secret: 'SECRET123' } });

        const wrapper = mount(TwoFactorAuthentication, { props: { enabled: false, hasPassword: true }, global: globalConfig });

        await wrapper.find('#enroll_current_password').setValue('correct-password');
        await wrapper.find('form').trigger('submit.prevent');
        await flushPromises();

        expect(mockAxiosPost).toHaveBeenCalledWith('http://localhost:8000/settings/two-factor/enable', {
            current_password: 'correct-password',
        });
        expect(wrapper.text()).toContain('SECRET123');
    });

    it('throws "route is not defined" if the global route() is never wired (reproduces the real bug)', async () => {
        const wrapper = mount(TwoFactorAuthentication, { props: { enabled: false, hasPassword: true }, global: globalConfig });

        await wrapper.find('#enroll_current_password').setValue('correct-password');
        await wrapper.find('form').trigger('submit.prevent');
        await flushPromises();

        expect(mockAxiosPost).not.toHaveBeenCalled();
        expect(wrapper.text()).toContain('Unable to start two-factor enrollment');
    });

    it('renders the confirm step as 6 pin boxes and assembles them into confirmForm.code', async () => {
        globalThis.Ziggy = {
            url: 'http://localhost:8000',
            port: 8000,
            defaults: {},
            routes: {
                'settings.two-factor.enable': { uri: 'settings/two-factor/enable', methods: ['POST'] },
            },
        } as unknown as typeof globalThis.Ziggy;
        installGlobalRoute();
        mockAxiosPost.mockResolvedValue({ data: { svg: '<svg></svg>', secret: 'SECRET123' } });

        const wrapper = mount(TwoFactorAuthentication, { props: { enabled: false, hasPassword: true }, global: globalConfig });
        await wrapper.find('#enroll_current_password').setValue('correct-password');
        await wrapper.find('form').trigger('submit.prevent');
        await flushPromises();

        const pinInputs = wrapper.findAllComponents(PinInput);
        expect(pinInputs).toHaveLength(1);
        expect(wrapper.findAll('input[aria-label^="pin input"]')).toHaveLength(6);

        await pinInputs[0].vm.$emit('update:modelValue', ['1', '2', '3', '4', '5', '6']);

        expect(mockConfirmForm.code).toBe('123456');
    });

    it('skips the password field and posts without current_password for an oauth-only user', async () => {
        globalThis.Ziggy = {
            url: 'http://localhost:8000',
            port: 8000,
            defaults: {},
            routes: {
                'settings.two-factor.enable': { uri: 'settings/two-factor/enable', methods: ['POST'] },
            },
        } as unknown as typeof globalThis.Ziggy;
        installGlobalRoute();
        mockAxiosPost.mockResolvedValue({ data: { svg: '<svg></svg>', secret: 'SECRET123' } });

        const wrapper = mount(TwoFactorAuthentication, { props: { enabled: false, hasPassword: false }, global: globalConfig });

        expect(wrapper.find('#enroll_current_password').exists()).toBe(false);

        await wrapper.find('form').trigger('submit.prevent');
        await flushPromises();

        expect(mockAxiosPost).toHaveBeenCalledWith('http://localhost:8000/settings/two-factor/enable', {
            current_password: '',
        });
        expect(wrapper.text()).toContain('SECRET123');
    });
});
