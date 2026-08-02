<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @property int $id
 * @property int $user_id
 * @property string|null $nip
 * @property string $nama
 * @property string|null $mata_pelajaran
 * @property string|null $no_hp
 * @property string|null $foto
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property string|null $jabatan
 * @property-read mixed $foto_url
 * @property-read \Illuminate\Database\Eloquent\Collection<int, \App\Models\Jadwal> $jadwal
 * @property-read int|null $jadwal_count
 * @property-read \App\Models\User $user
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereJabatan($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereMataPelajaran($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereNama($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereNip($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereNoHp($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereUpdatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|Guru whereUserId($value)
 * @mixin \Eloquent
 */
class Guru extends Model
{
    use HasFactory;

    protected $table = 'guru';
    
    protected $fillable = [
        'user_id',
        'nip',
        'nama',
        'mata_pelajaran',
        'no_hp',
        'jabatan',
        'foto'
    ];
    
    protected $casts = [
        'nip' => 'string',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    
    public function jadwal()
    {
        return $this->hasMany(Jadwal::class);
    }
    
    public function getFotoUrlAttribute()
    {
        if ($this->foto && file_exists(public_path('uploads/guru/' . $this->foto))) {
            return asset('uploads/guru/' . $this->foto);
        }
        return null;
    }
    
    public function hasFoto()
    {
        return $this->foto && file_exists(public_path('uploads/guru/' . $this->foto));
    }
}