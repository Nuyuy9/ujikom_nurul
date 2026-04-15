<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'admin',
                'password' => Hash::make('password123')
            ]
        );
        $admin->assignRole('admin');

        $user1 = User::firstOrCreate(
            ['email' => 'nurul@gmail.com'],
            [
                'name' => 'nurul',
                'password' => Hash::make('karyawan1')
            ]
        );
        $user1->assignRole('user');

        $user2 = User::firstOrCreate(
            ['email' => 'uum@gmail.com'],
            [
                'name' => 'uum',
                'password' => Hash::make('karyawan2')
            ]
        );
        $user2->assignRole('user');

        $user3 = User::firstOrCreate(
            ['email' => 'cika@gmail.com'],
            [
                'name' => 'cika',
                'password' => Hash::make('karyawan3')
            ]
        );
        $user3->assignRole('user');
    }
}