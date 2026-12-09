<?php

namespace App\Services;

use App\Models\Jabatan;
use App\Models\Kinerja;
use App\Models\Notifikasi;
use App\Models\User;

/**
 * Menghitung progres pemenuhan syarat kenaikan jabatan seorang dosen
 * dan menjaga notifikasi progres / kelayakan tetap mutakhir.
 */
class ProgresService
{
    /** Jabatan berikutnya (urutan terkecil yang lebih tinggi dari jabatan sekarang). */
    public function jabatanTujuan(User $user): ?Jabatan
    {
        $urutan = $user->jabatan?->urutan ?? 0;

        return Jabatan::where('urutan', '>', $urutan)->orderBy('urutan')->first();
    }

    /**
     * @return array{tujuan: ?Jabatan, persen: float, layak: bool, rincian: \Illuminate\Support\Collection}
     */
    public function hitung(User $user): array
    {
        $tujuan = $this->jabatanTujuan($user);

        if (! $tujuan) {
            return ['tujuan' => null, 'persen' => 0.0, 'layak' => false, 'rincian' => collect()];
        }

        $syarats = $tujuan->syarats()->orderBy('kategori')->orderBy('nama')->get();

        $total = Kinerja::where('user_id', $user->id)
            ->whereIn('syarat_id', $syarats->pluck('id'))
            ->selectRaw('syarat_id, SUM(angka_kredit) as total')
            ->groupBy('syarat_id')
            ->pluck('total', 'syarat_id');

        $rincian = $syarats->map(function ($syarat) use ($total) {
            $capaian = (float) ($total[$syarat->id] ?? 0);
            $target = (float) $syarat->target_kredit;

            return [
                'syarat' => $syarat,
                'capaian' => $capaian,
                'target' => $target,
                'persen' => $target > 0 ? round(min($capaian, $target) / $target * 100, 1) : 100.0,
                'terpenuhi' => $capaian >= $target,
            ];
        });

        $sumTarget = $rincian->sum('target');
        $sumCapaian = $rincian->sum(fn ($r) => min($r['capaian'], $r['target']));

        return [
            'tujuan' => $tujuan,
            'persen' => $sumTarget > 0 ? round($sumCapaian / $sumTarget * 100, 1) : 0.0,
            'layak' => $rincian->isNotEmpty() && $rincian->every(fn ($r) => $r['terpenuhi']),
            'rincian' => $rincian,
        ];
    }

    /**
     * Buat / perbarui notifikasi progres atau kelayakan untuk dosen.
     * Dipanggil setiap data kinerja berubah dan setelah keputusan pengajuan.
     */
    public function perbaruiNotifikasi(User $user): void
    {
        $h = $this->hitung($user);

        if (! $h['tujuan'] || $h['rincian']->isEmpty()) {
            return;
        }

        $nama = $h['tujuan']->nama;

        if ($h['layak']) {
            Notifikasi::where('user_id', $user->id)->where('jenis', 'progres')->delete();

            Notifikasi::firstOrCreate(
                ['user_id' => $user->id, 'jenis' => 'layak'],
                [
                    'judul' => 'Anda memenuhi syarat naik jabatan',
                    'pesan' => "Seluruh persyaratan menuju jabatan {$nama} telah terpenuhi (100%). Anda dapat mengajukan kenaikan jabatan sekarang.",
                    'dibaca' => false,
                ]
            );

            return;
        }

        Notifikasi::where('user_id', $user->id)->where('jenis', 'layak')->delete();

        $kurang = $h['rincian']
            ->where('terpenuhi', false)
            ->map(fn ($r) => $r['syarat']->nama)
            ->take(3)
            ->implode(', ');

        Notifikasi::updateOrCreate(
            ['user_id' => $user->id, 'jenis' => 'progres'],
            [
                'judul' => 'Progres kenaikan jabatan Anda',
                'pesan' => "Anda telah menyelesaikan {$h['persen']}% persyaratan menuju jabatan {$nama}. Yang masih kurang: {$kurang}.",
                'dibaca' => false,
            ]
        );
    }
}
