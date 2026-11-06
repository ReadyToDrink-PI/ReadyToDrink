import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css',
                'resources/js/app.js',
                'resources/css/home.css',
                'resources/js/carrossel.js',
                'resources/css/faq.css',
                'resources/css/cart.css',
                'resources/css/filter.css',
                'resources/css/ecommerce.css',
                'resources/js/ecommerce.js',
            ],
            refresh: true,
        }),
        tailwindcss(),
    ],
})