@extends('layouts.app')
@section('title', 'Denda')

@section('content')
<h1 class="text-2xl font-header font-bold text-deep-navy mb-6">Denda Saya</h1>
<div class="bg-white shadow rounded overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-deep-navy text-white">
            <tr>
                <th class="px-4 py-3">Buku</th>
                <th class="px-4 py-3">Jumlah</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($dendas as $denda)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $denda->peminjaman->bookItem->book->judul }}</td>
                <td class="px-4 py-2">Rp{{ number_format($denda->jumlah_denda) }}</td>
                <td class="px-4 py-2">{{ $denda->status_pembayaran }}</td>
                <td class="px-4 py-2">
                    @if($denda->status_pembayaran == 'belum')
                        <form method="POST" action="{{ route('anggota.dendas.pay', $denda) }}">
                            @csrf
                            <button type="submit" class="bg-electric-blue text-white px-3 py-1 rounded text-sm hover:bg-royal-ink">Bayar (Dummy)</button>
                        </form>
                    @else
                        <span class="text-green-600 text-sm">Lunas</span>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $dendas->links() }}
</div>
@endsection
