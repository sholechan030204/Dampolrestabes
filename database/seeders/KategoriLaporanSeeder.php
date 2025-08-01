<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KategoriLaporan;

class KategoriLaporanSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            'PENCURIAN',
            'PENIPUAN',
            'PEMBUNUHAN',
            'NARKOBA',
            'KEKERASAN DALAM RUMAH TANGGA',
            'PENGANIAYAAN',
            'KECELAKAAN LALU LINTAS',
        ];

        foreach ($kategoris as $kategori) {
            KategoriLaporan::firstOrCreate(['jenis_laporan' => $kategori]);
        }

        $this->command->info('Kategori Laporans created successfully!');
    }
}