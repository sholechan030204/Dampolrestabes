<?php
// database/seeders/DatabaseSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
            WilayahSeeder::class,
            KategoriLaporanSeeder::class,
            KanalLaporanSeeder::class,
            UserSeeder::class,
            PolsekSeeder::class,
            LaporanSeeder::class,
        ]);
    }
}