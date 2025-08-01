<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\KanalLaporan;

class KanalLaporanSeeder extends Seeder
{
    public function run(): void
    {
        $kanals = [
            'WA',
            '110',
            '112',
            'EMAIL',
            'WEBSITE',
            'DATANG LANGSUNG',
        ];

        foreach ($kanals as $kanal) {
            KanalLaporan::firstOrCreate(['kanal_laporan' => $kanal]);
        }

        $this->command->info('Kanal Laporans created successfully!');
    }
}