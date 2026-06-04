<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;

class DashboardController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $currentLoans = $user->peminjamans()->where('status_peminjaman', 'dipinjam')->count();
        $wishlistCount = $user->wishlists()->count();
        $finesDue = $user->peminjamans()->whereHas('denda', function($q) {
            $q->where('status_pembayaran', 'belum');
        })->sum('denda.jumlah_denda');

        return view('anggota.dashboard', compact('currentLoans', 'wishlistCount', 'finesDue'));
    }
}
