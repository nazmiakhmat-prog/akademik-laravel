<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Siswa;
use Illuminate\Support\Facades\Hash;

class LinkUserSiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info("\n🔄 Memulai proses menghubungkan User dengan Siswa...\n");
        
        // Ambil semua siswa
        $siswaList = Siswa::all();
        
        if ($siswaList->isEmpty()) {
            $this->command->error("❌ Tidak ada data siswa. Silakan buat data siswa terlebih dahulu.");
            return;
        }
        
        $successCount = 0;
        $newUserCount = 0;
        
        foreach ($siswaList as $siswa) {
            $this->command->info("📝 Memproses siswa: {$siswa->nama} (NIS: {$siswa->nis})");
            
            // Cari user berdasarkan nama atau email
            $user = User::where('name', $siswa->nama)
                       ->orWhere('email', 'like', '%' . $siswa->nis . '%')
                       ->first();
            
            if ($user) {
                // Hubungkan siswa dengan user yang sudah ada
                $siswa->user_id = $user->id;
                $siswa->save();
                $successCount++;
                $this->command->info("  ✓ Terhubung dengan user yang sudah ada (ID: {$user->id})");
            } else {
                // Buat user baru untuk siswa
                $email = strtolower($siswa->nis) . '@siswa.com';
                $password = 'password123';
                
                $newUser = User::create([
                    'name' => $siswa->nama,
                    'email' => $email,
                    'password' => Hash::make($password),
                    'role' => 'siswa',
                ]);
                
                // Hubungkan siswa dengan user yang baru dibuat
                $siswa->user_id = $newUser->id;
                $siswa->save();
                $successCount++;
                $newUserCount++;
                $this->command->info("  ✓ User baru dibuat (Email: {$email}, Password: {$password})");
            }
        }
        
        $this->command->info("\n✅ ========== PROSES SELESAI ==========");
        $this->command->info("📊 Total siswa terhubung: {$successCount}");
        $this->command->info("👥 User baru dibuat: {$newUserCount}");
        $this->command->info("=====================================\n");
    }
}