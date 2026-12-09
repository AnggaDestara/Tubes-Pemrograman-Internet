<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengajuan extends Model
{
    public const MENUNGGU = 'menunggu';
    public const DISETUJUI = 'disetujui';
    public const DITOLAK = 'ditolak';

    protected $table = 'pengajuans';

    protected $fillable = [
        'user_id', 'jabatan_tujuan_id', 'status', 'persen_saat_ajuan',
        'catatan', 'diputuskan_oleh', 'diputuskan_pada',
    ];

    protected function casts(): array
    {
        return [
            'persen_saat_ajuan' => 'decimal:1',
            'diputuskan_pada' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function jabatanTujuan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatan_tujuan_id');
    }

    public function pemutus(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diputuskan_oleh');
    }
}
