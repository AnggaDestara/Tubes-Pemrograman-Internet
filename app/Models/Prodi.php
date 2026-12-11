<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prodi extends Model
{
    public const JENJANG = ['D3', 'S1', 'S2', 'S3'];

    protected $table = 'prodis';

    protected $fillable = ['kode', 'nama', 'jenjang', 'ketua'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
