<?php
namespace App\Http\Controllers;

use App\Models\Laporan;
use App\Models\KategoriLaporan;
use App\Models\Wilayah;
use App\Models\User;
use App\Models\Polsek;
use Illuminate\Http\Request;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalLaporans = Laporan::count();
        $totalKategori = KategoriLaporan::count();
        $totalWilayah = Wilayah::count();
        $laporanHariIni = Laporan::whereDate('created_at', Carbon::today())->count();
        
        // Get monthly data for chart
        $monthlyData = Laporan::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->groupBy('date')
            ->orderBy('date')
            ->get();
        
        return view('dashboard.index', compact(
            'totalLaporans', 
            'totalKategori', 
            'totalWilayah', 
            'laporanHariIni',
            'monthlyData'
        ));
    }

    public function getStats()
    {
        return response()->json([
            'total_laporans' => Laporan::count(),
            'total_kategori' => KategoriLaporan::count(),
            'total_wilayah' => Wilayah::count(),
            'laporan_hari_ini' => Laporan::whereDate('created_at', Carbon::today())->count(),
        ]);
    }
}