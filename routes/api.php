<?php
// routes/api.php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\KategoriLaporanController;
use App\Http\Controllers\KanalLaporanController;

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Public API endpoints (if needed for mobile app or external systems)
Route::prefix('v1')->group(function () {
    // Public endpoints (no auth required)
    Route::get('wilayah', [WilayahController::class, 'apiIndex']);
    Route::get('kategori-laporan', [KategoriLaporanController::class, 'apiIndex']);
    Route::get('kanal-laporan', [KanalLaporanController::class, 'apiIndex']);
    
    // Protected endpoints (require API token)
    Route::middleware('auth:sanctum')->group(function () {
        Route::post('laporan', [LaporanController::class, 'apiStore']);
        Route::get('laporan', [LaporanController::class, 'apiIndex']);
        Route::get('laporan/{laporan}', [LaporanController::class, 'apiShow']);
        Route::put('laporan/{laporan}', [LaporanController::class, 'apiUpdate']);
        Route::delete('laporan/{laporan}', [LaporanController::class, 'apiDestroy']);
    });
});