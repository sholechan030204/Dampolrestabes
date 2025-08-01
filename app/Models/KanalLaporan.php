<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KanalLaporan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kanal_laporan',
    ];

    public function laporans()
    {
        return $this->hasMany(Laporan::class, 'kanal_laporan_id');
    }
}