@extends('layouts.app')
@php($edit = $dokumen->exists)
@section('judul', $edit ? 'Ubah Dokumen' : 'Unggah Dokumen')

@section('isi')
<div class="page-head"><h1>{{ $edit ? 'Ubah Dokumen' : 'Unggah Dokumen' }}</h1></div>

<div class="card">
    <form method="POST" enctype="multipart/form-data" action="{{ $edit ? route('dosen.dokumen.update', $dokumen) : route('dosen.dokumen.store') }}">
        @csrf
        @if ($edit) @method('PUT') @endif

        <div class="form-grid">
            <div>
                <label for="nama">Nama dokumen</label>
                <input type="text" id="nama" name="nama" value="{{ old('nama', $dokumen->nama) }}" required>
            </div>
            <div>
                <label for="jenis">Jenis dokumen</label>
                <select id="jenis" name="jenis" required>
                    <option value="">— Pilih —</option>
                    @foreach (\App\Models\Dokumen::JENIS as $j)
                        <option value="{{ $j }}" @selected(old('jenis', $dokumen->jenis) === $j)>{{ $j }}</option>
                    @endforeach
                </select>
            </div>
            <div class="penuh">
                <label for="kinerja_id">Terkait kegiatan kinerja <span class="muted small">(opsional)</span></label>
                <select id="kinerja_id" name="kinerja_id">
                    <option value="">— Tidak terkait —</option>
                    @foreach ($kinerjas as $k)
                        <option value="{{ $k->id }}" @selected((string) old('kinerja_id', $dokumen->kinerja_id) === (string) $k->id)>{{ $k->judul }} ({{ $k->tanggal->translatedFormat('d M Y') }})</option>
                    @endforeach
                </select>
            </div>
            <div class="penuh">
                <label for="berkas">Berkas @if ($edit)<span class="muted small">(pilih hanya bila ingin mengganti; saat ini: {{ $dokumen->nama_asli }})</span>@endif</label>
                <input type="file" id="berkas" name="berkas" accept=".pdf,.jpg,.jpeg,.png,.doc,.docx" @required(! $edit)>
            </div>
        </div>

        <p style="margin-top:1.25rem" class="aksi">
            <button class="btn">Simpan</button>
            <a class="btn sekunder" href="{{ route('dosen.dokumen.index') }}">Batal</a>
        </p>
    </form>
</div>
@endsection
