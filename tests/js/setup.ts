import { config } from '@vue/test-utils';
import { createInertiaApp } from 'vue-test-utils';
import { defineComponent } from 'vue';

// Mock Ziggy for testing
global.route = (name: string, params?: object): string => {
    return `/route/${name}`;
};

// Mock Inertia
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

// Mock window.Echo for WebSocket tests
global.window.Echo = {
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
};

export default defineComponent({});
