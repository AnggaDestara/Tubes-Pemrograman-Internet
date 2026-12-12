@extends('layouts.app')
@section('judul', 'Pengajuan Saya')

@section('isi')
<div class="page-head">
    <div><h1>Pengajuan Kenaikan Jabatan</h1></div>
</div>

<div class="card">
    @if (! $hasil['tujuan'])
        <p style="margin:0" class="muted">Tidak ada jenjang jabatan berikutnya.</p>
    @else
        <div class="grid c2" style="align-items:center">
            <div>
                <span class="muted small">Jabatan tujuan</span>
                <h2 style="margin-bottom:.25rem">{{ $hasil['tujuan']->nama }}</h2>
                @include('partials.progres', ['persen' => $hasil['persen'], 'besar' => true])
                <p class="small muted" style="margin:.4rem 0 0">Progres syarat: {{ rtrim(rtrim(number_format($hasil['persen'], 1, ',', ''), '0'), ',') }}%</p>
            </div>
            <div>
                @if ($adaMenunggu)
                    <span class="pill warn">Pengajuan Anda sedang menunggu keputusan pimpinan</span>
                @elseif ($hasil['layak'])
                    <form method="POST" action="{{ route('dosen.pengajuan.store') }}" onsubmit="return confirm('Kirim pengajuan kenaikan jabatan ke {{ $hasil['tujuan']->nama }}?')">
                        @csrf
                        <button class="btn ok">Ajukan kenaikan jabatan</button>
                    </form>
                @else
                    <button class="btn" disabled>Ajukan kenaikan jabatan</button>
                    <p class="small muted" style="margin:.5rem 0 0">Tombol aktif setelah seluruh syarat terpenuhi.</p>
                @endif
            </div>
        </div>
    @endif
</div>

<div class="card">
    <h2>Riwayat Pengajuan</h2>
    <div class="tabel-wrap">
        <table>
            <thead><tr><th>Tanggal</th><th>Jabatan tujuan</th><th>Status</th><th>Keputusan</th><th></th></tr></thead>
            <tbody>
            @forelse ($pengajuans as $p)
                <tr>
                    <td class="nowrap">{{ $p->created_at->translatedFormat('d F Y') }}</td>
                    <td>{{ $p->jabatanTujuan->nama }}</td>
                    <td>@include('partials.status', ['status' => $p->status])</td>
                    <td class="small">
                        @if ($p->diputuskan_pada)
                            {{ $p->pemutus?->name ?: '-' }} — {{ $p->diputuskan_pada->translatedFormat('d F Y') }}
                            @if ($p->catatan)<br><span class="muted">{{ $p->catatan }}</span>@endif
                        @else <span class="muted">Belum diputuskan</span> @endif
                    </td>
                    <td>
                        @if ($p->status === 'menunggu')
                            <form method="POST" action="{{ route('dosen.pengajuan.destroy', $p) }}" onsubmit="return confirm('Batalkan pengajuan ini?')">
                                @csrf @method('DELETE')
                                <button class="btn kecil bahaya">Batalkan</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="muted">Belum ada pengajuan.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
    {{ $pengajuans->links('pagination::bootstrap-4') }}
</div>
@endsection
