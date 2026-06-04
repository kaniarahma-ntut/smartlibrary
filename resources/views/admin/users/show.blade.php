@extends('layouts.app')
@section('title', 'Detail Akun')

@section('content')
<h1 class="text-2xl font-header font-bold text-deep-navy mb-6">Detail Akun</h1>
<div class="bg-white p-6 rounded shadow max-w-md">
    <p><strong>Nama:</strong> {{ $user->nama_lengkap }}</p>
    <p><strong>Email:</strong> {{ $user->email }}</p>
    <p><strong>Role:</strong> {{ $user->role }}</p>
    <p><strong>Alamat:</strong> {{ $user->alamat }}</p>
    <p><strong>Kecamatan:</strong> {{ $user->kecamatan }}</p>
    <p><strong>No HP:</strong> {{ $user->no_hp }}</p>
    <p><strong>Terdaftar:</strong> {{ $user->created_at->format('d M Y') }}</p>
    <a href="{{ route('admin.users.edit', $user) }}" class="mt-4 inline-block bg-yellow-500 text-white px-4 py-2 rounded">Edit</a>
</div>
@endsection
