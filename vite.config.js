import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

// Шрифти завантажуються з Bunny Fonts (GDPR-дружня альтернатива Google Fonts).
// subsets: ['latin', 'cyrillic'] — без кирилиці українські літери
// відображалися б системним шрифтом.
const subsets = ['latin', 'latin-ext', 'cyrillic', 'cyrillic-ext'];

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            fonts: [
                bunny('Geologica', { weights: [300, 400, 500, 600], subsets }),
                bunny('Unbounded', { weights: [500, 700, 800], subsets }),
                bunny('Martian Mono', { weights: [400, 500, 700], subsets }),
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
