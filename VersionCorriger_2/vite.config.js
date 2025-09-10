import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import vue from '@vitejs/plugin-vue';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.js'],
            refresh: true,
        }),
        vue(),
    ],
    resolve: {
        alias: {
            vue: 'vue/dist/vue.esm-bundler.js',
            '@': '/resources',
            '@assets': '/resources/assets'
        }
    },
    build: {
        outDir: 'public/build',
        manifest: 'manifest.json',
        emptyOutDir: true,
        rollupOptions: {
            input: {
                app: 'resources/js/app.js'
            },
            external: (id) => {
                // Exclure tous les assets statiques
                return id.startsWith('/assets/') || 
                       id.includes('.png') || 
                       id.includes('.jpg') || 
                       id.includes('.svg') || 
                       id.includes('.gif');
            },
            output: {
                manualChunks: undefined,
            }
        }
    }
});
