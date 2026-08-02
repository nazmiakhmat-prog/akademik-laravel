<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@siakad.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);
        
        // Create guru user (optional)
        User::create([
            'name' => 'Guru Default',
            'email' => 'guru@siakad.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);
        
        // Create siswa user (optional)
        User::create([
            'name' => 'Siswa Default',
            'email' => 'siswa@siakad.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);
    }
}