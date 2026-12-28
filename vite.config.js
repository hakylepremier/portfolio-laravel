import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { local } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/css/filament/admin/theme.css', 'resources/js/app.js'],
            assets: ['resources/images/**'],
            refresh: true,
            fonts: [
                // Variable fonts: one file holds every weight, and Inter also adapts to the text size.
                local('Inter', {
                    variants: [
                        {
                            src: 'node_modules/@fontsource-variable/inter/files/inter-latin-opsz-normal.woff2',
                            weight: '100 900',
                        },
                    ],
                }),
                local('JetBrains Mono', {
                    variants: [
                        {
                            src: 'node_modules/@fontsource-variable/jetbrains-mono/files/jetbrains-mono-latin-wght-normal.woff2',
                            weight: '100 800',
                        },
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
