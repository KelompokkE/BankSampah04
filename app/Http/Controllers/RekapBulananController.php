<?php

namespace App\Http\Controllers;

use App\Services\RekapBulananService;
use Illuminate\Http\Request;

class RekapBulananController extends Controller
{
    public function index(Request $request, RekapBulananService $rekapService)
    {
        $validated = $request->validate([
            'bulan' => ['nullable', 'integer', 'between:1,12'],
            'tahun' => ['nullable', 'integer', 'between:2000,2100'],
        ]);

        $bulan = (int) ($validated['bulan'] ?? now()->month);
        $tahun = (int) ($validated['tahun'] ?? now()->year);

        $rekap = $rekapService->getRekap($bulan, $tahun);

        return view('admin.rekap-bulanan', compact(
            'rekap',
            'bulan',
            'tahun'
        ));
    }
}
