<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::create([
            'name'     => 'Administrator',
            'email'    => 'admin@ukk.com',
            'password' => Hash::make('password'),
            'role'     => 'admin',
        ]);

        // Petugas
        User::create([
            'name'     => 'Petugas Satu',
            'email'    => 'petugas@ukk.com',
            'password' => Hash::make('password'),
            'role'     => 'petugas',
        ]);

        // Peminjam
        User::create([
            'name'     => 'Siswa Satu',
            'email'    => 'peminjam@ukk.com',
            'password' => Hash::make('password'),
            'role'     => 'peminjam',
        ]);
    }
}