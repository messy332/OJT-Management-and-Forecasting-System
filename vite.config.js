import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/app.css', 
                'resources/js/app.js',
                'resources/js/crops-create.js',
                'resources/js/crops-edit.js',
                'resources/js/farmers-create.js'
            ],
            refresh: true,
        }),
    ],
});
