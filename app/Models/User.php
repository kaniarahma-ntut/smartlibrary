<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use Notifiable, SoftDeletes;

    protected $fillable = [
        'google_id', 'email', 'nama_lengkap', 'foto_profil', 'alamat', 'kecamatan', 'no_hp', 'role'
    ];

    protected $casts = [
        'role' => 'string',
    ];

    public function peminjamans() {
        return $this->hasMany(Peminjaman::class);
    }

    public function wishlists() {
        return $this->hasMany(Wishlist::class);
    }

    public function isAdmin() {
        return $this->role === 'admin';
    }

    public function isPustakawan() {
        return $this->role === 'pustakawan';
    }

    public function isAnggota() {
        return $this->role === 'anggota';
    }
}
