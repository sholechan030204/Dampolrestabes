<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\KategoriLaporan;
use App\Models\KanalLaporan;
use App\Models\Wilayah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $query = Laporan::with(['kategoriLaporan', 'kanalLaporan', 'wilayah', 'user']);

        // Filter by kategori
        if ($request->has('kategori') && $request->kategori != '') {
            $query->where('category_laporan_id', $request->kategori);
        }

        // Filter by wilayah
        if ($request->has('wilayah') && $request->wilayah != '') {
            $query->where('wilayah_id', $request->wilayah);
        }

        // Filter by kanal
        if ($request->has('kanal') && $request->kanal != '') {
            $query->where('kanal_laporan_id', $request->kanal);
        }

        // Filter by date range
        if ($request->has('from_date') && $request->from_date != '') {
            $query->whereDate('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date') && $request->to_date != '') {
            $query->whereDate('created_at', '<=', $request->to_date);
        }

        // Search functionality
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_pelapor', 'like', '%' . $search . '%')
                    ->orWhere('phone', 'like', '%' . $search . '%')
                    ->orWhere('detail_laporan', 'like', '%' . $search . '%')
                    ->orWhereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', '%' . $search . '%');
                    });
            });
        }

        $laporans = $query->latest()->paginate(10);
        $kategoris = KategoriLaporan::all();
        $wilayahs = Wilayah::all();
        $kanals = KanalLaporan::all();

        return view('laporan.index', compact('laporans', 'kategoris', 'wilayahs', 'kanals'));
    }

    public function create()
    {
        $kategoris = KategoriLaporan::all();
        $wilayahs = Wilayah::all();
        $kanals = KanalLaporan::all();

        return view('laporan.create', compact('kategoris', 'wilayahs', 'kanals'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_laporan_id' => 'required|exists:kategori_laporans,id',
            'kanal_laporan_id' => 'required|exists:kanal_laporans,id',
            'wilayah_id' => 'required|exists:wilayahs,id',
            'nama_pelapor' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'detail_laporan' => 'required|string',
            'documentasi' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('documentasi')) {
            $validated['documentasi'] = $request->file('documentasi')->store('documentasi', 'public');
        }

        $validated['user_id'] = 1; // Default user ID for now

        Laporan::create($validated);

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil ditambahkan!');
    }

    public function show(Laporan $laporan)
    {
        $laporan->load(['kategoriLaporan', 'kanalLaporan', 'wilayah', 'user']);
        return view('laporan.show', compact('laporan'));
    }

    public function edit(Laporan $laporan)
    {
        $kategoris = KategoriLaporan::all();
        $wilayahs = Wilayah::all();
        $kanals = KanalLaporan::all();

        return view('laporan.edit', compact('laporan', 'kategoris', 'wilayahs', 'kanals'));
    }

    public function update(Request $request, Laporan $laporan)
    {
        $validated = $request->validate([
            'category_laporan_id' => 'required|exists:kategori_laporans,id',
            'kanal_laporan_id' => 'required|exists:kanal_laporans,id',
            'wilayah_id' => 'required|exists:wilayahs,id',
            'nama_pelapor' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'detail_laporan' => 'required|string',
            'documentasi' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($request->hasFile('documentasi')) {
            if ($laporan->documentasi) {
                Storage::disk('public')->delete($laporan->documentasi);
            }
            $validated['documentasi'] = $request->file('documentasi')->store('documentasi', 'public');
        }

        $laporan->update($validated);

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil diperbarui!');
    }

    public function destroy(Laporan $laporan)
    {
        if ($laporan->documentasi) {
            Storage::disk('public')->delete($laporan->documentasi);
        }

        $laporan->delete();

        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus!');
    }

    public function downloadDocument(Laporan $laporan)
    {
        if ($laporan->documentasi && Storage::disk('public')->exists($laporan->documentasi)) {
            return response()->download(storage_path('app/public/' . $laporan->documentasi));
        }

        return redirect()->back()->with('error', 'File tidak ditemukan!');
    }

    public function getMonthlyData()
    {
        $data = Laporan::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return response()->json($data);
    }

    // API Methods
    public function apiIndex(Request $request)
    {
        $query = Laporan::with(['kategoriLaporan', 'kanalLaporan', 'wilayah', 'user']);

        if ($request->has('kategori')) {
            $query->where('category_laporan_id', $request->kategori);
        }

        $laporans = $query->paginate(15);
        return response()->json($laporans);
    }

    public function apiStore(Request $request)
    {
        $validated = $request->validate([
            'category_laporan_id' => 'required|exists:kategori_laporans,id',
            'kanal_laporan_id' => 'required|exists:kanal_laporans,id',
            'wilayah_id' => 'required|exists:wilayahs,id',
            'nama_pelapor' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'detail_laporan' => 'required|string',
        ]);

        $validated['user_id'] = $request->user()->id;
        $laporan = Laporan::create($validated);

        return response()->json($laporan->load(['kategoriLaporan', 'kanalLaporan', 'wilayah']), 201);
    }

    public function apiShow(Laporan $laporan)
    {
        return response()->json($laporan->load(['kategoriLaporan', 'kanalLaporan', 'wilayah', 'user']));
    }

    public function apiUpdate(Request $request, Laporan $laporan)
    {
        $validated = $request->validate([
            'category_laporan_id' => 'required|exists:kategori_laporans,id',
            'kanal_laporan_id' => 'required|exists:kanal_laporans,id',
            'wilayah_id' => 'required|exists:wilayahs,id',
            'nama_pelapor' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'detail_laporan' => 'required|string',
        ]);

        $laporan->update($validated);
        return response()->json($laporan->load(['kategoriLaporan', 'kanalLaporan', 'wilayah']));
    }

    public function apiDestroy(Laporan $laporan)
    {
        $laporan->delete();
        return response()->json(['message' => 'Laporan berhasil dihapus']);
    }
}
