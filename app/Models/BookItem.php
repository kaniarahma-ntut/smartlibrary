<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookItem extends Model
{
    protected $fillable = ['book_id', 'kode_buku', 'kode_qr', 'status_ketersediaan'];

    public function book() {
        return $this->belongsTo(Book::class);
    }

    public function peminjamans() {
        return $this->hasMany(Peminjaman::class);
    }
}
