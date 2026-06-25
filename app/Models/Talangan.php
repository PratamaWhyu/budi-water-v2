<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Talangan extends Model
{
    protected $table = 'talangan';  // tambahkan baris ini

    protected $fillable = [
        'user_id', 'nominal', 'keterangan', 'tanggal', 'status',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}