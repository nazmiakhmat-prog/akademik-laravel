<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Jadwal;

/**
 * @property int $id
 * @property string $nama_kelas
 * @property string $tingkat
 * @property int|null $guru_id
 * @property int $kapasitas
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read int|null $siswa_count
 * @property-read string $tingkat_text
 * @property-read Guru|null $guru
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Jadwal> $jadwal
 * @property-read int|null $jadwal_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, Siswa> $siswa
 * @method static Builder<static>|Kelas newModelQuery()
 * @method static Builder<static>|Kelas newQuery()
 * @method static Builder<static>|Kelas query()
 * @method static Builder<static>|Kelas search(?string $search)
 * @method static Builder<static>|Kelas status(?string $status)
 * @method static Builder<static>|Kelas tingkat(?string $tingkat)
 * @method static Builder<static>|Kelas whereCreatedAt($value)
 * @method static Builder<static>|Kelas whereGuruId($value)
 * @method static Builder<static>|Kelas whereId($value)
 * @method static Builder<static>|Kelas whereKapasitas($value)
 * @method static Builder<static>|Kelas whereNamaKelas($value)
 * @method static Builder<static>|Kelas whereTingkat($value)
 * @method static Builder<static>|Kelas whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Kelas extends Model
{
    protected $table = 'kelas';

    protected $fillable = [
        'nama_kelas',
        'tingkat',
        'guru_id',
        'kapasitas',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }

    public function siswa()
    {
        return $this->hasMany(Siswa::class);
    }

    public function jadwal()
    {
        return $this->hasMany(Jadwal::class);
    }

    // Get tingkat options untuk dropdown filter
    public static function getTingkatOptions(): array
    {
        return [
            '7' => 'Kelas 7 (VII)',
            '8' => 'Kelas 8 (VIII)',
            '9' => 'Kelas 9 (IX)',
        ];
    }

    // Get status options untuk dropdown filter (opsional)
    public static function getStatusOptions(): array
    {
        return [
            'aktif' => 'Aktif',
            'tidak_aktif' => 'Tidak Aktif',
        ];
    }

    // Accessor untuk mendapatkan tingkat dalam format teks
    public function getTingkatTextAttribute(): string
    {
        $tingkatOptions = self::getTingkatOptions();
        return $tingkatOptions[$this->tingkat] ?? 'Tidak diketahui';
    }

    /**
     * Scope untuk filter berdasarkan tingkat
     * @param Builder $query
     * @param string|null $tingkat
     * @return Builder
     */
    public function scopeTingkat(Builder $query, ?string $tingkat): Builder
    {
        if ($tingkat) {
            return $query->where('tingkat', $tingkat);
        }
        return $query;
    }

    /**
     * Scope untuk filter berdasarkan status
     * @param Builder $query
     * @param string|null $status
     * @return Builder
     */
    public function scopeStatus(Builder $query, ?string $status): Builder
    {
        if ($status) {
            return $query->where('status', $status);
        }
        return $query;
    }

    /**
     * Scope untuk pencarian
     * @param Builder $query
     * @param string|null $search
     * @return Builder
     */
    public function scopeSearch(Builder $query, ?string $search): Builder
    {
        if ($search) {
            return $query->where('nama_kelas', 'like', '%' . $search . '%');
        }
        return $query;
    }

    // Hitung jumlah siswa di kelas ini
    public function getSiswaCountAttribute(): int
    {
        return $this->siswa()->count();
    }
}