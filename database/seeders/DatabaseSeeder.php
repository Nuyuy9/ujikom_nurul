<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run()
    {
        // User::factory(10)->create();

       $this->call([
            RolePermissionSeeder::class, // membuat role & permission (admin & user + hak akses)
            UserSeeder::class,           // membuat akun admin & karyawan
        ]);
    }
}
