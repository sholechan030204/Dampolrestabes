<?php
namespace App\Http\Controllers;

use App\Models\KategoriLaporan;
use Illuminate\Http\Request;

class KategoriLaporanController extends Controller
{
    public function index()
    {
        $kategoris = KategoriLaporan::withCount('laporans')->get();
        return view('kategori-laporan.index', compact('kategoris'));
    }

    public function create()
    {
        return view('kategori-laporan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis_laporan' => 'required|string|max:255|unique:kategori_laporans',
        ]);

        KategoriLaporan::create($validated);

        return redirect()->route('kategori-laporan.index')->with('success', 'Kategori laporan berhasil ditambahkan!');
    }

    public function show(KategoriLaporan $kategoriLaporan)
    {
        $kategoriLaporan->load(['laporans.wilayah', 'laporans.user']);
        return view('kategori-laporan.show', compact('kategoriLaporan'));
    }

    public function edit(KategoriLaporan $kategoriLaporan)
    {
        return view('kategori-laporan.edit', compact('kategoriLaporan'));
    }

    public function update(Request $request, KategoriLaporan $kategoriLaporan)
    {
        $validated = $request->validate([
            'jenis_laporan' => 'required|string|max:255|unique:kategori_laporans,jenis_laporan,' . $kategoriLaporan->id,
        ]);

        $kategoriLaporan->update($validated);

        return redirect()->route('kategori-laporan.index')->with('success', 'Kategori laporan berhasil diperbarui!');
    }

    public function destroy(KategoriLaporan $kategoriLaporan)
    {
        if ($kategoriLaporan->laporans()->count() > 0) {
            return redirect()->route('kategori-laporan.index')->with('error', 'Kategori tidak dapat dihapus karena masih memiliki laporan!');
        }

        $kategoriLaporan->delete();
        return redirect()->route('kategori-laporan.index')->with('success', 'Kategori laporan berhasil dihapus!');
    }

    public function apiIndex()
    {
        $kategoris = KategoriLaporan::all();
        return response()->json($kategoris);
    }
}