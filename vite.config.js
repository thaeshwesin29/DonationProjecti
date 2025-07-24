// vite.config.js
import { defineConfig, loadEnv } from 'vite';              // ✅ This line is required!
import laravel from 'laravel-vite-plugin';

export default defineConfig(({ mode }) => {
    const env = loadEnv(mode, process.cwd(), '');

    return {
        server: {
            host: '0.0.0.0',
            port: parseInt(env.VITE_PORT || '5173'),       // Uses .env VITE_PORT
            strictPort: true,
            hmr: {
                host: env.VITE_DEV_HOST || 'localhost',
                port: parseInt(env.VITE_PORT || '5173'),
            },
            watch: {
                usePolling: true,
            },
        },
        plugins: [
            laravel({
                input: ['resources/css/app.css', 'resources/js/app.js'],
                refresh: true,
            }),
        ],
    };
});
