<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

/**
 * @property int $id
 * @property int $siswa_id
 * @property int $mata_pelajaran_id
 * @property string $semester
 * @property string $tahun_ajaran
 * @property float|null $kehadiran Persentase kehadiran 0-100%
 * @property float|null $tugas Nilai tugas 0-100
 * @property float|null $nilai_harian
 * @property float|null $nilai_uts
 * @property float|null $nilai_uas
 * @property float|null $nilai_akhir
 * @property string $grade
 * @property string|null $keterangan
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $badge_color
 * @property-read string $predikat
 * @property-read string $status
 * @property-read \App\Models\Guru|null $guru
 * @property-read \App\Models\Mapel $mapel
 * @property-read \App\Models\Mapel $mataPelajaran
 * @property-read \App\Models\Siswa $siswa
 * @method static Builder<static>|Nilai byGuru(?int $guruId)
 * @method static Builder<static>|Nilai minimal(int $minimal = 75)
 * @method static Builder<static>|Nilai newModelQuery()
 * @method static Builder<static>|Nilai newQuery()
 * @method static Builder<static>|Nilai query()
 * @method static Builder<static>|Nilai semester($semester)
 * @method static Builder<static>|Nilai siswa(?int $siswaId)
 * @method static Builder<static>|Nilai tahunAjaran(?string $tahunAjaran)
 * @method static Builder<static>|Nilai whereCreatedAt($value)
 * @method static Builder<static>|Nilai whereGrade($value)
 * @method static Builder<static>|Nilai whereId($value)
 * @method static Builder<static>|Nilai whereKehadiran($value)
 * @method static Builder<static>|Nilai whereKeterangan($value)
 * @method static Builder<static>|Nilai whereMataPelajaranId($value)
 * @method static Builder<static>|Nilai whereNilaiAkhir($value)
 * @method static Builder<static>|Nilai whereNilaiHarian($value)
 * @method static Builder<static>|Nilai whereNilaiUas($value)
 * @method static Builder<static>|Nilai whereNilaiUts($value)
 * @method static Builder<static>|Nilai whereSemester($value)
 * @method static Builder<static>|Nilai whereSiswaId($value)
 * @method static Builder<static>|Nilai whereTahunAjaran($value)
 * @method static Builder<static>|Nilai whereTugas($value)
 * @method static Builder<static>|Nilai whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Nilai extends Model
{
    protected $table = 'nilai';

    protected $fillable = [
        'siswa_id',
        'mata_pelajaran_id',
        'semester',
        'tahun_ajaran',
        'kehadiran',        // tambahan
        'tugas',            // tambahan
        'nilai_harian',
        'nilai_uts',
        'nilai_uas',
        'nilai_akhir',
        'keterangan'
    ];

    protected $casts = [
        'kehadiran' => 'float',
        'tugas' => 'float',
        'nilai_harian' => 'float',
        'nilai_uts' => 'float',
        'nilai_uas' => 'float',
        'nilai_akhir' => 'float',
    ];

    /**
     * Relasi ke model Siswa
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    /**
     * Relasi ke model Mapel (mata_pelajaran_id)
     */
    public function mataPelajaran()
    {
        return $this->belongsTo(Mapel::class, 'mata_pelajaran_id');
    }

    /**
     * Alternatif relasi ke model Mapel
     */
    public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mata_pelajaran_id');
    }

    /**
     * Relasi ke Guru melalui Mata Pelajaran
     * Nilai -> MataPelajaran -> Guru
     */
    public function guru()
    {
        return $this->hasOneThrough(
            Guru::class,
            Mapel::class,
            'id',
            'id',
            'mata_pelajaran_id',
            'guru_id'
        );
    }

    /**
     * Menghitung nilai akhir berdasarkan komponen nilai
     * Rumus BARU: (10% Kehadiran) + (20% Tugas) + (30% UTS) + (40% UAS)
     * 
     * @return float
     */
    public function hitungNilaiAkhir(): float
    {
        $kehadiran = (float) ($this->kehadiran ?? 0);
        $tugas = (float) ($this->tugas ?? 0);
        $nilaiUts = (float) ($this->nilai_uts ?? 0);
        $nilaiUas = (float) ($this->nilai_uas ?? 0);
        
        // Bobot: Kehadiran 10%, Tugas 20%, UTS 30%, UAS 40%
        $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($nilaiUts * 0.3) + ($nilaiUas * 0.4);
        
        // Bulatkan ke 2 desimal
        $nilaiAkhir = round($nilaiAkhir, 2);
        
        // Update nilai_akhir dan keterangan di database jika berbeda
        if ($this->nilai_akhir != $nilaiAkhir) {
            $this->nilai_akhir = $nilaiAkhir;
            $this->keterangan = $nilaiAkhir >= 75 ? 'Tuntas' : 'Tidak Tuntas';
            // Gunakan saveQuietly untuk menghindari infinite loop
            $this->saveQuietly();
        }
        
        return $nilaiAkhir;
    }

    /**
     * Mendapatkan status kelulusan berdasarkan nilai akhir
     * 
     * @return string
     */
    public function getStatusKelulusan(): string
    {
        $nilai = (float) ($this->nilai_akhir ?? $this->hitungNilaiAkhir());
        return $nilai >= 75 ? 'Tuntas' : 'Tidak Tuntas';
    }

    /**
     * Accessor untuk mendapatkan grade huruf (A, B, C, D, E)
     * 
     * @return string
     */
    public function getGradeAttribute(): string
    {
        $nilai = (float) ($this->nilai_akhir ?? $this->hitungNilaiAkhir());
        
        if ($nilai >= 90) return 'A';
        if ($nilai >= 80) return 'B';
        if ($nilai >= 70) return 'C';
        if ($nilai >= 60) return 'D';
        return 'E';
    }

    /**
     * Accessor untuk mendapatkan predikat berdasarkan grade
     * 
     * @return string
     */
    public function getPredikatAttribute(): string
    {
        $grade = $this->grade;
        
        $predikat = [
            'A' => 'Sangat Baik',
            'B' => 'Baik',
            'C' => 'Cukup',
            'D' => 'Kurang',
            'E' => 'Sangat Kurang',
        ];
        
        return $predikat[$grade] ?? '-';
    }

    /**
     * Accessor untuk mendapatkan status kelulusan (legacy - untuk kompatibilitas)
     * 
     * @return string
     */
    public function getStatusAttribute(): string
    {
        return $this->getStatusKelulusan();
    }

    /**
     * Accessor untuk mendapatkan warna badge berdasarkan grade
     * 
     * @return string
     */
    public function getBadgeColorAttribute(): string
    {
        $grade = $this->grade;
        
        $colors = [
            'A' => 'success',
            'B' => 'primary',
            'C' => 'info',
            'D' => 'warning',
            'E' => 'danger',
        ];
        
        return $colors[$grade] ?? 'secondary';
    }

    /**
     * Mutator untuk kehadiran - otomatis update nilai akhir
     * @param mixed $value
     */
    public function setKehadiranAttribute($value): void
    {
        $this->attributes['kehadiran'] = (float) $value;
        $this->updateNilaiAkhirDanKeterangan();
    }

    /**
     * Mutator untuk tugas - otomatis update nilai akhir
     * @param mixed $value
     */
    public function setTugasAttribute($value): void
    {
        $this->attributes['tugas'] = (float) $value;
        $this->updateNilaiAkhirDanKeterangan();
    }

    /**
     * Mutator untuk nilai harian - otomatis update nilai akhir
     * @param mixed $value
     */
    public function setNilaiHarianAttribute($value): void
    {
        $this->attributes['nilai_harian'] = (float) $value;
        $this->updateNilaiAkhirDanKeterangan();
    }

    /**
     * Mutator untuk nilai UTS - otomatis update nilai akhir
     * @param mixed $value
     */
    public function setNilaiUtsAttribute($value): void
    {
        $this->attributes['nilai_uts'] = (float) $value;
        $this->updateNilaiAkhirDanKeterangan();
    }

    /**
     * Mutator untuk nilai UAS - otomatis update nilai akhir
     * @param mixed $value
     */
    public function setNilaiUasAttribute($value): void
    {
        $this->attributes['nilai_uas'] = (float) $value;
        $this->updateNilaiAkhirDanKeterangan();
    }

    /**
     * Update nilai akhir dan keterangan berdasarkan komponen nilai saat ini
     * Menggunakan bobot: Kehadiran 10%, Tugas 20%, UTS 30%, UAS 40%
     */
    private function updateNilaiAkhirDanKeterangan(): void
    {
        $kehadiran = (float) ($this->attributes['kehadiran'] ?? 0);
        $tugas = (float) ($this->attributes['tugas'] ?? 0);
        $nilaiUts = (float) ($this->attributes['nilai_uts'] ?? 0);
        $nilaiUas = (float) ($this->attributes['nilai_uas'] ?? 0);
        
        // Bobot: Kehadiran 10%, Tugas 20%, UTS 30%, UAS 40%
        $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($nilaiUts * 0.3) + ($nilaiUas * 0.4);
        $this->attributes['nilai_akhir'] = round($nilaiAkhir, 2);
        $this->attributes['keterangan'] = $nilaiAkhir >= 75 ? 'Tuntas' : 'Tidak Tuntas';
    }

    /**
     * Scope untuk filter berdasarkan semester
     * @param Builder $query
     * @param string|int|null $semester
     * @return Builder
     */
    public function scopeSemester(Builder $query, $semester): Builder
    {
        if ($semester) {
            return $query->where('semester', $semester);
        }
        return $query;
    }

    /**
     * Scope untuk filter berdasarkan tahun ajaran
     * @param Builder $query
     * @param string|null $tahunAjaran
     * @return Builder
     */
    public function scopeTahunAjaran(Builder $query, ?string $tahunAjaran): Builder
    {
        if ($tahunAjaran) {
            return $query->where('tahun_ajaran', $tahunAjaran);
        }
        return $query;
    }

    /**
     * Scope untuk filter berdasarkan siswa
     * @param Builder $query
     * @param int|null $siswaId
     * @return Builder
     */
    public function scopeSiswa(Builder $query, ?int $siswaId): Builder
    {
        if ($siswaId) {
            return $query->where('siswa_id', $siswaId);
        }
        return $query;
    }

    /**
     * Scope untuk filter berdasarkan guru melalui mata pelajaran
     * @param Builder $query
     * @param int|null $guruId
     * @return Builder
     */
    public function scopeByGuru(Builder $query, ?int $guruId): Builder
    {
        if ($guruId) {
            return $query->whereHas('mapel', function($q) use ($guruId) {
                $q->where('guru_id', $guruId);
            });
        }
        return $query;
    }

    /**
     * Scope untuk mendapatkan nilai minimal
     * @param Builder $query
     * @param int $minimal
     * @return Builder
     */
    public function scopeMinimal(Builder $query, int $minimal = 75): Builder
    {
        return $query->where('nilai_akhir', '>=', $minimal);
    }

    /**
     * Mendapatkan nilai tertinggi dari semua mata pelajaran
     * @param int|null $siswaId
     * @return float|null
     */
    public static function getNilaiTertinggi(?int $siswaId = null): ?float
    {
        $query = self::query();
        
        if ($siswaId) {
            $query->where('siswa_id', $siswaId);
        }
        
        return $query->max('nilai_akhir');
    }

    /**
     * Mendapatkan nilai terendah dari semua mata pelajaran
     * @param int|null $siswaId
     * @return float|null
     */
    public static function getNilaiTerendah(?int $siswaId = null): ?float
    {
        $query = self::query();
        
        if ($siswaId) {
            $query->where('siswa_id', $siswaId);
        }
        
        return $query->min('nilai_akhir');
    }

    /**
     * Mendapatkan rata-rata nilai dari semua mata pelajaran
     * @param int|null $siswaId
     * @return float|null
     */
    public static function getNilaiRataRata(?int $siswaId = null): ?float
    {
        $query = self::query();
        
        if ($siswaId) {
            $query->where('siswa_id', $siswaId);
        }
        
        return $query->avg('nilai_akhir');
    }

    /**
     * Mendapatkan jumlah siswa yang tuntas
     * @param int|null $mapelId
     * @return int
     */
    public static function getJumlahTuntas(?int $mapelId = null): int
    {
        $query = self::where('keterangan', 'Tuntas');
        
        if ($mapelId) {
            $query->where('mata_pelajaran_id', $mapelId);
        }
        
        return $query->count();
    }

    /**
     * Mendapatkan jumlah siswa yang tidak tuntas
     * @param int|null $mapelId
     * @return int
     */
    public static function getJumlahTidakTuntas(?int $mapelId = null): int
    {
        $query = self::where('keterangan', 'Tidak Tuntas');
        
        if ($mapelId) {
            $query->where('mata_pelajaran_id', $mapelId);
        }
        
        return $query->count();
    }

    /**
     * Mendapatkan persentase ketuntasan
     * @param int|null $mapelId
     * @return float
     */
    public static function getPersentaseKetuntasan(?int $mapelId = null): float
    {
        $total = self::query();
        $tuntas = self::where('keterangan', 'Tuntas');
        
        if ($mapelId) {
            $total->where('mata_pelajaran_id', $mapelId);
            $tuntas->where('mata_pelajaran_id', $mapelId);
        }
        
        $totalCount = $total->count();
        if ($totalCount == 0) {
            return 0;
        }
        
        return round(($tuntas->count() / $totalCount) * 100, 2);
    }

    /**
     * Boot method untuk event model
     */
    protected static function boot()
    {
        parent::boot();

        // Sebelum menyimpan, pastikan nilai akhir dan keterangan terupdate
        static::saving(function ($model) {
            // Jika ada perubahan pada komponen nilai, update nilai akhir
            if ($model->isDirty(['kehadiran', 'tugas', 'nilai_uts', 'nilai_uas'])) {
                $kehadiran = (float) ($model->kehadiran ?? 0);
                $tugas = (float) ($model->tugas ?? 0);
                $nilaiUts = (float) ($model->nilai_uts ?? 0);
                $nilaiUas = (float) ($model->nilai_uas ?? 0);
                
                $nilaiAkhir = ($kehadiran * 0.1) + ($tugas * 0.2) + ($nilaiUts * 0.3) + ($nilaiUas * 0.4);
                $model->nilai_akhir = round($nilaiAkhir, 2);
                $model->keterangan = $nilaiAkhir >= 75 ? 'Tuntas' : 'Tidak Tuntas';
            }
        });
    }
}