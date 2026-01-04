import {
    defineConfig
} from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from "@tailwindcss/vite";
import react from '@vitejs/plugin-react';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/css/app.css', 'resources/js/app.js'],
            refresh: true,
            input: ['resources/js/main.jsx'], 
            refresh: true,
        }),
        tailwindcss(),
        react(),
    ],
    // server: {
    //     host: '0.0.0.0',
    //     hmr: {
    //         host: 'nondecasyllabic-laquanda-subaxile.ngrok-free.dev', // (tanpa https://)
    //         protocol: 'wss'
    //     },
    //     allowedHosts: [
    //         'nondecasyllabic-laquanda-subaxile.ngrok-free.dev'
    //     ]
    // },
});