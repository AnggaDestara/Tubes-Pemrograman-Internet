@php
    $kelas = ['menunggu' => 'warn', 'disetujui' => 'ok', 'ditolak' => 'bad'][$status] ?? 'info';
    $label = ['menunggu' => 'Menunggu', 'disetujui' => 'Disetujui', 'ditolak' => 'Ditolak'][$status] ?? $status;
@endphp
<span class="pill {{ $kelas }}">{{ $label }}</span>
