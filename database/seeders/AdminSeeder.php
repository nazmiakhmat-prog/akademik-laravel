<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah admin sudah ada
        if (!User::where('email', 'admin@sekolah.com')->exists()) {
            User::create([
                'name' => 'Super Admin',
                'email' => 'admin@sekolah.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'foto' => null // Tambahkan ini
            ]);
            $this->command->info('✅ Admin user created successfully!');
            $this->command->info('📧 Email: admin@sekolah.com');
            $this->command->info('🔑 Password: admin123');
        } else {
            $this->command->info('⚠️ Admin user already exists!');
        }
    }
}