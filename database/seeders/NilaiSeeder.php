<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\Mapel;  // Ganti MataPelajaran dengan Mapel
use App\Models\Guru;

class NilaiSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil semua siswa, mapel, dan guru
        $siswa = Siswa::all();
        $mapel = Mapel::all();  // Ganti dengan Mapel
        $guru = Guru::first(); // Ambil guru pertama
        
        if ($siswa->isEmpty() || $mapel->isEmpty() || !$guru) {
            $this->command->info('Data siswa, mapel, atau guru tidak ditemukan. Seeder dibatalkan.');
            return;
        }
        
        foreach ($siswa as $s) {
            foreach ($mapel as $m) {
                // Buat instance Nilai
                $nilai = new Nilai();
                $nilai->siswa_id = $s->id;
                $nilai->mata_pelajaran_id = $m->id;
                $nilai->nilai_harian = rand(60, 100);
                $nilai->nilai_uts = rand(60, 100);
                $nilai->nilai_uas = rand(60, 100);
                $nilai->semester = 'ganjil';
                $nilai->tahun_ajaran = '2024/2025';
                $nilai->save();
                
                // Hitung nilai akhir (method tidak menerima parameter)
                $nilai->hitungNilaiAkhir();
                $nilai->save();
            }
        }
        
        $this->command->info('Seeder nilai berhasil dijalankan!');
    }
}