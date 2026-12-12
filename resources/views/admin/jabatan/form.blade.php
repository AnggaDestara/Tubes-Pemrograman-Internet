@extends('layouts.app')
@php($edit = $jabatan->exists)
@section('judul', $edit ? 'Ubah Jabatan' : 'Tambah Jabatan')

@section('isi')
<div class="page-head"><h1>{{ $edit ? 'Ubah Jabatan' : 'Tambah Jabatan' }}</h1></div>

<div class="card">
    <form method="POST" action="{{ $edit ? route('admin.jabatan.update', $jabatan) : route('admin.jabatan.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-grid">
            <div>
                <label for="nama">Nama jabatan</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $jabatan->nama) }}" required>
            </div>
            <div>
                <label for="urutan">Urutan jenjang</label>
                <input type="number" id="urutan" name="urutan" min="1" value="{{ old('urutan', $jabatan->urutan) }}" required>
            </div>
            <div class="penuh">
                <label for="keterangan">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $jabatan->keterangan) }}</textarea>
            </div>
        </div>

        <p style="margin-top:1.25rem" class="aksi">
            <button class="btn">Simpan</button>
            <a class="btn sekunder" href="{{ route('admin.jabatan.index') }}">Batal</a>
        </p>
    </form>
</div>
@endsection
