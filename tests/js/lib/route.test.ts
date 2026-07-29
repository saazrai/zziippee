import { afterEach, describe, expect, it } from 'vitest';
import { installGlobalRoute } from '@/lib/route';

describe('installGlobalRoute', () => {
    afterEach(() => {
        // @ts-expect-error cleaning up a test-only global
        delete globalThis.route;
        // @ts-expect-error cleaning up a test-only global
        delete globalThis.Ziggy;
    });

    it('exposes a working route() as a bare global, matching the ambient declaration in types/ziggy.d.ts', () => {
        globalThis.Ziggy = {
            url: 'http://localhost:8000',
            port: 8000,
            defaults: {},
            routes: {
                'settings.two-factor.enable': { uri: 'settings/two-factor/enable', methods: ['POST'] },
            },
        } as unknown as typeof globalThis.Ziggy;

        expect(typeof globalThis.route).toBe('undefined');

        installGlobalRoute();

        expect(typeof globalThis.route).toBe('function');
        expect(globalThis.route('settings.two-factor.enable')).toBe('http://localhost:8000/settings/two-factor/enable');
    });
});
