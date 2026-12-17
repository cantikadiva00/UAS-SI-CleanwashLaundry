<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role', // admin, fo, produksi, kurir
        'no_telp',
        'is_active',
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
            'is_active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isFO(): bool
    {
        return $this->role === 'fo';
    }

    public function isProduksi(): bool
    {
        return $this->role === 'produksi';
    }

    public function isKurir(): bool
    {
        return $this->role === 'kurir';
    }

    public function pengantaran()
    {
        return $this->hasMany(Pengantaran::class, 'kurir_id');
    }

    public function transaksiFO()
    {
        return $this->hasMany(TransaksiLaundry::class, 'petugas_id');
    }
}
