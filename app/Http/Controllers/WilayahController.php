<?php
namespace App\Http\Controllers;

use App\Models\Wilayah;
use Illuminate\Http\Request;

class WilayahController extends Controller
{
    public function index()
    {
        $wilayahs = Wilayah::withCount('laporans')->get();
        return view('wilayah.index', compact('wilayahs'));
    }

    public function create()
    {
        return view('wilayah.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'wilayah' => 'required|string|max:255|unique:wilayahs',
        ]);

        Wilayah::create($validated);

        return redirect()->route('wilayah.index')->with('success', 'Wilayah berhasil ditambahkan!');
    }

    public function show(Wilayah $wilayah)
    {
        $wilayah->load(['laporans.kategoriLaporan', 'laporans.user']);
        return view('wilayah.show', compact('wilayah'));
    }

    public function edit(Wilayah $wilayah)
    {
        return view('wilayah.edit', compact('wilayah'));
    }

    public function update(Request $request, Wilayah $wilayah)
    {
        $validated = $request->validate([
            'wilayah' => 'required|string|max:255|unique:wilayahs,wilayah,' . $wilayah->id,
        ]);

        $wilayah->update($validated);

        return redirect()->route('wilayah.index')->with('success', 'Wilayah berhasil diperbarui!');
    }

    public function destroy(Wilayah $wilayah)
    {
        if ($wilayah->laporans()->count() > 0) {
            return redirect()->route('wilayah.index')->with('error', 'Wilayah tidak dapat dihapus karena masih memiliki laporan!');
        }

        $wilayah->delete();
        return redirect()->route('wilayah.index')->with('success', 'Wilayah berhasil dihapus!');
    }

    public function apiIndex()
    {
        $wilayahs = Wilayah::all();
        return response()->json($wilayahs);
    }
}