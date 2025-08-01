<?php
// database/seeders/UserSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        $admin = User::firstOrCreate(
            ['email' => 'arjun@gmail.com'],
            [
                'name' => 'Arjun Admin',
                'phone' => '090998980',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        
        if (!$admin->hasRole('Admin')) {
            $admin->assignRole('Admin');
        }

        // Petugas users
        $petugas1 = User::firstOrCreate(
            ['email' => 'soleh@gmail.com'],
            [
                'name' => 'Soleh Petugas',
                'phone' => '081234567890',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        
        if (!$petugas1->hasRole('Petugas')) {
            $petugas1->assignRole('Petugas');
        }

        $petugas2 = User::firstOrCreate(
            ['email' => 'tiza@gmail.com'],
            [
                'name' => 'Tiza Petugas',
                'phone' => '081234567891',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        
        

        // Regular user
        $user = User::firstOrCreate(
            ['email' => 'user@gmail.com'],
            [
                'name' => 'User Regular',
                'phone' => '081234567894',
                'password' => Hash::make('password123'),
                'email_verified_at' => now(),
            ]
        );
        
        if (!$user->hasRole('User')) {
            $user->assignRole('User');
        }

        $this->command->info('Users created successfully!');
    }
}