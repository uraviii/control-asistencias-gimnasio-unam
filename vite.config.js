import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
        }),
    ],

    /* server: {
        host: '172.20.125.215', // <-- ¡TU IP DE RED AQUÍ!
        port: 5173,
    } */
});
