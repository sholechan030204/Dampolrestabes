<?php
namespace App\Http\Controllers;

use App\Models\KanalLaporan;
use Illuminate\Http\Request;

class KanalLaporanController extends Controller
{
    public function index()
    {
        $kanals = KanalLaporan::withCount('laporans')->get();
        return view('kanal-laporan.index', compact('kanals'));
    }

    public function create()
    {
        return view('kanal-laporan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kanal_laporan' => 'required|string|max:255|unique:kanal_laporans',
        ]);

        KanalLaporan::create($validated);

        return redirect()->route('kanal-laporan.index')->with('success', 'Kanal laporan berhasil ditambahkan!');
    }

    public function show(KanalLaporan $kanalLaporan)
    {
        $kanalLaporan->load(['laporans.kategoriLaporan', 'laporans.wilayah', 'laporans.user']);
        return view('kanal-laporan.show', compact('kanalLaporan'));
    }

    public function edit(KanalLaporan $kanalLaporan)
    {
        return view('kanal-laporan.edit', compact('kanalLaporan'));
    }

    public function update(Request $request, KanalLaporan $kanalLaporan)
    {
        $validated = $request->validate([
            'kanal_laporan' => 'required|string|max:255|unique:kanal_laporans,kanal_laporan,' . $kanalLaporan->id,
        ]);

        $kanalLaporan->update($validated);

        return redirect()->route('kanal-laporan.index')->with('success', 'Kanal laporan berhasil diperbarui!');
    }

    public function destroy(KanalLaporan $kanalLaporan)
    {
        if ($kanalLaporan->laporans()->count() > 0) {
            return redirect()->route('kanal-laporan.index')->with('error', 'Kanal tidak dapat dihapus karena masih memiliki laporan!');
        }

        $kanalLaporan->delete();
        return redirect()->route('kanal-laporan.index')->with('success', 'Kanal laporan berhasil dihapus!');
    }

    public function apiIndex()
    {
        $kanals = KanalLaporan::all();
        return response()->json($kanals);
    }
}