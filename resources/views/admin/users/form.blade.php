@extends('layouts.app')
@php($edit = $user->exists)
@section('judul', $edit ? 'Ubah Akun' : 'Tambah Akun')

@section('isi')
<div class="page-head"><h1>{{ $edit ? 'Ubah Akun' : 'Tambah Akun' }}</h1></div>

<div class="card">
    <form method="POST" action="{{ $edit ? route('admin.users.update', $user) : route('admin.users.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-grid">
            <div>
                <label for="name">Nama lengkap</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required>
            </div>
            <div>
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required>
            </div>
            <div>
                <label for="role">Peran</label>
                <select id="role" name="role" required>
                    @foreach (\App\Models\User::ROLES as $nilai => $label)
                        <option value="{{ $nilai }}" @selected(old('role', $user->role) === $nilai)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="nip">NIP</label>
                <input type="text" id="nip" name="nip" value="{{ old('nip', $user->nip) }}">
            </div>
            <div>
                <label for="jabatan_id">Jabatan saat ini</label>
                <select id="jabatan_id" name="jabatan_id">
                    <option value="">— Belum diatur —</option>
                    @foreach ($jabatans as $j)
                        <option value="{{ $j->id }}" @selected((string) old('jabatan_id', $user->jabatan_id) === (string) $j->id)>{{ $j->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="password">Kata sandi @if ($edit)<span class="muted small">(kosongkan bila tidak diganti)</span>@endif</label>
                <input type="password" id="password" name="password" autocomplete="new-password" @required(! $edit)>
            </div>
            <div class="cek" style="align-self:end">
                <input type="hidden" name="aktif" value="0">
                <input type="checkbox" id="aktif" name="aktif" value="1" @checked(old('aktif', $user->aktif))>
                <label for="aktif">Akun aktif</label>
            </div>
        </div>

        <p style="margin-top:1.25rem" class="aksi">
            <button class="btn">Simpan</button>
            <a class="btn sekunder" href="{{ route('admin.users.index') }}">Batal</a>
        </p>
    </form>
</div>
@endsection
