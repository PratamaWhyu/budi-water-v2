<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use Notifiable, HasRoles;

    protected $fillable = [
        'name', 'username', 'password', 'role', 'active', 'gaji_harian',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'password' => 'hashed',
        'active'   => 'boolean',
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function talangan()
    {
        return $this->hasMany(Talangan::class);
    }

    public function pengeluaran()
    {
        return $this->hasMany(Pengeluaran::class);
    }

    public function isOwner(): bool
    {
        return $this->role === 'owner';
    }

    public function isKurir(): bool
    {
        return $this->role === 'kurir';
    }

    public function isProduksi(): bool
    {
        return $this->role === 'produksi';
    }
}