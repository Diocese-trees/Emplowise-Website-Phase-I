import { defineConfig } from 'vite';
import { resolve } from 'path';

export default defineConfig({
  publicDir: false,
  build: {
    outDir: 'public/build',
    emptyOutDir: true,
    manifest: false,
    rollupOptions: {
      input: resolve(__dirname, 'resources/js/motion.js'),
      output: {
        entryFileNames: 'motion.js',
        format: 'iife',
      },
    },
  },
});
