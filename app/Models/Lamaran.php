<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lamaran extends Model
{
    protected $table = 'lamarans';

    protected $fillable = [
        'pelamar_id',
        'lowongan_id',
        'cv_id',
        'portofolio_id',
        'tahap_seleksi_id',
        'status',
        'surat_lamaran',
        'catatan_perusahaan',
    ];

    public function pelamar(): BelongsTo
    {
        return $this->belongsTo(Pelamar::class);
    }

    public function lowongan(): BelongsTo
    {
        return $this->belongsTo(Lowongan::class);
    }

    public function tahap(): BelongsTo
    {
        return $this->belongsTo(TahapSeleksi::class, 'tahap_seleksi_id');
    }

    public function cv(): BelongsTo
    {
        return $this->belongsTo(Dokumen::class, 'cv_id');
    }

    public function portofolio(): BelongsTo
    {
        return $this->belongsTo(Dokumen::class, 'portofolio_id');
    }

    public function bisaDilihatOleh(User $user): bool
    {
        return $user->role === 'admin'
            || $this->pelamar?->user_id === $user->id
            || $this->lowongan?->perusahaan?->user_id === $user->id;
    }
}
