<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * @property int $id
 * @property string $name
 * @property string $email
 * @property \Illuminate\Support\Carbon|null $email_verified_at
 * @property string|null $password
 * @property string $role
 * @property string|null $foto
 * @property string|null $remember_token
 * @property \Illuminate\Support\Carbon|null $created_at
 * @property \Illuminate\Support\Carbon|null $updated_at
 * @property-read mixed $foto_url
 * @property-read \App\Models\Guru|null $guru
 * @property-read \Illuminate\Notifications\DatabaseNotificationCollection<int, \Illuminate\Notifications\DatabaseNotification> $notifications
 * @property-read int|null $notifications_count
 * @property-read \App\Models\Siswa|null $siswa
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User query()
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereCreatedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmail($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereEmailVerifiedAt($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereFoto($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereName($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User wherePassword($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRememberToken($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereRole($value)
 * @method static \Illuminate\Database\Eloquent\Builder<static>|User whereUpdatedAt($value)
 * @mixin \Eloquent
 */
class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 
        'email', 
        'password', 
        'role', 
        'foto'
    ];

    protected $hidden = [
        'password', 
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    /**
     * Relasi ke model Siswa
     */
    public function siswa() 
    { 
        return $this->hasOne(Siswa::class, 'user_id'); 
    }
    
    /**
     * Relasi ke model Guru
     */
    public function guru()  
    { 
        return $this->hasOne(Guru::class, 'user_id'); 
    }

    /**
     * Cek role pengguna
     */
    public function isAdmin() 
    { 
        return $this->role === 'admin'; 
    }
    
    public function isGuru()  
    { 
        return $this->role === 'guru'; 
    }
    
    public function isSiswa() 
    { 
        return $this->role === 'siswa'; 
    }

    /**
     * Get foto URL (accessor)
     */
    public function getFotoUrlAttribute()
    {
        if ($this->foto) {
            // Cek apakah foto sudah ada di storage
            if (file_exists(storage_path('app/public/' . $this->foto))) {
                return asset('storage/' . $this->foto);
            }
            // Cek apakah foto di folder uploads
            if (file_exists(public_path('uploads/' . $this->foto))) {
                return asset('uploads/' . $this->foto);
            }
        }
        return null;
    }

    /**
     * Check if user has foto
     */
    public function hasFoto()
    {
        return !empty($this->foto) && $this->getFotoUrlAttribute() !== null;
    }
}