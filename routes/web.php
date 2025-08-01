<?php
// routes/web.php
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PolsekController;
use App\Http\Controllers\WilayahController;
use App\Http\Controllers\KategoriLaporanController;
use App\Http\Controllers\KanalLaporanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard route
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Profile routes
Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

// Laporan routes
Route::resource('laporan', LaporanController::class);
Route::get('laporan/{laporan}/download', [LaporanController::class, 'downloadDocument'])->name('laporan.download');

// Polsek routes
Route::resource('polsek', PolsekController::class);

// User/Petugas routes (Polisi)
Route::resource('users', UserController::class);
Route::get('users/{user}/assign-role', [UserController::class, 'assignRole'])->name('users.assign-role');
Route::post('users/{user}/assign-role', [UserController::class, 'storeRole'])->name('users.store-role');

// Wilayah routes
Route::resource('wilayah', WilayahController::class);

// Kategori Laporan routes
Route::resource('kategori-laporan', KategoriLaporanController::class);

// Kanal Laporan routes
Route::resource('kanal-laporan', KanalLaporanController::class);

// API routes for AJAX requests
Route::prefix('api')->group(function () {
    Route::get('dashboard/stats', [DashboardController::class, 'getStats']);
    Route::get('laporan/monthly-data', [LaporanController::class, 'getMonthlyData']);
    Route::get('polsek/{polsek}/users', [PolsekController::class, 'getUsers']);
});

// Basic logout route
Route::post('/logout', function () {
    if (auth()->check()) {
        auth()->logout();
        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
    return redirect('/');
})->name('logout');