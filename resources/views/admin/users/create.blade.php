@extends('layouts.app')

@section('title', 'Tambah Akun')

@section('content')
<h1 class="text-2xl font-header font-bold text-deep-navy mb-6">Tambah Akun Baru</h1>
<form action="{{ route('admin.users.store') }}" method="POST" class="bg-white p-6 rounded shadow max-w-lg">
    @csrf
    <div class="mb-4">
        <label class="block">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required class="w-full rounded">
    </div>
    <div class="mb-4">
        <label class="block">Email</label>
        <input type="email" name="email" value="{{ old('email') }}" required class="w-full rounded">
    </div>
    <div class="mb-4">
        <label class="block">Role</label>
        <select name="role" required class="w-full rounded">
            <option value="admin" {{ old('role')=='admin'?'selected':'' }}>Admin</option>
            <option value="pustakawan" {{ old('role')=='pustakawan'?'selected':'' }}>Pustakawan</option>
            <option value="anggota" {{ old('role')=='anggota'?'selected':'' }}>Anggota</option>
        </select>
    </div>
    <div class="mb-4">
        <label class="block">Password (opsional, untuk login non-Google)</label>
        <input type="password" name="password" class="w-full rounded">
    </div>
    <button type="submit" class="bg-electric-blue text-white px-6 py-2 rounded hover:bg-royal-ink">Simpan</button>
</form>
@endsection
