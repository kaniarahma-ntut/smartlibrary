<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';
    
    protected $fillable = ['user_id', 'book_item_id', 'status_peminjaman', 'due_at', 'requested_return_at', 'returned_at'];

    protected $casts = [
        'tgl_pinjam' => 'datetime',
        'due_at' => 'datetime',
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function bookItem() {
        return $this->belongsTo(BookItem::class);
    }

    public function denda() {
        return $this->hasOne(Denda::class);
    }
}
