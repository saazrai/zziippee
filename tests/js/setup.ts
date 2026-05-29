import { config } from '@vue/test-utils';
import { defineComponent, h } from 'vue';

// Global mock for usePage accessible in all tests — exported so files can mutate state
export const mockInertiaPage = {
    props: { flash: null, errors: {} },
    url: '/test',
};

// Mock window.Echo (broadcasting is disabled)
Object.defineProperty(global.window, 'Echo', {
    value: {
        join: () => ({
            here: () => {},
            joining: () => {},
            leaving: () => {},
            error: () => {},
            }),
        private: () => ({
            listen: () => {},
            stopListening: () => {},
            }),
        connector: {
            pusher: {
                connection: {
                    state: 'disconnected',
                    bind: () => {},
                    connect: () => {},
                    },
                },
            },
        },
    writable: true,
});

config.global.stubs = {
    Transition: defineComponent({
        props: ['name'],
        template: '<transition-wrapper>',
        }),
    'inertia-link': defineComponent({
        props: ['href'],
        template: '<a :href="href"></a>',
        }),
};

// Mock Inertia usePage globally — all tests get the same mutable reference
vi.mock('@inertiajs/vue3', () => ({
    usePage: vi.fn(() => mockInertiaPage),
}));

export default defineComponent({});
