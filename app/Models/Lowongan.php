<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lowongan extends Model
{
    protected $table = 'lowongans';

    protected $fillable = [
        'perusahaan_id',
        'judul',
        'deskripsi',
        'bidang',
        'lokasi',
        'tipe',
        'gaji_min',
        'gaji_maks',
        'kuota',
        'batas_lamaran',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'batas_lamaran' => 'date',
            'gaji_min' => 'integer',
            'gaji_maks' => 'integer',
            'kuota' => 'integer',
        ];
    }

    public function perusahaan(): BelongsTo
    {
        return $this->belongsTo(Perusahaan::class);
    }

    public function keahlian(): BelongsToMany
    {
        return $this->belongsToMany(Keahlian::class, 'lowongan_keahlian');
    }

    public function lamaran(): HasMany
    {
        return $this->hasMany(Lamaran::class);
    }

    public function dibuka(): bool
    {
        return $this->status === 'buka'
            && ($this->batas_lamaran?->copy()->endOfDay()->isFuture() ?? false);
    }

    public function bisaDikelolaOleh(User $user): bool
    {
        return $user->role === 'admin' || $this->perusahaan?->user_id === $user->id;
    }
}
