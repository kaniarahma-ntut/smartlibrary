@extends('layouts.app')
@section('title', 'Wishlist Saya')

@section('content')
<h1 class="text-2xl font-header font-bold text-deep-navy mb-6">Wishlist</h1>
<div class="grid grid-cols-1 md:grid-cols-3 gap-4">
    @foreach($wishlists as $wish)
    <div class="bg-white shadow rounded p-4 flex items-center gap-4">
        <img src="{{ $wish->book->cover ? asset('storage/'.$wish->book->cover) : 'https://via.placeholder.com/50' }}" class="h-16 w-12 object-cover rounded">
        <div>
            <h3 class="font-semibold">{{ $wish->book->judul }}</h3>
            <p class="text-sm text-gray-500">{{ $wish->book->penulis }}</p>
        </div>
        <form method="POST" action="{{ route('anggota.wishlists.destroy', $wish) }}" class="ml-auto">
            @csrf @method('DELETE')
            <button type="submit" class="text-red-500 text-sm">Hapus</button>
        </form>
    </div>
    @endforeach
</div>
@endsection
