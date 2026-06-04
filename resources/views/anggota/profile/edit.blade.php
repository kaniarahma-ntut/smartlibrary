@extends('layouts.app')
@section('title', 'Edit Profil')

@section('content')
<h1 class="text-2xl font-header font-bold text-deep-navy mb-6">Edit Profil</h1>
<form action="{{ route('anggota.profile.update', $user) }}" method="POST" enctype="multipart/form-data" class="bg-white p-6 rounded shadow max-w-md">
    @csrf @method('PUT')
    <div class="mb-4">
        <label class="block">Nama Lengkap</label>
        <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $user->nama_lengkap) }}" required class="w-full rounded">
    </div>
    <div class="mb-4">
        <label class="block">Alamat</label>
        <textarea name="alamat" class="w-full rounded">{{ old('alamat', $user->alamat) }}</textarea>
    </div>
    <div class="mb-4">
        <label class="block">Kecamatan</label>
        <input type="text" name="kecamatan" value="{{ old('kecamatan', $user->kecamatan) }}" class="w-full rounded">
    </div>
    <div class="mb-4">
        <label class="block">No HP</label>
        <input type="text" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" class="w-full rounded">
    </div>
    <div class="mb-4">
        <label class="block">Foto Profil</label>
        <input type="file" name="foto_profil" class="w-full">
        @if($user->foto_profil)
            <img src="{{ asset('storage/'.$user->foto_profil) }}" class="h-20 mt-2 rounded">
        @endif
    </div>
    <button type="submit" class="bg-electric-blue text-white px-6 py-2 rounded hover:bg-royal-ink">Simpan</button>
</form>
@endsection
