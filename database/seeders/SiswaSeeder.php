<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;
use App\Models\Kelas;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info("\n🔄 Memulai seeding data siswa...\n");
        
        // Ambil semua kelas
        $kelasVIIA = Kelas::where('nama_kelas', 'VII A')->first();
        $kelasVIIB = Kelas::where('nama_kelas', 'VII B')->first();
        $kelasVIIC = Kelas::where('nama_kelas', 'VII C')->first();
        $kelasVIIIA = Kelas::where('nama_kelas', 'VIII A')->first();
        $kelasVIIIB = Kelas::where('nama_kelas', 'VIII B')->first();
        $kelasVIIIC = Kelas::where('nama_kelas', 'VIII C')->first();
        $kelasIXA = Kelas::where('nama_kelas', 'IX A')->first();
        $kelasIXB = Kelas::where('nama_kelas', 'IX B')->first();
        $kelasIXC = Kelas::where('nama_kelas', 'IX C')->first();
        
        $siswaData = [
            // KELAS VII A (5 siswa)
            ['nis' => '7001', 'nama' => 'Ahmad Fauzi', 'jenis_kelamin' => 'L', 'kelas_id' => $kelasVIIA->id ?? 1, 'alamat' => 'Jl. Merdeka No.1', 'tanggal_lahir' => '2010-01-15'],
            ['nis' => '7002', 'nama' => 'Budi Santoso', 'jenis_kelamin' => 'L', 'kelas_id' => $kelasVIIA->id ?? 1, 'alamat' => 'Jl. Merdeka No.2', 'tanggal_lahir' => '2010-02-20'],
            ['nis' => '7003', 'nama' => 'Citra Dewi', 'jenis_kelamin' => 'P', 'kelas_id' => $kelasVIIA->id ?? 1, 'alamat' => 'Jl. Merdeka No.3', 'tanggal_lahir' => '2010-03-10'],
            ['nis' => '7004', 'nama' => 'Dian Sastro', 'jenis_kelamin' => 'P', 'kelas_id' => $kelasVIIA->id ?? 1, 'alamat' => 'Jl. Merdeka No.4', 'tanggal_lahir' => '2010-04-25'],
            ['nis' => '7005', 'nama' => 'Eko Prasetyo', 'jenis_kelamin' => 'L', 'kelas_id' => $kelasVIIA->id ?? 1, 'alamat' => 'Jl. Merdeka No.5', 'tanggal_lahir' => '2010-05-30'],
            
            // KELAS VII B (5 siswa)
            ['nis' => '7006', 'nama' => 'Fajar Nugroho', 'jenis_kelamin' => 'L', 'kelas_id' => $kelasVIIB->id ?? 2, 'alamat' => 'Jl. Sudirman No.1', 'tanggal_lahir' => '2010-06-05'],
            ['nis' => '7007', 'nama' => 'Gita Purnama', 'jenis_kelamin' => 'P', 'kelas_id' => $kelasVIIB->id ?? 2, 'alamat' => 'Jl. Sudirman No.2', 'tanggal_lahir' => '2010-07-12'],
            ['nis' => '7008', 'nama' => 'Hendra Wijaya', 'jenis_kelamin' => 'L', 'kelas_id' => $kelasVIIB->id ?? 2, 'alamat' => 'Jl. Sudirman No.3', 'tanggal_lahir' => '2010-08-18'],
            ['nis' => '7009', 'nama' => 'Indah Lestari', 'jenis_kelamin' => 'P', 'kelas_id' => $kelasVIIB->id ?? 2, 'alamat' => 'Jl. Sudirman No.4', 'tanggal_lahir' => '2010-09-22'],
            ['nis' => '7010', 'nama' => 'Joko Susilo', 'jenis_kelamin' => 'L', 'kelas_id' => $kelasVIIB->id ?? 2, 'alamat' => 'Jl. Sudirman No.5', 'tanggal_lahir' => '2010-10-14'],
            
            // KELAS VII C (5 siswa)
            ['nis' => '7011', 'nama' => 'Kartika Sari', 'jenis_kelamin' => 'P', 'kelas_id' => $kelasVIIC->id ?? 3, 'alamat' => 'Jl. Gatot Subroto No.1', 'tanggal_lahir' => '2010-11-08'],
            ['nis' => '7012', 'nama' => 'Lukman Hakim', 'jenis_kelamin' => 'L', 'kelas_id' => $kelasVIIC->id ?? 3, 'alamat' => 'Jl. Gatot Subroto No.2', 'tanggal_lahir' => '2010-12-17'],
            ['nis' => '7013', 'nama' => 'Maya Sari', 'jenis_kelamin' => 'P', 'kelas_id' => $kelasVIIC->id ?? 3, 'alamat' => 'Jl. Gatot Subroto No.3', 'tanggal_lahir' => '2010-01-23'],
            ['nis' => '7014', 'nama' => 'Nanda Pratama', 'jenis_kelamin' => 'L', 'kelas_id' => $kelasVIIC->id ?? 3, 'alamat' => 'Jl. Gatot Subroto No.4', 'tanggal_lahir' => '2010-02-28'],
            ['nis' => '7015', 'nama' => 'Olivia Zahra', 'jenis_kelamin' => 'P', 'kelas_id' => $kelasVIIC->id ?? 3, 'alamat' => 'Jl. Gatot Subroto No.5', 'tanggal_lahir' => '2010-03-19'],
        ];
        
        $successCount = 0;
        
        foreach ($siswaData as $data) {
            try {
                $existingSiswa = Siswa::where('nis', $data['nis'])->first();
                
                if (!$existingSiswa) {
                    // Buat user account untuk siswa
                    $user = User::create([
                        'name' => $data['nama'],
                        'email' => strtolower(str_replace(' ', '', $data['nama'])) . '@siswa.com',
                        'password' => Hash::make('password'),
                        'role' => 'siswa'
                    ]);
                    
                    Siswa::create(array_merge($data, ['user_id' => $user->id]));
                    $this->command->info("✓ Siswa {$data['nama']} (NIS: {$data['nis']}) berhasil dibuat");
                    $successCount++;
                } else {
                    $this->command->warn("⚠ Siswa dengan NIS {$data['nis']} sudah ada, dilewati");
                }
            } catch (\Exception $e) {
                $this->command->error("✗ Gagal membuat siswa {$data['nama']}: {$e->getMessage()}");
            }
        }
        
        $this->command->info("\n✅ ========== PROSES SELESAI ==========");
        $this->command->info("📊 Total siswa yang berhasil dibuat: {$successCount}");
        $this->command->info("=====================================\n");
    }
}