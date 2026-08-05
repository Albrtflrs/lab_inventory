import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

// Use APP_URL for base if set, otherwise fallback to '/'
const base = process.env.APP_URL ? '/' : '/';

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
    base: base,
    server: {
        https: process.env.APP_ENV === 'production',
    },
});