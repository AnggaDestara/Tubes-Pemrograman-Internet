@extends('layouts.app')
@php($edit = $kinerja->exists)
@section('judul', $edit ? 'Ubah Kinerja' : 'Catat Kinerja')

@section('isi')
<div class="page-head"><h1>{{ $edit ? 'Ubah Kinerja' : 'Catat Kinerja' }}</h1></div>

@if ($syarats->isEmpty())
    <div class="alert galat">Belum ada syarat untuk jenjang jabatan tujuan Anda. Hubungi admin prodi.</div>
@endif

<div class="card">
    <form method="POST" action="{{ $edit ? route('dosen.kinerja.update', $kinerja) : route('dosen.kinerja.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-grid">
            <div class="penuh">
                <label for="syarat_id">Syarat yang dipenuhi</label>
                <select id="syarat_id" name="syarat_id" required>
                    <option value="">— Pilih syarat —</option>
                    @foreach ($syarats as $s)
                        <option value="{{ $s->id }}" @selected((string) old('syarat_id', $kinerja->syarat_id) === (string) $s->id)>
                            [{{ $s->kategori }}] {{ $s->nama }} — {{ $s->jabatan->nama }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="penuh">
                <label for="judul">Nama kegiatan</label>
                <input type="text" id="judul" name="judul" value="{{ old('judul', $kinerja->judul) }}" required>
            </div>
            <div>
                <label for="angka_kredit">Angka kredit</label>
                <input type="number" step="0.01" min="0.01" id="angka_kredit" name="angka_kredit" value="{{ old('angka_kredit', $kinerja->angka_kredit) }}" required>
            </div>
            <div>
                <label for="tanggal">Tanggal kegiatan</label>
                <input type="date" id="tanggal" name="tanggal" max="{{ now()->toDateString() }}" value="{{ old('tanggal', optional($kinerja->tanggal)->toDateString()) }}" required>
            </div>
            <div class="penuh">
                <label for="keterangan">Keterangan</label>
                <textarea id="keterangan" name="keterangan" rows="3">{{ old('keterangan', $kinerja->keterangan) }}</textarea>
            </div>
        </div>

        <p style="margin-top:1.25rem" class="aksi">
            <button class="btn">Simpan</button>
            <a class="btn sekunder" href="{{ route('dosen.kinerja.index') }}">Batal</a>
        </p>
    </form>
</div>
@endsection
