<?php
namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\BookItem;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Carbon\Carbon;

class PeminjamanController extends Controller
{
    public function index()
    {
        $peminjamans = Peminjaman::with('bookItem.book')
                        ->where('user_id', auth()->id())
                        ->latest()
                        ->paginate(10);
        return view('anggota.peminjamans.index', compact('peminjamans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'book_item_id' => 'required|exists:book_items,id',
        ]);

        $bookItem = BookItem::findOrFail($request->book_item_id);

        if ($bookItem->status_ketersediaan != 'Tersedia') {
            return back()->withErrors('Buku tidak tersedia');
        }

        // Check if user has overdue items (optional)
        // Create peminjaman
        $peminjaman = Peminjaman::create([
            'user_id' => auth()->id(),
            'book_item_id' => $bookItem->id,
            'status_peminjaman' => 'dipinjam',
            'due_at' => Carbon::now()->addDays(7), // 7 days loan
        ]);

        $bookItem->update(['status_ketersediaan' => 'Dipinjam']);

        return redirect()->route('anggota.peminjamans.index')->with('success', 'Peminjaman berhasil');
    }

    public function requestReturn(Peminjaman $peminjaman)
    {
        // Ensure the peminjaman belongs to the user
        if ($peminjaman->user_id != auth()->id()) abort(403);

        if ($peminjaman->status_peminjaman == 'dipinjam') {
            $peminjaman->update([
                'status_peminjaman' => 'validasi pengembalian',
                'requested_return_at' => now(),
            ]);
        }
        return back()->with('success', 'Permintaan pengembalian dikirim');
    }
}
