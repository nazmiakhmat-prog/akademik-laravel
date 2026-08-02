<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Storage;

/**
 * @property int $id
 * @property int $user_id
 * @property string $nis
 * @property string|null $nipd
 * @property string|null $nik
 * @property string $nama
 * @property string $jenis_kelamin
 * @property string|null $tempat_lahir
 * @property \Illuminate\Support\Carbon|null $tanggal_lahir
 * @property string|null $agama
 * @property string|null $alamat
 * @property string|null $foto
 * @property int|null $kelas_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read string $foto_url
 * @property-read string $nama_lengkap
 * @property-read string $umur
 * @property-read \App\Models\Kelas|null $kelas
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Nilai> $nilai
 * @property-read int|null $nilai_count
 * @property-read \App\Models\User $user
 * @method static Builder<static>|Siswa byAgama(?string $agama)
 * @method static Builder<static>|Siswa byJenisKelamin(?string $jenisKelamin)
 * @method static Builder<static>|Siswa byKelas(?int $kelasId)
 * @method static Builder<static>|Siswa newModelQuery()
 * @method static Builder<static>|Siswa newQuery()
 * @method static Builder<static>|Siswa query()
 * @method static Builder<static>|Siswa search(?string $search)
 * @method static Builder<static>|Siswa whereAgama($value)
 * @method static Builder<static>|Siswa whereAlamat($value)
 * @method static Builder<static>|Siswa whereCreatedAt($value)
 * @method static Builder<static>|Siswa whereFoto($value)
 * @method static Builder<static>|Siswa whereId($value)
 * @method static Builder<static>|Siswa whereJenisKelamin($value)
 * @method static Builder<static>|Siswa whereKelasId($value)
 * @method static Builder<static>|Siswa whereNama($value)
 * @method static Builder<static>|Siswa whereNik($value)
 * @method static Builder<static>|Siswa whereNipd($value)
 * @method static Builder<static>|Siswa whereNis($value)
 * @method static Builder<static>|Siswa whereTanggalLahir($value)
 * @method static Builder<static>|Siswa whereTempatLahir($value)
 * @method static Builder<static>|Siswa whereUpdatedAt($value)
 * @method static Builder<static>|Siswa whereUserId($value)
 * @mixin \Eloquent
 */
class Siswa extends Model
{
    use HasFactory;

    protected $table = 'siswa';
    
    protected $fillable = [
        'user_id',
        'nis',
        'nipd',          // TAMBAHKAN
        'nik',           // TAMBAHKAN
        'nama',
        'jenis_kelamin',
        'tempat_lahir',  // TAMBAHKAN
        'tanggal_lahir',
        'agama',         // TAMBAHKAN
        'alamat',
        'foto',
        'kelas_id',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Relasi dengan nilai
     */
    public function nilai()
    {
        return $this->hasMany(Nilai::class, 'siswa_id');
    }
    
    public function getNamaLengkapAttribute(): string
    {
        return $this->nama;
    }
    
    /**
     * Accessor untuk mendapatkan URL foto yang benar
     */
    public function getFotoUrlAttribute(): string
    {
        if ($this->foto) {
            // Cek apakah foto sudah ada di storage
            if (Storage::disk('public')->exists($this->foto)) {
                return asset('storage/' . $this->foto);
            }
            
            // Jika tidak ada, coba cek di folder uploads/siswa
            if (file_exists(public_path('uploads/siswa/' . $this->foto))) {
                return asset('uploads/siswa/' . $this->foto);
            }
        }
        
        // Return foto default jika tidak ada foto
        return asset('assets/img/default-avatar.png');
    }
    
    /**
     * Cek apakah siswa memiliki foto
     */
    public function hasFoto(): bool
    {
        return $this->foto && (
            Storage::disk('public')->exists($this->foto) || 
            file_exists(public_path('uploads/siswa/' . $this->foto))
        );
    }
    
    /**
     * Accessor untuk umur
     */
    public function getUmurAttribute(): string
    {
        if ($this->tanggal_lahir) {
            return $this->tanggal_lahir->age . ' tahun';
        }
        return '-';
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
            return $query->where('nama', 'like', '%' . $search . '%')
                         ->orWhere('nis', 'like', '%' . $search . '%')
                         ->orWhere('nipd', 'like', '%' . $search . '%')
                         ->orWhere('nik', 'like', '%' . $search . '%');
        }
        return $query;
    }
    
    /**
     * Scope untuk filter kelas
     * @param Builder $query
     * @param int|null $kelasId
     * @return Builder
     */
    public function scopeByKelas(Builder $query, ?int $kelasId): Builder
    {
        if ($kelasId) {
            return $query->where('kelas_id', $kelasId);
        }
        return $query;
    }
    
    /**
     * Scope untuk filter jenis kelamin
     * @param Builder $query
     * @param string|null $jenisKelamin
     * @return Builder
     */
    public function scopeByJenisKelamin(Builder $query, ?string $jenisKelamin): Builder
    {
        if ($jenisKelamin) {
            return $query->where('jenis_kelamin', $jenisKelamin);
        }
        return $query;
    }
    
    /**
     * Scope untuk filter agama
     * @param Builder $query
     * @param string|null $agama
     * @return Builder
     */
    public function scopeByAgama(Builder $query, ?string $agama): Builder
    {
        if ($agama) {
            return $query->where('agama', $agama);
        }
        return $query;
    }
}