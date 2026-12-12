<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class tahapSeleksi extends Model
{
    protected $table = 'tahap_seleksi';

    protected $fillable = ['nama','urutan','jenis'];

    protected function casts(): array{
        return ['urutan' => 'integer'];
    }
}
