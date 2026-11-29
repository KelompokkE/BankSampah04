<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use App\Models\Penimbangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PenimbanganController extends Controller
{
    // Menampilkan halaman penimbangan atau JSON untuk API
    public function index(Request $request)
    {
        $penimbangan = Penimbangan::with('jenisSampah')
            ->orderBy('tanggal', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data penimbangan berhasil diambil.',
                'data' => $penimbangan,
            ]);
        }

        $jenisSampah = JenisSampah::orderBy('nama')->get();

        $totalBerat = $penimbangan->sum('berat');
        $totalNilai = $penimbangan->sum('total');
        $totalTransaksi = $penimbangan->count();

        return view('admin.penimbangan.index', compact(
            'penimbangan',
            'jenisSampah',
            'totalBerat',
            'totalNilai',
            'totalTransaksi'
        ));
    }

    // Menambahkan data penimbangan
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis_sampah_id' => [
                'required',
                'integer',
                'exists:jenis_sampahs,id',
            ],
            'berat' => ['required', 'numeric', 'gt:0'],
        ]);

        $penimbangan = DB::transaction(function () use ($validated) {
            $jenisSampah = JenisSampah::where('aktif', true)
                ->whereKey($validated['jenis_sampah_id'])
                ->lockForUpdate()
                ->first();

            if (!$jenisSampah) {
                throw ValidationException::withMessages([
                    'jenis_sampah_id' =>
                        'Jenis sampah sudah dinonaktifkan atau tidak tersedia.',
                ]);
            }

            $harga = $jenisSampah->harga_per_kg;
            $total = (float) $validated['berat'] * (float) $harga;

            return Penimbangan::create([
                'tanggal' => $validated['tanggal'],
                'jenis_sampah_id' => $jenisSampah->id,
                'berat' => $validated['berat'],
                'harga_per_kg' => $harga,
                'total' => $total,
            ]);
        });

        if (!$request->expectsJson()) {
            return redirect()
                ->route('admin.penimbangan.index')
                ->with('success', 'Data penimbangan berhasil ditambahkan.');
        }

        return response()->json([
            'success' => true,
            'message' => 'Data penimbangan berhasil ditambahkan.',
            'data' => $penimbangan->load('jenisSampah'),
        ], 201);
    }

    // Mengubah data penimbangan
    public function update(Request $request, Penimbangan $penimbangan)
    {
        $validated = $request->validate([
            'tanggal' => ['required', 'date'],
            'jenis_sampah_id' => [
                'required',
                'integer',
                'exists:jenis_sampahs,id',
            ],
            'berat' => ['required', 'numeric', 'gt:0'],
        ]);

        $penimbangan = DB::transaction(function () use ($validated, $penimbangan) {
            $jenisSampah = JenisSampah::whereKey($validated['jenis_sampah_id'])
                ->lockForUpdate()
                ->first();

            if (!$jenisSampah) {
                throw ValidationException::withMessages([
                    'jenis_sampah_id' => 'Jenis sampah tidak ditemukan.',
                ]);
            }

            if (
                (int) $penimbangan->jenis_sampah_id !== (int) $jenisSampah->id
                && !$jenisSampah->aktif
            ) {
                throw ValidationException::withMessages([
                    'jenis_sampah_id' =>
                        'Jenis sampah yang dipilih sudah dinonaktifkan.',
                ]);
            }

            $penimbangan->tanggal = $validated['tanggal'];
            $penimbangan->jenis_sampah_id = $jenisSampah->id;
            $penimbangan->berat = $validated['berat'];

            if ($penimbangan->isDirty('jenis_sampah_id')) {
                $penimbangan->harga_per_kg = $jenisSampah->harga_per_kg;
            }

            $penimbangan->total =
                (float) $penimbangan->berat *
                (float) $penimbangan->harga_per_kg;

            $penimbangan->save();

            return $penimbangan;
        });

        if (!$request->expectsJson()) {
            return redirect()
                ->route('admin.penimbangan.index')
                ->with('success', 'Data penimbangan berhasil diperbarui.');
        }

        return response()->json([
            'success' => true,
            'message' => 'Data penimbangan berhasil diperbarui.',
            'data' => $penimbangan->load('jenisSampah'),
        ]);
    }

    // Menghapus data penimbangan
    public function destroy(Request $request, Penimbangan $penimbangan)
    {
        $penimbangan->delete();

        if (!$request->expectsJson()) {
            return redirect()
                ->route('admin.penimbangan.index')
                ->with('success', 'Data penimbangan berhasil dihapus.');
        }

        return response()->json([
            'success' => true,
            'message' => 'Data penimbangan berhasil dihapus.',
        ]);
    }
}
