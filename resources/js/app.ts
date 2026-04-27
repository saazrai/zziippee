import './bootstrap';
import '../css/app.css';
import '../css/theme.css';
import '../css/neo-theme.css';

import { createInertiaApp, router } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import type { DefineComponent } from 'vue';
import { createApp, h } from 'vue';
import { ZiggyVue } from 'ziggy-js';
import { createPinia } from 'pinia';
import { initializeTheme } from './config/theme';

const appName = import.meta.env.VITE_APP_NAME || 'Laravel';
const discoveredPages = import.meta.glob<DefineComponent>([
    './pages/**/*.vue',
    '!./pages/**/* 2.vue',
    '!./pages/**/* 2/**/*.vue',
    '!./pages/**/*.disabled',
]);

const pages = {
    ...discoveredPages,
    './pages/admin/master/ai-providers/Index.vue': () => import('./pages/admin/master/ai-providers/Index.vue'),
    './pages/admin/study-notes/CourseWorkspace.vue': () => import('./pages/admin/study-notes/CourseWorkspace.vue'),
    './pages/admin/questions/Preview.vue': () => import('./pages/admin/questions/Preview.vue'),
};

function syncZiggyFromPage(ziggy: unknown): void {
    if (ziggy && typeof ziggy === 'object') {
        globalThis.Ziggy = ziggy as typeof globalThis.Ziggy;
    }
}

function applyAdminThemeFromPage(page: { component?: string } | undefined): void {
    const component = page?.component?.toLowerCase() ?? '';
    const isAdminPage = component.startsWith('admin/');

    if (!isAdminPage) {
        document.documentElement.removeAttribute('data-admin-theme');
        return;
    }

    // Hard-coded for now: always use neo theme on admin routes.
    document.documentElement.setAttribute('data-admin-theme', 'neo');
}

createInertiaApp({
    title: (title) => (title ? `${title} - ${appName}` : appName),
    resolve: (name) => {
        // For V1, exclude certain admin pages that aren't ready yet
        const excludedPages = [
            'admin/Analytics/Dashboard',
            'admin/Telescope',
            'admin/Diagnostics/Quality/Index'
        ];

        if (excludedPages.includes(name)) {
            console.warn(`Page ${name} is not available in V1`);
            return resolvePageComponent('./pages/Admin/Dashboard.vue', pages);
        }
        
        const requestedPath = `./pages/${name}.vue`;
        const resolvedPath = pages[requestedPath]
            ? requestedPath
            : Object.keys(pages).find((key) => key.toLowerCase() === requestedPath.toLowerCase());

        if (!resolvedPath) {
            throw new Error(`Page not found: ${requestedPath}`);
        }

        return resolvePageComponent(resolvedPath, pages);
    },
    setup({ el, App, props, plugin }) {
        syncZiggyFromPage(props.initialPage.props.ziggy);
        applyAdminThemeFromPage(props.initialPage);

        router.on('success', (event) => {
            syncZiggyFromPage(event.detail.page.props.ziggy);
            applyAdminThemeFromPage(event.detail.page);
        });

        const pinia = createPinia();

        createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(pinia)
            .use(ZiggyVue)
            .mount(el);
    },
    // Inertia progress uses inline <style> and element.style (blocked by strict CSP style-src)
    progress: false,
});

// This will set light / dark mode on page load...
initializeTheme();
