import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import vuePlugin from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
        vuePlugin({
            template: {
                transformAssetUrls: {
                    base: null,
                    includeAbsolute: false,
                },
            },
        }),
    ],
    resolve: {
        alias: {
            '@': '/resources/js',
        },
    },
    // Add server configuration for Docker
    // server: {
    //     host: '0.0.0.0', // Important: Bind to all interfaces
    //     port: 5173,
    //     hmr: {
    //         host: 'localhost',
    //         port: 5173,
    //         protocol: 'ws',
    //     },
    //     watch: {
    //         usePolling: true, // Required for Docker file watching
    //         interval: 100,
    //     },
    //     strictPort: true,
    // },
    // build: {
    //     outDir: 'public/build',
    //     manifest: 'manifest.json',
    //     rollupOptions: {
    //         input: ['resources/css/app.css', 'resources/js/app.js'],
    //     }
    // },
});
