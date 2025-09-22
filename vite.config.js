import { defineConfig } from "vite";
import laravel from "laravel-vite-plugin";

export default defineConfig({
    plugins: [
        laravel({
            input: [
                'resources/css/tailwind.css',
                "resources/css/app.css",
                "resources/js/app.js",
                "resources/js/dashboard/home.js",
                "resources/js/dashboard/donate.js",
                'resources/js/dashboard/donasi.explore.js',
                'resources/images/favicon.png',
                'resources/images/icon-education.svg',
                'resources/images/icon-health.svg',
                'resources/images/icon-economy.svg',
                'resources/images/icon-charity.svg',
                'resources/images/icon-economy.svg',
                'resources/images/icon-dakwah.svg',
                'resources/images/fg.svg',
                'resources/images/logo.svg',
            ],
            refresh: true,
        }),
    ],
    base: '/php8.2/bismillah/public/',
    build: {
        rollupOptions: {
            output: {
                assetFileNames: 'assets/[name].[ext]',
            },
        },
    },
    
});
