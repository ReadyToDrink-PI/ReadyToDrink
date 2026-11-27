import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/css/home.css',
                'resources/css/respiro.css',
                'resources/css/carrossel.css',
                'resources/css/faq-bolhas.css',
                'resources/js/app.js',
                'resources/js/carrossel.js',

                'resources/css/filter.css',
                'resources/css/ecommerce.css',
                'resources/js/ecommerce.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
})