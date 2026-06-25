<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produk';

    protected $fillable = [
        'nama', 'harga_jual', 'komisi', 'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function transaksi()
    {
        return $this->hasMany(Transaksi::class);
    }
}