import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: ['resources/js/app.js', 'resources/css/app.css', 'resources/css/filament/admin/theme.css'],
            refresh: true,
        }),
   
        tailwindcss(),
    ],
     optimizeDeps: {
    esbuildOptions: {
      // ignore les VM internes sur macOS 13
      target: 'es2020',
    }
  },
    server: {
        watch: {
            ignored: ['**/storage/framework/views/**'],
        },
    },
});
