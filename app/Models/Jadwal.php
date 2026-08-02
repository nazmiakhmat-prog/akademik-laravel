<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * @property int $id
 * @property int $kelas_id
 * @property int $mata_pelajaran_id
 * @property int $guru_id
 * @property string $hari
 * @property \Illuminate\Support\Carbon $jam_mulai
 * @property \Illuminate\Support\Carbon $jam_selesai
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $jam_mulai_formatted
 * @property-read string $jam_selesai_formatted
 * @property-read \App\Models\Guru $guru
 * @property-read \App\Models\Kelas $kelas
 * @property-read \App\Models\Mapel $mapel
 * @property-read \App\Models\Mapel $mataPelajaran
 * @method static Builder<static>|Jadwal hari(?string $hari)
 * @method static Builder<static>|Jadwal kelas(?int $kelasId)
 * @method static Builder<static>|Jadwal newModelQuery()
 * @method static Builder<static>|Jadwal newQuery()
 * @method static Builder<static>|Jadwal query()
 * @method static Builder<static>|Jadwal whereCreatedAt($value)
 * @method static Builder<static>|Jadwal whereGuruId($value)
 * @method static Builder<static>|Jadwal whereHari($value)
 * @method static Builder<static>|Jadwal whereId($value)
 * @method static Builder<static>|Jadwal whereJamMulai($value)
 * @method static Builder<static>|Jadwal whereJamSelesai($value)
 * @method static Builder<static>|Jadwal whereKelasId($value)
 * @method static Builder<static>|Jadwal whereMataPelajaranId($value)
 * @method static Builder<static>|Jadwal whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Jadwal extends Model
{
    use HasFactory;
    
    protected $table = 'jadwal';
    
    protected $fillable = [
        'kelas_id',
        'mata_pelajaran_id',
        'guru_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
    ];
    
    protected $casts = [
        'jam_mulai' => 'datetime',
        'jam_selesai' => 'datetime',
    ];
    
    // Relasi dengan Kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }
    
    // Relasi dengan Mapel (Mata Pelajaran)
    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mata_pelajaran_id');
    }
    
    // Alternatif nama method untuk mataPelajaran
    public function mataPelajaran()
    {
        return $this->belongsTo(Mapel::class, 'mata_pelajaran_id');
    }
    
    // Relasi dengan Guru
    public function guru()
    {
        return $this->belongsTo(Guru::class, 'guru_id');
    }
    
    // Accessor untuk mendapatkan jam format Indonesia
    public function getJamMulaiFormattedAttribute(): string
    {
        return $this->jam_mulai ? $this->jam_mulai->format('H:i') : '-';
    }
    
    public function getJamSelesaiFormattedAttribute(): string
    {
        return $this->jam_selesai ? $this->jam_selesai->format('H:i') : '-';
    }
    
    /**
     * Scope untuk filter hari
     * @param Builder $query
     * @param string|null $hari
     * @return Builder
     */
    public function scopeHari(Builder $query, ?string $hari): Builder
    {
        if ($hari) {
            return $query->where('hari', $hari);
        }
        return $query;
    }
    
    /**
     * Scope untuk filter kelas
     * @param Builder $query
     * @param int|null $kelasId
     * @return Builder
     */
    public function scopeKelas(Builder $query, ?int $kelasId): Builder
    {
        if ($kelasId) {
            return $query->where('kelas_id', $kelasId);
        }
        return $query;
    }
}