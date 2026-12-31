<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Dokumen extends Model
{
    protected $table = 'dokumens';

    protected $fillable = ['pelamar_id', 'jenis', 'nama_asli', 'path', 'mime', 'ukuran'];

    public function pelamar(): BelongsTo
    {
        return $this->belongsTo(Pelamar::class);
    }

    public function dipakaiLamaran(): bool
    {
        return Lamaran::where('cv_id', $this->id)
            ->orWhere('portofolio_id', $this->id)
            ->exists();
    }

    public function bisaDiunduhOleh(User $user): bool
    {
        if ($user->role === 'admin' || $this->pelamar?->user_id === $user->id) {
            return true;
        }

        if ($user->role !== 'perusahaan') {
            return false;
        }

        return Lamaran::query()
            ->where(function ($q) {
                $q->where('cv_id', $this->id)->orWhere('portofolio_id', $this->id);
            })
            ->whereHas('lowongan.perusahaan', fn ($q) => $q->where('user_id', $user->id))
            ->exists();
    }
}
