<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guru;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info("\n🔄 Memulai seeding data guru...\n");
        
        $guruData = [
            [
                'nip' => '198001012005011001',
                'nama' => 'Dr. Ahmad Supriyadi, M.Pd',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1980-01-01',
                'alamat' => 'Jl. Pendidikan No. 1, Bandung',
                'no_telp' => '081234567001',
                'mata_pelajaran' => 'Matematika',
                'status' => 'aktif',
            ],
            [
                'nip' => '198002022005012002',
                'nama' => 'Dra. Siti Rohmah, M.Si',
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Jakarta',
                'tanggal_lahir' => '1980-02-02',
                'alamat' => 'Jl. Guru No. 2, Jakarta',
                'no_telp' => '081234567002',
                'mata_pelajaran' => 'Fisika',
                'status' => 'aktif',
            ],
            [
                'nip' => '198003032005013003',
                'nama' => 'Drs. Bambang Wijaya, M.Pd',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Surabaya',
                'tanggal_lahir' => '1980-03-03',
                'alamat' => 'Jl. Kimia No. 3, Surabaya',
                'no_telp' => '081234567003',
                'mata_pelajaran' => 'Kimia',
                'status' => 'aktif',
            ],
            [
                'nip' => '198004042005014004',
                'nama' => 'Dr. Lina Marlina, S.Pd',
                'jenis_kelamin' => 'P',
                'tempat_lahir' => 'Medan',
                'tanggal_lahir' => '1980-04-04',
                'alamat' => 'Jl. Biologi No. 4, Medan',
                'no_telp' => '081234567004',
                'mata_pelajaran' => 'Biologi',
                'status' => 'aktif',
            ],
            [
                'nip' => '198005052005015005',
                'nama' => 'Drs. Agus Salim, M.Hum',
                'jenis_kelamin' => 'L',
                'tempat_lahir' => 'Semarang',
                'tanggal_lahir' => '1980-05-05',
                'alamat' => 'Jl. Sejarah No. 5, Semarang',
                'no_telp' => '081234567005',
                'mata_pelajaran' => 'Sejarah',
                'status' => 'aktif',
            ],
        ];
        
        $successCount = 0;
        
        foreach ($guruData as $data) {
            try {
                $existingGuru = Guru::where('nip', $data['nip'])->first();
                
                if (!$existingGuru) {
                    Guru::create($data);
                    $this->command->info("✓ Guru {$data['nama']} (NIP: {$data['nip']}) berhasil dibuat");
                    $successCount++;
                } else {
                    $this->command->warn("⚠ Guru dengan NIP {$data['nip']} sudah ada, dilewati");
                }
            } catch (\Exception $e) {
                $this->command->error("✗ Gagal membuat guru {$data['nama']}: {$e->getMessage()}");
            }
        }
        
        $this->command->info("\n✅ ========== PROSES SELESAI ==========");
        $this->command->info("📊 Total guru yang berhasil dibuat: {$successCount}");
        $this->command->info("=====================================\n");
    }
}