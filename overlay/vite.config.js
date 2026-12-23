import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.js'],
            refresh: true,
        }),
        vue({
            template: {
                transformAssetUrls: { base: null, includeAbsolute: false },
            },
        }),
    ],
    server: {
        host: '0.0.0.0',          // listen inside the container
        port: 5173,
        origin: 'http://localhost:5173', // address your browser uses
        cors: true,
        watch: { usePolling: true },
    },
});
