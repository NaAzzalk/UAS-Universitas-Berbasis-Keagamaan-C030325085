import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Lora', {
                    weights: [400, 600, 700],
                    styles: ['normal', 'italic'],
                    fallbacks: ['Georgia', 'Times New Roman', 'serif'],
                    optimizedFallbacks: false,
                    preload: [
                        { weight: 700, style: 'normal' },
                        { weight: 600, style: 'normal' },
                    ],
                }),
                bunny('Plus Jakarta Sans', {
                    weights: [400, 500, 600, 700],
                    fallbacks: ['ui-sans-serif', 'system-ui', 'sans-serif'],
                    optimizedFallbacks: false,
                    preload: [
                        { weight: 400, style: 'normal' },
                        { weight: 600, style: 'normal' },
                    ],
                }),
            ],
        }),
        tailwindcss(),
    ],
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
