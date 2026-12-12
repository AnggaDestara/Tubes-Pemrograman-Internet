@extends('layouts.app')
@section('judul', 'Syarat Kenaikan')

@section('isi')
<div class="page-head">
    <div><h1>Syarat Kenaikan Jabatan</h1><p class="muted">Target angka kredit per kategori untuk setiap jenjang tujuan.</p></div>
    <a class="btn" href="{{ route('admin.syarat.create') }}">+ Tambah syarat</a>
</div>

<div class="card">
    <form class="filter" method="GET">
        <select name="jabatan_id">
            <option value="">Semua jabatan</option>
            @foreach ($jabatans as $j)
                <option value="{{ $j->id }}" @selected((string) request('jabatan_id') === (string) $j->id)>{{ $j->nama }}</option>
            @endforeach
        </select>
        <button class="btn sekunder">Filter</button>
    </form>

    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Jabatan tujuan</th><th>Kategori</th><th>Syarat</th><th class="right">Target</th><th></th></tr></thead>
            <tbody>
            @forelse ($syarats as $s)
                <tr>
                    <td><b>{{ $s->jabatan->nama }}</b></td>
                    <td><span class="pill info">{{ $s->kategori }}</span></td>
                    <td>{{ $s->nama }}</td>
                    <td class="right nowrap">{{ number_format($s->target_kredit, 2, ',', '.') }}</td>
                    <td>
                        <div class="aksi">
                            <a class="btn kecil sekunder" href="{{ route('admin.syarat.edit', $s) }}">Ubah</a>
                            <form method="POST" action="{{ route('admin.syarat.destroy', $s) }}" onsubmit="return confirm('Hapus syarat ini? Kinerja dosen yang terkait ikut terhapus.')">
                                @csrf @method('DELETE')
                                <button class="btn kecil bahaya">Hapus</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Belum ada syarat.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $syarats->links('pagination::bootstrap-4') }}
</div>
@endsection
