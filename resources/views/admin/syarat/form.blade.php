@extends('layouts.app')
@php($edit = $syarat->exists)
@section('judul', $edit ? 'Ubah Syarat' : 'Tambah Syarat')

@section('isi')
<div class="page-head"><h1>{{ $edit ? 'Ubah Syarat' : 'Tambah Syarat' }}</h1></div>

<div class="card">
    <form method="POST" action="{{ $edit ? route('admin.syarat.update', $syarat) : route('admin.syarat.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-grid">
            <div>
                <label for="jabatan_id">Jabatan tujuan</label>
                <select id="jabatan_id" name="jabatan_id" required>
                    <option value="">— Pilih —</option>
                    @foreach ($jabatans as $j)
                        <option value="{{ $j->id }}" @selected((string) old('jabatan_id', $syarat->jabatan_id) === (string) $j->id)>{{ $j->nama }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" required>
                    <option value="">— Pilih —</option>
                    @foreach (\App\Models\Syarat::KATEGORI as $k)
                        <option value="{{ $k }}" @selected(old('kategori', $syarat->kategori) === $k)>{{ $k }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="nama">Nama syarat</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $syarat->nama) }}" required>
            </div>
            <div>
                <label for="target_kredit">Target angka kredit</label>
                <input type="number" step="0.01" min="0.01" id="target_kredit" name="target_kredit" value="{{ old('target_kredit', $syarat->target_kredit) }}" required>
            </div>
            <div class="penuh">
                <label for="keterangan">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $syarat->keterangan) }}</textarea>
            </div>
        </div>

        <p style="margin-top:1.25rem" class="aksi">
            <button class="btn">Simpan</button>
            <a class="btn sekunder" href="{{ route('admin.syarat.index') }}">Batal</a>
        </p>
    </form>
</div>
@endsection
