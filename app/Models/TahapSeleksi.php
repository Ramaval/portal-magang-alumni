<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TahapSeleksi extends Model
{
    protected $table = 'tahap_seleksis';

    protected $fillable = ['nama', 'urutan', 'jenis'];

    protected function casts(): array
    {
        return ['urutan' => 'integer'];
    }

    public function lamaran(): HasMany
    {
        return $this->hasMany(Lamaran::class, 'tahap_seleksi_id');
    }
}
