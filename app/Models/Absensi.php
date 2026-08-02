<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * @property int $id
 * @property int $id_siswa
 * @property int $id_kelas
 * @property \Illuminate\Support\Carbon $tanggal
 * @property string $status
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $status_badge
 * @property-read \App\Models\Kelas $kelas
 * @property-read \App\Models\Siswa $siswa
 * @method static Builder<static>|Absensi newModelQuery()
 * @method static Builder<static>|Absensi newQuery()
 * @method static Builder<static>|Absensi perKelas(?int $kelasId)
 * @method static Builder<static>|Absensi perTanggal(?string $tanggal)
 * @method static Builder<static>|Absensi query()
 * @method static Builder<static>|Absensi whereCreatedAt($value)
 * @method static Builder<static>|Absensi whereId($value)
 * @method static Builder<static>|Absensi whereIdKelas($value)
 * @method static Builder<static>|Absensi whereIdSiswa($value)
 * @method static Builder<static>|Absensi whereKeterangan($value)
 * @method static Builder<static>|Absensi whereStatus($value)
 * @method static Builder<static>|Absensi whereTanggal($value)
 * @method static Builder<static>|Absensi whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Absensi extends Model
{
    use HasFactory;
    
    protected $table = 'absensi';
    
    protected $fillable = [
        'id_siswa',
        'id_kelas',
        'tanggal',
        'status',
        'keterangan',
    ];
    
    protected $casts = [
        'tanggal' => 'date',
    ];
    
    // Relasi dengan siswa
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }
    
    // Relasi dengan kelas
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }
    
    /**
     * Scope untuk filter tanggal
     * @param Builder $query
     * @param string|null $tanggal
     * @return Builder
     */
    public function scopePerTanggal(Builder $query, ?string $tanggal): Builder
    {
        if ($tanggal) {
            return $query->whereDate('tanggal', $tanggal);
        }
        return $query;
    }
    
    /**
     * Scope untuk filter kelas
     * @param Builder $query
     * @param int|null $kelasId
     * @return Builder
     */
    public function scopePerKelas(Builder $query, ?int $kelasId): Builder
    {
        if ($kelasId) {
            return $query->where('id_kelas', $kelasId);
        }
        return $query;
    }
    
    // Status badges
    public function getStatusBadgeAttribute(): string
    {
        $badges = [
            'hadir' => '<span class="badge bg-success">Hadir</span>',
            'izin' => '<span class="badge bg-warning">Izin</span>',
            'sakit' => '<span class="badge bg-info">Sakit</span>',
            'alpha' => '<span class="badge bg-danger">Alpha</span>',
        ];
        
        return $badges[$this->status] ?? '<span class="badge bg-secondary">Unknown</span>';
    }
}