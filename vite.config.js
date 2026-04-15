import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
  server: {
    host: '0.0.0.0',   // expose container ke host
    port: 5173,
    strictPort: true,
    cors: true,         // penting agar browser bisa load CSS/JS dari container
    hmr: {
      host: 'localhost', // host browser
      protocol: 'ws',
    },
  },
  plugins: [
    laravel({
      input: ['resources/css/app.css', 'resources/js/app.js'],
      refresh: true,
    }),
  ],
});
