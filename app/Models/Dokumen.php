<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dokumen extends Model
{
    public const JENIS = ['SK Jabatan', 'Ijazah', 'Sertifikat', 'Jurnal / Publikasi', 'Laporan Pengabdian', 'Lainnya'];

    protected $table = 'dokumens';

    protected $fillable = ['user_id', 'kinerja_id', 'nama', 'jenis', 'path', 'nama_asli'];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kinerja(): BelongsTo
    {
        return $this->belongsTo(Kinerja::class);
    }
}
