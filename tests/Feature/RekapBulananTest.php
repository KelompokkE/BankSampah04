<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\Nasabah;
use App\Models\JenisSampah;
use App\Models\Pengumpulan;
use App\Models\Penimbangan;
use App\Models\Penyaluran;
use App\Services\RekapBulananService;
use Illuminate\Foundation\Testing\RefreshDatabase;

class RekapBulananTest extends TestCase
{
    use RefreshDatabase;

    public function test_rekap_bulanan_menghitung_pengumpulan_dan_penimbangan(): void
    {
        // Membuat nasabah
        $nasabah = Nasabah::create([
            'kode_nasabah' => 'NSB-001',
            'nama' => 'Budi Santoso',
            'alamat' => 'Jl. Cikokol No. 10',
            'rt' => '01',
        ]);

        // Membuat jenis sampah
        $kardus = JenisSampah::create([
            'nama' => 'Kardus',
            'harga_per_kg' => 2000,
            'aktif' => true,
        ]);

        $botol = JenisSampah::create([
            'nama' => 'Botol Plastik',
            'harga_per_kg' => 3500,
            'aktif' => true,
        ]);

        // Pengumpulan pada November 2026
        $pengumpulan = Pengumpulan::create([
            'nasabah_id' => $nasabah->id,
            'tanggal_pengumpulan' => '2026-11-15',
        ]);

        $pengumpulan->detailPengumpulans()->createMany([
            [
                'jenis_sampah_id' => $kardus->id,
                'berat' => 5,
            ],
            [
                'jenis_sampah_id' => $botol->id,
                'berat' => 3,
            ],
        ]);

        // Pengumpulan pada bulan Oktober, tidak boleh ikut dihitung
        $pengumpulanOktober = Pengumpulan::create([
            'nasabah_id' => $nasabah->id,
            'tanggal_pengumpulan' => '2026-10-20',
        ]);

        $pengumpulanOktober->detailPengumpulans()->create([
            'jenis_sampah_id' => $kardus->id,
            'berat' => 100,
        ]);

        // Penimbangan pada November 2026
        Penimbangan::create([
            'tanggal' => '2026-11-08',
            'jenis_sampah_id' => $kardus->id,
            'berat' => 5,
            'harga_per_kg' => 2000,
            'total' => 10000,
        ]);

        Penimbangan::create([
            'tanggal' => '2026-11-10',
            'jenis_sampah_id' => $botol->id,
            'berat' => 4,
            'harga_per_kg' => 3500,
            'total' => 14000,
        ]);

        // Penimbangan pada bulan Oktober, tidak boleh ikut dihitung
        Penimbangan::create([
            'tanggal' => '2026-10-12',
            'jenis_sampah_id' => $kardus->id,
            'berat' => 100,
            'harga_per_kg' => 2000,
            'total' => 200000,
        ]);

        // Penyaluran pada November 2026
        Penyaluran::create([
            'tanggal_penyaluran' => '2026-11-12',
            'nama_penerima' => 'Ibu Siti',
            'kategori' => 'Janda',
            'jumlah' => 100000,
        ]);

        Penyaluran::create([
            'tanggal_penyaluran' => '2026-11-18',
            'nama_penerima' => 'Bapak Ahmad',
            'kategori' => 'Dhuafa',
            'jumlah' => 50000,
        ]);

        Penyaluran::create([
            'tanggal_penyaluran' => '2026-11-25',
            'nama_penerima' => 'Ibu Siti',
            'kategori' => 'Janda',
            'jumlah' => 25000,
        ]);

        // Penyaluran bulan Oktober tidak boleh ikut dihitung
        Penyaluran::create([
            'tanggal_penyaluran' => '2026-10-20',
            'nama_penerima' => 'Bapak Budi',
            'kategori' => 'Dhuafa',
            'jumlah' => 200000,
        ]);

        // Menjalankan perhitungan rekap setelah semua data dibuat
        $rekap = app(RekapBulananService::class)
            ->getRekap(11, 2026);

        // Memeriksa hasil pengumpulan
        $this->assertEquals(1, $rekap['pengumpulan']['jumlah_transaksi']);
        $this->assertEquals(8, $rekap['pengumpulan']['total_berat']);

        // Memeriksa hasil penimbangan
        $this->assertEquals(2, $rekap['penimbangan']['jumlah_transaksi']);
        $this->assertEquals(9, $rekap['penimbangan']['total_berat']);
        $this->assertEquals(24000, $rekap['penimbangan']['total_nilai']);

        $this->assertEquals(3, $rekap['penyaluran']['jumlah_transaksi']);
        $this->assertEquals(2, $rekap['penyaluran']['jumlah_penerima']);
        $this->assertEquals(175000, $rekap['penyaluran']['total_dana']);

        $this->assertEquals(
            125000,
            $rekap['penyaluran']['rincian']->firstWhere('kategori', 'Janda')->total_dana
        );

        $this->assertEquals(
            50000,
            $rekap['penyaluran']['rincian']->firstWhere('kategori', 'Dhuafa')->total_dana
        );
    }
}

