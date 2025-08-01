<?php
// database/seeders/RoleSeeder.php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // Create permissions
        $permissions = [
            'view dashboard',
            'manage users',
            'manage polsek',
            'manage wilayah',
            'manage kategori',
            'manage kanal',
            'create laporan',
            'view laporan',
            'edit laporan',
            'delete laporan',
            'view reports',
            'export data',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles if they don't exist
        $adminRole = Role::firstOrCreate(['name' => 'Admin']);
        $petugasRole = Role::firstOrCreate(['name' => 'Petugas']);
        $userRole = Role::firstOrCreate(['name' => 'User']);

        // Only assign permissions if role was just created or has no permissions
        if ($adminRole->permissions()->count() === 0) {
            $adminRole->givePermissionTo(Permission::all());
        }

        if ($petugasRole->permissions()->count() === 0) {
            $petugasRole->givePermissionTo([
                'view dashboard',
                'create laporan',
                'view laporan',
                'edit laporan',
                'view reports',
            ]);
        }

        if ($userRole->permissions()->count() === 0) {
            $userRole->givePermissionTo([
                'create laporan',
                'view laporan',
            ]);
        }

        $this->command->info('Roles and permissions created successfully!');
    }
}