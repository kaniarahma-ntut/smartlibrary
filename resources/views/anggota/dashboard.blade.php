@extends('layouts.app')

@section('content')
<div class="space-y-6">
    <h1 class="text-3xl font-bold text-gray-800">Dashboard Anggota</h1>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="bg-white p-6 rounded shadow text-center">
            <p class="text-4xl font-bold text-blue-600">{{ $currentLoans }}</p>
            <p>Buku Sedang Dipinjam</p>
        </div>
        <div class="bg-white p-6 rounded shadow text-center">
            <p class="text-4xl font-bold text-green-600">{{ $wishlistCount }}</p>
            <p>Wishlist</p>
        </div>
        <div class="bg-white p-6 rounded shadow text-center">
            <p class="text-4xl font-bold text-red-600">Rp {{ number_format($finesDue, 0, ',', '.') }}</p>
            <p>Total Denda Belum Dibayar</p>
        </div>
    </div>
</div>
@endsection
