import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css',
                'resources/css/frontend.css',
                'resources/css/admin.css',
                'resources/js/app.js',
                'resources/js/admin/login.js',
                'resources/js/admin/admin.js',
                'resources/js/admin/course.js',
                'resources/js/admin/ui-drag.js',
                'resources/js/admin/ui-drag-course-chapter-admin.js',
                'resources/js/frontend/app-course.js',
                'resources/js/frontend/ui-drag.js',
                'resources/js/frontend/ui-drag-course-chapter.js',
                'resources/js/frontend/frontend.js',
                'resources/js/frontend/cart.js',
                'resources/js/frontend/player.js',]
        }),
    ],
});

// 'resources/js/frontend/ui-drag-course-chapter.js', 