<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Hapus tabel lama
        Schema::dropIfExists('mapel');
        
        // Buat tabel baru tanpa deskripsi
        Schema::create('mapel', function (Blueprint $table) {
    $table->id();
    $table->string('kode_mapel')->unique();
    $table->string('nama_mapel');
    $table->integer('jam_per_minggu');
    $table->foreignId('guru_id')->nullable()->constrained('guru');
    $table->timestamps();
});
    }

    public function down(): void
    {
        Schema::dropIfExists('mapel');
    }
};