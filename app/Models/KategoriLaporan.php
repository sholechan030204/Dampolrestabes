<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriLaporan extends Model
{
    use HasFactory;

    protected $fillable = [
        'jenis_laporan',
    ];

    public function laporans()
    {
        return $this->hasMany(Laporan::class, 'category_laporan_id');
    }
}