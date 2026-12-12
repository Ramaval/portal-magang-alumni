<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class lamaran extends Model
{
    protected $table = 'lamaran';

    protected $fillable = [
        'pelamar_id', 'lowongan_id', 'cv_id', 'portofolio_id', 'tahap_seleksi_id'
        ,'status', 'surat_lamaran', 'catatan_perusahaan'
    ];

    public function pelamar(): BelongsTo{
        return $this->belongsTo(pelamar::class);

    }
    public function lowongan(): BelongsTo{
        return $this->belongsTo(lowongan::class);

    }
    public function tahap() :BelongsTo{
        return $this->belongsTo(tahapSeleksi::class, 'tahap_seleksi_id');
    }
    public function cv(): BelongsTo{
        return $this->belongsTo(dokumen::class, 'cv_id');
    }
    public function portofolio(): BelongsTo{
        return $this->belongsTo(dokumen::class, 'portofolio_id');
    }
    public function bisaDilihatoleh(User $user): bool{
        return $user->role === 'admin'
            || $this->pelamar?->user_id === $user->id
            || $this->lowongan?->perusahaan?->user_if === $user->id;
    }
}
