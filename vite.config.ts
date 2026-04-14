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
        // Git tracks `Components/`; imports use `@/components/`. Case-insensitive macOS
        // hides the mismatch; Linux (e.g. Laravel Cloud) needs this alias.
        alias: [
            {
                find: '@/components',
                replacement: fileURLToPath(
                    new URL('./resources/js/Components', import.meta.url),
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
