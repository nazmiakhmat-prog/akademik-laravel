<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@sekolah.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);
        
        // Bisa tambahkan user contoh untuk testing
        User::create([
            'name' => 'Guru Contoh',
            'email' => 'guru@sekolah.com',
            'password' => null, // password null, nanti aktivasi sendiri
            'role' => 'guru'
        ]);
        
        User::create([
            'name' => 'Siswa Contoh',
            'email' => 'siswa@sekolah.com',
            'password' => null, // password null, nanti aktivasi sendiri
            'role' => 'siswa'
        ]);
    }
}