<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Keahlian extends Model
{
    protected $table = 'keahlians';

    protected $fillable = ['nama'];

    public function lowongan(): BelongsToMany
    {
        return $this->belongsToMany(Lowongan::class, 'lowongan_keahlian');
    }
}
