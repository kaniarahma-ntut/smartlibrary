<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Denda extends Model
{
    protected $table = 'dendas';

    protected $fillable = [
        'peminjaman_id', 'status_pembayaran', 'id_payment',
        'jumlah_denda', 'paid_at',
    ];

    protected $casts = ['paid_at' => 'datetime'];

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class);
    }
}
