<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DendaController extends Controller
{

public function index()
{
    $dendas = Denda::with('peminjaman.bookItem.book')
                ->whereHas('peminjaman', function($q) {
                    $q->where('user_id', auth()->id());
                })->paginate(10);
    return view('anggota.dendas.index', compact('dendas'));
}

public function pay(Denda $denda)
{
    if ($denda->status_pembayaran == 'sudah') {
        return back()->withErrors('Denda sudah dibayar');
    }
    // Dummy payment
    $denda->update([
        'status_pembayaran' => 'sudah',
        'paid_at' => now(),
        'id_payment' => 'DUMMY-'.strtoupper(uniqid()),
    ]);
    return back()->with('success', 'Pembayaran berhasil (simulasi)');
}

}
