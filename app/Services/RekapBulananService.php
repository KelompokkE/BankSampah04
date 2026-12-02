<?php

namespace App\Services;

use App\Models\Pengumpulan;
use App\Models\Penimbangan;
use Illuminate\Support\Facades\DB;

class RekapBulananService
{
    public function getRekap(int $bulan, int $tahun): array
    {
        // Menghitung seluruh transaksi pengumpulan pada bulan terpilih
        $pengumpulan = Pengumpulan::query()
            ->whereMonth('tanggal_pengumpulan', $bulan)
            ->whereYear('tanggal_pengumpulan', $tahun);

        $jumlahPengumpulan = (clone $pengumpulan)->count();

        // Menghitung total berat berdasarkan rincian pengumpulan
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

        // Menghitung berat berdasarkan jenis sampah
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

        // Mengambil transaksi penimbangan pada bulan terpilih
        $penimbangan = Penimbangan::query()
            ->whereMonth('tanggal', $bulan)
            ->whereYear('tanggal', $tahun);

        $jumlahPenimbangan = (clone $penimbangan)->count();

        // Menghitung total berat penimbangan
        $totalBeratPenimbangan = (clone $penimbangan)
            ->sum('berat');

        // Menghitung total nilai rupiah berdasarkan harga historis
        $totalNilaiPenimbangan = (clone $penimbangan)
            ->sum('total');

        // Rincian penimbangan berdasarkan jenis sampah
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

            // Akan dihubungkan setelah fitur penyaluran tersedia
            'penyaluran' => [
                'jumlah_transaksi' => 0,
                'total_berat' => 0,
                'rincian' => [],
            ],
        ];
    }
}
