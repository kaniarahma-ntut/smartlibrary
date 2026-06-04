@extends('layouts.app')
@section('title', 'Manajemen Buku')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-header font-bold text-deep-navy">Daftar Buku</h1>
    <a href="{{ route('admin.books.create') }}" class="bg-electric-blue text-white px-4 py-2 rounded hover:bg-royal-ink transition">+ Tambah Buku</a>
</div>

{{-- Filter/Search --}}
<form method="GET" class="mb-4 flex gap-2">
    <input type="text" name="search" placeholder="Cari judul..." value="{{ request('search') }}" class="rounded border-gray-300 flex-1">
    <button type="submit" class="bg-royal-ink text-white px-4 py-2 rounded">Cari</button>
</form>

<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-deep-navy text-white">
            <tr>
                <th class="px-4 py-3">Cover</th>
                <th class="px-4 py-3">Judul</th>
                <th class="px-4 py-3">ISBN</th>
                <th class="px-4 py-3">Penulis</th>
                <th class="px-4 py-3">Kategori</th>
                <th class="px-4 py-3">Item</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($books as $book)
            <tr class="border-t hover:bg-frost-white/50">
                <td class="px-4 py-2">
                    @if($book->cover)
                        <img src="{{ asset('storage/'.$book->cover) }}" class="h-12 w-10 object-cover rounded">
                    @else
                        <div class="h-12 w-10 bg-gray-200 rounded flex items-center justify-center text-xs">No img</div>
                    @endif
                </td>
                <td class="px-4 py-2 font-semibold">{{ $book->judul }}</td>
                <td class="px-4 py-2">{{ $book->ISBN }}</td>
                <td class="px-4 py-2">{{ $book->penulis }}</td>
                <td class="px-4 py-2">{{ $book->kategori }}</td>
                <td class="px-4 py-2">{{ $book->book_items_count }}</td>
                <td class="px-4 py-2">
                    @if($book->trashed())
                        <span class="text-red-600 bg-red-100 px-2 py-1 rounded text-xs">Nonaktif</span>
                    @else
                        <span class="text-green-600 bg-green-100 px-2 py-1 rounded text-xs">Aktif</span>
                    @endif
                </td>
                <td class="px-4 py-2 flex gap-2">
                    <a href="{{ route('admin.books.show', $book) }}" class="text-blue-600 hover:underline">Detail</a>
                    <a href="{{ route('admin.books.edit', $book) }}" class="text-yellow-600 hover:underline">Edit</a>
                    @if($book->trashed())
                        <form method="POST" action="{{ route('admin.books.restore', $book->id) }}" class="inline">
                            @csrf
                            <button type="submit" class="text-green-600 hover:underline">Pulihkan</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.books.destroy', $book) }}" class="inline" onsubmit="return confirm('Nonaktifkan buku?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Nonaktifkan</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $books->links() }}
</div>
@endsection
