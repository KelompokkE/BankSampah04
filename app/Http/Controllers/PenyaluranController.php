<?php

namespace App\Http\Controllers;

use App\Models\Penyaluran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PenyaluranController extends Controller
{
    public function index()
    {
        $penyalurans = Penyaluran::latest('tanggal_penyaluran')
            ->latest('id')
            ->get();

        $totalDana = Penyaluran::sum('jumlah');
        $totalPenerima = Penyaluran::distinct('nama_penerima')
            ->count('nama_penerima');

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

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal_penyaluran' => 'required|date',
            'nama_penerima' => 'required|string|max:255',
            'kategori' => 'required|in:Janda,Anak Yatim Piatu,Dhuafa',
            'jumlah' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'foto.image' => 'File dokumentasi harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        unset($validated['foto']);

        if ($request->hasFile('foto')) {
            $validated['foto_path'] = $request->file('foto')
                ->store('penyaluran', 'public');
        }

        Penyaluran::create($validated);

        return redirect()
            ->route('admin.penyaluran.index')
            ->with('success', 'Dokumentasi penyaluran berhasil ditambahkan.');
    }

    public function update(Request $request, Penyaluran $penyaluran)
    {
        $validated = $request->validate([
            'tanggal_penyaluran' => 'required|date',
            'nama_penerima' => 'required|string|max:255',
            'kategori' => 'required|in:Janda,Anak Yatim Piatu,Dhuafa',
            'jumlah' => 'required|numeric|min:1',
            'keterangan' => 'nullable|string',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
        ], [
            'foto.image' => 'File dokumentasi harus berupa gambar.',
            'foto.mimes' => 'Format foto harus JPG, JPEG, PNG, atau WEBP.',
            'foto.max' => 'Ukuran foto maksimal 5 MB.',
        ]);

        unset($validated['foto']);

        if ($request->hasFile('foto')) {
            $newPath = $request->file('foto')->store('penyaluran', 'public');

            if ($penyaluran->foto_path) {
                Storage::disk('public')->delete($penyaluran->foto_path);
            }

            $validated['foto_path'] = $newPath;
        }

        $penyaluran->update($validated);

        return redirect()
            ->route('admin.penyaluran.index')
            ->with('success', 'Data penyaluran berhasil diperbarui.');
    }

    public function destroy(Penyaluran $penyaluran)
    {
        if ($penyaluran->foto_path) {
            Storage::disk('public')->delete($penyaluran->foto_path);
        }

        $penyaluran->delete();

        return redirect()
            ->route('admin.penyaluran.index')
            ->with('success', 'Data penyaluran berhasil dihapus.');
    }
}
