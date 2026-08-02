<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('nilai', function (Blueprint $table) {
            $table->id();
            $table->foreignId('siswa_id')
                  ->constrained('siswa')
                  ->onDelete('cascade');
            $table->foreignId('mata_pelajaran_id')
                  ->constrained('mapel')
                  ->onDelete('cascade');
            $table->string('semester');
            $table->string('tahun_ajaran');
            
            // Komponen nilai baru dengan bobot:
            // Kehadiran 10%, Tugas 20%, UTS 30%, UAS 40%
            $table->decimal('kehadiran', 5, 2)->nullable()->comment('Persentase kehadiran 0-100%');
            $table->decimal('tugas', 5, 2)->nullable()->comment('Nilai tugas 0-100');
            $table->decimal('nilai_harian', 5, 2)->nullable()->comment('Nilai harian 0-100 (legacy)');
            $table->decimal('nilai_uts', 5, 2)->nullable()->comment('Nilai UTS 0-100');
            $table->decimal('nilai_uas', 5, 2)->nullable()->comment('Nilai UAS 0-100');
            $table->decimal('nilai_akhir', 5, 2)->nullable()->comment('Nilai akhir setelah perhitungan bobot');
            $table->text('keterangan')->nullable()->comment('Tuntas / Tidak Tuntas');
            $table->timestamps();
            
            // Unique constraint agar tidak duplikat
            $table->unique(['siswa_id', 'mata_pelajaran_id', 'semester', 'tahun_ajaran'], 'unique_nilai');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('nilai');
    }
};