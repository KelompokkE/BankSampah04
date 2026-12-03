import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';
import { bunny } from 'laravel-vite-plugin/fonts';
import tailwindcss from '@tailwindcss/vite';

export default defineConfig({
    plugins: [
        laravel({
            input: [
          'resources/css/app.css',
          'resources/js/app.js',
          'resources/css/dashboard-publik.css',
          'resources/js/dashboard-publik.js',
                'resources/css/dashboard-admin.css',
                'resources/js/dashboard-admin.js',
                'resources/css/nasabah.css',
'resources/js/nasabah.js',
'resources/css/pengumpulan.css',
'resources/js/pengumpulan.js',
'resources/css/jenis-sampah.css',
'resources/js/jenis-sampah.js',
                'resources/css/penimbangan.css',
                'resources/js/penimbangan.js',
                'resources/css/rekap-bulanan.css',
                'resources/js/rekap-bulanan.js',
                'resources/css/penyaluran.css',
                'resources/js/penyaluran.js',
                'resources/css/laporan-kegiatan.css',
                'resources/js/laporan-kegiatan.js',
],
            refresh: true,
            fonts: [
                bunny('Instrument Sans', {
                    weights: [400, 500, 600],
                }),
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
