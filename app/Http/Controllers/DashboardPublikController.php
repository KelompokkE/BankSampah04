<?php

namespace App\Http\Controllers;

use App\Models\LaporanKegiatan;
use App\Services\RekapBulananService;

class DashboardPublikController extends Controller
{
    public function index(RekapBulananService $rekapService)
    {
        $bulan = now()->month;
        $tahun = now()->year;

        $rekap = $rekapService->getRekap($bulan, $tahun);

        $jumlahLaporan = LaporanKegiatan::count();

        return view('dashboard-publik', compact(
            'rekap',
            'jumlahLaporan',
            'bulan',
            'tahun'
        ));
    }
}
