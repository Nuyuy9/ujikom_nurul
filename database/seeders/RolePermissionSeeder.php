<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\PermissionRegistrar;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // RESET CACHE
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        // PERMISSIONS
        $permissions = [
            'create order',
            'edit order',
            'delete order',
            'view order',
            'update status',
            'upload file'
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate([
                'name' => $permission,
                'guard_name' => 'web'
            ]);
        }

        // ROLE
        $admin = Role::firstOrCreate([
            'name' => 'admin',
            'guard_name' => 'web'
        ]);

        $user = Role::firstOrCreate([
            'name' => 'user',
            'guard_name' => 'web'
        ]);

        // PERMISSION ASSIGN
        $admin->syncPermissions($permissions);

        $user->syncPermissions([
            'view order',
            'update status'
        ]);
    }
}