<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kinerja extends Model
{
    protected $fillable = ['user_id', 'syarat_id', 'judul', 'angka_kredit', 'tanggal', 'keterangan'];

    protected function casts(): array
    {
        return [
            'angka_kredit' => 'decimal:2',
            'tanggal' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function syarat(): BelongsTo
    {
        return $this->belongsTo(Syarat::class);
    }

    public function dokumens(): HasMany
    {
        return $this->hasMany(Dokumen::class);
    }
}
