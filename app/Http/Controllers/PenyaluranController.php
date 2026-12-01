<?php

namespace App\Http\Controllers;

use App\Models\Penyaluran;
use Illuminate\Http\Request;

class PenyaluranController extends Controller
{
    // Menampilkan daftar penyaluran
    public function index()
    {
        $penyalurans = Penyaluran::latest('tanggal_penyaluran')
            ->latest('id')
            ->get();

        $totalDana = Penyaluran::sum('jumlah');
        $totalPenerima = Penyaluran::distinct('nama_penerima')->count('nama_penerima');

        $totalJanda = Penyaluran::where('kategori', 'Janda')->sum('jumlah');
        $totalYatim = Penyaluran::where('kategori', 'Anak Yatim Piatu')->sum('jumlah');
        $totalDhuafa = Penyaluran::where('kategori', 'Dhuafa')->sum('jumlah');

        return view('admin.penyaluran.index', compact(
            'penyalurans',
            'totalDana',
            'totalPenerima',
            'totalJanda',
            'totalYatim',
            'totalDhuafa'
        ));
    }

    // Menyimpan data penyaluran
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_penyaluran' => 'required|date',
            'nama_penerima' => 'required|string|max:255',
            'kategori' => 'required|in:Janda,Anak Yatim Piatu,Dhuafa',
            'jumlah' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string',
        ]);

        Penyaluran::create($validated);

        return redirect()
            ->route('admin.penyaluran.index')
            ->with('success', 'Data penyaluran berhasil ditambahkan.');
    }

    // Mengubah data penyaluran
    public function update(Request $request, Penyaluran $penyaluran)
    {
        $validated = $request->validate([
            'tanggal_penyaluran' => 'required|date',
            'nama_penerima' => 'required|string|max:255',
            'kategori' => 'required|in:Janda,Anak Yatim Piatu,Dhuafa',
            'jumlah' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string',
        ]);

        $penyaluran->update($validated);

        return redirect()
            ->route('admin.penyaluran.index')
            ->with('success', 'Data penyaluran berhasil diperbarui.');
    }

    // Menghapus data penyaluran
    public function destroy(Penyaluran $penyaluran)
    {
        $penyaluran->delete();

        return redirect()
            ->route('admin.penyaluran.index')
            ->with('success', 'Data penyaluran berhasil dihapus.');
    }
}
