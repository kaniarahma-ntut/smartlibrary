@extends('layouts.app')
@section('title', 'Cari Buku')

@section('content')
<h1 class="text-2xl font-header font-bold text-deep-navy mb-6">Cari Buku</h1>
<form method="GET" class="mb-6 flex gap-2 max-w-md">
    <input type="text" name="search" placeholder="Judul, penulis, atau ISBN" value="{{ request('search') }}" class="flex-1 rounded border-gray-300">
    <button type="submit" class="bg-electric-blue text-white px-4 py-2 rounded">Cari</button>
</form>

<div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-4 gap-4">
    @foreach($books as $book)
    <div class="bg-white shadow rounded overflow-hidden">
        <img src="{{ $book->cover ? asset('storage/'.$book->cover) : 'https://via.placeholder.com/300' }}" class="w-full h-48 object-cover">
        <div class="p-3">
            <h3 class="font-semibold truncate">{{ $book->judul }}</h3>
            <p class="text-sm text-gray-500">{{ $book->penulis }}</p>
            <p class="text-xs mt-1">Tersedia: {{ $book->bookItems->where('status_ketersediaan','Tersedia')->count() }} item</p>
            <div class="mt-2 flex gap-1">
                <a href="{{ route('anggota.books.show', $book) }}" class="text-electric-blue text-sm">Detail</a>
                <form method="POST" action="{{ route('anggota.wishlists.toggle', $book) }}" class="inline">
                    @csrf
                    <button type="submit" class="text-red-500 text-sm ml-2">
                        {{ auth()->user()->wishlists->contains('book_id', $book->id) ? '❤️' : '🤍' }}
                    </button>
                </form>
            </div>
        </div>
    </div>
    @endforeach
</div>
{{ $books->links() }}
@endsection
