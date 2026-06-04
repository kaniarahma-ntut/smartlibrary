@extends('layouts.app')
@section('title', 'Peminjaman Saya')

@section('content')
<h1 class="text-2xl font-header font-bold text-deep-navy mb-6">Riwayat Peminjaman</h1>
<div class="bg-white shadow rounded overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-deep-navy text-white">
            <tr>
                <th class="px-4 py-3">Buku</th>
                <th class="px-4 py-3">Tanggal Pinjam</th>
                <th class="px-4 py-3">Tenggat</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($peminjamans as $p)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $p->bookItem->book->judul }} ({{ $p->bookItem->kode_buku }})</td>
                <td class="px-4 py-2">{{ $p->created_at->format('d M Y') }}</td>
                <td class="px-4 py-2">{{ $p->due_at->format('d M Y') }}</td>
                <td class="px-4 py-2">
                    <span class="px-2 py-1 rounded text-xs
                        {{ $p->status_peminjaman == 'dipinjam' ? 'bg-yellow-100 text-yellow-800' : '' }}
                        {{ $p->status_peminjaman == 'validasi pengembalian' ? 'bg-blue-100 text-blue-800' : '' }}
                        {{ $p->status_peminjaman == 'dikembalikan' ? 'bg-green-100 text-green-800' : '' }}">
                        {{ $p->status_peminjaman }}
                    </span>
                </td>
                <td class="px-4 py-2">
                    @if($p->status_peminjaman == 'dipinjam')
                        <form method="POST" action="{{ route('anggota.peminjamans.request-return', $p) }}">
                            @csrf
                            <button type="submit" class="text-electric-blue hover:underline text-sm">Ajukan Pengembalian</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $peminjamans->links() }}
</div>
@endsection
