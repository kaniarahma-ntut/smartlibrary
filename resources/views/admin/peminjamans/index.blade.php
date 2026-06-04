@extends('layouts.app')
@section('title', 'Data Peminjaman')

@section('content')
<h1 class="text-2xl font-header font-bold text-deep-navy mb-6">Data Peminjaman</h1>
<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-deep-navy text-white">
            <tr>
                <th class="px-4 py-3">ID</th>
                <th class="px-4 py-3">Peminjam</th>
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
                <td class="px-4 py-2">#{{ $p->id }}</td>
                <td class="px-4 py-2">{{ $p->user->nama_lengkap }}</td>
                <td class="px-4 py-2">{{ $p->bookItem->book->judul }} ({{ $p->bookItem->kode_buku }})</td>
                <td class="px-4 py-2">{{ $p->created_at->format('d M Y') }}</td>
                <td class="px-4 py-2">{{ $p->due_at ? $p->due_at->format('d M Y') : '-' }}</td>
                <td class="px-4 py-2">
                    @php
                        $statusClass = match($p->status_peminjaman) {
                            'dipinjam' => 'bg-yellow-100 text-yellow-800',
                            'validasi pengembalian' => 'bg-blue-100 text-blue-800',
                            'dikembalikan' => 'bg-green-100 text-green-800',
                            default => 'bg-gray-100'
                        };
                    @endphp
                    <span class="px-2 py-1 rounded text-xs {{ $statusClass }}">{{ $p->status_peminjaman }}</span>
                </td>
                <td class="px-4 py-2">
                    @if($p->status_peminjaman === 'validasi pengembalian')
                        <form method="POST" action="{{ route('admin.peminjamans.update-status', $p) }}">
                            @csrf @method('PATCH')
                            <button class="text-green-600 hover:underline">Konfirmasi Pengembalian</button>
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
