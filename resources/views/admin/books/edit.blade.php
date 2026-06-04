@extends('layouts.app')
@section('title', 'Edit Buku')

@section('content')
<h1 class="text-2xl font-header font-bold text-deep-navy mb-6">Edit Buku</h1>
<form action="{{ route('admin.books.update', $book) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow max-w-lg">
    @csrf @method('PUT')
    {{-- same fields as create, but with value="{{ old('...', $book->...) }}" --}}
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Judul</label>
        <input type="text" name="judul" value="{{ old('judul', $book->judul) }}" required class="w-full rounded border-gray-300">
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">ISBN</label>
        <input type="text" name="ISBN" value="{{ old('ISBN', $book->ISBN) }}" required class="w-full rounded border-gray-300">
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Penulis</label>
        <input type="text" name="penulis" value="{{ old('penulis', $book->penulis) }}" required class="w-full rounded border-gray-300">
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Kategori</label>
        <input type="text" name="kategori" value="{{ old('kategori', $book->kategori) }}" required class="w-full rounded border-gray-300">
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Deskripsi</label>
        <textarea name="deskripsi" rows="3" class="w-full rounded border-gray-300">{{ old('deskripsi', $book->deskripsi) }}</textarea>
    </div>
    <div class="mb-4">
        <label class="block text-sm font-medium mb-1">Cover (biarkan kosong jika tidak diubah)</label>
        <input type="file" name="cover" accept="image/*" class="w-full">
        @if($book->cover)
            <img src="{{ asset('storage/'.$book->cover) }}" class="h-20 mt-2">
        @endif
    </div>
    <button type="submit" class="bg-electric-blue text-white px-6 py-2 rounded hover:bg-royal-ink">Perbarui</button>
</form>
@endsection
