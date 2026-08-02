<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mapel;

class MapelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info("\n🔄 Memulai seeding data mata pelajaran...\n");
        
        $mapelData = [
            ['kode_mapel' => 'MTK', 'nama_mapel' => 'Matematika', 'kelompok' => 'Umum'],
            ['kode_mapel' => 'FIS', 'nama_mapel' => 'Fisika', 'kelompok' => 'IPA'],
            ['kode_mapel' => 'KIM', 'nama_mapel' => 'Kimia', 'kelompok' => 'IPA'],
            ['kode_mapel' => 'BIO', 'nama_mapel' => 'Biologi', 'kelompok' => 'IPA'],
            ['kode_mapel' => 'SEJ', 'nama_mapel' => 'Sejarah', 'kelompok' => 'IPS'],
            ['kode_mapel' => 'EKO', 'nama_mapel' => 'Ekonomi', 'kelompok' => 'IPS'],
            ['kode_mapel' => 'GEO', 'nama_mapel' => 'Geografi', 'kelompok' => 'IPS'],
            ['kode_mapel' => 'SOS', 'nama_mapel' => 'Sosiologi', 'kelompok' => 'IPS'],
            ['kode_mapel' => 'BIN', 'nama_mapel' => 'Bahasa Indonesia', 'kelompok' => 'Umum'],
            ['kode_mapel' => 'BIG', 'nama_mapel' => 'Bahasa Inggris', 'kelompok' => 'Umum'],
            ['kode_mapel' => 'PJK', 'nama_mapel' => 'PJOK', 'kelompok' => 'Umum'],
            ['kode_mapel' => 'AGM', 'nama_mapel' => 'Agama', 'kelompok' => 'Umum'],
        ];
        
        $successCount = 0;
        
        foreach ($mapelData as $data) {
            try {
                $existingMapel = Mapel::where('kode_mapel', $data['kode_mapel'])->first();
                
                if (!$existingMapel) {
                    Mapel::create($data);
                    $this->command->info("✓ Mata Pelajaran {$data['nama_mapel']} ({$data['kode_mapel']}) berhasil dibuat");
                    $successCount++;
                } else {
                    $this->command->warn("⚠ Mata Pelajaran {$data['kode_mapel']} sudah ada, dilewati");
                }
            } catch (\Exception $e) {
                $this->command->error("✗ Gagal membuat mapel {$data['nama_mapel']}: {$e->getMessage()}");
            }
        }
        
        $this->command->info("\n✅ ========== PROSES SELESAI ==========");
        $this->command->info("📊 Total mata pelajaran yang berhasil dibuat: {$successCount}");
        $this->command->info("=====================================\n");
    }
}