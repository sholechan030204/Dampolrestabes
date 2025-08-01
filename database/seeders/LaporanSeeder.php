<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Laporan;
use App\Models\User;
use App\Models\KategoriLaporan;
use App\Models\KanalLaporan;
use App\Models\Wilayah;
use Carbon\Carbon;

class LaporanSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'soleh@gmail.com')->first();
        
        if (!$admin) {
            $this->command->error('Admin user not found! Please run UserSeeder first.');
            return;
        }

        // Check if laporans already exist
        if (Laporan::count() > 0) {
            $this->command->info('Laporans already exist, skipping...');
            return;
        }

        $kategoris = KategoriLaporan::all();
        $kanals = KanalLaporan::all();
        $wilayahs = Wilayah::all();

        if ($kategoris->isEmpty() || $kanals->isEmpty() || $wilayahs->isEmpty()) {
            $this->command->error('Required data not found! Please run other seeders first.');
            return;
        }

        $laporans = [
            [
                'nama_pelapor' => 'Hais',
                'phone' => '0980989',
                'detail_laporan' => 'Penipuan Pinjol dengan modus memberikan pinjaman tanpa agunan',
                'category_laporan_id' => $kategoris->where('jenis_laporan', 'PENIPUAN')->first()->id,
                'kanal_laporan_id' => $kanals->where('kanal_laporan', 'WA')->first()->id,
                'wilayah_id' => $wilayahs->where('wilayah', 'POLRESTABES SEMARANG')->first()->id,
                'created_at' => Carbon::parse('2022-01-20 03:51:36'),
            ],
            [
                'nama_pelapor' => 'Iwan',
                'phone' => '098990',
                'detail_laporan' => 'Penemuan Mayat di Kolong Jembatan area Gayamsari',
                'category_laporan_id' => $kategoris->where('jenis_laporan', 'PEMBUNUHAN')->first()->id,
                'kanal_laporan_id' => $kanals->where('kanal_laporan', '110')->first()->id,
                'wilayah_id' => $wilayahs->where('wilayah', 'POLSEK GAYAMSARI')->first()->id,
                'created_at' => Carbon::parse('2023-01-22 03:52:17'),
            ],
            [
                'nama_pelapor' => 'Ridwan',
                'phone' => '099809',
                'detail_laporan' => 'Pencurian Sepeda motor Honda Beat di area pasar',
                'category_laporan_id' => $kategoris->where('jenis_laporan', 'PENCURIAN')->first()->id,
                'kanal_laporan_id' => $kanals->where('kanal_laporan', '110')->first()->id,
                'wilayah_id' => $wilayahs->where('wilayah', 'POLRESTABES SEMARANG')->first()->id,
                'created_at' => Carbon::parse('2023-01-24 03:53:09'),
            ],
            [
                'nama_pelapor' => 'Rian',
                'phone' => '098978799',
                'detail_laporan' => 'Pencurian emas di bank jateng dengan modus membobol brankas',
                'category_laporan_id' => $kategoris->where('jenis_laporan', 'PENCURIAN')->first()->id,
                'kanal_laporan_id' => $kanals->where('kanal_laporan', '112')->first()->id,
                'wilayah_id' => $wilayahs->where('wilayah', 'POLSEK GAYAMSARI')->first()->id,
                'created_at' => Carbon::parse('2023-01-24 06:41:12'),
            ],
            [
                'nama_pelapor' => 'Jokoo',
                'phone' => '122344435',
                'detail_laporan' => 'Penemuan mayat di kebun dengan luka tusuk',
                'category_laporan_id' => $kategoris->where('jenis_laporan', 'PEMBUNUHAN')->first()->id,
                'kanal_laporan_id' => $kanals->where('kanal_laporan', 'WA')->first()->id,
                'wilayah_id' => $wilayahs->where('wilayah', 'POLRESTABES SEMARANG')->first()->id,
                'created_at' => Carbon::parse('2023-01-25 05:03:45'),
            ],
        ];

        foreach ($laporans as $laporan) {
            $laporan['user_id'] = $admin->id;
            $laporan['updated_at'] = $laporan['created_at'];
            Laporan::create($laporan);
        }

        $this->command->info('Laporans created successfully!');
    }
}