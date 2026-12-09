<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Syarat extends Model
{
    public const KATEGORI = ['Pendidikan', 'Penelitian', 'Pengabdian', 'Penunjang'];

    protected $fillable = ['jabatan_id', 'kategori', 'nama', 'target_kredit', 'keterangan'];

    protected function casts(): array
    {
        return ['target_kredit' => 'decimal:2'];
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class);
    }

    public function kinerjas(): HasMany
    {
        return $this->hasMany(Kinerja::class);
    }
}
