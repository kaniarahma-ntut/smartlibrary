@extends('layouts.app')
@section('title', 'Data Anggota')

@section('content')
<h1 class="text-2xl font-header font-bold text-deep-navy mb-6">Daftar Anggota</h1>
<div class="bg-white shadow rounded-lg overflow-hidden">
    <table class="min-w-full">
        <thead class="bg-deep-navy text-white">
            <tr>
                <th class="px-4 py-3">Nama</th>
                <th class="px-4 py-3">Email</th>
                <th class="px-4 py-3">Role</th>
                <th class="px-4 py-3">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($users as $user)
            <tr class="border-t">
                <td class="px-4 py-2">{{ $user->nama_lengkap }}</td>
                <td class="px-4 py-2">{{ $user->email }}</td>
                <td class="px-4 py-2 capitalize">{{ $user->role }}</td>
                <td class="px-4 py-2">
                    <a href="{{ route('pustakawan.users.show', $user) }}" class="text-blue-600">Detail</a>
                    <a href="{{ route('pustakawan.users.edit', $user) }}" class="text-yellow-600 ml-2">Edit</a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
    {{ $users->links() }}
</div>
@endsection
