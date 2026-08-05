import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: 'resources/js/app.js',
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    // Force HTTPS for production assets
    server: {
        https: process.env.APP_ENV === 'production',
    },
    // Use relative paths to avoid protocol issues
    base: process.env.APP_ENV === 'production' ? '/' : '/',
});