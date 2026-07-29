import { route } from 'ziggy-js';

/**
 * ZiggyVue only exposes route() via Vue's globalProperties/provide, which <script setup>
 * code can't reach outside the template. Most pages call the bare `route()` declared as a
 * global in types/ziggy.d.ts, so it must actually be assigned on globalThis at runtime.
 */
export function installGlobalRoute(): void {
    globalThis.route = route;
}
