<?php
// database/seeders/WilayahSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Wilayah;

class WilayahSeeder extends Seeder
{
    public function run(): void
    {
        $wilayahs = [
            'POLRESTABES SEMARANG',
            'POLSEK GAYAMSARI',
            'POLSEK KOTA LAMA',
            'POLSEK BULU LOR',
        ];

        foreach ($wilayahs as $wilayah) {
            Wilayah::firstOrCreate(['wilayah' => $wilayah]);
        }

        $this->command->info('Wilayahs created successfully!');
    }
}