<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Laporan extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_laporan_id',
        'kanal_laporan_id',
        'wilayah_id',
        'user_id',
        'nama_pelapor',
        'phone',
        'detail_laporan',
        'documentasi',
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    public function kategoriLaporan()
    {
        return $this->belongsTo(KategoriLaporan::class, 'category_laporan_id');
    }

    public function kanalLaporan()
    {
        return $this->belongsTo(KanalLaporan::class, 'kanal_laporan_id');
    }

    public function wilayah()
    {
        return $this->belongsTo(Wilayah::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getFormattedCreatedAtAttribute()
    {
        return $this->created_at->format('d-M-Y');
    }

    public static function getTodayCount()
    {
        return static::whereDate('created_at', Carbon::today())->count();
    }

    public static function getMonthlyData()
    {
        return static::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereMonth('created_at', Carbon::now()->month)
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
}