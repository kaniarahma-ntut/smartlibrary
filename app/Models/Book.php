<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Book extends Model
{
    use SoftDeletes;

    protected $fillable = ['judul', 'ISBN', 'penulis', 'deskripsi', 'kategori', 'cover'];

    public function items() {
        return $this->hasMany(BookItem::class);
    }

    public function wishlists() {
        return $this->hasMany(Wishlist::class);
    }
}
