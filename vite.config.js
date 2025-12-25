import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import react from '@vitejs/plugin-react';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/dashboard.jsx'],
            refresh: true,
        }),
        react(),
    ],
    server: {
        cors:true,
        hmr: {
            host: "special-goggles-wwxjxp6p9j629w49-8000.app.github.dev",
            clientPort: 443,
            protocol:'wss',
        },
        
    }

});