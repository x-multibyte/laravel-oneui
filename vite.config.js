import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig({
    build: {
        outDir: 'resources/assets',
        emptyOutDir: false,
        rollupOptions: {
            input: {
                // Main entry point (if you want to bundle custom JS/CSS)
                // 'app': resolve(__dirname, 'resources/js/app.js'),
            },
            output: {
                // Keep original file structure
                entryFileNames: 'js/[name].js',
                chunkFileNames: 'js/[name].js',
                assetFileNames: (assetInfo) => {
                    if (assetInfo.name.endsWith('.css')) {
                        return 'css/[name][extname]';
                    }
                    return 'assets/[name][extname]';
                },
            },
        },
    },
    publicDir: false,
});
