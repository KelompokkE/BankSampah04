<?php

namespace App\Services;

use App\Models\Pengumpulan;
use App\Models\Penimbangan;
use App\Models\Penyaluran;
use Illuminate\Support\Facades\DB;

class RekapBulananService
{
    public function getRekap(int $bulan, int $tahun): array
    {
        // Rekap pengumpulan
        $pengumpulan = Pengumpulan::query()
            ->whereMonth('tanggal_pengumpulan', $bulan)
            ->whereYear('tanggal_pengumpulan', $tahun);

        $jumlahPengumpulan = (clone $pengumpulan)->count();

        $totalBeratPengumpulan = DB::table('detail_pengumpulans')
            ->join(
                'pengumpulans',
                'detail_pengumpulans.pengumpulan_id',
                '=',
                'pengumpulans.id'
            )
            ->whereMonth('pengumpulans.tanggal_pengumpulan', $bulan)
            ->whereYear('pengumpulans.tanggal_pengumpulan', $tahun)
            ->sum('detail_pengumpulans.berat');

        $rincianPengumpulan = DB::table('detail_pengumpulans')
            ->join(
                'pengumpulans',
                'detail_pengumpulans.pengumpulan_id',
                '=',
                'pengumpulans.id'
            )
            ->join(
                'jenis_sampahs',
                'detail_pengumpulans.jenis_sampah_id',
                '=',
                'jenis_sampahs.id'
            )
            ->whereMonth('pengumpulans.tanggal_pengumpulan', $bulan)
            ->whereYear('pengumpulans.tanggal_pengumpulan', $tahun)
            ->select(
                'jenis_sampahs.id',
                'jenis_sampahs.nama',
                DB::raw('SUM(detail_pengumpulans.berat) as total_berat')
            )
            ->groupBy('jenis_sampahs.id', 'jenis_sampahs.nama')
            ->orderBy('jenis_sampahs.nama')
            ->get();

        // Rekap penimbangan
        $penimbangan = Penimbangan::query()
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);

        $jumlahPenimbangan = (clone $penimbangan)->count();
        $totalBeratPenimbangan = (clone $penimbangan)->sum('berat');
        $totalNilaiPenimbangan = (clone $penimbangan)->sum('total');

        $rincianPenimbangan = DB::table('penimbangans')
            ->join(
                'jenis_sampahs',
                'penimbangans.jenis_sampah_id',
                '=',
                'jenis_sampahs.id'
            )
            ->whereMonth('penimbangans.tanggal', $bulan)
            ->whereYear('penimbangans.tanggal', $tahun)
            ->select(
                'jenis_sampahs.id',
                'jenis_sampahs.nama',
                DB::raw('SUM(penimbangans.berat) as total_berat'),
                DB::raw('SUM(penimbangans.total) as total_nilai')
            )
            ->groupBy('jenis_sampahs.id', 'jenis_sampahs.nama')
            ->orderBy('jenis_sampahs.nama')
            ->get();

        // Rekap penyaluran dana
        $penyaluran = Penyaluran::query()
            ->whereMonth('tanggal_penyaluran', $bulan)
            ->whereYear('tanggal_penyaluran', $tahun);

        $jumlahPenyaluran = (clone $penyaluran)->count();
        $totalDanaPenyaluran = (clone $penyaluran)->sum('jumlah');

        $jumlahPenerima = (clone $penyaluran)
            ->distinct()
            ->count('nama_penerima');

        $rincianPenyaluran = (clone $penyaluran)
            ->select(
                'kategori',
                DB::raw('COUNT(*) as jumlah_transaksi'),
                DB::raw('SUM(jumlah) as total_dana')
            )
            ->groupBy('kategori')
            ->orderBy('kategori')
            ->get();

        return [
            'bulan' => $bulan,
            'tahun' => $tahun,

            'pengumpulan' => [
                'jumlah_transaksi' => $jumlahPengumpulan,
                'total_berat' => (float) $totalBeratPengumpulan,
                'rincian' => $rincianPengumpulan,
            ],

            'penimbangan' => [
                'jumlah_transaksi' => $jumlahPenimbangan,
                'total_berat' => (float) $totalBeratPenimbangan,
                'total_nilai' => (float) $totalNilaiPenimbangan,
                'rincian' => $rincianPenimbangan,
            ],

            'penyaluran' => [
                'jumlah_transaksi' => $jumlahPenyaluran,
                'jumlah_penerima' => $jumlahPenerima,
                'total_dana' => (float) $totalDanaPenyaluran,
                'rincian' => $rincianPenyaluran,
            ],
        ];
    }
}
