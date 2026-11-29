<?php

namespace App\Http\Controllers;

use App\Models\Nasabah;
use App\Models\Pengumpulan;
use App\Models\JenisSampah;
use App\Models\Penimbangan;
use App\Models\LaporanKegiatan;
use App\Services\RekapBulananService;

class DashboardAdminController extends Controller
{
    public function index(RekapBulananService $rekapService)
    {
        $bulan = now()->month;
        $tahun = now()->year;

        $rekap = $rekapService->getRekap($bulan, $tahun);

        $jumlahNasabah = Nasabah::count();
        $jumlahPengumpulan = Pengumpulan::count();
        $jumlahJenisSampah = JenisSampah::count();
        $jumlahPenimbangan = Penimbangan::count();
        $jumlahLaporan = LaporanKegiatan::count();

        return view('admin.dashboard', compact(
            'rekap',
            'bulan',
            'tahun',
            'jumlahNasabah',
            'jumlahPengumpulan',
            'jumlahJenisSampah',
            'jumlahPenimbangan',
            'jumlahLaporan'
        ));
    }
}
