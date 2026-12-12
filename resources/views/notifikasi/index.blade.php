@extends('layouts.app')
@section('judul', 'Notifikasi')

@section('isi')
<div class="page-head">
    <div>
        <h1>Notifikasi</h1>
        <p class="muted">Pemberitahuan progres, kelayakan, dan keputusan pengajuan.</p>
    </div>
    <form method="POST" action="{{ route('notifikasi.baca-semua') }}">
        @csrf @method('PATCH')
        <button class="btn sekunder">Tandai semua dibaca</button>
    </form>
</div>

@forelse ($notifikasis as $n)
    <div class="card notif {{ $n->jenis }} {{ $n->dibaca ? '' : 'baru' }}">
        <div style="display:flex;justify-content:space-between;gap:1rem;flex-wrap:wrap">
            <div>
                <h3>{{ $n->judul }} @unless ($n->dibaca) <span class="pill info">Baru</span> @endunless</h3>
                <p style="margin:0">{{ $n->pesan }}</p>
                <span class="muted small">{{ $n->updated_at->diffForHumans() }}</span>
            </div>
            <div class="aksi">
                @unless ($n->dibaca)
                    <form method="POST" action="{{ route('notifikasi.baca', $n) }}">
                        @csrf @method('PATCH')
                        <button class="btn kecil sekunder">Tandai dibaca</button>
                    </form>
                @endunless
                <form method="POST" action="{{ route('notifikasi.destroy', $n) }}" onsubmit="return confirm('Hapus notifikasi ini?')">
                    @csrf @method('DELETE')
                    <button class="btn kecil bahaya">Hapus</button>
                </form>
            </div>
        </div>
    </div>
@empty
    <div class="card muted">Belum ada notifikasi.</div>
@endforelse

{{ $notifikasis->links('pagination::bootstrap-4') }}
@endsection
