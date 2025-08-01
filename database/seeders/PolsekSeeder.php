<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Polsek;
use App\Models\User;

class PolsekSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'soleh@gmail.com')->first();
        
        if (!$admin) {
            $this->command->error('Admin user not found! Please run UserSeeder first.');
            return;
        }
        
        $polseks = [
            'Polsek Gayamsari',
            'Polsek Kota Lama',
            'Polsek Bulu Lor',
            'Polsek Baru',
        ];

        foreach ($polseks as $polsek) {
            Polsek::firstOrCreate(
                ['nama_polsek' => $polsek],
                ['user_id' => $admin->id]
            );
        }

        // Assign users to polseks only if not already assigned
        $this->assignUserToPolsek('soleh@gmail.com', 'Polsek Gayamsari');
        $this->assignUserToPolsek('arjun@gmail.com', 'Polsek Kota Lama');
        $this->assignUserToPolsek('tiza@gmail.com', 'Polsek Bulu Lor');

        $this->command->info('Polseks created successfully!');
    }

    private function assignUserToPolsek($email, $polsekName)
    {
        $user = User::where('email', $email)->first();
        $polsek = Polsek::where('nama_polsek', $polsekName)->first();
        
        if ($user && $polsek && !$user->polsek_id) {
            $user->update(['polsek_id' => $polsek->id]);
        }
    }
}