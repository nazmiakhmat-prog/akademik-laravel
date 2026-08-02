<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Kelas;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info("\n🔄 Memulai seeding data kelas...\n");
        
        $kelasData = [
            // KELAS VII
            ['nama_kelas' => 'VII A', 'tingkat' => 'VII'],
            ['nama_kelas' => 'VII B', 'tingkat' => 'VII'],
            ['nama_kelas' => 'VII C', 'tingkat' => 'VII'],
            
            // KELAS VIII
            ['nama_kelas' => 'VIII A', 'tingkat' => 'VIII'],
            ['nama_kelas' => 'VIII B', 'tingkat' => 'VIII'],
            ['nama_kelas' => 'VIII C', 'tingkat' => 'VIII'],
            
            // KELAS IX
            ['nama_kelas' => 'IX A', 'tingkat' => 'IX'],
            ['nama_kelas' => 'IX B', 'tingkat' => 'IX'],
            ['nama_kelas' => 'IX C', 'tingkat' => 'IX'],
        ];
        
        $successCount = 0;
        
        foreach ($kelasData as $data) {
            try {
                $existingKelas = Kelas::where('nama_kelas', $data['nama_kelas'])->first();
                
                if (!$existingKelas) {
                    Kelas::create($data);
                    $this->command->info("✓ Kelas {$data['nama_kelas']} berhasil dibuat");
                    $successCount++;
                } else {
                    $this->command->warn("⚠ Kelas {$data['nama_kelas']} sudah ada, dilewati");
                }
            } catch (\Exception $e) {
                $this->command->error("✗ Gagal membuat kelas {$data['nama_kelas']}: {$e->getMessage()}");
            }
        }
        
        $this->command->info("\n✅ ========== PROSES SELESAI ==========");
        $this->command->info("📊 Total kelas yang berhasil dibuat: {$successCount}");
        $this->command->info("=====================================\n");
    }
}