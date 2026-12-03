<?php

namespace App\Http\Controllers;

use App\Models\Pengumpulan;
use App\Models\Nasabah;
use App\Models\JenisSampah;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class PengumpulanController extends Controller
{
    public function index(Request $request)
    {
        $pengumpulan = Pengumpulan::with([
            'nasabah',
            'detailPengumpulans.jenisSampah',
        ])
            ->orderByDesc('tanggal_pengumpulan')
            ->orderByDesc('id')
            ->get();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data pengumpulan berhasil diambil.',
                'data' => $pengumpulan,
            ]);
        }

        return view('admin.pengumpulan.index', [
            'nasabah' => Nasabah::orderBy('nama')->get(),
            'jenisSampah' => JenisSampah::where('aktif', true)
                ->orderBy('nama')
                ->get(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nasabah_id' => ['required', 'exists:nasabahs,id'],
            'tanggal_pengumpulan' => ['required', 'date'],
            'detail' => ['required', 'array', 'min:1'],
            'detail.*.jenis_sampah_id' => [
                'required',
                'distinct',
                Rule::exists('jenis_sampahs', 'id')->where('aktif', true),
            ],
            'detail.*.berat' => ['required', 'numeric', 'gt:0'],
        ]);

        $pengumpulan = DB::transaction(function () use ($validated) {
            $pengumpulan = Pengumpulan::create([
                'nasabah_id' => $validated['nasabah_id'],
                'tanggal_pengumpulan' => $validated['tanggal_pengumpulan'],
            ]);

            foreach ($validated['detail'] as $item) {
                $pengumpulan->detailPengumpulans()->create([
                    'jenis_sampah_id' => $item['jenis_sampah_id'],
                    'berat' => $item['berat'],
                ]);
            }

            return $pengumpulan;
        });

        $pengumpulan->load([
            'nasabah',
            'detailPengumpulans.jenisSampah',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data pengumpulan berhasil ditambahkan.',
            'data' => $pengumpulan,
        ], 201);
    }

    public function update(Request $request, Pengumpulan $pengumpulan)
    {
        $validated = $request->validate([
            'nasabah_id' => ['required', 'exists:nasabahs,id'],
            'tanggal_pengumpulan' => ['required', 'date'],
            'detail' => ['required', 'array', 'min:1'],
            'detail.*.jenis_sampah_id' => [
                'required',
                'distinct',
                Rule::exists('jenis_sampahs', 'id')->where('aktif', true),
            ],
            'detail.*.berat' => ['required', 'numeric', 'gt:0'],
        ]);

        DB::transaction(function () use ($validated, $pengumpulan) {
            $pengumpulan->update([
                'nasabah_id' => $validated['nasabah_id'],
                'tanggal_pengumpulan' => $validated['tanggal_pengumpulan'],
            ]);

            // Ganti detail berdasarkan isian terbaru.
            $pengumpulan->detailPengumpulans()->delete();

            foreach ($validated['detail'] as $item) {
                $pengumpulan->detailPengumpulans()->create([
                    'jenis_sampah_id' => $item['jenis_sampah_id'],
                    'berat' => $item['berat'],
                ]);
            }
        });

        $pengumpulan->load([
            'nasabah',
            'detailPengumpulans.jenisSampah',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Data pengumpulan berhasil diperbarui.',
            'data' => $pengumpulan,
        ]);
    }

    public function destroy(Pengumpulan $pengumpulan)
    {
        // Detail ikut terhapus melalui relasi cascade di database.
        $pengumpulan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data pengumpulan berhasil dihapus.',
        ]);
    }

    public function riwayatNasabah(Request $request, Nasabah $nasabah)
    {
        $pengumpulan = $nasabah->pengumpulans()
            ->with('detailPengumpulans.jenisSampah')
            ->orderByDesc('tanggal_pengumpulan')
            ->orderByDesc('id')
            ->get();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Riwayat pengumpulan nasabah berhasil diambil.',
                'data' => [
                    'nasabah' => $nasabah,
                    'riwayat' => $pengumpulan,
                ],
            ]);
        }

        return view('admin.nasabah.riwayat', [
            'nasabah' => $nasabah,
            'riwayat' => $pengumpulan,
        ]);
    }
}