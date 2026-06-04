<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Peminjaman;
use App\Models\BookItem;
use App\Models\User;
use App\Models\Denda;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Data for charts
        $trendPeminjaman = Peminjaman::select(
                DB::raw('DATE_TRUNC(\'month\', tgl_pinjam) as month'),
                DB::raw('count(*) as total')
            )
            ->whereYear('tgl_pinjam', Carbon::now()->year)
            ->groupBy('month')
            ->orderBy('month')
            ->get()
            ->map(fn($item) => [
                'month' => Carbon::parse($item->month)->format('M'),
                'total' => $item->total
            ]);

        // Availability pie: Tersedia vs Dipinjam (from book_items)
        $available = BookItem::where('status_ketersediaan', 'Tersedia')->count();
        $borrowed = BookItem::where('status_ketersediaan', 'Dipinjam')->count();

        // Active members: members who borrowed at least once this month vs new members this month
        $activeMembers = Peminjaman::whereMonth('tgl_pinjam', Carbon::now()->month)
            ->distinct('user_id')
            ->count('user_id');
        $newMembers = User::whereMonth('created_at', Carbon::now()->month)
            ->where('role', 'anggota')
            ->count();

        // Late returns & fines list
        $lateReturns = Peminjaman::with(['user', 'bookItem.book', 'denda'])
            ->where('status_peminjaman', 'dipinjam')
            ->where('due_at', '<', Carbon::now())
            ->get();

        return view('admin.dashboard', compact(
            'trendPeminjaman', 'available', 'borrowed',
            'activeMembers', 'newMembers', 'lateReturns'
        ));
    }
}
