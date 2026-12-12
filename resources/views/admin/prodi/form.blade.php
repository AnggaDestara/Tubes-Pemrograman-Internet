@extends('layouts.app')
@php($edit = $prodi->exists)
@section('judul', $edit ? 'Ubah Program Studi' : 'Tambah Program Studi')

@section('isi')
<div class="page-head"><h1>{{ $edit ? 'Ubah Program Studi' : 'Tambah Program Studi' }}</h1></div>

<div class="card">
    <form method="POST" action="{{ $edit ? route('admin.prodi.update', $prodi) : route('admin.prodi.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-grid">
            <div>
                <label for="kode">Kode</label>
                <input type="text" id="kode" name="kode" value="{{ old('kode', $prodi->kode) }}" required>
            </div>
            <div>
                <label for="jenjang">Jenjang</label>
                <select id="jenjang" name="jenjang" required>
                    @foreach (\App\Models\Prodi::JENJANG as $j)
                        <option value="{{ $j }}" @selected(old('jenjang', $prodi->jenjang) === $j)>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="nama">Nama program studi</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $prodi->nama) }}" required>
            </div>
            <div>
                <label for="ketua">Ketua program studi</label>
                <input type="text" id="ketua" name="ketua" value="{{ old('ketua', $prodi->ketua) }}">
            </div>
        </div>

        <p style="margin-top:1.25rem" class="aksi">
            <button class="btn">Simpan</button>
            <a class="btn sekunder" href="{{ route('admin.prodi.index') }}">Batal</a>
        </p>
    </form>
</div>
@endsection
