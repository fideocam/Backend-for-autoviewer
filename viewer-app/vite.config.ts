import { defineConfig } from 'vite';
import react from '@vitejs/plugin-react';

/**
 * During `npm run dev`, proxy API/XML/images to a local PHP server, e.g.:
 *   php -S 127.0.0.1:8080 -t .
 * from the repository root (no VITE_API_BASE needed).
 */
export default defineConfig({
  plugins: [react()],
  base: './',
  build: {
    outDir: '../viewer',
    emptyOutDir: true,
  },
  server: {
    proxy: {
      '/api': { target: 'http://127.0.0.1:8080', changeOrigin: true },
      '/gallerydata.php': { target: 'http://127.0.0.1:8080', changeOrigin: true },
      '/images': { target: 'http://127.0.0.1:8080', changeOrigin: true },
    },
  },
});
