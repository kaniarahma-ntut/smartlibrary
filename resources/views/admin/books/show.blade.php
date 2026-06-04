@extends('layouts.app')
@section('title', 'Detail Buku')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-header font-bold text-deep-navy">{{ $book->judul }}</h1>
    <a href="{{ route('admin.books.index') }}" class="text-electric-blue hover:underline">← Kembali</a>
</div>
<div class="bg-white p-6 rounded shadow grid grid-cols-1 md:grid-cols-3 gap-6">
    <div>
        @if($book->cover)
            <img src="{{ asset('storage/'.$book->cover) }}" class="w-full rounded">
        @else
            <div class="w-full h-64 bg-gray-200 flex items-center justify-center text-gray-500">Tidak ada cover</div>
        @endif
    </div>
    <div class="col-span-2">
        <table class="w-full">
            <tr><td class="py-2 font-semibold">ISBN</td><td>{{ $book->ISBN }}</td></tr>
            <tr><td class="py-2 font-semibold">Penulis</td><td>{{ $book->penulis }}</td></tr>
            <tr><td class="py-2 font-semibold">Kategori</td><td>{{ $book->kategori }}</td></tr>
            <tr><td class="py-2 font-semibold">Deskripsi</td><td>{{ $book->deskripsi }}</td></tr>
        </table>
        <h3 class="mt-4 font-header text-lg">Item Buku ({{ $book->bookItems->count() }})</h3>
        <ul class="list-disc pl-5">
            @foreach($book->bookItems as $item)
                <li>{{ $item->kode_buku }} - <span class="text-sm {{ $item->status_ketersediaan == 'Tersedia' ? 'text-green-600' : 'text-red-600' }}">{{ $item->status_ketersediaan }}</span></li>
            @endforeach
        </ul>
    </div>
</div>
@endsection
