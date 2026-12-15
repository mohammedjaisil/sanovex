import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            // Self-hosted at build time: no third-party font requests, metric-matched fallbacks to avoid layout shift.
            fonts: [
                bunny('Hanken Grotesk', {
                    alias: 'text',
                    weights: [400, 500, 600],
                    preload: [{ weight: 400 }, { weight: 600 }],
                }),
                bunny('Newsreader', {
                    alias: 'display-serif',
                    weights: [400, 500],
                    preload: [{ weight: 400 }],
                }),
            ],
        }),
        tailwindcss(),
    ],
    build: {
        cssMinify: true,
        assetsInlineLimit: 2048,
    },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
