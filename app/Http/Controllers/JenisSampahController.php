<?php

namespace App\Http\Controllers;

use App\Models\JenisSampah;
use Illuminate\Http\Request;

class JenisSampahController extends Controller
{
    // Menampilkan halaman dan data jenis sampah
    public function index(Request $request)
    {
        $jenisSampah = JenisSampah::orderBy('nama')->get();

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Data jenis sampah berhasil diambil.',
                'data' => $jenisSampah,
            ]);
        }

        $totalJenis = $jenisSampah->count();
        $totalAktif = $jenisSampah->where('aktif', true)->count();
        $totalNonaktif = $jenisSampah->where('aktif', false)->count();

        return view('admin.jenis-sampah.index', compact(
            'jenisSampah',
            'totalJenis',
            'totalAktif',
            'totalNonaktif'
        ));
    }

    // Menambahkan jenis sampah
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                'unique:jenis_sampahs,nama',
            ],
            'harga_per_kg' => ['required', 'numeric', 'min:0'],
        ]);

        $jenisSampah = JenisSampah::create([
            'nama' => $validated['nama'],
            'harga_per_kg' => $validated['harga_per_kg'],
            'aktif' => true,
        ]);

        if (!$request->expectsJson()) {
            return redirect()
                ->route('admin.jenis-sampah.index')
                ->with('success', 'Jenis sampah berhasil ditambahkan.');
        }

        return response()->json([
            'success' => true,
            'message' => 'Jenis sampah berhasil ditambahkan.',
            'data' => $jenisSampah,
        ], 201);
    }

    // Mengubah jenis sampah
    public function update(Request $request, JenisSampah $jenisSampah)
    {
        $validated = $request->validate([
            'nama' => [
                'required',
                'string',
                'max:255',
                'unique:jenis_sampahs,nama,' . $jenisSampah->id,
            ],
            'harga_per_kg' => ['required', 'numeric', 'min:0'],
        ]);

        $jenisSampah->update($validated);

        if (!$request->expectsJson()) {
            return redirect()
                ->route('admin.jenis-sampah.index')
                ->with('success', 'Jenis sampah berhasil diperbarui.');
        }

        return response()->json([
            'success' => true,
            'message' => 'Jenis sampah berhasil diperbarui.',
            'data' => $jenisSampah,
        ]);
    }

    // Mengaktifkan atau menonaktifkan jenis sampah
    public function toggleStatus(Request $request, JenisSampah $jenisSampah)
    {
        $jenisSampah->update([
            'aktif' => !$jenisSampah->aktif,
        ]);

        if (!$request->expectsJson()) {
            return redirect()
                ->route('admin.jenis-sampah.index')
                ->with('success', 'Status jenis sampah berhasil diperbarui.');
        }

        return response()->json([
            'success' => true,
            'message' => 'Status jenis sampah berhasil diperbarui.',
            'data' => $jenisSampah,
        ]);
    }
}
