@extends('layouts.app')
@section('title', 'Laporan')

@section('content')
<h1 class="text-2xl font-header font-bold text-deep-navy mb-6">Laporan & Export</h1>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-8">
    <a href="{{ route('admin.export.books') }}" class="bg-frost-white p-4 rounded shadow hover:bg-royal-ink hover:text-white transition">
        📄 Export Data Buku (PDF)
    </a>
    <a href="{{ route('admin.export.users') }}" class="bg-frost-white p-4 rounded shadow hover:bg-royal-ink hover:text-white transition">
        👥 Export Data Anggota (PDF)
    </a>
    <a href="{{ route('admin.export.peminjamans') }}" class="bg-frost-white p-4 rounded shadow hover:bg-royal-ink hover:text-white transition">
        📚 Export Riwayat Peminjaman (PDF)
    </a>
</div>
<h2 class="text-xl font-header mb-4">Laporan Keterlambatan dan Denda</h2>
<div class="bg-white shadow rounded p-4">
    <table class="min-w-full">
        <thead class="bg-deep-navy text-white">
            <tr><th class="px-4 py-2">Peminjam</th><th class="px-4 py-2">Buku</th><th class="px-4 py-2">Jatuh Tempo</th><th class="px-4 py-2">Denda</th><th class="px-4 py-2">Status Bayar</th></tr>
        </thead>
        <tbody>
            @forelse($dendaList as $d)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $d->peminjaman->user->nama_lengkap }}</td>
                <td class="px-4 py-2">{{ $d->peminjaman->bookItem->book->judul }}</td>
                <td class="px-4 py-2">{{ $d->peminjaman->due_at->format('d M Y') }}</td>
                <td class="px-4 py-2">Rp{{ number_format($d->jumlah_denda) }}</td>
                <td class="px-4 py-2">{{ $d->status_pembayaran }}</td>
            </tr>
            @empty
            <tr><td colspan="5" class="text-center py-4">Tidak ada data</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
