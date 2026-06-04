@extends('layouts.app')

@section('title', 'Edit Akun')

@section('content')
<h1 class="text-2xl font-header font-bold text-deep-navy mb-6">Edit Akun</h1>

<form action="{{ route('admin.users.update', $user->id) }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
    @csrf

    {{-- Ini yang dimaksud "with PUT method" --}}
    @method('PUT')

    <div class="mb-4">
        <label class="block">Nama Lengkap</label>
        {{-- Ini yang dimaksud "populated values", mengambil data dari $user --}}
        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required class="w-full rounded">
    </div>

    <div class="mb-4">
        <label class="block">Email</label>
        <input type="email" name="email" value="{{ old('email', $user->email) }}" required class="w-full rounded">
    </div>

    <div class="mb-4">
        <label class="block">Role</label>
        <select name="role" required class="w-full rounded">
            <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
            <option value="pustakawan" {{ old('role', $user->role) == 'pustakawan' ? 'selected' : '' }}>Pustakawan</option>
            <option value="anggota" {{ old('role', $user->role) == 'anggota' ? 'selected' : '' }}>Anggota</option>
        </select>
    </div>

    <div class="mb-4">
        <label class="block">Password (kosongkan jika tidak ingin mengubah password)</label>
        <input type="password" name="password" class="w-full rounded">
    </div>

    <button type="submit" class="bg-electric-blue text-white px-6 py-2 rounded hover:bg-royal-ink">Update Data</button>
</form>
@endsection
