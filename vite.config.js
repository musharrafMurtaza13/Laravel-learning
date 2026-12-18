import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';
import Fonts from 'unplugin-fonts/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
        tailwindcss(),
        Fonts({
            bunny: {
                families: [
                    {
                        name: 'Fraunces',
                        weights: [600, 700],
                    },
                    {
                        name: 'Instrument Sans',
                        weights: [400, 500, 600, 700],
                    },
                ],
            },
        }),
    ],
});