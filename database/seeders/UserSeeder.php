<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@sekolah.com'],
            [
                'name' => 'Admin Sekolah',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'kelas' => null,
            ]
        );

        // Guru
        User::updateOrCreate(
            ['email' => 'guru@sekolah.com'],
            [
                'name' => 'Guru Matematika',
                'password' => Hash::make('password123'),
                'role' => 'guru',
                'kelas' => '10A',
            ]
        );

        // Siswa
        User::updateOrCreate(
            ['email' => 'siswa@sekolah.com'],
            [
                'name' => 'Siswa Budi',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
                'kelas' => '10A',
            ]
        );
    }
}
