<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    protected $fillable = ['nama', 'urutan', 'keterangan'];

    public function syarats(): HasMany
    {
        return $this->hasMany(Syarat::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
