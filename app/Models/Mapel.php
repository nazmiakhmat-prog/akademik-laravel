<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property string $nama_mapel
 * @property int $jam_per_minggu
 * @property int|null $guru_id
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read \App\Models\Guru|null $guru
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Jadwal> $jadwal
 * @property-read int|null $jadwal_count
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Nilai> $nilai
 * @property-read int|null $nilai_count
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel whereGuruId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel whereJamPerMinggu($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel whereNamaMapel($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Mapel whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class Mapel extends Model
{
    use HasFactory;

    protected $table = 'mapel';
    
    protected $fillable = [
        'kode_mapel',
        'nama_mapel',
        'jam_per_minggu',
        'guru_id',
    ];

    public function guru()
    {
        return $this->belongsTo(Guru::class);
    }
    
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class);
    }
    
    public function nilai()
    {
        return $this->hasMany(Nilai::class);
    }
}