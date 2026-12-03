<?php

namespace App\Http\Controllers;

use App\Models\LaporanKegiatan;
use App\Models\Penyaluran;
use App\Services\RekapBulananService;

class DashboardPublikController extends Controller
{
    public function index(RekapBulananService $rekapService)
    {
        $bulan = now()->month;
        $tahun = now()->year;

        // Mengambil rekap data bulan berjalan
        $rekap = $rekapService->getRekap($bulan, $tahun);

        // Menghitung seluruh laporan kegiatan
        $jumlahLaporan = LaporanKegiatan::count();

        // Mengambil enam laporan kegiatan terbaru
        $laporanTerbaru = LaporanKegiatan::query()
            ->orderByDesc('tanggal')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        // Mengambil enam transaksi penyaluran terbaru.
        // Nama penerima tidak diambil untuk menjaga privasi warga.
        $penyaluranTerbaru = Penyaluran::query()
            ->select([
                'id',
                'tanggal_penyaluran',
                'kategori',
                'jumlah',
            ])
            ->orderByDesc('tanggal_penyaluran')
            ->orderByDesc('id')
            ->take(6)
            ->get();

        return view('dashboard-publik', compact(
            'rekap',
            'jumlahLaporan',
            'laporanTerbaru',
            'penyaluranTerbaru',
            'bulan',
            'tahun'
        ));
    }
}
