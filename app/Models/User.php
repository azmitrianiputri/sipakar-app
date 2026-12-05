<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'username',
        'email',
        'no_telepon',
        'password',
        'role',
        'nim',
        'angkatan',
        'foto_profil',
        'aktif',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'aktif' => 'boolean',
        ];
    }

    public function prestasi() {
        return $this->hasMany(Prestasi::class, 'user_id');
    }

    public function karya() {
        return $this->hasMany(Karya::class, 'user_id');
    }

    public function riwayatVerifikasi() {
        return $this->hasMany(Verifikasi::class, 'diverifikasi_oleh');
    }
}