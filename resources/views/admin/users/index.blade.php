@extends('layouts.app')
@section('title', 'Manajemen Akun')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-header font-bold text-deep-navy">Daftar Akun</h1>
    <a href="{{ route('admin.users.create') }}" class="bg-electric-blue text-white px-4 py-2 rounded hover:bg-royal-ink">+ Tambah Akun</a>
</div>
<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-deep-navy text-white">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Role</th>
                <th class="px-4 py-3">Status</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr class="border-t hover:bg-frost-white/50">
                <td class="px-4 py-2">{{ $user->nama_lengkap }}</td>
                <td class="px-4 py-2">{{ $user->email }}</td>
                <td class="px-4 py-2 capitalize">{{ $user->role }}</td>
                <td class="px-4 py-2">
                    @if($user->trashed())
                        <span class="text-red-600 bg-red-100 px-2 py-1 rounded text-xs">Nonaktif</span>
                    @else
                        <span class="text-green-600 bg-green-100 px-2 py-1 rounded text-xs">Aktif</span>
                    @endif
                </td>
                <td class="px-4 py-2 flex gap-2">
                    <a href="{{ route('admin.users.show', $user) }}" class="text-blue-600 hover:underline">Detail</a>
                    <a href="{{ route('admin.users.edit', $user) }}" class="text-yellow-600 hover:underline">Edit</a>
                    @if($user->trashed())
                        <form method="POST" action="{{ route('admin.users.restore', $user->id) }}" class="inline">
                            @csrf
                            <button type="submit" class="text-green-600 hover:underline">Pulihkan</button>
                        </form>
                    @else
                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline" onsubmit="return confirm('Nonaktifkan akun?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Nonaktifkan</button>
                        </form>
                    @endif
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $users->links() }}
</div>
@endsection
