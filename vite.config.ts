import vue from '@vitejs/plugin-vue';
import laravel from 'laravel-vite-plugin';
import { defineConfig } from 'vite';
import { fileURLToPath, URL } from 'node:url';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.ts'],
            ssr: 'resources/js/ssr.ts',
            refresh: false,
            }),
        vue({
            include: /\.vue$/,
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                 },
                },
             }),
        ],
    server: {
        host: '127.0.0.1', // Force IPv4 to avoid IPv6 CSP issues
        port: 5173,
        },
    resolve: {
        extensions: ['.vue', '.js', '.ts'],
        // Git uses PascalCase dirs; imports use lowercase. macOS FS hides the mismatch;
        // Linux (Laravel Cloud) needs these aliases (list specifics before `@`).
        alias: [
            {
                find: '@/components',
                replacement: fileURLToPath(
                    new URL('./resources/js/Components', import.meta.url),
                ),
            },
            {
                find: '@/layouts',
                replacement: fileURLToPath(
                    new URL('./resources/js/Layouts', import.meta.url),
                ),
            },
            {
                find: '@/composables',
                replacement: fileURLToPath(
                    new URL('./resources/js/Composables', import.meta.url),
                ),
            },
            {
                find: '@/utils',
                replacement: fileURLToPath(
                    new URL('./resources/js/Utils', import.meta.url),
                ),
            },
            {
                find: '@',
                replacement: fileURLToPath(new URL('./resources/js', import.meta.url)),
            },
        ],
    },
    test: {
        environment: 'jsdom',
        globals: true,
        coverage: {
            provider: 'v8',
            reporter: ['text', 'json', 'html'],
            reportsDirectory: 'tests/coverage',
            include: ['resources/js/**/*'],
            exclude: ['node_modules', 'resources/js/ssr.ts'],
            },
        setupFiles: ['tests/js/setup.ts'],
        environmentOptions: {
            jsdom: {
                resources: 'usable',
                url: 'http://localhost:3000',
               },
           },
       },
});
